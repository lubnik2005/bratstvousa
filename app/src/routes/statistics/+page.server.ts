import { fail } from '@sveltejs/kit';
import { dev } from '$app/environment';
import { churchStatistics } from '$lib/server/db/schema';
import { verifyTurnstile, TURNSTILE_ERROR_MESSAGE } from '$lib/server/turnstile';
import { counts, parseReport } from './report';
import { sendEmail } from '$lib/email';
import type { Actions } from './$types';

export const actions: Actions = {
	default: async ({ request, locals, platform }) => {
		const data = await request.formData();
		const parsed = parseReport(data);
		if (!parsed.report) return fail(400, { error: parsed.error });
		const secret = platform?.env.TURNSTILE_SECRET_KEY;
		if (!secret && !dev) return fail(503, { error: 'Проверка безопасности временно недоступна.' });
		const token = data.get('cf-turnstile-response');
		const check = await verifyTurnstile(
			typeof token === 'string' ? token : null,
			secret,
			request.headers.get('cf-connecting-ip'),
			'church_statistics',
			platform?.env.TURNSTILE_HOSTNAMES
		);
		if (!check.ok) return fail(403, { error: TURNSTILE_ERROR_MESSAGE });
		try {
			await locals.db.insert(churchStatistics).values(parsed.report);
		} catch {
			return fail(503, { error: 'Не удалось сохранить отчёт. Попробуйте отправить его позже.' });
		}
		const report = parsed.report;
		const rows = Object.entries(counts)
			.map(([key, label]) => `<li>${label}: ${report.numbers[key]}</li>`)
			.join('');
		try {
			await sendEmail(
				locals.db,
				report.email,
				`Статистика церкви за ${report.year} год получена`,
				`<p>Спасибо! Ваш отчёт за ${report.year} год получен и сохранён. Повторно отправлять его не нужно.</p><p>Ваши ответы:</p><ul>${rows}<li>Кандидаты на служение: ${report.candidates ? 'Да' : 'Нет'}</li><li>Свой Дом молитвы: ${report.meetingHouse ? 'Да' : 'Нет'}</li></ul>`,
				{ privateReceipt: true }
			);
			return { success: true, confirmationSent: true };
		} catch {
			return { success: true, confirmationSent: false };
		}
	}
};

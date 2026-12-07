import { fail } from '@sveltejs/kit';
import { dev } from '$app/environment';
import { churchStatistics } from '$lib/server/db/schema';
import { verifyTurnstile, TURNSTILE_ERROR_MESSAGE } from '$lib/server/turnstile';
import { parseReport } from './report';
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
		return { success: true };
	}
};

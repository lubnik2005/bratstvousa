export const counts = {
	members: 'Члены церкви',
	baptisms: 'Приняли крещение в 2026 году',
	transfers: 'Перешли из других церквей',
	children: 'Дети от рождения до молодёжи',
	families: 'Семьи',
	youth: 'Молодёжь',
	presbyters: 'Пресвитеры',
	evangelists: 'Благовестники',
	teachers: 'Рукоположенные учители',
	deacons: 'Диаконы',
	ministers: 'Всего служителей',
	ordinations: 'Рукоположены в 2026 году'
} as const;

export function parseReport(data: FormData) {
	const text = (key: string) => {
		const value = data.get(key);
		return typeof value === 'string' ? value.trim() : '';
	};
	const city = text('city'),
		state = text('state'),
		leader = text('leader');
	const name = text('name'),
		email = text('email'),
		phone = text('phone');
	if ([city, state, leader].some((v) => !v || v.length > 150))
		return { error: 'Укажите город, штат и ответственного за церковь.' };
	if (!name && !email && !phone) return { error: 'Оставьте имя, телефон или электронную почту.' };
	if (
		name.length > 150 ||
		email.length > 254 ||
		(email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) ||
		(phone && (!/^[+\d ().-]{7,32}$/.test(phone) || phone.replace(/\D/g, '').length < 7))
	)
		return { error: 'Проверьте контактные данные.' };
	const numbers: Record<string, number> = {};
	for (const [key, label] of Object.entries(counts)) {
		if (!/^\d{1,7}$/.test(text(key)))
			return { error: `${label}: введите целое число от 0 до 9999999.` };
		numbers[key] = Number(text(key));
	}
	const candidates = text('candidates'),
		meetingHouse = text('meetingHouse');
	if (![candidates, meetingHouse].every((v) => ['yes', 'no'].includes(v)))
		return { error: 'Ответьте на вопросы о кандидатах и Доме молитвы.' };
	return {
		report: {
			year: 2026,
			city,
			state,
			leader,
			name: name || null,
			email: email || null,
			phone: phone || null,
			numbers,
			candidates: candidates === 'yes',
			meetingHouse: meetingHouse === 'yes'
		}
	};
}

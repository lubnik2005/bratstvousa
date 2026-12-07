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
	ordinations: 'Рукоположены в 2026 году',
	candidates: 'Сколько сейчас в вашей церкви кандидатов на служение?'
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
	if (!email || email.length > 254 || !/^[^\s@,;<>]+@[^\s@,;<>]+\.[^\s@,;<>]+$/.test(email))
		return { error: 'Укажите электронную почту для подтверждения.' };
	if (
		name.length > 150 ||
		(phone && (!/^[+\d ().-]{7,32}$/.test(phone) || phone.replace(/\D/g, '').length < 7))
	)
		return { error: 'Проверьте контактные данные.' };
	const numbers: Record<string, number> = {};
	for (const [key, label] of Object.entries(counts)) {
		if (!/^\d{1,7}$/.test(text(key)))
			return { error: `${label}: введите целое число от 0 до 9999999.` };
		numbers[key] = Number(text(key));
	}
	const meetingHouse = text('meetingHouse');
	if (!['yes', 'no'].includes(meetingHouse)) return { error: 'Ответьте на вопрос о Доме молитвы.' };
	return {
		report: {
			year: 2026,
			city,
			state,
			leader,
			name: name || null,
			email,
			phone: phone || null,
			numbers,
			candidates: numbers.candidates > 0,
			meetingHouse: meetingHouse === 'yes'
		}
	};
}

import { describe, expect, it } from 'vitest';
import { counts, parseReport } from './report';

function form() {
	const data = new FormData();
	for (const key of Object.keys(counts)) data.set(key, '0');
	for (const [key, value] of Object.entries({
		city: 'Seattle',
		state: 'WA',
		leader: 'Leader',

		meetingHouse: 'yes'
	}))
		data.set(key, value);
	return data;
}

describe('2026 church report', () => {
	it('accepts email as the only contact', () => {
		const data = form();
		data.set('email', 'sender@example.org');
		expect(parseReport(data).report).toMatchObject({
			email: 'sender@example.org',
			year: 2026,
			candidates: false,
			meetingHouse: true,
			numbers: { baptisms: 0 }
		});
	});
	it('records the exact number of candidates', () => {
		const data = form();
		data.set('email', 'sender@example.org');
		data.set('candidates', '4');
		expect(parseReport(data).report?.numbers.candidates).toBe(4);
	});
	it('does not assume the church leader submitted the report', () => {
		const data = form();
		data.set('name', 'Sender');
		data.set('phone', '(206) 555-0123');
		expect(parseReport(data).report).toBeUndefined();
	});
	it.each([
		['members', ''],
		['baptisms', '-1'],
		['deacons', '1.5'],
		['candidates', '-1'],
		['candidates', '1.5'],
		['candidates', ''],
		['meetingHouse', ''],
		['email', 'invalid']
	])('rejects invalid %s', (key, value) => {
		const data = form();
		data.set('name', 'Sender');
		data.set('email', 'sender@example.org');
		data.set(key, value);
		expect(parseReport(data).report).toBeUndefined();
	});
});

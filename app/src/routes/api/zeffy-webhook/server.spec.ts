import { describe, expect, it } from 'vitest';
import { POST } from './+server';

describe('retired youth-camp Zeffy webhook', () => {
	it('acknowledges deliveries without requiring a body, signature, environment, or database', async () => {
		const response = await POST({} as Parameters<typeof POST>[0]);

		expect(response.status).toBe(200);
		expect(await response.text()).toBe('ignored');
	});
});

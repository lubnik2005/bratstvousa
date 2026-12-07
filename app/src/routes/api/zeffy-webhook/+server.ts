import type { RequestHandler } from './$types';

// Youth camp registration is closed. Acknowledge legacy deliveries without processing them.
export const POST: RequestHandler = async () => new Response('ignored', { status: 200 });

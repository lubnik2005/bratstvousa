<script lang="ts">
	import { enhance } from '$app/forms';
	import Turnstile from '$lib/components/Turnstile.svelte';
	import { counts } from './report';
	import type { PageProps } from './$types';
	let { form }: PageProps = $props();
	let busy = $state(false);
	let captcha = $state<Turnstile>();
</script>

<svelte:head>
	<title>Статистика церквей за 2026 год</title>
	<meta name="robots" content="noindex, nofollow" />
</svelte:head>
<article>
	<header>
		<small>ГОДОВОЙ ОТЧЁТ · 2026</small>
		<h1>Статистика церквей</h1>
		<p>Заполните один отчёт от вашей церкви за 2026 год.</p>
	</header>
	<aside>
		<strong>Предпочитаете бумажный бланк?</strong>
		<a href="/forms/church-statistics-2026.pdf" download>Скачать PDF</a>. Чтобы узнать, куда
		отправить заполненный бланк, напишите на
		<a href="mailto:info@bratstovousa.com">info@bratstovousa.com</a>.
	</aside>
	{#if form?.success}
		<section role="status">
			<h2>Спасибо за отчёт!</h2>
			<p>Статистика вашей церкви за 2026 год сохранена.</p>
			<p>
				{form.confirmationSent
					? 'Мы отправили подтверждение с копией ответов на вашу электронную почту.'
					: 'Отчёт принят, но подтверждение по электронной почте отправить не удалось. Повторно заполнять форму не нужно.'}
			</p>
		</section>
	{:else}
		<form
			method="POST"
			use:enhance={() => {
				busy = true;
				return async ({ result, update }) => {
					try {
						await update();
					} finally {
						busy = false;
						if (result.type !== 'success') captcha?.reset();
					}
				};
			}}
		>
			<fieldset>
				<legend>01 · О церкви</legend>
				<div class="fields">
					<label>Город<input required name="city" maxlength="150" /></label>
					<label>Штат<input required name="state" maxlength="150" /></label>
					<label>Ответственный за церковь<input required name="leader" maxlength="150" /></label>
				</div>
			</fieldset>
			<fieldset>
				<legend>02 · Статистические данные</legend>
				<p>Укажите число в каждой строке. Если никого нет, поставьте 0.</p>
				<div class="fields">
					{#each Object.entries(counts) as [key, label]}
						<label
							>{label}<input
								required
								type="number"
								name={key}
								min="0"
								max="9999999"
								step="1"
								inputmode="numeric"
							/></label
						>
					{/each}
					{#each [['candidates', 'Есть ли кандидаты на служение?'], ['meetingHouse', 'Есть ли свой Дом молитвы?']] as [key, label]}
						<label
							>{label}<select required name={key}
								><option value="">Выберите ответ</option><option value="yes">Да</option><option
									value="no">Нет</option
								></select
							></label
						>
					{/each}
				</div>
			</fieldset>
			<fieldset>
				<legend>03 · Кто отправляет отчёт?</legend>
				<p>
					Электронная почта нужна, чтобы вы получили подтверждение и копию ваших ответов. Имя и
					телефон указывать необязательно. Мы не передаём и не продаём эти данные. Их видят только
					администраторы с доступом к контактам.
				</p>
				<div class="fields">
					<label>Ваше имя<input name="name" autocomplete="name" maxlength="150" /></label>
					<label>Телефон<input name="phone" type="tel" autocomplete="tel" maxlength="32" /></label>
					<label
						>Электронная почта<input
							name="email"
							required
							type="email"
							autocomplete="email"
							maxlength="254"
						/></label
					>
				</div>
			</fieldset>
			<Turnstile action="church_statistics" bind:this={captcha} />
			{#if form?.error}<p role="alert">{form.error}</p>{/if}
			<button disabled={busy}>{busy ? 'Отправляем…' : 'Отправить отчёт'}</button>
		</form>
	{/if}
</article>

<style>
	article {
		--ink: #244c46;
		max-width: 52rem;
		margin: 2rem auto 5rem;
		padding: 0 1rem;
	}
	header {
		background: linear-gradient(110deg, #244c46, #386057);
		color: white;
		padding: clamp(1.25rem, 5vw, 3rem);
		border-radius: 0.4rem;
	}
	h1,
	legend,
	h2 {
		font-family: Lora, Georgia, serif;
	}
	h1 {
		color: inherit;
		margin: 0.5rem 0;
	}
	small {
		letter-spacing: 0.14em;
	}
	header p {
		margin: 0;
	}
	aside {
		background: #f5f1e6;
		padding: 1rem;
		margin: 1rem 0;
	}
	fieldset,
	section {
		margin: 2rem 0;
	}
	legend {
		color: var(--ink);
		padding-bottom: 0.5rem;
		border-bottom: 1px solid #c1cec7;
	}
	.fields {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(min(100%, 15rem), 1fr));
		gap: 1rem;
	}
	label {
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		gap: 0.35rem;
	}
	input,
	select {
		width: 100%;
		background: white;
		color: #202b27;
		border: 1px solid #8b9c95;
		border-radius: 0.25rem;
		padding: 0.55rem;
	}
	button {
		margin-top: 1rem;
		border: 0;
		border-radius: 0.25rem;
		padding: 0.8rem 1.4rem;
		background: var(--ink);
		color: white;
	}
	[role='alert'] {
		color: #912d25;
	}
</style>

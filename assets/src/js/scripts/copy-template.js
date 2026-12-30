/**
 * "Copy template" buttons on /templates/* pages.
 * <button data-copy-target="#id"> copies the target's visible text, then
 * confirms in the button's label for a moment.
 */
document.querySelectorAll('[data-copy-target]').forEach((button) => {
	const label = button.querySelector('.js-copy-label');
	const original = label ? label.textContent : '';

	button.addEventListener('click', async () => {
		const target = document.querySelector(button.dataset.copyTarget);
		if (!target) {
			return;
		}

		const text = target.innerText.replace(/\n{3,}/g, '\n\n').trim();
		let copied = false;

		try {
			await navigator.clipboard.writeText(text);
			copied = true;
		} catch (e) {
			// Older browsers, or a page not served over HTTPS: select the text instead.
			const range = document.createRange();
			range.selectNodeContents(target);
			const selection = window.getSelection();
			selection.removeAllRanges();
			selection.addRange(range);
			copied = document.execCommand && document.execCommand('copy');
		}

		if (label) {
			label.textContent = copied ? 'Copied' : 'Text selected: press Ctrl+C or Cmd+C';
			setTimeout(() => { label.textContent = original; }, 2500);
		}
	});
});

(() => {
	'use strict';

	document.addEventListener('click', (event) => {
		const button = event.target.closest('.jofme-quantity-step');
		if (!button) return;
		const wrap = button.closest('.quantity');
		const input = wrap && wrap.querySelector('input.qty');
		if (!input || input.disabled || input.readOnly) return;
		const before = input.value;
		try {
			Number(button.dataset.step) > 0 ? input.stepUp() : input.stepDown();
		} catch (_) {
			return;
		}
		if (input.value !== before) {
			input.dispatchEvent(new Event('input', { bubbles: true }));
			input.dispatchEvent(new Event('change', { bubbles: true }));
		}
	});
})();

(function () {
	'use strict';

	var root = document.querySelector('.fc');
	if (!root) {
		return;
	}

	var toggle = root.querySelector('.fc__toggle');
	var panel = root.querySelector('.fc__panel');

	var setOpen = function (open) {
		root.classList.toggle('is-open', open);
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		panel.hidden = !open;
	};

	toggle.addEventListener('click', function () {
		setOpen(!root.classList.contains('is-open'));
	});

	// Close with Esc or a click outside.
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && root.classList.contains('is-open')) {
			setOpen(false);
			toggle.focus();
		}
	});

	document.addEventListener('click', function (e) {
		if (!root.contains(e.target) && root.classList.contains('is-open')) {
			setOpen(false);
		}
	});
})();

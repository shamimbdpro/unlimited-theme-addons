/* Settings screen: tabs, filters, switches and the settings dialog. */
(function () {
	'use strict';

	var root = document.querySelector('.uta');
	if (!root) {
		return;
	}

	var text = utaAdmin.i18n;
	var cards = Array.prototype.slice.call(root.querySelectorAll('.uta-card'));
	var toastBox = root.querySelector('.uta-toast');
	var toastTimer;

	function toast(message, isError) {
		toastBox.textContent = message;
		toastBox.classList.toggle('is-error', !!isError);
		toastBox.classList.add('is-visible');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(function () {
			toastBox.classList.remove('is-visible');
		}, isError ? 6000 : 2500);
	}

	function request(action, body) {
		body.append('action', action);
		body.append('nonce', utaAdmin.nonce);
		return fetch(utaAdmin.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body })
			.then(function (response) {
				return response.json();
			})
			.then(function (result) {
				if (!result || !result.success) {
					throw new Error((result && result.data && result.data.message) || text.error);
				}
				return result.data;
			}, function () {
				throw new Error(text.error);
			});
	}

	// Tabs.
	var tabs = Array.prototype.slice.call(root.querySelectorAll('[role=tab]'));

	function openTab(tab, focus) {
		tabs.forEach(function (item) {
			var on = item === tab;
			item.setAttribute('aria-selected', on ? 'true' : 'false');
			item.tabIndex = on ? 0 : -1;
			document.getElementById(item.getAttribute('aria-controls')).hidden = !on;
		});
		if (focus) {
			tab.focus();
		}
	}

	tabs.forEach(function (tab, index) {
		tab.addEventListener('click', function () {
			openTab(tab);
		});
		tab.addEventListener('keydown', function (event) {
			var step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
			if (step) {
				event.preventDefault();
				openTab(tabs[(index + step + tabs.length) % tabs.length], true);
			}
		});
	});

	// Filters.
	var search = document.getElementById('uta-search');
	var status = document.getElementById('uta-status');
	var category = '';
	var categories = Array.prototype.slice.call(root.querySelectorAll('[data-uta-cat]'));

	function applyFilters() {
		var words = search.value.trim().toLowerCase();
		var any = false;
		root.querySelectorAll('.uta-group').forEach(function (group) {
			var shown = 0;
			group.querySelectorAll('.uta-card').forEach(function (card) {
				var match =
					(!category || category === group.dataset.utaGroup) &&
					(!words || card.dataset.search.indexOf(words) !== -1) &&
					(!status.value || status.value === card.dataset.state);
				card.hidden = !match;
				shown += match ? 1 : 0;
			});
			group.hidden = !shown;
			any = any || shown > 0;
		});
		root.querySelector('.uta-empty').hidden = any;
	}

	search.addEventListener('input', applyFilters);
	status.addEventListener('change', applyFilters);
	categories.forEach(function (button) {
		button.addEventListener('click', function () {
			category = button.dataset.utaCat;
			categories.forEach(function (item) {
				item.classList.toggle('is-current', item === button);
				item.setAttribute('aria-pressed', item === button ? 'true' : 'false');
			});
			applyFilters();
		});
	});

	// Switches.
	function paint(card, on) {
		card.dataset.state = on ? 'on' : 'off';
		card.querySelector('.uta-switch input').checked = on;
		var settings = card.querySelector('[data-uta-settings]');
		if (settings) {
			settings.hidden = !on;
		}
		root.querySelector('[data-uta-active]').textContent = cards.filter(function (item) {
			return item.dataset.state === 'on' && !item.hasAttribute('data-blocked');
		}).length;
	}

	function save(list, on) {
		var body = new FormData();
		body.append('on', on ? '1' : '');
		list.forEach(function (card) {
			body.append('modules[]', card.dataset.id);
			card.querySelector('.uta-switch input').disabled = true;
		});
		return request('uta_toggle_modules', body)
			.then(function () {
				list.forEach(function (card) {
					paint(card, on);
				});
				toast(list.length === 1 ? (on ? text.on : text.off).replace('%s', list[0].dataset.title) : text.bulk.replace('%d', list.length));
			})
			.catch(function (error) {
				list.forEach(function (card) {
					paint(card, card.dataset.state === 'on');
				});
				toast(error.message, true);
			})
			.then(function () {
				list.forEach(function (card) {
					card.querySelector('.uta-switch input').disabled = false;
				});
			});
	}

	root.addEventListener('change', function (event) {
		if (event.target.matches('.uta-switch input')) {
			var card = event.target.closest('.uta-card');
			save([card], event.target.checked).then(function () {
				event.target.focus();
			});
		}
	});

	root.querySelectorAll('[data-uta-bulk]').forEach(function (button) {
		button.addEventListener('click', function () {
			var on = button.dataset.utaBulk === '1';
			var list = cards.filter(function (card) {
				return card.closest('.uta-group') === button.closest('.uta-group') && !card.hidden && card.dataset.state === (on ? 'off' : 'on');
			});
			if (list.length) {
				save(list, on).then(applyFilters);
			}
		});
	});

	// Settings dialog.
	var dialog = document.getElementById('uta-dialog');
	var form = dialog.querySelector('form');
	var submit = form.querySelector('[type=submit]');
	var current = '';

	function openSettings(id) {
		var body = new FormData();
		body.append('module', id);
		request('uta_module_form', body)
			.then(function (data) {
				current = id;
				document.getElementById('uta-dialog-title').textContent = data.title;
				dialog.querySelector('.uta-dialog__body').innerHTML = data.html;
				dialog.showModal();
			})
			.catch(function (error) {
				toast(error.message, true);
			});
	}

	root.addEventListener('click', function (event) {
		var opener = event.target.closest('[data-uta-settings]');
		if (opener) {
			openSettings(opener.closest('.uta-card').dataset.id);
		} else if (event.target.closest('[data-uta-close]')) {
			dialog.close();
		}
	});

	form.addEventListener('submit', function (event) {
		event.preventDefault();
		var body = new FormData(form);
		body.append('module', current);
		submit.disabled = true;
		submit.textContent = text.saving;
		request('uta_save_module', body)
			.then(function () {
				dialog.close();
				toast(text.saved);
			})
			.catch(function (error) {
				// The dialog covers the page, so show the message inside it.
				dialog.appendChild(toastBox);
				toast(error.message, true);
			})
			.then(function () {
				submit.disabled = false;
				submit.textContent = text.save;
			});
	});

	dialog.addEventListener('close', function () {
		root.appendChild(toastBox);
	});

	// Links such as &module=maintenance-mode or &tab=license open the right place.
	var query = new URLSearchParams(window.location.search);
	var linkedTab = query.get('tab') && document.getElementById('uta-tab-' + query.get('tab'));
	if (linkedTab) {
		openTab(linkedTab);
	}
	var linked = query.get('module') && document.getElementById('uta-module-' + query.get('module'));
	if (linked) {
		linked.classList.add('is-linked');
		linked.scrollIntoView({ block: 'center' });
	}
})();

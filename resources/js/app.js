

import Alpine from 'alpinejs';
import flatpickr from 'flatpickr';
import { Indonesian } from 'flatpickr/dist/l10n/id.js';
import 'flatpickr/dist/flatpickr.min.css';
import 'flatpickr/dist/themes/material_orange.css';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.flatpickr = flatpickr;
window.Swal = Swal;
window.formatRupiah = function (value) {
	const amount = Number(value || 0);
	return 'Rp ' + amount.toLocaleString('id-ID');
};

window.formatNominalRingkas = function (value) {
	const amount = Number(value || 0);

	if (amount >= 1000000) {
		const juta = amount / 1000000;
		return 'Rp ' + juta.toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' juta';
	}

	if (amount >= 1000) {
		const ribu = amount / 1000;
		return 'Rp ' + ribu.toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' ribu';
	}

	return 'Rp ' + amount.toLocaleString('id-ID');
};

window.formatRupiahInput = function (value) {
	const digits = String(value ?? '').replace(/\D/g, '');
	if (!digits) {
		return '';
	}

	return Number(digits).toLocaleString('id-ID');
};

flatpickr.localize(Indonesian);

document.addEventListener('input', function (event) {
	const input = event.target;

	if (!(input instanceof HTMLInputElement) || !input.matches('[data-rupiah-input]')) {
		return;
	}

	const cursorAtEnd = input.selectionStart === input.value.length;
	input.value = window.formatRupiahInput(input.value);

	if (cursorAtEnd) {
		input.setSelectionRange(input.value.length, input.value.length);
	}
});

Alpine.start();

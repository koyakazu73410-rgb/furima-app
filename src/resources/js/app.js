
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const paymentSelect = document.querySelector('[data-payment-select]');
    const paymentSummary = document.querySelector('[data-payment-summary]');

    if (!paymentSelect || !paymentSummary) {
        return;
    }

    const updatePaymentSummary = () => {
        paymentSummary.textContent = paymentSelect.value || '未選択';
    };

    paymentSelect.addEventListener('change', updatePaymentSummary);
    updatePaymentSummary();
});

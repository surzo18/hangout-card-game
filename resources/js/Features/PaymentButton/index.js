export function initPaymentButton() {
  const button = document.querySelector('[data-payment-button]');
  if (!button) return;

  const cardInput = document.getElementById('payment-card');
  const codInput = document.getElementById('payment-cod');
  if (!cardInput && !codInput) return;

  const textPayment = button.dataset.textPayment || button.textContent;
  const textOrder = button.dataset.textOrder || button.textContent;

  function updateButtonText() {
    if (codInput && codInput.checked) {
      button.textContent = textOrder;
    } else {
      button.textContent = textPayment;
    }
  }

  cardInput?.addEventListener('change', updateButtonText);
  codInput?.addEventListener('change', updateButtonText);
  updateButtonText();
}

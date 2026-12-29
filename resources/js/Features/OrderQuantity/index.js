// order-quantity.js

/**
 * Initializes quantity update logic for products.
 * Binds click handlers and updates DOM with new quantity and total price.
 */
export default function initOrderQuantity() {
  document.querySelectorAll('.js-order-counter').forEach((wrapper) => {
    const quantitySpan = wrapper.querySelector('.js-quantity');
    const quantityInput = wrapper.querySelector('.product-quantity');

    const totalElement = wrapper.closest('#order-detail')?.querySelector('.js-total');

    const unitPrice = parseFloat(totalElement?.dataset.unitPrice || '0');

    wrapper.addEventListener('click', (event) => {
      const button = event.target.closest('[data-quantity-change]');
      if (!button) return;

      event.preventDefault();

      const change = parseInt(button.dataset.quantityChange, 10) || 0;
      let currentQuantity = parseInt(quantityInput.value, 10) || 1;
      currentQuantity = Math.max(1, currentQuantity + change);

      quantityInput.value = currentQuantity;
      quantitySpan.textContent = `${currentQuantity}ks`;

      if (totalElement) {
        const totalPrice = (unitPrice * currentQuantity).toFixed(2);
        totalElement.textContent = `Total: ${totalPrice} €`;
      }
    });
  });
}

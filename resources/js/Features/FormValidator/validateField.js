/**
 * Validate input and toggle visual states
 * @param {HTMLElement} input
 * @returns {boolean}
 */
export function validateField(input) {
  const isValid = input.checkValidity();

  input.classList.toggle('is-valid', isValid);
  input.classList.toggle('is-invalid', !isValid);

  const label = input.form?.querySelector(`label[for="${input.id}"]`);
  if (label) {
    label.classList.toggle('is-valid', isValid);
    label.classList.toggle('is-invalid', !isValid);
  }

  return isValid;
}

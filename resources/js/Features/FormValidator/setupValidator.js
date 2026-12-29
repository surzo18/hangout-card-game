import { getInputsToValidate } from './selectors';
import { validateField } from './validateField';

/**
 * Attach validation to form elements
 * @param {HTMLFormElement} form
 */
export function setupValidatorForForm(form) {
  const inputs = getInputsToValidate(form);

  inputs.forEach(input => {
    input.addEventListener('blur', () => validateField(input));
    input.addEventListener('input', () => validateField(input));
    input.addEventListener('change', () => validateField(input));
  });

  form.addEventListener('submit', event => {
    let isValid = true;

    inputs.forEach(input => {
      if (!validateField(input)) isValid = false;
    });

    if (!isValid) {
      event.preventDefault();
      form.scrollIntoView({ behavior: 'smooth' });
    }
  });
}

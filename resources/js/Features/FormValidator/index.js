import { getFormsToValidate } from './selectors';
import { setupValidatorForForm } from './setupValidator';

export function initFormValidationFeature() {
  const forms = getFormsToValidate();
  console.log(forms);
  if (!forms.length) return;
  console.log(2);

  forms.forEach(setupValidatorForForm);
}

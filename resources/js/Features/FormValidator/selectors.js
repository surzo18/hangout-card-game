/**
 * Returns all forms that should be validated
 * @param {string} selector
 * @returns {NodeListOf<HTMLFormElement>}
 */
import { FORM_VALIDATION_CONFIG } from './config';

export function getFormsToValidate() {
  return document.querySelectorAll(FORM_VALIDATION_CONFIG.formSelector);
}

export function getInputsToValidate(form) {
  return form.querySelectorAll(FORM_VALIDATION_CONFIG.inputSelector);
}

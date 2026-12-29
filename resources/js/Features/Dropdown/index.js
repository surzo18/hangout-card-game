import { initDropdown } from './dropdown.js';

/**
 * Initialize all dropdowns on the page.
 */
export function initDropdownFeature() {
  const dropdowns = document.querySelectorAll('[data-component="dropdown"]');
  dropdowns.forEach((dropdown) => initDropdown(dropdown));
}

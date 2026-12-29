import {showToastsFromSession} from "./toast";

/**
 * Initializes the toast notification system.
 *
 * This function checks if the required toast template exists in the DOM
 * and logs a warning if it is missing. If the global variable `window.sessionToasts`
 * is defined and contains a valid array of toast data (objects with `message` and `type`),
 * it will display these toasts automatically.
 *
 * Typical usage: called once on page load (e.g., from `index.js`).
 *
 * @function
 * @returns {void}
 */
export function initToastFeature() {
  const template = document.getElementById('toast-template');
  if (!template) {
    console.warn("Toast system initialized without a valid #toast-template.");
    return;
  }

  if (Array.isArray(window.sessionToasts)) {
    showToastsFromSession(window.sessionToasts);
  }
}

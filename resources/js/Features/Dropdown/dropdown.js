import {ATTR_EXPANDED, DEFAULT_EDGE_MARGIN} from "./consts/dropdownConst";

/**
 * @typedef {Object} DropdownState
 * @property {HTMLElement} dropdownRoot
 * @property {HTMLElement} toggleBtn
 * @property {HTMLElement} menu
 * @property {number} edgeMargin
 */

/**
 * Initialize a single dropdown component.
 *
 * @param {HTMLElement} dropdownRoot - Root element with data-component="dropdown".
 * @param {number} [edgeMargin=DEFAULT_EDGE_MARGIN] - Margin in pixels from the viewport edge.
 */
export function initDropdown(dropdownRoot, edgeMargin = DEFAULT_EDGE_MARGIN) {
  const toggleBtn = dropdownRoot.querySelector('[data-dropdown-toggle]');
  const menu = dropdownRoot.querySelector('[data-dropdown-menu]');
  if (!toggleBtn || !menu) return;

  const state = {toggleBtn, menu, dropdownRoot, edgeMargin};

  bindToggleHandler(state);
  bindCloseOnClickOutside(state);
  bindEscapeKey(state);
  bindResizeHandler(state);

  closeMenu(state);
}

/**
 * Toggle the dropdown menu.
 *
 * @param {DropdownState} state
 */
function toggleMenu(state) {
  const expanded = state.toggleBtn.getAttribute(ATTR_EXPANDED) === 'true';
  expanded ? closeMenu(state) : openMenu(state);
}

/**
 * Open the dropdown menu and update its position.
 *
 * @param {DropdownState} state
 */
function openMenu(state) {
  updateMenuPosition(state);
  state.toggleBtn.setAttribute(ATTR_EXPANDED, 'true');
  state.menu.setAttribute(ATTR_EXPANDED, 'true');
  state.menu.hidden = false;
}

/**
 * Close the dropdown menu.
 *
 * @param {{dropdownRoot: HTMLElement, toggleBtn: Element, menu: Element, edgeMargin: number}} state
 */
function closeMenu(state) {
  state.toggleBtn.setAttribute(ATTR_EXPANDED, 'false');
  state.menu.setAttribute(ATTR_EXPANDED, 'false');
  state.menu.hidden = true;
}

/**
 * Update the position of the dropdown menu to avoid overflow.
 *
 * @param {DropdownState} state
 */
function updateMenuPosition(state) {
  const {toggleBtn, menu, edgeMargin} = state;

  menu.classList.remove('drop-left', 'drop-right', 'drop-up', 'drop-down');

  const wasHidden = menu.hidden;
  if (wasHidden) {
    menu.style.visibility = 'hidden';
    menu.style.display = 'block';
    menu.hidden = false;
  }

  const rect = menu.getBoundingClientRect();
  const toggleRect = toggleBtn.getBoundingClientRect();
  const vw = window.innerWidth;
  const vh = window.innerHeight;

  const overflowRight = toggleRect.left + rect.width + edgeMargin > vw;
  const overflowLeft = toggleRect.left - rect.width < edgeMargin;
  const overflowBottom = toggleRect.bottom + rect.height + edgeMargin > vh;

  menu.classList.add(overflowRight && !overflowLeft ? 'drop-left' : 'drop-right');
  menu.classList.add(overflowBottom ? 'drop-up' : 'drop-down');

  if (wasHidden) {
    menu.hidden = true;
    menu.style.visibility = '';
    menu.style.display = '';
  }
}

/**
 * Handle toggle click event.
 *
 * @param {{dropdownRoot: HTMLElement, toggleBtn: Element, menu: Element, edgeMargin: number}} state
 */
function bindToggleHandler(state) {
  state.toggleBtn.addEventListener('click', () => toggleMenu(state));
}

/**
 * Close menu when clicking outside of dropdown.
 *
 * @param {{dropdownRoot: HTMLElement, toggleBtn: Element, menu: Element, edgeMargin: number}} state
 */
function bindCloseOnClickOutside(state) {
  document.addEventListener('click', (e) => {
    if (!state.dropdownRoot.contains(e.target)) closeMenu(state);
  });
}

/**
 * Close menu on Escape key press.
 *
 * @param {{dropdownRoot: HTMLElement, toggleBtn: Element, menu: Element, edgeMargin: number}} state
 */
function bindEscapeKey(state) {
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeMenu(state);
      state.toggleBtn.focus();
    }
  });
}

/**
 * Recalculate menu position on window resize.
 *
 * @param {{dropdownRoot: HTMLElement, toggleBtn: Element, menu: Element, edgeMargin: number}} state
 */
function bindResizeHandler(state) {
  window.addEventListener('resize', () => {
    if (state.menu.getAttribute(ATTR_EXPANDED) === 'true') {
      updateMenuPosition(state);
    }
  });
}


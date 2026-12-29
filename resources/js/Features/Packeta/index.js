/**
 * Initializes the Packeta Widget integration.
 *
 * Once the DOM is loaded, it finds all relevant <input> elements for pickup and home delivery and
 * attaches event listeners to open the corresponding Packeta Widgets when their value changes.
 */
export function initPacketaWidget() {
  const PACKETA_API_KEY = process.env.PACKETA_API;
  const appUrl = process.env.APP_URL || window.location.origin;

  const PACKETA_OPTIONS = {
    language: window.Laravel.locale || 'en',
    webUrl: appUrl,
  };

  // Find all shipping inputs for PUDO
  const packetaPudoInputs = document.querySelectorAll('.js-shipping-input[data-packeta-pudo="true"]');
  packetaPudoInputs.forEach((input) => {
    input.addEventListener('change', () => openPickUpWidget(input));
  });

  // For home delivery, add a data attribute, for example: data-packeta-delivery="true" on the input
  const packetaDeliveryInputs = document.querySelectorAll('.js-shipping-input[data-packeta-delivery="true"]');
  packetaDeliveryInputs.forEach((input) => {
    input.addEventListener('change', () => openHomeDeliveryWidget(input));
  });

  /**
   * Resets the UI elements inside the .packeta-selector-value container when no pickup point is selected.
   *
   * @param {HTMLElement} valueContainer - The container element where pickup point details are displayed.
   * @param {HTMLInputElement} input - The input element that triggered the widget opening.
   */
  function resetPickupPointUI(valueContainer, input) {
    const placeEl = valueContainer.querySelector('.packeta-place');
    const nameEl = valueContainer.querySelector('.packeta-name');
    const urlEl = valueContainer.querySelector('.packeta-url');

    if (placeEl) placeEl.textContent = "";
    if (nameEl) nameEl.textContent = "";
    if (urlEl) {
      urlEl.href = "#";
    }

    valueContainer.classList.add('d-none');
    input.checked = false;
  }

  /**
   * Populates the UI elements inside the .packeta-selector-value container with the selected pickup point details.
   *
   * @param {HTMLElement} valueContainer - The container element where pickup point details are displayed.
   * @param {Object} pickupPoint - The selected pickup point object.
   * @param {HTMLInputElement} input - The input element that triggered the widget opening.
   */
  function populatePickupPointUI(valueContainer, pickupPoint, input) {
    const placeEl = valueContainer.querySelector('.packeta-place');
    const nameEl = valueContainer.querySelector('.packeta-name');
    const urlEl = valueContainer.querySelector('.packeta-url');
    const changeBtn = valueContainer.querySelector('button');

    document.getElementById('zbox_id').value = pickupPoint.externalId;
    document.getElementById('zbox_name').value = pickupPoint.name;

    if (placeEl) placeEl.textContent = `${pickupPoint.externalId} - ${pickupPoint.place}`;
    if (nameEl) nameEl.textContent = pickupPoint.name;
    if (urlEl) urlEl.href = pickupPoint.url;

    // Replace old button listeners to avoid stacking multiple events
    if (changeBtn) {
      const newChangeBtn = changeBtn.cloneNode(true);
      changeBtn.replaceWith(newChangeBtn);
      newChangeBtn.addEventListener('click', () => openPickUpWidget(input));
    }

    valueContainer.classList.remove('d-none');
  }

  /**
   * Updates the UI elements inside the .packeta-selector-value container based on the selected pickup point.
   * If a pickup point is provided, it populates the UI with its details.
   * If no pickup point is selected, it resets the displayed values and hides the container.
   *
   * @param {HTMLElement} valueContainer - The container element where pickup point details are displayed.
   * @param {Object|null} pickupPoint - The selected pickup point object, or null if none was selected.
   * @param {HTMLInputElement} input - The input element that triggered the widget opening.
   */
  function updatePickupPointUI(valueContainer, pickupPoint, input) {
    if (pickupPoint) {
      populatePickupPointUI(valueContainer, pickupPoint, input);
    } else {
      resetPickupPointUI(valueContainer, input);
    }
  }

  /**
   * Callback factory for pickup widget.
   * @param {HTMLInputElement} input
   * @returns {(pickupPoint: Object|null) => void}
   */
  const createPickupPointCallback = (input) => {
    return (pickupPoint) => {
      const valueContainer = input.closest('.shipping-option')?.querySelector('.packeta-selector-value');

      if (!valueContainer) {
        console.warn("No .packeta-selector-value element found to display the pickup point information.");
        return;
      }

      if (!pickupPoint) {
        console.warn("No pickup point was selected.");
      }

      updatePickupPointUI(valueContainer, pickupPoint, input);
    };
  };

  /**
   * Opens the Packeta pickup widget.
   *
   * @async
   * @function
   * @param {HTMLInputElement} input - The input element that triggered the widget opening.
   */
  const openPickUpWidget = async (input) => {
    try {
      Packeta.Widget.pick(PACKETA_API_KEY, createPickupPointCallback(input), PACKETA_OPTIONS);
    } catch (error) {
      console.error("Error initializing Packeta pickup widget:", error);
    }
  };

  /**
   * HOME DELIVERY LOGIC
   */

  /**
   * Updates the UI after a home delivery address is selected.
   * Adjust this function to your actual UI needs.
   * @param {HTMLInputElement} input
   * @param {Object|null} delivery
   */
  function updateHomeDeliveryUI(input, delivery) {
    // For home delivery, you'll need a container or elements to show the selected address.
    // This is just an example. Adapt it as needed.
    const shippingOption = input.closest('.shipping-option');
    if (!shippingOption) return;

    // Example: create or select a container to show the address details
    let homeDeliveryContainer = shippingOption.querySelector('.home-delivery-details');
    if (!homeDeliveryContainer) {
      homeDeliveryContainer = document.createElement('div');
      homeDeliveryContainer.classList.add('home-delivery-details', 'text-white');
      shippingOption.appendChild(homeDeliveryContainer);
    }

    if (delivery) {
      // Show selected address details
      homeDeliveryContainer.innerHTML = `
                <p><strong>@lang("shipping.Selected Address"):</strong></p>
                <p>${delivery.address}</p>
                <p>${delivery.zip} ${delivery.city}</p>
                <p>${delivery.country}</p>
                <button class="btn btn-secondary mt-1">@lang("shipping.Change Delivery Address")</button>
            `;

      const changeBtn = homeDeliveryContainer.querySelector('button');
      changeBtn.addEventListener('click', () => openHomeDeliveryWidget(input));

    } else {
      // Reset if no delivery address selected
      homeDeliveryContainer.innerHTML = '';
      input.checked = false;
    }
  }

  /**
   * Callback for home delivery selection.
   * @param {HTMLInputElement} input
   * @returns {(delivery: Object|null) => void}
   */
  const createHomeDeliveryCallback = (input) => {
    return (delivery) => {
      if (!delivery) {
        console.warn("No delivery address was selected.");
      }
      updateHomeDeliveryUI(input, delivery);
    };
  };

  /**
   * Opens the Packeta home delivery widget.
   *
   * @async
   * @function
   * @param {HTMLInputElement} input - The input element that triggered the widget opening.
   */
  const openHomeDeliveryWidget = async (input) => {
    try {
      Packeta.Widget.pickDelivery(PACKETA_API_KEY, createHomeDeliveryCallback(input), PACKETA_OPTIONS);
    } catch (error) {
      console.error("Error initializing Packeta home delivery widget:", error);
    }
  };

}

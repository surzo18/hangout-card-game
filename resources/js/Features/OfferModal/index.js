export function initOfferModal () {
  const MODAL_KEY = 'offOfferModalDismissed';
  const modalOverlay = document.getElementById('offOfferModalOverlay');
  const modal = document.getElementById('offOfferModal');
  const closeModalIcon = document.getElementById('closeModalIcon');
  const dontShowAgainBtn = document.getElementById('dontShowAgain');
  const testimonialsSection = document.getElementById('testimonials');

  function showModal() {
    modalOverlay.classList.add('show');
    setTimeout(() => {
      modal.style.opacity = '1'; // Start the transition
    }, 10);
  }

  function hideModal() {
    modal.style.opacity = '0'; // Set opacity to 0
    setTimeout(() => {
      modalOverlay.classList.remove('show');
    }, 500); // Time must match the CSS opacity transition duration
  }

  function initModal() {
    if (!modal) return;

    if (!localStorage.getItem(MODAL_KEY)) {
      setTimeout(showModal, 100); // Wait a bit before starting the transition
    }

    closeModalIcon.addEventListener('click', hideModal);

    modalOverlay.addEventListener('click', function (event) {
      if (event.target === modalOverlay) hideModal();
    });

    dontShowAgainBtn.addEventListener('click', function (event) {
      event.preventDefault();
      localStorage.setItem(MODAL_KEY, 'true');
      hideModal();
    });
  }

  function onScroll() {
    const testimonialsPosition = testimonialsSection.getBoundingClientRect().top;

    if (testimonialsPosition <= 0) { // Check if #testimonials is at the top of the viewport
      initModal();
      window.removeEventListener('scroll', onScroll);
    }
  }

  if (!localStorage.getItem(MODAL_KEY)) {
    window.addEventListener('scroll', onScroll);
  }
}

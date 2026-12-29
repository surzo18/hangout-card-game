/**
 * Initializes the testimonials feature.
 *
 * This function sets up navigation logic (previous/next buttons) for a carousel
 * of testimonial elements. It assumes elements with class `.js-testimonial` are present,
 * along with buttons with IDs `#prev-testimonial` and `#next-testimonial`.
 *
 * Called automatically when the element with ID `#testimonials` is found in DOM
 * and the component is dynamically imported.
 *
 * @function
 * @returns {void}
 */
export function initTestimonialsFeature() {
  const testimonials = document.querySelectorAll('.js-testimonial');
  const prevButton = document.getElementById('prev-testimonial');
  const nextButton = document.getElementById('next-testimonial');
  let currentTestimonial = 0;

  if (testimonials.length === 0) return;

  function showTestimonial(index) {
    testimonials[index].classList.add('active');
  }

  function hideTestimonial(index) {
    testimonials[index].classList.remove('active');
  }

  prevButton?.addEventListener('click', () => {
    hideTestimonial(currentTestimonial);
    currentTestimonial = (currentTestimonial === 0) ? testimonials.length - 1 : currentTestimonial - 1;
    showTestimonial(currentTestimonial);
  });

  nextButton?.addEventListener('click', () => {
    hideTestimonial(currentTestimonial);
    currentTestimonial = (currentTestimonial === testimonials.length - 1) ? 0 : currentTestimonial + 1;
    showTestimonial(currentTestimonial);
  });

  showTestimonial(currentTestimonial);
}

// Default export for dynamic import
export default initTestimonialsFeature;

// Import feature modules (organized by functionality)
import { initToastFeature } from "./Features/Toast";
import initTestimonialsFeature from "./Features/Testimonials";
import { initCookieConsent } from "./Features/Cookie";
import { initOfferModal } from "./Features/OfferModal";
import { initPacketaWidget } from "./Features/Packeta";
import { initAdminDashboardFeature } from "./Features/AdminDashboard";
import {initDropdownFeature} from "./Features/Dropdown";
import initOrderQuantity from "./Features/OrderQuantity";
import {initFormValidationFeature} from "./Features/FormValidator";
import {initPaymentButton} from "./Features/PaymentButton";
import initVideoMetrics from "./Features/VideoMetrics";
import initLazyVideo from "./Features/LazyVideo";
import initVideoOverlay from "./Features/VideoOverlay";

window.addEventListener('load', () => {
  document.body.classList.remove('preload');
});

// Wait until the DOM is fully loaded before initializing features
document.addEventListener('DOMContentLoaded', () => {
  // Initialize toast notifications (used for system messages)
  initToastFeature();

  // Initialize testimonial slider (if present on the page)
  initTestimonialsFeature();

  // Initialize cookie consent modal logic
  initCookieConsent();

  // Initialize offer modal pop-up (e.g., for discounts or promotions)
  initOfferModal();

  // Initialize Packeta widget (used for selecting pickup locations)
  initPacketaWidget();

  // Optionally initialize admin dashboard charts (only if dashboard is loaded)
  initAdminDashboardFeature();

  // Initialize Dropdown components
  initDropdownFeature();

  // Initialize Order quantity
  initOrderQuantity();

  // Init Form validation
  initFormValidationFeature();

  // Update payment button text based on selected method
  initPaymentButton();

  // Animate video metrics on scroll
  initVideoMetrics();

  // Initialize lazy loading for videos
  initLazyVideo();

  // Initialize custom video overlay controls
  initVideoOverlay();
});

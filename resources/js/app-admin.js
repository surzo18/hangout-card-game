// Import core feature modules
import { initToastFeature } from "./Features/Toast";
import { initProduct } from "./Features/Product";
import { initAdminDashboardFeature } from "./Features/AdminDashboard";

// Execute feature initialization after DOM is fully loaded
document.addEventListener('DOMContentLoaded', () => {
  // Initialize toast notifications (success, error, etc.)
  initToastFeature();

  // Initialize product management logic (e.g., confirmation dialogs)
  initProduct();

  // Initialize admin dashboard charts (e.g., traffic sources, devices)
  initAdminDashboardFeature();
});

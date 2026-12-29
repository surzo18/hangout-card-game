import Chart from 'chart.js/auto';

/**
 * Initializes admin dashboard charts.
 *
 * This function reads chart data from elements with IDs `sourceChart` and `deviceChart`,
 * parses the dataset, and renders the corresponding Chart.js graphs (pie and doughnut).
 *
 * Required DOM structure:
 * - #sourceChart with `data-chart` attribute as JSON-encoded array of { label, value }
 * - #deviceChart with `data-chart` attribute as JSON-encoded array of { label, value }
 *
 * @function
 * @returns {void}
 */
export function initAdminDashboardFeature() {
  const sourceChartEl = document.getElementById('sourceChart');
  const deviceChartEl = document.getElementById('deviceChart');

  if (!sourceChartEl || !deviceChartEl) return;

  const sourceData = parseChartData(sourceChartEl);
  const deviceData = parseChartData(deviceChartEl);

  renderChart('sourceChart', 'pie', sourceData, ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b']);
  renderChart('deviceChart', 'doughnut', deviceData, ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e']);
}

/**
 * Parses chart data from a DOM element with a data-chart attribute.
 *
 * @param {HTMLElement} element - Element containing a `data-chart` attribute.
 * @returns {Array<{ label: string, value: number }>} - Parsed chart data.
 */
function parseChartData(element) {
  try {
    return JSON.parse(element.dataset.chart || '[]');
  } catch (e) {
    console.error('Invalid chart data:', e);
    return [];
  }
}

/**
 * Renders a Chart.js chart in the specified canvas element.
 *
 * @param {string} canvasId - The ID of the canvas element.
 * @param {string} type - The chart type (e.g., 'pie', 'doughnut').
 * @param {Array<{ label: string, value: number }>} data - The chart data.
 * @param {string[]} colors - Array of color strings for the chart segments.
 */
function renderChart(canvasId, type, data, colors) {
  const canvas = document.getElementById(canvasId);
  if (!canvas) return;

  const ctx = canvas.getContext('2d');
  new Chart(ctx, {
    type: type,
    data: {
      labels: data.map(item => item.label),
      datasets: [{
        data: data.map(item => item.value),
        backgroundColor: colors
      }]
    },
    options: {
      responsive: true
    }
  });
}

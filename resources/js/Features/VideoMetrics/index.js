export function initVideoMetrics() {
  const section = document.getElementById('vertical-video');
  if (!section) return;

  const likeEl = section.querySelector('[data-like-count]');
  const viewEl = section.querySelector('[data-view-count]');
  if (!likeEl || !viewEl) return;

  const likes = parseInt(likeEl.dataset.likeCount, 10);
  const views = parseInt(viewEl.dataset.viewCount, 10);
  let animated = false;

  function animate(el, target) {
    const duration = 1500;
    const startTime = performance.now();

    function update(now) {
      const progress = Math.min((now - startTime) / duration, 1);
      const value = Math.floor(progress * target);
      el.textContent = value.toLocaleString();
      if (progress < 1) requestAnimationFrame(update);
    }
    requestAnimationFrame(update);
  }

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting && !animated) {
        animated = true;
        animate(likeEl, likes);
        animate(viewEl, views);
        observer.disconnect();
      }
    });
  }, { threshold: 0.5 });

  observer.observe(section);
}

export default initVideoMetrics;

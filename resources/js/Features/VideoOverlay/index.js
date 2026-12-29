export function initVideoOverlay() {
  const section = document.getElementById('vertical-video');
  if (!section) return;

  const video = section.querySelector('.js-video');
  const overlay = section.querySelector('.js-video-play');
  if (!video || !overlay) return;

  const showOverlay = () => {
    overlay.classList.remove('d-none', 'loading');
  };

  const hideOverlay = () => {
    overlay.classList.add('d-none');
    overlay.classList.remove('loading');
  };

  overlay.addEventListener('click', () => {
    overlay.classList.add('loading');
    video.play();
  });

  video.addEventListener('playing', hideOverlay);
  video.addEventListener('pause', showOverlay);
  video.addEventListener('ended', showOverlay);
}

export default initVideoOverlay;

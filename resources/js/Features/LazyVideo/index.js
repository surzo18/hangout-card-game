export function initLazyVideo() {
  const videos = document.querySelectorAll('video');
  videos.forEach((video) => {
    const source = video.querySelector('source[data-src]');
    if (!source) return;

    const loadVideo = () => {
      if (!source.src) {
        source.src = source.dataset.src;
        video.load();
        video.play();
      }
    };

    video.addEventListener('click', loadVideo, { once: true });
    video.addEventListener('play', loadVideo, { once: true });
  });
}

export default initLazyVideo;

document.addEventListener('DOMContentLoaded', async () => {
  const carousel = document.getElementById('carousel');
  if (!carousel) return;

  const groups = carousel.querySelectorAll('.group');
  const imgs = carousel.querySelectorAll('img');

  if (!groups.length) return;

  // warten, bis alle Bilder geladen (oder errored) sind
  await Promise.all([...imgs].map(img => {
    if (img.complete) return Promise.resolve();
    return new Promise(res => {
      img.addEventListener('load', res, { once: true });
      img.addEventListener('error', res, { once: true });
    });
  }));

  // starten
  groups.forEach(g => g.style.animationPlayState = 'running');
});

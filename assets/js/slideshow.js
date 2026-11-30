(() => {
  const root = document.getElementById('slideshow');
  if (!root) return;
  const stage = document.getElementById('slideStage');
  const counter = document.getElementById('slideCounter');
  const duration = Number(root.dataset.duration || 5) * 1000;
  let slides = [], index = 0, currentId = null, timer = null;

  function showEmpty() {
    stage.innerHTML = '<div class="empty-state"><div class="empty-icon">✦</div><h2>Your memories will appear here</h2><p>There are no approved photos yet. Check back soon.</p></div>';
    counter.textContent = 'Waiting for photos';
  }
  function render() {
    if (!slides.length) return showEmpty();
    if (index >= slides.length) index = 0;
    const slide = slides[index];
    currentId = slide.id;
    const image = document.createElement('img');
    image.className = 'slide-image';
    image.src = slide.url;
    image.alt = 'Photo shared by ' + slide.name;
    image.onerror = () => { stage.innerHTML = '<div class="empty-state"><h2>Photo unavailable</h2></div>'; };
    const caption = document.createElement('div');
    caption.className = 'slide-caption';
    const label = document.createElement('span');
    label.textContent = 'SHARED BY';
    const name = document.createElement('strong');
    name.textContent = slide.name;
    caption.append(label, name);
    stage.replaceChildren(image, caption);
    counter.textContent = (index + 1) + ' / ' + slides.length;
  }
  async function refresh() {
    try {
      const response = await fetch('api/slides.php', {cache: 'no-store'});
      if (!response.ok) throw new Error('Could not load slides');
      const data = await response.json();
      const oldId = currentId;
      slides = Array.isArray(data.slides) ? data.slides : [];
      if (oldId !== null) {
        const found = slides.findIndex(s => s.id === oldId);
        index = found >= 0 ? found : Math.min(index, Math.max(0, slides.length - 1));
      }
      render();
    } catch (error) {
      counter.textContent = 'Reconnecting…';
    }
  }
  refresh();
  timer = setInterval(() => { if (slides.length) { index = (index + 1) % slides.length; render(); } }, duration);
  setInterval(refresh, 10000);
  document.addEventListener('visibilitychange', () => { if (!document.hidden) refresh(); });
})();

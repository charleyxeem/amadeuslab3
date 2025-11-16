function initServicesPage(){
  const grid = document.querySelector('.services__grid');
  if (!grid) return;
  const fetchPromise = fetch('backend/api/services.php?action=list')
    .then(r => r.json())
    .then(({ ok, data }) => {
      if (!ok || !Array.isArray(data)) return;
      grid.innerHTML = '';
      data.forEach(s => {
        const item = document.createElement('div');
        item.className = 'services__item fade-in';
        const gifUrl = s.gif ? `/uploads/services/${s.gif}` : '';
        item.innerHTML = `
          <h3>${escapeHtml(s.title)}</h3>
          <div class="service__gif-holder">${gifUrl ? `<img src="${gifUrl}" alt="${escapeHtml(s.title)}" style="max-width:100%;max-height:100%;object-fit:contain;"/>` : 'GIF placeholder'}</div>
          <p>${escapeHtml(s.description)}</p>
        `;
        grid.appendChild(item);
      });
      // Also wait for any images inside the grid to finish loading
      try {
        const imgs = Array.from(grid.querySelectorAll('img'));
        const imgPromises = imgs.map(img => (img.complete && img.naturalWidth>0) ? Promise.resolve() : new Promise(res => { const d=()=>{img.removeEventListener('load',d);img.removeEventListener('error',d);res();}; img.addEventListener('load', d, {once:true}); img.addEventListener('error', d, {once:true}); }));
        if (imgPromises.length && window.__preloader && window.__preloader.waitFor) {
          window.__preloader.waitFor('services:images', Promise.all(imgPromises));
        }
      } catch(_) {}
    })
    .catch(() => {});

  // Keep preloader visible until services are rendered
  try { if (window.__preloader && window.__preloader.waitFor) window.__preloader.waitFor('services:data', fetchPromise); } catch(_) {}

  function escapeHtml(str){
    return (str||'').replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;','\'':'&#39;'}[s]));
  }
}

document.addEventListener('DOMContentLoaded', () => {
  if (document.body && document.body.dataset.namespace === 'services') {
    initServicesPage();
  }
});

document.addEventListener('barba:after', () => {
  if (document.body && document.body.dataset.namespace === 'services') {
    initServicesPage();
  }
});

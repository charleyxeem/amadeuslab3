function initPortfolioPage(){
  const portfolioGrid = document.getElementById('portfolio-grid');
  if (!portfolioGrid) return;
  const fetchPromise = fetch('backend/api/portfolio.php?action=list')
    .then(response => response.json())
    .then(data => {
      if (data && data.ok && Array.isArray(data.data) && data.data.length > 0) {
        portfolioGrid.innerHTML = '';
        const thumbUrls = [];
        data.data.forEach(item => {
          const card = document.createElement('div');
          card.className = 'portfolio-card';

          const link = document.createElement('a');
          link.href = item.url;
          link.target = '_blank';

          const thumb = document.createElement('div');
          thumb.className = 'portfolio-card__thumb';
          const t = item.thumb || '';
          const url = t.includes('/') ? `${t.replace(/^\//,'')}` : `/uploads/portfolio/${t}`;
          thumb.style.backgroundImage = `url(${url})`;
          if (url) thumbUrls.push(url);

          const title = document.createElement('div');
          title.className = 'portfolio-card__title';
          title.innerText = item.title;

          link.appendChild(thumb);
          link.appendChild(title);
          card.appendChild(link);
          portfolioGrid.appendChild(card);
        });
        // Preload background thumbnails so we can keep preloader up until ready
        try {
          const unique = Array.from(new Set(thumbUrls));
          const preload = unique.map(src => new Promise(res => { const i=new Image(); const d=()=>{i.onload=i.onerror=null;res();}; i.onload=d; i.onerror=d; i.src=src; }));
          if (preload.length && window.__preloader && window.__preloader.waitFor) {
            window.__preloader.waitFor('portfolio:thumbs', Promise.all(preload));
          }
        } catch(_) {}
      } else {
        portfolioGrid.innerHTML = '<p>No portfolio items to display.</p>';
      }
    })
    .catch(error => {
      console.error('Error fetching portfolio:', error);
      portfolioGrid.innerHTML = '<p>Could not load portfolio items.</p>';
    });

  // Keep preloader until portfolio tiles are rendered
  try {
    if (window.__preloader && window.__preloader.waitFor) {
      window.__preloader.waitFor('portfolio:data', Promise.all([fetchPromise]));
    }
  } catch(_) {}
}

document.addEventListener('DOMContentLoaded', () => {
  if (document.body && document.body.dataset.namespace === 'portfolio') {
    initPortfolioPage();
  }
});

document.addEventListener('barba:after', () => {
  if (document.body && document.body.dataset.namespace === 'portfolio') {
    initPortfolioPage();
  }
});

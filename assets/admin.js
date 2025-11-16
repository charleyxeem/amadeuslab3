// Admin enhancements: icons, active nav, small interactions
(function(){
  document.addEventListener('DOMContentLoaded', function(){
    if (window.feather && typeof window.feather.replace === 'function') {
      window.feather.replace({ width: 18, height: 18 });
    }
    try {
      var links = document.querySelectorAll('.sidebar a');
      var path = location.pathname.replace(/\/+$/, '');
      links.forEach(function(a){
        var href = a.getAttribute('href') || '';
        if (!href) return;
        var cmp = href.replace(/\/+$/, '');
        if (path === cmp) a.classList.add('active');
      });
    } catch(e) {}
  });
})();


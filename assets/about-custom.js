function initAboutPage(){
    // If preloader handshake is available, keep it until we finish initial layout work
    const preloaderToken = (window.__preloader && window.__preloader.waitFor) ?
        window.__preloader.waitFor('about:init', new Promise(async (resolve)=>{
            // we will resolve near the end of this function
            // but ensure we don't hang forever
            setTimeout(resolve, 2000);
            // store resolver to call once layout is done
            initAboutPage._resolve = resolve;
        })) : null;
    // Counter animation
    const counter = document.getElementById('served-counter');
    if (counter) {
        const target = +counter.getAttribute('data-target');
        const duration = 2000; // 2 seconds
        const stepTime = 20; // 50 steps per second
        const increment = target / (duration / stepTime);

        let current = 0;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            counter.innerText = Math.floor(current);
        }, stepTime);
    }

    // Inject sliders after the expansion section (clients commented out for now)
    try {
        const expansionSection = document.querySelector('section.expansion');
        if (expansionSection && !document.querySelector('.expertise')) {
            const slidersHTML = `
            <!--
            <section class="clients fade-in">
              <h3 class="section-subtitle">Our Clients</h3>
              <div class="clients-slider">
                <div class="clients-slider__track"></div>
              </div>
            </section>
            -->
            <section class="expertise fade-in">
              <h3 class="section-subtitle">Software & Systems Expertise</h3>
              <div class="expertise-slider">
                <div class="expertise-slider__track"></div>
              </div>
            </section>
            <section class="automation-expertise fade-in">
              <h3 class="section-subtitle">Automation & Embedded Expertise</h3>
              <div class="automation-slider">
                <div class="automation-slider__track"></div>
              </div>
            </section>`;
            expansionSection.insertAdjacentHTML('afterend', slidersHTML);
        }
    } catch (e) {}

    // Populate logos from backend APIs
    /* TEMP: disabled due to backend 500
    fetch('backend/api/logos.php?kind=clients&action=list').then(r=>r.json()).then(({ok,data})=>{
        const track = document.querySelector('.clients-slider__track');
        if (ok && Array.isArray(data) && track){
            data.forEach(l=>{
                const el = document.createElement('div');
                el.className='client-logo';
                const img = document.createElement('img');
                img.src = l.url || ('uploads/logos/'+(l.logo||''));
                img.alt = l.name || 'Client logo';
                el.appendChild(img);
                track.appendChild(el);
            });
            // duplicate for loop effect
            const clones = Array.from(track.children).map(n=>n.cloneNode(true));
            clones.forEach(c=>track.appendChild(c));
        }
    }).catch(()=>{});

    fetch('backend/api/logos.php?kind=expertise&action=list').then(r=>r.json()).then(({ok,data})=>{
        const track = document.querySelector('.expertise-slider__track');
        if (ok && Array.isArray(data) && track){
            data.forEach(l=>{
                const el = document.createElement('div');
                el.className='expertise-logo';
                const img = document.createElement('img');
                img.src = l.url || ('uploads/logos/'+(l.logo||''));
                img.alt = l.name || 'Expertise logo';
                el.appendChild(img);
                track.appendChild(el);
            });
            const clones = Array.from(track.children).map(n=>n.cloneNode(true));
            clones.forEach(c=>track.appendChild(c));
        }
    }).catch(()=>{});
    */

    // Static logos (temporary) + robust loading with fallbacks
    try {
        const swTrack = document.querySelector('.expertise-slider__track');
        const autoTrack = document.querySelector('.automation-slider__track');

        const makeLogo = (name, slugs, cls) => {
            const el = document.createElement('div');
            el.className = cls;
            const img = document.createElement('img');
            const slugList = Array.isArray(slugs) ? slugs : [slugs];
            let idx = 0;
            const applySrc = () => {
                if (idx >= slugList.length) {
                    // Final fallback: show text if all icons fail
                    img.remove();
                    el.textContent = name;
                    el.style.color = '#fff';
                    el.style.fontSize = '0.8rem';
                    el.style.padding = '0 .5rem';
                    return;
                }
                img.src = `https://cdn.simpleicons.org/${encodeURIComponent(slugList[idx])}/ffffff`;
            };
            img.alt = name + ' logo';
            img.loading = 'lazy';
            img.onerror = () => { idx++; applySrc(); };
            el.appendChild(img);
            applySrc();
            return el;
        };

        const ensureLoop = (track, itemClass) => {
            if (!track) return;
            // Duplicate until content is at least 2x container width for gapless loop
            const container = track.parentElement;
            const minWidth = container ? container.clientWidth * 2 : 0;
            let guard = 0;
            while (track.scrollWidth < minWidth && guard < 10) {
                const clones = Array.from(track.children).map(n => n.cloneNode(true));
                clones.forEach(c => track.appendChild(c));
                guard++;
            }
            // Always duplicate once more to ensure seamless scroll with -50%
            const once = Array.from(track.children).map(n => n.cloneNode(true));
            once.forEach(c => track.appendChild(c));
        };

        if (swTrack) {
            // Requested + more famous software/frameworks
            const softwareLogos = [
                // Requested
                { name: 'Android', slugs: 'android' },
                { name: 'iOS', slugs: 'apple' },
                { name: 'Node.js', slugs: 'nodedotjs' },
                { name: 'Django', slugs: 'django' },
                { name: 'HTML5', slugs: 'html5' },
                { name: 'CSS3', slugs: ['css3','cssmodules'] },
                { name: 'React', slugs: 'react' },
                { name: 'Laravel', slugs: 'laravel' },
                { name: 'CodeIgniter', slugs: 'codeigniter' },
                { name: 'SAP', slugs: 'sap' },
                { name: 'Flutter', slugs: 'flutter' },
                { name: 'PHP', slugs: 'php' },
                { name: 'JavaScript', slugs: 'javascript' },
                // More famous ones
                { name: 'TypeScript', slugs: 'typescript' },
                { name: 'Python', slugs: 'python' },
                { name: 'Go', slugs: 'go' },
                { name: 'Java', slugs: ['java','openjdk'] },
                { name: 'C#', slugs: ['csharp','dotnet'] },
                { name: '.NET', slugs: 'dotnet' },
                { name: 'Kotlin', slugs: 'kotlin' },
                { name: 'Swift', slugs: 'swift' },
                { name: 'Angular', slugs: 'angular' },
                { name: 'Vue.js', slugs: 'vuedotjs' },
                { name: 'Next.js', slugs: 'nextdotjs' },
                { name: 'Tailwind CSS', slugs: 'tailwindcss' },
                { name: 'Bootstrap', slugs: 'bootstrap' },
                { name: 'GraphQL', slugs: 'graphql' },
                { name: 'Docker', slugs: 'docker' },
                { name: 'Kubernetes', slugs: 'kubernetes' },
                { name: 'AWS', slugs: ['amazonaws','amazon'] },
                { name: 'Azure', slugs: ['microsoftazure','azuredevops','microsoft'] },
                { name: 'PostgreSQL', slugs: 'postgresql' },
                { name: 'MySQL', slugs: 'mysql' },
                { name: 'MongoDB', slugs: 'mongodb' },
                { name: 'Redis', slugs: 'redis' },
            ];
            softwareLogos.forEach(({ name, slugs }) => swTrack.appendChild(makeLogo(name, slugs, 'expertise-logo')));
            // wait a couple of frames so layout settles before measuring widths
            requestAnimationFrame(() => requestAnimationFrame(() => ensureLoop(swTrack, 'expertise-logo')));
        }

        if (autoTrack) {
            // Automation & Embedded
            const automationLogos = [
                { name: 'Arduino', slugs: 'arduino' },
                { name: 'ESP32 (Espressif)', slugs: 'espressif' },
                { name: 'STM32', slugs: 'stmicroelectronics' },
                { name: 'Raspberry Pi', slugs: 'raspberrypi' },
                { name: 'Mitsubishi Electric (PLC)', slugs: ['mitsubishielectric','mitsubishi'] },
                { name: 'Siemens (PLC)', slugs: 'siemens' },
                { name: 'ARM', slugs: 'arm' },
            ];
            automationLogos.forEach(({ name, slugs }) => autoTrack.appendChild(makeLogo(name, slugs, 'automation-logo')));
            requestAnimationFrame(() => requestAnimationFrame(() => ensureLoop(autoTrack, 'automation-logo')));
        }
    } catch(_) {}

    // Remove orange overlay dots (CSS hides .map-highlight) and recolor map dots
    // for target regions (UK, Pakistan, UAE, Australia) by proximity.
    try {
        const svg = document.getElementById('world-map-svg');
        if (svg) {
            const circles = Array.from(svg.querySelectorAll('circle'));
            // Parse viewBox to map percentages to SVG coords
            const vb = (svg.getAttribute('viewBox') || '').trim().split(/\s+/).map(parseFloat);
            let vbW = 845.2, vbH = 458;
            if (vb.length === 4 && isFinite(vb[2]) && isFinite(vb[3])) {
                vbW = vb[2];
                vbH = vb[3];
            }
            const regions = [
                { name: 'United Kingdom', leftPct: 35, topPct: 28, radius: 45 },
                { name: 'Pakistan', leftPct: 64, topPct: 42, radius: 45 },
                { name: 'United Arab Emirates', leftPct: 57, topPct: 49, radius: 35 },
                { name: 'Australia', leftPct: 80, topPct: 75, radius: 60 },
            ];
            const color = '#ff9800';
            regions.forEach(r => {
                const cx0 = vbW * (r.leftPct / 100);
                const cy0 = vbH * (r.topPct / 100);
                const r2 = (r.radius || 40) ** 2;
                circles.forEach(c => {
                    const cx = parseFloat(c.getAttribute('cx') || '0');
                    const cy = parseFloat(c.getAttribute('cy') || '0');
                    const dx = cx - cx0, dy = cy - cy0;
                    if ((dx * dx + dy * dy) <= r2) {
                        try { c.style.setProperty('fill', color, 'important'); } catch(_) { c.setAttribute('fill', color); }
                    }
                });
            });
        }
    } catch (e) {}

    // Signal to preloader that About initial layout is ready
    try {
      if (initAboutPage._resolve) initAboutPage._resolve();
    } catch(_) {}
}

// Run on first load
document.addEventListener('DOMContentLoaded', () => {
  if (document.body && document.body.dataset.namespace === 'about') {
    initAboutPage();
  }
});

// Run after Barba page transitions
document.addEventListener('barba:after', () => {
  if (document.body && document.body.dataset && document.body.dataset.namespace === 'about') {
    initAboutPage();
  }
});

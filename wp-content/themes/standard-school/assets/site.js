(() => {
  const menuButton = document.querySelector('.menu-toggle');
  const menu = document.querySelector('.primary-nav');
  if (menuButton && menu) menuButton.addEventListener('click', () => {
    const open = menu.classList.toggle('is-open');
    menuButton.setAttribute('aria-expanded', String(open));
  });

  document.querySelector('[data-banner-close]')?.addEventListener('click', (event) => {
    event.currentTarget.closest('[data-welcome-banner]')?.remove();
  });
  document.querySelector('.welcome-banner-card')?.addEventListener('click', (event) => {
    if (event.target.closest('a,button')) return;
    event.currentTarget.classList.toggle('is-info-visible');
  });

  const tourCard = document.querySelector('.tour-card');
  if (tourCard && window.standardSchoolMedia) {
    const {tourImage, tourVideo} = window.standardSchoolMedia;
    const currentImage = tourCard.querySelector(':scope > img');
    if (tourImage && currentImage) currentImage.src = tourImage;
    if (tourVideo) {
      let media;
      if (/youtu\.be|youtube\.com/.test(tourVideo)) {
        const id = tourVideo.match(/(?:v=|youtu\.be\/)([^&?/]+)/)?.[1];
        if (id) { media = document.createElement('iframe'); media.src = `https://www.youtube-nocookie.com/embed/${id}`; media.allowFullscreen = true; }
      } else {
        media = document.createElement('video'); media.src = tourVideo; media.controls = true; media.preload = 'metadata';
        if (tourImage) media.poster = tourImage;
      }
      if (media) { currentImage?.replaceWith(media); tourCard.removeAttribute('href'); tourCard.querySelector('.tour-action')?.remove(); }
    }
  }

  document.querySelectorAll('[data-slider]').forEach((slider) => {
    const slides = [...slider.querySelectorAll('[data-slide]')];
    const dots = [...slider.querySelectorAll('[data-slide-dot]')];
    let index = 0;
    const show = (next) => {
      if (!slides.length) return;
      index = (next + slides.length) % slides.length;
      slides.forEach((slide, i) => { slide.hidden = i !== index; slide.classList.toggle('is-active', i === index); });
      dots.forEach((dot, i) => { dot.classList.toggle('is-active', i === index); dot.setAttribute('aria-current', i === index ? 'true' : 'false'); });
    };
    slider.querySelector('[data-slide-prev]')?.addEventListener('click', () => show(index - 1));
    slider.querySelector('[data-slide-next]')?.addEventListener('click', () => show(index + 1));
    dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));
    show(0);
    let timer = slides.length > 1 ? setInterval(() => show(index + 1), 5500) : null;
    slider.addEventListener('mouseenter', () => { if (timer) clearInterval(timer); });
    slider.addEventListener('mouseleave', () => { if (slides.length > 1) timer = setInterval(() => show(index + 1), 5500); });
  });

  document.querySelectorAll('[data-scroll-group]').forEach((group) => {
    const track = group.querySelector('[data-scroll-track]');
    group.querySelector('[data-scroll-prev]')?.addEventListener('click', () => track?.scrollBy({left: -380, behavior: 'smooth'}));
    group.querySelector('[data-scroll-next]')?.addEventListener('click', () => track?.scrollBy({left: 380, behavior: 'smooth'}));
    if (track) setInterval(() => {
      const end = track.scrollLeft + track.clientWidth >= track.scrollWidth - 10;
      track.scrollTo({left: end ? 0 : track.scrollLeft + 380, behavior: 'smooth'});
    }, 5000);
  });

  document.querySelector('[data-page-back]')?.addEventListener('click', () => history.back());
  document.querySelector('[data-page-forward]')?.addEventListener('click', () => history.forward());
  document.querySelector('[data-page-top]')?.addEventListener('click', () => scrollTo({top: 0, behavior: 'smooth'}));
  document.querySelector('[data-page-bottom]')?.addEventListener('click', () => scrollTo({top: document.documentElement.scrollHeight, behavior: 'smooth'}));

  const galleryImages = [...document.querySelectorAll('main img')].filter((img) => !img.closest('.wp-block-file'));
  if (galleryImages.length) {
    const viewer = document.createElement('div');
    viewer.className = 'image-viewer';
    viewer.hidden = true;
    viewer.innerHTML = '<button type="button" data-viewer-close aria-label="Cerrar">&times;</button><button type="button" data-viewer-prev aria-label="Anterior">&#10094;</button><figure><img alt=""><figcaption></figcaption></figure><button type="button" data-viewer-next aria-label="Siguiente">&#10095;</button>';
    document.body.append(viewer);
    const photo = viewer.querySelector('img');
    const caption = viewer.querySelector('figcaption');
    let current = 0;
    const showPhoto = (index) => {
      current = (index + galleryImages.length) % galleryImages.length;
      const imageLink = galleryImages[current].closest('a');
      const linkedImage = imageLink?.href && /\.(avif|gif|jpe?g|png|webp)(\?.*)?$/i.test(imageLink.href) ? imageLink.href : '';
      photo.src = linkedImage || galleryImages[current].currentSrc || galleryImages[current].src;
      photo.alt = galleryImages[current].alt || '';
      caption.textContent = galleryImages[current].alt || `${current + 1} de ${galleryImages.length}`;
      viewer.hidden = false;
      document.body.classList.add('viewer-open');
    };
    const close = () => { viewer.hidden = true; document.body.classList.remove('viewer-open'); };
    galleryImages.forEach((img) => img.classList.add('gallery-zoomable'));
    document.addEventListener('click', (event) => {
      const img = event.target.closest?.('main img');
      if (!img) return;
      const index = galleryImages.indexOf(img);
      if (index < 0) return;
      event.preventDefault();
      event.stopImmediatePropagation();
      showPhoto(index);
    }, true);
    viewer.querySelector('[data-viewer-close]').addEventListener('click', close);
    viewer.querySelector('[data-viewer-prev]').addEventListener('click', () => showPhoto(current - 1));
    viewer.querySelector('[data-viewer-next]').addEventListener('click', () => showPhoto(current + 1));
    viewer.addEventListener('click', (event) => { if (event.target === viewer) close(); });
    document.addEventListener('keydown', (event) => { if (viewer.hidden) return; if (event.key === 'Escape') close(); if (event.key === 'ArrowLeft') showPhoto(current - 1); if (event.key === 'ArrowRight') showPhoto(current + 1); });
  }
})();

// If an image fails to load, fall back to the local village photo. An <img> without a source yet (lightbox) is not a failure.
const fallback = img => {
  if (img.dataset.fb || !img.getAttribute('src')) return;
  img.dataset.fb = '1';
  img.removeAttribute('srcset');
  img.src = '/images/desa.jpg';
};
document.addEventListener('error', e => { if (e.target.tagName === 'IMG') fallback(e.target); }, true);
document.querySelectorAll('img').forEach(i => { if (i.complete && i.naturalWidth === 0) fallback(i); });

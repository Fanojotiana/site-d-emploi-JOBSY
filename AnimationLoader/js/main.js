window.addEventListener('load', () => {
  const loader = document.querySelector('.loader');
  if (loader) {
    loader.classList.add('hide-loader');
    setTimeout(() => {
      loader.remove();
    }, 6000); // Durée du fondu
  }
});

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-konfirmasi]').forEach((el) => {
    el.addEventListener('click', (event) => {
      const pesan = el.getAttribute('data-konfirmasi') || 'Apakah Anda yakin?';
      if (!window.confirm(pesan)) event.preventDefault();
    });
  });
  const pencarian = document.querySelector('[data-pencarian-finalis]');
  if (pencarian) {
    pencarian.addEventListener('input', () => {
      const kata = pencarian.value.toLowerCase().trim();
      document.querySelectorAll('[data-kartu-finalis]').forEach((kartu) => {
        kartu.hidden = !kartu.innerText.toLowerCase().includes(kata);
      });
    });
  }
});

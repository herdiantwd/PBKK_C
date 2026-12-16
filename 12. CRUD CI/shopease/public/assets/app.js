document.querySelectorAll('[data-toggle-password]').forEach(button => {
  const input = document.getElementById(button.dataset.togglePassword);
  if (!input) return;
  button.hidden = false;
  button.addEventListener('click', () => {
    const visible = input.type === 'password';
    input.type = visible ? 'text' : 'password';
    button.textContent = visible ? 'Sembunyikan' : 'Lihat';
    button.setAttribute('aria-pressed', String(visible));
  });
});

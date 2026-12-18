document.addEventListener('click', function (ev) {
  const btn = ev.target.closest('[data-toggle-sidebar]');
  if (btn) document.querySelector('.sidebar')?.classList.toggle('open');
  const nav = ev.target.closest('.sidebar .nav-link');
  if (nav && window.innerWidth < 992) document.querySelector('.sidebar')?.classList.remove('open');
});

document.querySelectorAll('[data-confirm]').forEach(function (el) {
  el.addEventListener('click', function (ev) {
    if (!confirm(el.getAttribute('data-confirm') || 'Confirmar ação?')) ev.preventDefault();
  });
});

function brMoney(value) {
  return (Number(value || 0)).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

function parseMoney(value) {
  if (typeof value === 'number') return value;
  value = String(value || '').replace(/R\$|\s/g, '').replace(/\./g, '').replace(',', '.');
  return Number(value || 0);
}

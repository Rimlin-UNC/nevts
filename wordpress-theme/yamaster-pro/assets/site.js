(() => {
  const form = document.getElementById('yp-calc');
  if (!form) return;
  const area = document.getElementById('area');
  const thickness = document.getElementById('thickness');
  const update = () => {
    const size = Number(area.value);
    const extra = [...form.querySelectorAll('input[type=checkbox]:checked')].reduce((sum, item) => sum + Number(item.value), 0);
    document.getElementById('area-label').textContent = size;
    document.getElementById('total').textContent = new Intl.NumberFormat('ru-RU').format(size * (Number(thickness.value) + extra)) + ' ₽';
    document.getElementById('calc-summary').textContent = size + ' м² · ' + thickness.options[thickness.selectedIndex].text + ' · домокомплект и выбранные работы';
  };
  form.addEventListener('input', update);
  form.addEventListener('change', update);
  form.addEventListener('submit', event => event.preventDefault());
  update();
})();

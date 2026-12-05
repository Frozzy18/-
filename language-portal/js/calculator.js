(function(){
  const BASE_RATE = 30; 

  const totalEl = document.getElementById('calcTotal');
  const durationEl = document.getElementById('calcDuration');
  const countEl = document.getElementById('calcCount');
  const tariffEls = document.querySelectorAll('input[name="tariff"]');

  if (!totalEl || !durationEl || !countEl) return;

  function update(){
    const duration = parseInt(durationEl.value, 10) || 0;
    let count = parseInt(countEl.value, 10) || 0;

    if (count < 1) count = 1;
    if (count > 100) count = 100;
    countEl.value = count;

    const tariff = parseFloat(
      document.querySelector('input[name="tariff"]:checked').value
    );

    const total = BASE_RATE * duration * count * tariff;

    totalEl.textContent = total.toLocaleString('ru-RU', { maximumFractionDigits: 0 });

    totalEl.style.animation = 'none';
    void totalEl.offsetWidth;
    totalEl.style.animation = '';
  }

  durationEl.addEventListener('change', update);
  countEl.addEventListener('input', update);
  tariffEls.forEach(el => el.addEventListener('change', update));

  update();
})();
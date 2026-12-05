document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('signupForm');
  if (!form) return;

  const fields = {
    fullName: document.getElementById('fullName'),
    phone:    document.getElementById('phone'),
    email:    document.getElementById('email'),
    course:   document.getElementById('course'),
    consent:  document.getElementById('consent')
  };
  const successBox = document.getElementById('formSuccess');

  const patterns = {
    fullName: /^[А-Яа-яЁё\s-]{2,}$/,
    phone:    /^\+7\(\d{3}\) \d{3} \d{2} \d{2}$/,
    email:    /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  };

  fields.phone.addEventListener('input', () => {
    let d = fields.phone.value.replace(/\D/g, '');
    if (d.startsWith('8')) d = '7' + d.slice(1);
    if (!d.startsWith('7')) d = '7' + d;
    d = d.slice(0, 11);
    let out = '+7';
    if (d.length > 1) out += '(' + d.slice(1, 4);
    if (d.length >= 5) out += ') ' + d.slice(4, 7);
    if (d.length >= 8) out += ' ' + d.slice(7, 9);
    if (d.length >= 10) out += ' ' + d.slice(9, 11);
    fields.phone.value = out;
  });

  function validateField(name) {
    const el = fields[name];
    let error = '';
    switch (name) {
      case 'fullName':
        if (!el.value.trim()) error = 'Введите ФИО';
        else if (!patterns.fullName.test(el.value.trim()))
          error = 'Только кириллица, пробелы и дефисы (мин. 2 символа)';
        break;
      case 'phone':
        if (!el.value.trim()) error = 'Введите телефон';
        else if (!patterns.phone.test(el.value.trim()))
          error = 'Формат: +7(XXX) XXX XX XX';
        break;
      case 'email':
        if (!el.value.trim()) error = 'Введите email';
        else if (!patterns.email.test(el.value.trim()))
          error = 'Некорректный email';
        break;
      case 'course':
        if (!el.value) error = 'Выберите курс';
        break;
      case 'consent':
        if (!el.checked) error = 'Необходимо согласие на обработку ПД';
        break;
    }
    const errEl = document.getElementById('err-' + name);
    if (error) { errEl.textContent = error; el.classList.add('invalid'); }
    else { errEl.textContent = ''; el.classList.remove('invalid'); }
    return !error;
  }

  Object.keys(fields).forEach(name => {
    const el = fields[name];
    const evt = (el.type === 'checkbox' || el.tagName === 'SELECT') ? 'change' : 'blur';
    el.addEventListener(evt, () => validateField(name));
  });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    successBox.hidden = true;
    successBox.classList.remove('form__success--error');

    let allValid = true;
    Object.keys(fields).forEach(name => { if (!validateField(name)) allValid = false; });
    if (!allValid) {
      const first = form.querySelector('.invalid');
      if (first) first.focus();
      return;
    }

    const payload = {
      fullName: fields.fullName.value.trim(),
      phone:    fields.phone.value.trim(),
      email:    fields.email.value.trim(),
      course:   fields.course.value,
      consent:  fields.consent.checked
    };

    try {
      const res = await fetch('api/signup.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const data = await res.json();

      if (res.ok && data.success) {
        form.reset();
        successBox.hidden = false;
        successBox.textContent = 'Спасибо! Заявка №' + data.application_id +
                                 ' отправлена. Мы свяжемся с вами.';
      } else {
        successBox.hidden = false;
        successBox.classList.add('form__success--error');
        successBox.textContent = data.message || 'Ошибка при отправке.';
      }
    } catch (err) {
      successBox.hidden = false;
      successBox.classList.add('form__success--error');
      successBox.textContent = 'Сервер недоступен. Попробуйте позже.';
    }
  });
});
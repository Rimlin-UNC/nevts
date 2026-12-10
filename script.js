(() => {
  document.documentElement.classList.add('js');

  const menuToggle = document.querySelector('.menu-toggle');
  const primaryNav = document.querySelector('#primary-nav');

  const closeMenu = () => {
    if (!menuToggle || !primaryNav) return;
    menuToggle.setAttribute('aria-expanded', 'false');
    menuToggle.setAttribute('aria-label', 'Открыть меню');
    primaryNav.classList.remove('is-open');
  };

  if (menuToggle && primaryNav) {
    menuToggle.addEventListener('click', () => {
      const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
      menuToggle.setAttribute('aria-expanded', String(!isOpen));
      menuToggle.setAttribute('aria-label', isOpen ? 'Открыть меню' : 'Закрыть меню');
      primaryNav.classList.toggle('is-open', !isOpen);
    });

    primaryNav.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', (event) => {
      if (!primaryNav.contains(event.target) && !menuToggle.contains(event.target)) closeMenu();
    });
    window.addEventListener('resize', () => {
      if (window.innerWidth > 760) closeMenu();
    });
  }

  const range = document.querySelector('#area-range');
  const areaOutput = document.querySelector('#area-output');
  const estimateSummary = document.querySelector('#estimate-summary');
  const floorsButtons = [...document.querySelectorAll('[data-floors]')];
  const packageButtons = [...document.querySelectorAll('.package-choice')];
  const packageLabels = {
    kit: 'Домокомплект',
    warm: 'Тёплый контур',
    turnkey: 'Под ключ',
  };
  let floors = 1;
  let packageType = 'kit';

  const updateEstimate = () => {
    if (!range || !areaOutput || !estimateSummary) return;
    const area = Number(range.value);
    const min = Number(range.min);
    const max = Number(range.max);
    const progress = ((area - min) / (max - min)) * 100;
    range.style.setProperty('--range-progress', `${progress}%`);
    areaOutput.value = String(area);
    areaOutput.textContent = String(area);
    estimateSummary.textContent = `${packageLabels[packageType]} · ${area} м² · ${floors} ${floors === 1 ? 'этаж' : 'этажа'}`;
  };

  range?.addEventListener('input', updateEstimate);

  floorsButtons.forEach((button) => {
    button.addEventListener('click', () => {
      floors = Number(button.dataset.floors);
      floorsButtons.forEach((item) => {
        const selected = item === button;
        item.classList.toggle('is-selected', selected);
        item.setAttribute('aria-pressed', String(selected));
      });
      updateEstimate();
    });
  });

  const selectPackage = (value) => {
    if (!packageLabels[value]) return;
    packageType = value;
    packageButtons.forEach((button) => {
      const selected = button.dataset.package === value;
      button.classList.toggle('is-selected', selected);
      button.setAttribute('aria-pressed', String(selected));
    });
    updateEstimate();
  };

  packageButtons.forEach((button) => {
    button.addEventListener('click', () => selectPackage(button.dataset.package));
  });

  document.querySelectorAll('[data-package-target]').forEach((link) => {
    link.addEventListener('click', () => selectPackage(link.dataset.packageTarget));
  });

  updateEstimate();

  const prepareRequestButton = document.querySelector('#prepare-request');
  const requestComment = document.querySelector('#request-comment');
  const contactForm = document.querySelector('#contact-form');
  const nameInput = contactForm?.querySelector('[name="name"]');

  prepareRequestButton?.addEventListener('click', () => {
    if (requestComment) {
      const scenario = `Планируемый формат: ${estimateSummary?.textContent || ''}.`;
      const currentComment = requestComment.value.trim();
      if (!currentComment.includes(scenario)) {
        requestComment.value = currentComment ? `${scenario}\n${currentComment}` : scenario;
      }
    }
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    document.querySelector('#contact')?.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
    window.setTimeout(() => nameInput?.focus({ preventScroll: true }), reduceMotion ? 0 : 450);
  });

  contactForm?.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!contactForm.reportValidity()) return;

    const data = new FormData(contactForm);
    const messageParts = [
      'Запрос для ООО «Ямастер»',
      `Имя: ${String(data.get('name') || '').trim()}`,
      `Контакт: ${String(data.get('contact') || '').trim()}`,
      `Сценарий: ${estimateSummary?.textContent || 'не выбран'}`,
    ];
    const comment = String(data.get('comment') || '').trim();
    if (comment) messageParts.push(`Комментарий: ${comment}`);
    const message = messageParts.join('\n');
    const status = document.querySelector('#form-status');
    const fallback = document.querySelector('#share-fallback');
    if (!status || !fallback) return;

    status.textContent = '';
    fallback.hidden = true;

    if (typeof navigator.share === 'function') {
      try {
        await navigator.share({ title: 'Запрос для ООО «Ямастер»', text: message });
        status.textContent = 'Запрос передан в меню «Поделиться». Выберите удобный способ отправки.';
        return;
      } catch (error) {
        if (error?.name === 'AbortError') {
          status.textContent = 'Отправка отменена. Заполненные данные остались в форме.';
          return;
        }
      }
    }

    try {
      if (!navigator.clipboard?.writeText) throw new Error('Clipboard is not available');
      await navigator.clipboard.writeText(message);
      status.textContent = 'Текст запроса скопирован. Вставьте его в удобный канал связи с ООО «Ямастер».';
    } catch {
      fallback.value = message;
      fallback.hidden = false;
      fallback.focus();
      fallback.select();
      status.textContent = 'Скопируйте подготовленный текст запроса и отправьте его удобным способом.';
    }
  });

  const faqItems = [...document.querySelectorAll('.faq-item')];
  faqItems.forEach((item) => {
    item.addEventListener('toggle', () => {
      if (!item.open) return;
      faqItems.forEach((other) => {
        if (other !== item) other.open = false;
      });
    });
  });

  const currentYear = document.querySelector('#current-year');
  if (currentYear) currentYear.textContent = String(new Date().getFullYear());

  const revealItems = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const observer = new IntersectionObserver((entries, activeObserver) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        activeObserver.unobserve(entry.target);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -25px 0px' });
    revealItems.forEach((item) => observer.observe(item));
  } else {
    revealItems.forEach((item) => item.classList.add('is-visible'));
  }
})();

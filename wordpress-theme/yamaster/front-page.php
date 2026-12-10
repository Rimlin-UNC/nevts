<?php get_header(); ?>

<main id="main">
      <section class="hero" id="top" aria-labelledby="hero-title">
        <div class="hero-photo" aria-hidden="true">
          <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hero-house.jpg' ) ); ?>" alt="" fetchpriority="high" />
        </div>
        <div class="hero-shade" aria-hidden="true"></div>
        <div class="container hero-inner">
          <div class="hero-copy">
            <p class="eyebrow hero-eyebrow"><span class="status-dot"></span> ООО «ЯМАСТЕР» <i></i> СИП-ПАНЕЛИ И СТРОИТЕЛЬСТВО</p>
            <h1 id="hero-title">Дом, где<br /><em>всё</em> сходится.</h1>
            <p class="hero-lead">
              Производим СИП-панели и строим дома — связываем проект, комплектацию и сборку в один понятный процесс.
            </p>
            <div class="hero-buttons">
              <a class="button button-lime" href="#estimate">
                Собрать сценарий дома
                <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11M10 4l6 6-6 6" /></svg>
              </a>
              <a class="button button-quiet" href="#technology"><span class="play-arrow">↘</span> Как устроена технология</a>
            </div>
            <div class="hero-proof" aria-label="Основные направления работы">
              <div><span>01</span><p>Проект<br />и расчёт</p></div>
              <div><span>02</span><p>Производство<br />панелей</p></div>
              <div><span>03</span><p>Комплектация<br />и сборка</p></div>
            </div>
          </div>

          <div class="hero-sticker" aria-label="От производства панели до готовой сборки">
            <span class="sticker-mark" aria-hidden="true">Я</span>
            <span><small>ОДНА ЛОГИКА</small><strong>От панели<br />до дома.</strong></span>
            <span class="sticker-arrow" aria-hidden="true">↗</span>
          </div>
          <div class="hero-image-label"><span class="status-dot"></span> ПРОЕКТ · ПРОИЗВОДСТВО · СБОРКА</div>
        </div>
        <div class="hero-bottom container" aria-hidden="true">
          <span>СИП-ТЕХНОЛОГИЯ ДЛЯ ЖИЗНИ ЗА ГОРОДОМ</span>
          <span class="scroll-cue">ЛИСТАЙТЕ НИЖЕ <i></i></span>
          <span>01 / 05</span>
        </div>
      </section>

      <section class="route-band" aria-label="Путь проекта">
        <div class="container route-inner">
          <div class="route-heading">
            <span class="micro-label">Я / МАРШРУТ</span>
            <p>Одна команда.<br /><strong>Понятные этапы.</strong></p>
          </div>
          <ol class="route-list">
            <li><span>01</span><strong>Задача</strong></li>
            <li><span>02</span><strong>Проект</strong></li>
            <li><span>03</span><strong>Производство</strong></li>
            <li><span>04</span><strong>Сборка</strong></li>
          </ol>
        </div>
      </section>

      <section class="section technology-section" id="technology" aria-labelledby="technology-title">
        <div class="container">
          <div class="section-kicker reveal">
            <span>01 / ТЕХНОЛОГИЯ</span>
            <span>ПРОСТОЙ ПРИНЦИП. ВНИМАНИЕ К ДЕТАЛЯМ.</span>
          </div>

          <div class="technology-grid">
            <div class="technology-copy reveal">
              <p class="overline">СТРОИТЕЛЬСТВО ИЗ СИП-ПАНЕЛЕЙ</p>
              <h2 id="technology-title">Точность<br /><em>в каждом слое.</em></h2>
              <p class="section-lead">
                СИП-панель объединяет прочные обшивки и теплоизоляционный сердечник. Но комфортный дом начинается не с материала — а с точного проекта, продуманных узлов и аккуратной сборки.
              </p>
              <a class="text-link" href="#services">
                Посмотреть комплектации
                <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11M10 4l6 6-6 6" /></svg>
              </a>
            </div>

            <div class="panel-card reveal" aria-label="Схема строения СИП-панели">
              <div class="panel-card-head">
                <span>КАК УСТРОЕНА ПАНЕЛЬ</span>
                <span>СХЕМА 01 / 03</span>
              </div>
              <div class="panel-visual" aria-hidden="true">
                <span class="panel-dimension">СОСТАВ — ПО ПРОЕКТУ</span>
                <div class="panel-stack">
                  <span class="panel-skin"></span>
                  <span class="panel-core"><i></i><i></i><i></i><i></i><i></i></span>
                  <span class="panel-skin"></span>
                </div>
                <div class="panel-measure measure-top"><i></i><span>слой обшивки</span></div>
                <div class="panel-measure measure-bottom"><i></i><span>теплоизоляционный сердечник</span></div>
                <div class="panel-corner-mark">Я<span>.</span></div>
              </div>
              <div class="panel-legend">
                <span><i class="legend-square legend-board"></i> ОБШИВКА</span>
                <span><i class="legend-square legend-core"></i> УТЕПЛЯЮЩИЙ СЛОЙ</span>
                <span class="legend-note">Точные характеристики подбираются для проекта</span>
              </div>
            </div>
          </div>

          <div class="benefit-row">
            <article class="benefit-item reveal">
              <span class="benefit-number">01</span>
              <div><h3>Проектная точность</h3><p>Геометрию, проёмы и узлы согласуем до изготовления.</p></div>
              <span class="benefit-symbol" aria-hidden="true">↗</span>
            </article>
            <article class="benefit-item reveal">
              <span class="benefit-number">02</span>
              <div><h3>Понятная комплектация</h3><p>Состав материалов и работ фиксируем в предложении.</p></div>
              <span class="benefit-symbol" aria-hidden="true">↗</span>
            </article>
            <article class="benefit-item reveal">
              <span class="benefit-number">03</span>
              <div><h3>Сборка по плану</h3><p>Последовательность работ обсуждаем заранее — без решений «на глаз».</p></div>
              <span class="benefit-symbol" aria-hidden="true">↗</span>
            </article>
          </div>
        </div>
      </section>

      <section class="section services-section" id="services" aria-labelledby="services-title">
        <div class="container">
          <div class="section-kicker section-kicker-light reveal">
            <span>02 / ФОРМАТ РАБОТЫ</span>
            <span>ВЫБИРАЙТЕ СТЕПЕНЬ ГОТОВНОСТИ</span>
          </div>
          <div class="services-heading reveal">
            <div>
              <p class="overline overline-light">КОМПЛЕКТАЦИИ</p>
              <h2 id="services-title">Ваш дом.<br /><em>Ваш формат.</em></h2>
            </div>
            <p>Можно начать с поставки панелей, а можно передать нам больше этапов. Состав работ и границы ответственности согласуем до старта.</p>
          </div>

          <div class="service-grid">
            <a class="service-card reveal" href="#estimate" data-package-target="kit" aria-label="Выбрать домокомплект">
              <div class="service-top"><span>01 / ПОСТАВКА</span><span class="service-icon" aria-hidden="true">↗</span></div>
              <div class="service-illustration service-illustration-panels" aria-hidden="true">
                <span></span><span></span><span></span><i></i>
              </div>
              <h3>Панели<br />и домокомплект</h3>
              <p>Подготовим поставку по согласованному проекту. Подойдёт, если у вас уже есть своя строительная бригада.</p>
              <div class="service-tags"><span>Производство</span><span>Комплектация</span></div>
              <span class="service-link">Выбрать формат <b>↗</b></span>
            </a>

            <a class="service-card service-card-featured reveal" href="#estimate" data-package-target="warm" aria-label="Выбрать тёплый контур">
              <div class="service-top"><span>02 / КОНСТРУКЦИЯ</span><span class="service-icon" aria-hidden="true">↗</span></div>
              <div class="service-illustration service-illustration-frame" aria-hidden="true">
                <span class="frame-roof"></span><span class="frame-wall"></span><span class="frame-window"></span><span class="frame-base"></span>
              </div>
              <h3>Тёплый<br />контур</h3>
              <p>Комплектуем и собираем основные конструкции дома. Точный перечень работ закрепляем в смете.</p>
              <div class="service-tags"><span>Панели</span><span>Монтаж</span></div>
              <span class="service-link">Выбрать формат <b>↗</b></span>
            </a>

            <a class="service-card reveal" href="#estimate" data-package-target="turnkey" aria-label="Выбрать строительство под ключ">
              <div class="service-top"><span>03 / СТРОИТЕЛЬСТВО</span><span class="service-icon" aria-hidden="true">↗</span></div>
              <div class="service-illustration service-illustration-home" aria-hidden="true">
                <span class="home-roof"></span><span class="home-body"></span><span class="home-window"></span><span class="home-door"></span><i></i>
              </div>
              <h3>Дом<br />под ключ</h3>
              <p>Согласуем этапы от проектирования до выбранной степени готовности. Без размытых формулировок.</p>
              <div class="service-tags"><span>Проект</span><span>Строительство</span></div>
              <span class="service-link">Выбрать формат <b>↗</b></span>
            </a>
          </div>
          <p class="services-footnote"><span class="status-dot"></span> «Под ключ» — не универсальный список работ. Мы подробно обозначим, что входит именно в ваш проект.</p>
        </div>
      </section>

      <section class="section ideas-section" id="formats" aria-labelledby="ideas-title">
        <div class="container">
          <div class="section-kicker reveal">
            <span>03 / ИДЕЯ ДОМА</span>
            <span>ПЛАНИРОВКА НАЧИНАЕТСЯ С ОБРАЗА ЖИЗНИ</span>
          </div>
          <div class="ideas-heading reveal">
            <div>
              <p class="overline">НЕ КАТАЛОГ КОРОБОК</p>
              <h2 id="ideas-title">Какая жизнь —<br /><em>такой дом.</em></h2>
            </div>
            <p>Ниже — отправные точки, а не жёсткие шаблоны. Площадь, планировку и состав помещений подбираем под участок и ваши привычки.</p>
          </div>

          <div class="idea-grid">
            <article class="idea-card reveal">
              <div class="idea-art idea-art-compact" aria-hidden="true">
                <span class="idea-art-index">Я / 01</span>
                <svg viewBox="0 0 340 190" role="presentation">
                  <path class="drawing-shadow" d="M44 144h250" />
                  <path class="drawing-main" d="M83 143V87l81-48 92 48v56M111 143V98h45v45M181 100h39v27h-39zM70 87l94-57 108 57" />
                  <path class="drawing-detail" d="M163 30v113M91 82v61M235 84v59M46 150h246" />
                  <path class="drawing-accent" d="M54 160h68m21 0h17m19 0h83" />
                </svg>
                <span class="idea-art-tag">1 ЭТАЖ · КОМПАКТНО</span>
              </div>
              <div class="idea-card-copy"><span class="idea-index">01</span><div><h3>Без лишнего</h3><p>Продуманная площадь и простая логика помещений — для жизни без неиспользуемых метров.</p></div><a href="#estimate" aria-label="Обсудить компактный дом">↗</a></div>
            </article>

            <article class="idea-card reveal">
              <div class="idea-art idea-art-family" aria-hidden="true">
                <span class="idea-art-index">Я / 02</span>
                <svg viewBox="0 0 340 190" role="presentation">
                  <path class="drawing-shadow" d="M39 145h264" />
                  <path class="drawing-main" d="M75 143V80l91-47 100 47v63M106 143V98h44v45M176 94h52v33h-52zM62 80l104-56 114 56" />
                  <path class="drawing-detail" d="M166 33v110M88 73v70M246 73v70M66 151h208" />
                  <path class="drawing-accent" d="M48 160h52m17 0h50m22 0h83" />
                </svg>
                <span class="idea-art-tag">СЕМЕЙНЫЙ ФОРМАТ</span>
              </div>
              <div class="idea-card-copy"><span class="idea-index">02</span><div><h3>Вместе и отдельно</h3><p>Общая зона для семьи и личное пространство для каждого — с планировкой под ваш ритм.</p></div><a href="#estimate" aria-label="Обсудить семейный дом">↗</a></div>
            </article>

            <article class="idea-card reveal">
              <div class="idea-art idea-art-terrace" aria-hidden="true">
                <span class="idea-art-index">Я / 03</span>
                <svg viewBox="0 0 340 190" role="presentation">
                  <path class="drawing-shadow" d="M32 145h276" />
                  <path class="drawing-main" d="M62 143V89l83-48 80 48v54M87 88l58-34 61 34M222 104h52v39M96 143v-35h35v35M158 104h38v30h-38z" />
                  <path class="drawing-detail" d="M145 41v102M76 81v62M211 82v61M215 146h74m-64 9v-9m48 9v-9" />
                  <path class="drawing-accent" d="M43 160h53m17 0h39m17 0h117" />
                </svg>
                <span class="idea-art-tag">ДОМ + ТЕРРАСА</span>
              </div>
              <div class="idea-card-copy"><span class="idea-index">03</span><div><h3>Ближе к участку</h3><p>Терраса и выход на улицу как продолжение дома — если это подходит вашему месту и сезону жизни.</p></div><a href="#estimate" aria-label="Обсудить дом с террасой">↗</a></div>
            </article>
          </div>
          <div class="idea-note reveal"><span class="idea-note-mark">+</span><p><strong>Никаких решений «по картинке».</strong> Сначала разбираемся с участком, задачей и ожиданиями — потом предлагаем планировку и состав дома.</p></div>
        </div>
      </section>

      <section class="section process-section" id="process" aria-labelledby="process-title">
        <div class="container">
          <div class="section-kicker reveal">
            <span>04 / ПРОЦЕСС</span>
            <span>ПОНЯТНО, ЧТО ПРОИСХОДИТ НА КАЖДОМ ЭТАПЕ</span>
          </div>
          <div class="process-heading reveal">
            <p class="overline">ОТ ПЕРВОГО РАЗГОВОРА ДО ПРИЁМКИ</p>
            <h2 id="process-title">Сначала ясность.<br /><em>Потом стройка.</em></h2>
          </div>
          <ol class="process-list">
            <li class="process-step reveal">
              <span class="process-number">01</span>
              <div><h3>Знакомимся с задачей</h3><p>Участок, желаемая площадь, состав семьи и ожидания по готовности. Собираем вводные без лишних обещаний.</p></div>
              <span class="process-arrow" aria-hidden="true">↗</span>
            </li>
            <li class="process-step reveal">
              <span class="process-number">02</span>
              <div><h3>Согласуем проект</h3><p>Обсуждаем планировку, конструктив, комплектацию и перечень работ. Фиксируем объём и смету.</p></div>
              <span class="process-arrow" aria-hidden="true">↗</span>
            </li>
            <li class="process-step reveal">
              <span class="process-number">03</span>
              <div><h3>Производим и комплектуем</h3><p>Готовим панели и состав заказа по согласованной спецификации, чтобы на площадке всё шло по плану.</p></div>
              <span class="process-arrow" aria-hidden="true">↗</span>
            </li>
            <li class="process-step reveal">
              <span class="process-number">04</span>
              <div><h3>Собираем и принимаем</h3><p>Выполняем утверждённый объём строительных работ и проходим этапы приёмки по договорённостям.</p></div>
              <span class="process-arrow" aria-hidden="true">↗</span>
            </li>
          </ol>
        </div>
      </section>

      <section class="section estimate-section" id="estimate" aria-labelledby="estimate-title">
        <div class="container estimate-layout">
          <div class="estimate-copy reveal">
            <div class="section-kicker section-kicker-light">
              <span>05 / ПОДБОР ФОРМАТА</span>
              <span>ПЕРВЫЙ ШАГ — ВВОДНЫЕ</span>
            </div>
            <p class="overline overline-light">ПРИКИНЕМ ВАРИАНТ</p>
            <h2 id="estimate-title">Начнём<br />с <em>параметров.</em></h2>
            <p class="estimate-lead">Выберите примерную площадь и формат работ — соберём понятный сценарий для разговора. Это не смета: стоимость зависит от проекта, участка и комплектации.</p>
            <div class="estimate-note"><span aria-hidden="true">↗</span><p><strong>Никаких цен «с потолка».</strong><br />Подробный расчёт готовится после уточнения вводных и состава работ.</p></div>
          </div>

          <div class="estimate-card reveal">
            <div class="estimate-card-head"><span>КОНСТРУКТОР ЗАПРОСА</span><span class="live-indicator"><i></i> ОБНОВЛЯЕТСЯ</span></div>
            <div class="range-block">
              <label class="control-label" for="area-range">Примерная площадь <strong><output id="area-output" for="area-range">120</output> м²</strong></label>
              <input id="area-range" type="range" min="50" max="250" step="10" value="120" aria-label="Примерная площадь дома" />
              <div class="range-scale"><span>50 м²</span><span>250 м²</span></div>
            </div>
            <fieldset class="choice-group">
              <legend>Этажность</legend>
              <div class="segmented-control">
                <button type="button" class="segment is-selected" data-floors="1" aria-pressed="true">1 этаж</button>
                <button type="button" class="segment" data-floors="2" aria-pressed="false">2 этажа</button>
              </div>
            </fieldset>
            <fieldset class="choice-group package-group">
              <legend>Формат работ</legend>
              <div class="package-choices">
                <button type="button" class="package-choice is-selected" data-package="kit" aria-pressed="true">
                  <span>01</span><strong>Домокомплект</strong><i>↗</i>
                </button>
                <button type="button" class="package-choice" data-package="warm" aria-pressed="false">
                  <span>02</span><strong>Тёплый контур</strong><i>↗</i>
                </button>
                <button type="button" class="package-choice" data-package="turnkey" aria-pressed="false">
                  <span>03</span><strong>Под ключ</strong><i>↗</i>
                </button>
              </div>
            </fieldset>
            <div class="estimate-result" aria-live="polite">
              <span class="result-label">ВАШ СТАРТОВЫЙ СЦЕНАРИЙ</span>
              <p id="estimate-summary">Домокомплект <i>·</i> 120 м² <i>·</i> 1 этаж</p>
              <span class="result-caption">Состав и стоимость уточним по проекту</span>
            </div>
            <button type="button" class="button button-lime estimate-submit" id="prepare-request">
              Перенести в запрос
              <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11M10 4l6 6-6 6" /></svg>
            </button>
          </div>
        </div>
      </section>

      <section class="section faq-section" id="faq" aria-labelledby="faq-title">
        <div class="container faq-layout">
          <div class="faq-intro reveal">
            <div class="section-kicker"><span>06 / ОТВЕТЫ</span><span>БЕЗ МЕЛКОГО ШРИФТА</span></div>
            <p class="overline">ПРЕЖДЕ ЧЕМ НАЧАТЬ</p>
            <h2 id="faq-title">Хорошие вопросы<br /><em>важны.</em></h2>
            <p>Если здесь нет нужного ответа — опишите задачу в запросе. Разберём вместе.</p>
            <a class="text-link" href="#contact">Задать свой вопрос <span aria-hidden="true">↗</span></a>
          </div>
          <div class="faq-list reveal">
            <details class="faq-item" open>
              <summary><span>01</span><strong>От чего зависит стоимость дома?</strong><i aria-hidden="true"></i></summary>
              <div class="faq-answer"><p>От проекта и площади, характеристик участка, логистики, выбранной комплектации и объёма строительных работ. Сначала уточняем состав — затем готовим расчёт.</p></div>
            </details>
            <details class="faq-item">
              <summary><span>02</span><strong>Можно заказать только панели?</strong><i aria-hidden="true"></i></summary>
              <div class="faq-answer"><p>Да, можно обсудить поставку панелей или домокомплекта отдельно от монтажа. Конкретный состав подтвердим по проекту и спецификации.</p></div>
            </details>
            <details class="faq-item">
              <summary><span>03</span><strong>Нужен готовый проект?</strong><i aria-hidden="true"></i></summary>
              <div class="faq-answer"><p>Нет. Можно прийти с идеей, подборкой референсов или готовым проектом. Возможность и объём адаптации обсуждаются отдельно.</p></div>
            </details>
            <details class="faq-item">
              <summary><span>04</span><strong>Сколько времени занимает строительство?</strong><i aria-hidden="true"></i></summary>
              <div class="faq-answer"><p>Срок зависит от готовности проекта и участка, состава работ, логистики и календаря производства. График согласуем до начала работ.</p></div>
            </details>
            <details class="faq-item">
              <summary><span>05</span><strong>Что именно означает «под ключ»?</strong><i aria-hidden="true"></i></summary>
              <div class="faq-answer"><p>Состав может различаться от проекта к проекту. В предложении и договоре перечислим конкретные этапы, материалы и границы ответственности — без расплывчатых обещаний.</p></div>
            </details>
          </div>
        </div>
      </section>

      <section class="contact-section" id="contact" aria-labelledby="contact-title">
        <div class="container contact-layout">
          <div class="contact-copy reveal">
            <p class="overline overline-light">ООО «ЯМАСТЕР» · СИП-ПАНЕЛИ И СТРОИТЕЛЬСТВО</p>
            <h2 id="contact-title">Есть участок?<br /><em>Есть с чего начать.</em></h2>
            <p>Расскажите, каким вы видите свой дом. Поможем понять, с какой комплектации разумно стартовать и какие вводные понадобятся для расчёта.</p>
            <div class="contact-signoff"><span class="brand-mark" aria-hidden="true">Я<span>.</span></span><span><strong>ЯМАСТЕР</strong><small>Сначала ясность. Потом стройка.</small></span></div>
          </div>

          <form class="contact-form reveal" id="contact-form">
            <div class="form-heading"><span>ЗАПРОС НА РАСЧЁТ</span><span>01 — 03</span></div>
            <div class="form-fields">
              <label class="form-field">Как к вам обращаться
                <input type="text" name="name" autocomplete="name" placeholder="Ваше имя" required />
              </label>
              <label class="form-field">Телефон или мессенджер
                <input type="tel" name="contact" autocomplete="tel" placeholder="+7 ··· ··· ····" required />
              </label>
              <label class="form-field form-field-wide">Что важно учесть?
                <textarea name="comment" id="request-comment" rows="3" placeholder="Участок, планировка, сроки или просто идея — всё пригодится"></textarea>
              </label>
            </div>
            <div class="form-bottom">
              <p>После заполнения откроется меню «Поделиться» или текст запроса можно будет скопировать. Данные не сохраняются на сайте.</p>
              <button class="button button-lime form-submit" type="submit">
                Сформировать запрос
                <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11M10 4l6 6-6 6" /></svg>
              </button>
            </div>
            <p class="form-status" id="form-status" role="status" aria-live="polite"></p>
            <textarea class="share-fallback" id="share-fallback" aria-label="Текст запроса для копирования" readonly hidden></textarea>
          </form>
        </div>
      </section>
    </main>

<?php get_footer(); ?>

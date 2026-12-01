/* ==========================================================================
   sait.kz — поведение главной страницы
   --------------------------------------------------------------------------
   Обычный скрипт без сборки и зависимостей: пока это вёрстка, тянуть сюда
   фреймворк незачем. Всё, что здесь есть, — тема, появление блоков при
   скролле, мобильное меню и состояние шапки.
   ========================================================================== */
(function () {
  'use strict'

  var THEME_KEY = 'sait-theme'
  var root = document.documentElement

  /*
   * Тексты на языке страницы. Их кладёт в window.SAIT_I18N шаблон
   * layouts/app.blade.php из lang/{язык}/site.php (ключ js). Если словаря
   * нет — вернём сам ключ, чтобы пропуск было видно, а не пустое место.
   * Подстановки: t('days', { days: 7 }) → «7 күн» (в строке — :days).
   */
  var I18N = window.SAIT_I18N || {}

  function t(key, params) {
    var text = Object.prototype.hasOwnProperty.call(I18N, key) ? I18N[key] : key
    Object.keys(params || {}).forEach(function (name) {
      text = text.split(':' + name).join(params[name])
    })
    return text
  }
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches

  /*
   * Один обработчик прокрутки на всю страницу вместо пяти. Каждый слушатель
   * scroll — это чтение layout-свойств на каждом кадре; когда их несколько,
   * браузер пересчитывает геометрию по кругу. Здесь подписчики складываются
   * в список, а список прогоняется один раз за кадр через rAF.
   */
  var onScrollFns = []
  var ticking = false

  function onScroll(fn) {
    onScrollFns.push(fn)
    fn()
  }

  window.addEventListener('scroll', function () {
    if (ticking) return
    ticking = true
    requestAnimationFrame(function () {
      ticking = false
      for (var i = 0; i < onScrollFns.length; i++) onScrollFns[i]()
    })
  }, { passive: true })

  window.addEventListener('resize', function () {
    for (var i = 0; i < onScrollFns.length; i++) onScrollFns[i]()
  }, { passive: true })

  /* --- Разбор строки на слова --------------------------------------------
   * Оборачивает каждое слово в <span class="w"><i>слово</i></span>: внешний
   * span обрезает, внутренний двигается. Пробелы между словами возвращаем
   * текстовыми узлами, иначе строка склеится в одно слово и перестанет
   * переноситься.
   * ---------------------------------------------------------------------- */
  function splitWords(el, wrap) {
    var words = el.textContent.trim().split(/\s+/)
    el.textContent = ''

    return words.map(function (word, i) {
      var node = document.createElement('span')

      if (wrap) {
        node.className = 'w'
        var inner = document.createElement('i')
        inner.textContent = word
        node.appendChild(inner)
      } else {
        node.textContent = word
      }

      el.appendChild(node)
      if (i < words.length - 1) el.appendChild(document.createTextNode(' '))
      return node
    })
  }

  /* --- Тема ------------------------------------------------------------- */

  function currentTheme() {
    return root.classList.contains('light') ? 'light' : 'dark'
  }

  function showIcon(icon, visible) {
    if (!icon) return
    if (visible) icon.removeAttribute('hidden')
    else icon.setAttribute('hidden', '')
  }

  function applyTheme(theme) {
    root.classList.toggle('dark', theme === 'dark')
    root.classList.toggle('light', theme === 'light')
    root.style.colorScheme = theme

    // Иконка показывает, куда переключимся: солнце в тёмной теме, луна в светлой.
    // Атрибутом, а не свойством .hidden: оно объявлено у HTMLElement, а не у
    // SVGElement, так что для <svg> присваивание молча создало бы обычное поле
    // и в разметку не попало.
    showIcon(document.querySelector('[data-theme-icon="dark"]'), theme === 'dark')
    showIcon(document.querySelector('[data-theme-icon="light"]'), theme !== 'dark')
  }

  /*
   * Точка, из которой расходится волна, и радиус до самого дальнего угла
   * экрана — иначе круг не накроет вьюпорт целиком и по краям мигнёт старая
   * тема. Центр берём у кнопки, а не у курсора: с клавиатуры Enter приходит
   * с clientX/clientY = 0, и волна пошла бы из левого верхнего угла.
   */
  function waveOrigin(button) {
    var w = window.innerWidth
    var h = window.innerHeight
    var rect = button.getBoundingClientRect()
    var x = rect.left + rect.width / 2
    var y = rect.top + rect.height / 2

    return { x: x, y: y, r: Math.hypot(Math.max(x, w - x), Math.max(y, h - y)) }
  }

  function initTheme() {
    var button = document.getElementById('theme-toggle')
    applyTheme(currentTheme())
    if (!button) return

    button.addEventListener('click', function () {
      var next = currentTheme() === 'dark' ? 'light' : 'dark'
      var commit = function () { applyTheme(next) }

      // Системная настройка «меньше движения» важнее эффекта. Проверка нужна
      // отдельно от CSS: глобальное правило с !important гасит анимации через
      // селектор *, а он не достаёт до псевдоэлементов ::view-transition-*.
      if (!document.startViewTransition || reduced) {
        commit()
      } else {
        var origin = waveOrigin(button)
        var transition = document.startViewTransition(commit)

        // ready отклоняется, если переход пропущен (например, второй клик
        // подряд). Тема к этому моменту уже применена — молча выходим.
        transition.ready.then(function () {
          root.animate(
            {
              clipPath: [
                'circle(0px at ' + origin.x + 'px ' + origin.y + 'px)',
                'circle(' + origin.r + 'px at ' + origin.x + 'px ' + origin.y + 'px)',
              ],
            },
            {
              duration: 520,
              easing: 'cubic-bezier(.22, 1, .36, 1)',
              pseudoElement: '::view-transition-new(root)',
            },
          )
        }).catch(function () {})
      }

      try {
        localStorage.setItem(THEME_KEY, next)
      } catch (e) {
        /* тема не переживёт перезагрузку — не критично */
      }
    })
  }

  /* --- Заголовок первого экрана ------------------------------------------
   * Слова выезжают снизу по очереди. Запускаем после загрузки шрифтов: если
   * начать раньше, слова доедут в подменном шрифте, а потом дёрнутся, когда
   * приедет Geologica и строка перестроится.
   *
   * Тем же сигналом поднимаем подзаголовок, кнопку и нижнюю строку — их
   * ступени описаны в CSS через .hero.is-staged. Начальное «спрятано» вешаем
   * отсюда, а не из стилей: без скрипта показывать этот текст будет некому,
   * и он должен просто остаться на месте. Ровно та же причина, по которой
   * обёртки .w у слов заголовка тоже создаёт скрипт.
   * ---------------------------------------------------------------------- */
  function initHeadline() {
    var el = document.querySelector('[data-split]')
    if (!el) return

    var hero = el.closest('.hero')

    var start = function () {
      el.classList.add('is-typed')
      if (hero) hero.classList.add('is-typed')
    }

    // До is-staged: при «уменьшить движение» прятать нечего, показываем сразу.
    if (reduced) return start()

    if (hero) hero.classList.add('is-staged')

    splitWords(el, true).forEach(function (span, i) {
      span.firstChild.style.setProperty('--d', i * 45 + 'ms')
    })

    // document.fonts есть везде, где есть View Transitions, но подстраховка
    // дешевле, чем невидимый заголовок у того, у кого его нет.
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(start).catch(start)
      // Если шрифты почему-то не доедут, заголовок всё равно должен появиться.
      setTimeout(start, 1200)
    } else {
      start()
    }
  }

  /* --- Фраза, проявляющаяся при прокрутке -------------------------------- */

  function initWordScroll() {
    var el = document.querySelector('[data-words]')
    if (!el || reduced) return

    var words = splitWords(el, false)

    onScroll(function () {
      var rect = el.getBoundingClientRect()
      var h = window.innerHeight

      // Прогресс: 0, когда блок только вошёл снизу; 1, когда его низ дошёл до
      // верхней трети экрана. Читатель успевает пройти фразу глазами ровно за
      // то время, что она едет по этому отрезку.
      var from = h * 0.9
      var to = h * 0.35
      var p = (from - rect.top) / (from - to + rect.height)
      p = Math.max(0, Math.min(1, p))

      // Хвост в 0.35 слова: слово успевает проявиться не мгновенно, а за
      // треть своего шага, иначе видно щелчки.
      var head = p * (words.length + 3)
      for (var i = 0; i < words.length; i++) {
        var v = Math.max(0, Math.min(1, (head - i) / 1.35))
        words[i].style.setProperty('--p', v.toFixed(3))
      }
    })
  }

  /* --- Прогресс чтения ---------------------------------------------------- */

  function initProgress() {
    var bar = document.getElementById('progress')
    if (!bar) return

    onScroll(function () {
      var max = document.documentElement.scrollHeight - window.innerHeight
      // На короткой странице делить не на что — считаем прочитанной.
      var p = max > 0 ? window.scrollY / max : 1
      bar.style.setProperty('--p', Math.max(0, Math.min(1, p)).toFixed(4))
    })
  }

  /* --- Свет за курсором на снимках ----------------------------------------
   * Координаты в процентах кладём в --mx/--my, само пятно рисует CSS. Слушаем
   * на общем предке, а не на каждом кейсе: обработчиков один вместо четырёх.
   * ---------------------------------------------------------------------- */
  function initShotLight() {
    var cases = document.querySelector('.cases')
    if (!cases || !window.matchMedia('(hover: hover)').matches) return

    cases.addEventListener('mousemove', function (event) {
      var shot = event.target.closest ? event.target.closest('.shot') : null
      if (!shot) {
        // Курсор в текстовой части кейса — ведём пятно к ближайшему снимку,
        // иначе оно застывает там, где мышь ушла с картинки.
        var row = event.target.closest && event.target.closest('.case')
        shot = row && row.querySelector('.shot')
        if (!shot) return
      }

      var rect = shot.getBoundingClientRect()
      shot.style.setProperty('--mx', ((event.clientX - rect.left) / rect.width * 100).toFixed(2) + '%')
      shot.style.setProperty('--my', ((event.clientY - rect.top) / rect.height * 100).toFixed(2) + '%')
    })
  }

  /* --- Появление при скролле -------------------------------------------- */

  function initReveal() {
    var items = document.querySelectorAll('.reveal')

    // Без IntersectionObserver просто показываем всё сразу: пустая страница
    // хуже страницы без анимации.
    if (!('IntersectionObserver' in window)) {
      Array.prototype.forEach.call(items, function (el) { el.classList.add('is-visible') })
      return
    }

    var observer = new IntersectionObserver(function (entries) {
      // Всё, что вошло в кадр одним кадром наблюдателя, появляется лесенкой:
      // три заметки «о нас» или четыре поста блога, всплывшие одновременно,
      // читаются как один прямоугольник, а не как три отдельных мысли.
      // Сортировка по положению нужна потому, что порядок entries не
      // гарантирован — без неё лесенка иногда шла справа налево.
      var shown = entries.filter(function (e) { return e.isIntersecting })
      shown.sort(function (a, b) { return a.boundingClientRect.top - b.boundingClientRect.top })

      shown.forEach(function (entry, i) {
        entry.target.style.setProperty('--d', Math.min(i, 5) * 90 + 'ms')
        entry.target.classList.add('is-visible')
        // Одноразово: повторное появление при обратной прокрутке раздражает.
        observer.unobserve(entry.target)
      })
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' })

    Array.prototype.forEach.call(items, function (el) { observer.observe(el) })
  }

  /* --- Шапка и мобильное меню -------------------------------------------- */

  function initHeader() {
    var header = document.getElementById('header')
    var burger = document.getElementById('burger')
    var menu = document.getElementById('mobile-nav')

    if (header) {
      onScroll(function () {
        header.classList.toggle('is-scrolled', window.scrollY > 8)
      })
    }

    if (!burger || !menu) return

    var toggle = function (open) {
      menu.classList.toggle('is-open', open)
      burger.setAttribute('aria-expanded', String(open))
    }

    burger.addEventListener('click', function () {
      toggle(!menu.classList.contains('is-open'))
    })

    // Меню закрывается само: иначе после перехода к секции оно остаётся
    // раскрытым и закрывает начало этой самой секции.
    menu.addEventListener('click', function (event) {
      if (event.target.closest('a')) toggle(false)
    })
  }

  /* --- Интерактивті калькулятор -------------------------------------------- */
  function initCalculator() {
    var box = document.getElementById('calculator')
    if (!box) return

    // Шаг 1 — это плитки цен над калькулятором, а не карточки внутри него:
    // ищем их по всему документу, а не внутри #calculator.
    var typeCards = document.querySelectorAll('.tier-pick')
    var featureInputs = box.querySelectorAll('.calc-feature input')
    var speedInputs = box.querySelectorAll('input[name="calc-speed"]')
    var totalSumEl = document.getElementById('calc-total-sum')
    var totalDaysEl = document.getElementById('calc-total-days')
    var breakdownEl = document.getElementById('calc-breakdown')
    var waLinkEl = document.getElementById('calc-wa-link')
    var fillFormBtn = document.getElementById('calc-fill-form')

    // Стартовый тариф берём из разметки (его отметил сервер как первый
    // активный в админке), а не хардкодим: цены теперь живут в базе.
    var initialCard = document.querySelector('.tier-pick[aria-pressed="true"]') || typeCards[0]
    var selectedId = initialCard ? initialCard.getAttribute('data-id') : ''
    var selectedType = initialCard ? initialCard.getAttribute('data-type') : ''
    var basePrice = initialCard ? parseInt(initialCard.getAttribute('data-price'), 10) || 0 : 0
    var baseDays = initialCard ? parseInt(initialCard.getAttribute('data-days'), 10) || 0 : 0

    function formatNumber(num) {
      return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' ₸'
    }

    function calculate() {
      var addonTotal = 0
      var addonDays = 0
      var selectedAddons = []

      featureInputs.forEach(function (input) {
        if (input.checked) {
          var p = parseInt(input.getAttribute('data-price'), 10) || 0
          var d = parseInt(input.getAttribute('data-days'), 10) || 0
          var name = input.getAttribute('data-name') || ''
          addonTotal += p
          addonDays += d
          selectedAddons.push(name)
        }
      })

      var speedMultiplier = 1
      var speedTitle = t('speed_standard')
      speedInputs.forEach(function (radio) {
        if (radio.checked) {
          speedMultiplier = parseFloat(radio.value) || 1
          speedTitle = radio.getAttribute('data-speed-title') || t('speed_standard')
          var item = radio.closest('.calc-speed-item')
          if (item) {
            box.querySelectorAll('.calc-speed-item').forEach(function (el) { el.classList.remove('is-checked') })
            item.classList.add('is-checked')
          }
        }
      })

      var rawPrice = Math.round((basePrice + addonTotal) * speedMultiplier)
      // Round to nearest 5000 for clean numbers
      var finalPrice = Math.ceil(rawPrice / 5000) * 5000
      var finalDays = speedMultiplier > 1 ? Math.max(3, Math.round((baseDays + addonDays) * 0.6)) : (baseDays + addonDays)

      if (totalSumEl) totalSumEl.textContent = formatNumber(finalPrice)
      if (totalDaysEl) totalDaysEl.textContent = '~' + t('days', { days: finalDays })

      // Update Breakdown list
      if (breakdownEl) {
        breakdownEl.innerHTML = ''
        var liType = document.createElement('li')
        liType.textContent = selectedType + ' (' + formatNumber(basePrice) + ')'
        breakdownEl.appendChild(liType)

        selectedAddons.forEach(function (addon) {
          var li = document.createElement('li')
          li.textContent = addon
          breakdownEl.appendChild(li)
        })

        if (speedMultiplier > 1) {
          var liSpeed = document.createElement('li')
          liSpeed.textContent = t('speed_express_line')
          breakdownEl.appendChild(liSpeed)
        }
      }

      // Generate WhatsApp query message
      if (waLinkEl) {
        var msg = t('wa_calc_intro') + '\n'
        msg += '• ' + t('wa_type') + ': ' + selectedType + '\n'
        if (selectedAddons.length > 0) {
          msg += '• ' + t('wa_addons') + ': ' + selectedAddons.join(', ') + '\n'
        }
        msg += '• ' + t('wa_term') + ': ~' + t('days', { days: finalDays }) + ' (' + speedTitle + ')\n'
        msg += '• ' + t('wa_price') + ': ' + formatNumber(finalPrice) + '\n\n'
        msg += t('wa_calc_outro')

        waLinkEl.href = 'https://wa.me/77789997179?text=' + encodeURIComponent(msg)
      }
    }

    typeCards.forEach(function (card) {
      card.addEventListener('click', function () {
        // Выделение живёт на плитке (li), а состояние для скринридера —
        // в aria-pressed самой кнопки.
        typeCards.forEach(function (c) {
          c.setAttribute('aria-pressed', c === card ? 'true' : 'false')
          var tile = c.closest('.tier')
          if (tile) tile.classList.toggle('is-selected', c === card)
        })
        selectedId = card.getAttribute('data-id') || ''
        selectedType = card.getAttribute('data-type') || ''
        basePrice = parseInt(card.getAttribute('data-price'), 10) || 0
        baseDays = parseInt(card.getAttribute('data-days'), 10) || 0
        calculate()
      })
    })

    featureInputs.forEach(function (input) {
      input.addEventListener('change', calculate)
    })

    speedInputs.forEach(function (radio) {
      radio.addEventListener('change', calculate)
    })

    // Button to transfer calculated data to lead form
    if (fillFormBtn) {
      fillFormBtn.addEventListener('click', function (e) {
        e.preventDefault()
        var targetForm = document.getElementById('lead-form')
        if (!targetForm) return

        var taskField = document.getElementById('field-task')
        if (taskField) {
          taskField.value = t('calc_task', { type: selectedType, sum: totalSumEl ? totalSumEl.textContent : '' })
        }

        // Сам расчёт уходит в заявку скрытыми полями — только id и флаг
        // срочности. Цену сервер пересчитает сам: присланной из браузера
        // суммой можно было бы подменить что угодно.
        var typeInput = document.getElementById('form-calc-type')
        var expressInput = document.getElementById('form-calc-express')
        var addonsBox = document.getElementById('form-calc-addons')
        if (typeInput) typeInput.value = selectedId
        if (expressInput) {
          var express = box.querySelector('input[name="calc-speed"]:checked')
          expressInput.value = express && parseFloat(express.value) > 1 ? '1' : '0'
        }
        if (addonsBox) {
          addonsBox.innerHTML = ''
          featureInputs.forEach(function (input) {
            if (!input.checked || !input.getAttribute('data-id')) return
            var hidden = document.createElement('input')
            hidden.type = 'hidden'
            hidden.name = 'addons[]'
            hidden.value = input.getAttribute('data-id')
            addonsBox.appendChild(hidden)
          })
        }

        // Match chip if exists
        var serviceChips = document.querySelectorAll('#form-service-chips .chip')
        serviceChips.forEach(function (chip) {
          if (chip.getAttribute('data-val') === selectedType || (selectedType.indexOf('Landing') !== -1 && chip.getAttribute('data-val') === 'Сайт жасау')) {
            serviceChips.forEach(function (c) { c.classList.remove('is-selected') })
            chip.classList.add('is-selected')
            var hiddenService = document.getElementById('form-service-input')
            if (hiddenService) hiddenService.value = chip.getAttribute('data-val')
          }
        })

        targetForm.scrollIntoView({ behavior: 'smooth' })
      })
    }

    calculate()
  }

  /* --- 3D Tilt на карточках кейсов ----------------------------------------- */
  function initTilt() {
    if (reduced || !window.matchMedia('(hover: hover)').matches) return

    var frames = document.querySelectorAll('.browser-frame[data-tilt]')
    frames.forEach(function (frame) {
      frame.addEventListener('mousemove', function (e) {
        var rect = frame.getBoundingClientRect()
        var x = e.clientX - rect.left
        var y = e.clientY - rect.top

        var centerX = rect.width / 2
        var centerY = rect.height / 2

        var rotateX = ((y - centerY) / centerY) * -5
        var rotateY = ((x - centerX) / centerX) * 6

        frame.style.transform = 'perspective(1000px) rotateX(' + rotateX.toFixed(2) + 'deg) rotateY(' + rotateY.toFixed(2) + 'deg) scale3d(1.015, 1.015, 1.015)'
      })

      frame.addEventListener('mouseleave', function () {
        frame.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)'
      })
    })
  }

  /* --- Живые счетчики цифр ------------------------------------------------ */
  function initCounters() {
    var statsWrap = document.getElementById('stats-counter')
    if (!statsWrap) return

    var countElements = statsWrap.querySelectorAll('[data-count]')
    var started = false

    function runCounters() {
      if (started) return
      started = true

      countElements.forEach(function (el) {
        var target = parseFloat(el.getAttribute('data-count')) || 0
        var isDecimal = el.getAttribute('data-decimal') === '1'
        var duration = 1600
        var startTime = null

        function step(timestamp) {
          if (!startTime) startTime = timestamp
          var progress = Math.min((timestamp - startTime) / duration, 1)
          // easeOutExpo curve
          var ease = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress)
          var current = ease * target

          el.textContent = isDecimal ? current.toFixed(1) : Math.floor(current)

          if (progress < 1) {
            requestAnimationFrame(step)
          } else {
            el.textContent = isDecimal ? target.toFixed(1) : target
          }
        }

        requestAnimationFrame(step)
      })
    }

    if (!('IntersectionObserver' in window) || reduced) {
      runCounters()
      return
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          runCounters()
          observer.unobserve(entry.target)
        }
      })
    }, { threshold: 0.3 })

    observer.observe(statsWrap)
  }

  /* --- Интерактивная форма заявки ------------------------------------------ */
  function initLeadForm() {
    var form = document.getElementById('lead-form')
    if (!form) return

    // Service chips
    var serviceChips = form.querySelectorAll('#form-service-chips .chip')
    var serviceInput = document.getElementById('form-service-input')
    serviceChips.forEach(function (chip) {
      chip.addEventListener('click', function () {
        serviceChips.forEach(function (c) { c.classList.remove('is-selected') })
        chip.classList.add('is-selected')
        if (serviceInput) serviceInput.value = chip.getAttribute('data-val')
      })
    })

    // Кнопки пакетов на странице цен (data-pick-service) ведут к форме
    // и заранее отмечают подходящий чип направления.
    document.querySelectorAll('[data-pick-service]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var value = btn.getAttribute('data-pick-service')
        serviceChips.forEach(function (chip) {
          if (chip.getAttribute('data-val') === value) chip.click()
        })
      })
    })

    // Budget chips
    var budgetChips = form.querySelectorAll('#form-budget-chips .chip')
    var budgetInput = document.getElementById('form-budget-input')
    budgetChips.forEach(function (chip) {
      chip.addEventListener('click', function () {
        budgetChips.forEach(function (c) { c.classList.remove('is-selected') })
        chip.classList.add('is-selected')
        if (budgetInput) budgetInput.value = chip.getAttribute('data-val')
      })
    })

    // Quick WhatsApp send
    var waBtn = document.getElementById('form-wa-btn')
    if (waBtn) {
      waBtn.addEventListener('click', function () {
        var name = (document.getElementById('field-name') || {}).value || ''
        var phone = (document.getElementById('field-phone') || {}).value || ''
        // В сообщение — подписи выбранных чипсов на языке страницы, а не
        // их значения (значения всегда казахские: это ключи для базы).
        var serviceChip = form.querySelector('#form-service-chips .chip.is-selected')
        var budgetChip = form.querySelector('#form-budget-chips .chip.is-selected')
        var service = serviceChip ? serviceChip.textContent.trim() : ((serviceInput || {}).value || '')
        var budget = budgetChip ? budgetChip.textContent.trim() : ((budgetInput || {}).value || '')
        var task = (document.getElementById('field-task') || {}).value || ''

        var text = t('wa_form_intro') + '\n'
        if (name) text += '• ' + t('wa_name') + ': ' + name + '\n'
        if (phone) text += '• ' + t('wa_phone') + ': ' + phone + '\n'
        if (service) text += '• ' + t('wa_service') + ': ' + service + '\n'
        if (budget) text += '• ' + t('wa_budget') + ': ' + budget + '\n'
        if (task) text += '• ' + t('wa_task') + ': ' + task + '\n'

        window.open('https://wa.me/77789997179?text=' + encodeURIComponent(text), '_blank')
      })
    }

    // Отправка заявки. Без JS форма уходит обычным POST и сервер
    // возвращает страницу с ошибками; здесь то же самое, но без перезагрузки.
    var submitBtn = document.getElementById('form-submit-btn')
    var statusEl = document.getElementById('form-status')
    var tokenMeta = document.querySelector('meta[name="csrf-token"]')

    function setStatus(text, kind) {
      if (!statusEl) return
      statusEl.textContent = text
      statusEl.classList.toggle('is-success', kind === 'success')
      statusEl.classList.toggle('is-error', kind === 'error')
    }

    function clearErrors() {
      form.querySelectorAll('.field.is-invalid').forEach(function (f) { f.classList.remove('is-invalid') })
      form.querySelectorAll('.field-error').forEach(function (e) { e.textContent = '' })
    }

    function showErrors(errors) {
      var firstField = null
      Object.keys(errors).forEach(function (key) {
        // addons.0 → addons: ошибки вложенных полей показываем у общего.
        var name = key.split('.')[0]
        var errorEl = document.getElementById('error-' + name)
        if (!errorEl) return
        errorEl.textContent = errors[key][0]
        var field = errorEl.closest('.field')
        if (field) {
          field.classList.add('is-invalid')
          if (!firstField) firstField = field.querySelector('input, textarea')
        }
      })
      if (firstField) firstField.focus()
    }

    form.addEventListener('submit', function (event) {
      if (!window.fetch || !window.FormData) return
      event.preventDefault()

      clearErrors()
      setStatus('', null)
      if (submitBtn) {
        submitBtn.disabled = true
        submitBtn.setAttribute('aria-busy', 'true')
      }

      fetch(form.action, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': tokenMeta ? tokenMeta.getAttribute('content') : ''
        },
        body: new FormData(form)
      }).then(function (response) {
        return response.json().catch(function () { return {} }).then(function (data) {
          if (response.ok) {
            setStatus(data.message || t('sent'), 'success')
            form.querySelectorAll('.field input, .field textarea').forEach(function (el) { el.value = '' })
            var typeInput = document.getElementById('form-calc-type')
            var expressInput = document.getElementById('form-calc-express')
            var addonsBox = document.getElementById('form-calc-addons')
            if (typeInput) typeInput.value = ''
            if (expressInput) expressInput.value = '0'
            if (addonsBox) addonsBox.innerHTML = ''
          } else if (response.status === 422) {
            showErrors(data.errors || {})
            setStatus(t('check_fields'), 'error')
          } else if (response.status === 429) {
            setStatus(t('too_many'), 'error')
          } else if (response.status === 419) {
            setStatus(t('expired'), 'error')
          } else {
            setStatus(t('server_error'), 'error')
          }
        })
      }).catch(function () {
        setStatus(t('network_error'), 'error')
      }).then(function () {
        if (submitBtn) {
          submitBtn.disabled = false
          submitBtn.removeAttribute('aria-busy')
        }
      })
    })
  }

  initTheme()
  initHeadline()
  initWordScroll()
  initProgress()
  initShotLight()
  initReveal()
  initHeader()
  initCalculator()
  initTilt()
  initCounters()
  initLeadForm()
})()


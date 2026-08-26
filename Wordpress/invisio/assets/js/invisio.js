(function () {
  var openBtn = document.getElementById('menu-open');
  var drawer = document.getElementById('nav-drawer');
  var scrim = document.getElementById('scrim');

  function closeDrawer() {
    if (drawer) drawer.classList.remove('open');
    if (scrim) scrim.classList.remove('open');
  }

  function openDrawer() {
    if (drawer) drawer.classList.add('open');
    if (scrim) scrim.classList.add('open');
  }

  if (openBtn) openBtn.addEventListener('click', openDrawer);
  if (scrim) scrim.addEventListener('click', closeDrawer);
  if (drawer) {
    drawer.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', closeDrawer);
    });
  }

  var navDropdowns = document.querySelectorAll('.nav-item--has-dropdown');
  navDropdowns.forEach(function (item) {
    var trigger = item.querySelector(':scope > .nav-trigger');
    if (!trigger) return;

    trigger.addEventListener('click', function (e) {
      e.stopPropagation();
      var isOpen = item.classList.contains('is-open');
      navDropdowns.forEach(function (other) {
        if (other !== item) other.classList.remove('is-open');
      });
      item.classList.toggle('is-open', !isOpen);
      trigger.setAttribute('aria-expanded', !isOpen ? 'true' : 'false');
    });
  });

  document.addEventListener('click', function () {
    navDropdowns.forEach(function (item) {
      item.classList.remove('is-open');
      var trigger = item.querySelector(':scope > .nav-trigger');
      if (trigger) trigger.setAttribute('aria-expanded', 'false');
    });
  });

  document.querySelectorAll('.nav-item--has-dropdown .nav-dropdown').forEach(function (menu) {
    menu.addEventListener('click', function (e) {
      e.stopPropagation();
    });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      navDropdowns.forEach(function (item) {
        item.classList.remove('is-open');
        var trigger = item.querySelector(':scope > .nav-trigger');
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
      });
    }
  });

  var grid = document.getElementById('team-grid');
  var button = document.getElementById('team-load-more');
  if (grid && button) {
    var cards = Array.from(grid.querySelectorAll('.team-card'));
    var batchSize = 3;
    var shown = cards.filter(function (c) {
      return !c.classList.contains('is-hidden');
    }).length;

    function updateBtn() {
      if (shown >= cards.length) button.hidden = true;
    }

    button.addEventListener('click', function () {
      var next = Math.min(shown + batchSize, cards.length);
      for (var i = shown; i < next; i++) cards[i].classList.remove('is-hidden');
      shown = next;
      updateBtn();
    });

    updateBtn();
  }

  var quoteCarousel = document.getElementById('quote-carousel');
  var quoteTrack = document.getElementById('quote-track');
  if (quoteCarousel && quoteTrack) {
    var quoteSlides = Array.from(quoteCarousel.querySelectorAll('.quote-slide'));
    var quoteDots = Array.from(quoteCarousel.querySelectorAll('.quote-dot'));
    var quoteIndex = 0;
    var quoteTimer;
    var quoteInterval = 6000;
    var motionOk = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function goToQuote(i) {
      quoteIndex = (i + quoteSlides.length) % quoteSlides.length;
      quoteTrack.style.transform = 'translateX(-' + (quoteIndex * 100) + '%)';
      quoteSlides.forEach(function (slide, j) {
        slide.setAttribute('aria-hidden', j !== quoteIndex ? 'true' : 'false');
      });
      quoteDots.forEach(function (dot, j) {
        dot.classList.toggle('is-active', j === quoteIndex);
        dot.setAttribute('aria-selected', j === quoteIndex ? 'true' : 'false');
      });
    }

    function startQuoteTimer() {
      if (!motionOk) return;
      stopQuoteTimer();
      quoteTimer = setInterval(function () {
        goToQuote(quoteIndex + 1);
      }, quoteInterval);
    }

    function stopQuoteTimer() {
      clearInterval(quoteTimer);
    }

    quoteDots.forEach(function (dot) {
      dot.addEventListener('click', function () {
        goToQuote(parseInt(dot.getAttribute('data-index'), 10));
        startQuoteTimer();
      });
    });

    quoteCarousel.addEventListener('mouseenter', stopQuoteTimer);
    quoteCarousel.addEventListener('mouseleave', startQuoteTimer);
    quoteCarousel.addEventListener('focusin', stopQuoteTimer);
    quoteCarousel.addEventListener('focusout', startQuoteTimer);

    goToQuote(0);
    startQuoteTimer();
  }
})();

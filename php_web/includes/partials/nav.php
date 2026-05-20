<?php /** @var array<int, array{href: string, label: string}> $navLinks */ ?>
<header class="px-6 py-4 sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-ink/8">
  <div class="w-full max-w-[1312px] mx-auto flex items-center justify-between gap-6 relative">
    <a class="flex items-center gap-3 shrink-0 text-ink relative z-30" href="#top">
      <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-berry-100 p-1.5">
        <img src="<?= h(asset('images/Indian_Institute_of_Technology_Bombay_Logo.svg.png')) ?>" alt="Indian Institute of Technology Bombay" width="40" height="40" class="h-full w-full object-contain" loading="eager" decoding="async" />
      </span>
      <span class="flex flex-col leading-tight">
        <span class="headline-sm">IIT Bombay</span>
        <span class="eyebrow text-berry-600">AI · Geosciences</span>
      </span>
    </a>
    <nav class="hidden md:flex gap-8 items-center absolute left-1/2 -translate-x-1/2">
      <?php foreach ($navLinks as $link): ?>
        <a class="eyebrow text-muted hover:text-berry-600 transition-colors py-2" href="<?= h($link['href']) ?>"><?= h($link['label']) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="hidden md:block relative z-30">
      <a class="btn-nav" href="#register">
        Register
        <svg viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <path d="M1 6h21M17.5 1.5L22 6l-4.5 4.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
    </div>
    <button type="button" class="hamburger md:hidden relative z-30" aria-label="Open menu" aria-controls="mobile-nav" aria-expanded="false" data-menu-toggle>
      <span class="bar bar-top"></span>
      <span class="bar bar-bottom"></span>
    </button>
  </div>
</header>

<nav id="mobile-nav" class="mobile-nav" data-mobile-nav data-open="false" aria-label="Mobile">
  <div class="mobile-nav-links">
    <?php foreach ($navLinks as $link): ?>
      <a class="mobile-nav-link" href="<?= h($link['href']) ?>" data-mobile-link>
        <span><?= h($link['label']) ?></span>
      </a>
    <?php endforeach; ?>
  </div>
  <a class="btn btn-dark btn-arrow mobile-nav-cta" href="#register" data-mobile-link>
    Register for the workshop
    <svg viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
      <path d="M1 6h21M17.5 1.5L22 6l-4.5 4.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
  </a>
</nav>

<script>
(function () {
  var btn  = document.querySelector('[data-menu-toggle]');
  var menu = document.querySelector('[data-mobile-nav]');
  if (!btn || !menu) return;

  function setOpen(open) {
    btn.setAttribute('aria-expanded', String(open));
    btn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    menu.setAttribute('data-open', String(open));
    document.body.classList.toggle('menu-open', open);
  }

  btn.addEventListener('click', function () {
    setOpen(btn.getAttribute('aria-expanded') !== 'true');
  });

  menu.querySelectorAll('[data-mobile-link]').forEach(function (a) {
    a.addEventListener('click', function () { setOpen(false); });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') setOpen(false);
  });
})();
</script>

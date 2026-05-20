<?php /** @var array $event */ ?>
<section id="top" class="relative overflow-hidden bg-white text-ink">
  <div class="hero-grid-bg"></div>
  <div class="relative w-full max-w-[1312px] mx-auto px-6 pt-16 pb-24 sm:pt-24 sm:pb-32">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

      <div class="lg:col-span-7 flex flex-col gap-8">
        <span class="pill self-start">
          <span class="dot"></span>
          <?= h($event['eyebrow']) ?>
        </span>
        <h1 class="display-2xl">
          Mineral Exploration in the
          <span class="text-berry-500">Age of AI</span>
        </h1>
        <p class="body-lg text-muted max-w-[640px]"><?= h($event['tagline']) ?></p>
        <div class="flex flex-col items-start sm:flex-row sm:items-center gap-5 sm:gap-8 pt-2">
          <a href="#register" class="btn btn-dark btn-arrow">
            Request invite
            <svg viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <path d="M1 6h21M17.5 1.5L22 6l-4.5 4.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
          <a href="#schedule" class="link-arrow">
            View schedule
            <svg viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <path d="M1 6h21M17.5 1.5L22 6l-4.5 4.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
        </div>
        <div class="grid grid-cols-3 gap-6 sm:gap-12 pt-8 mt-4 border-t border-ink/10">
          <div class="flex flex-col gap-1">
            <p class="display-md text-berry-700">01</p>
            <p class="eyebrow text-muted">Day</p>
          </div>
          <div class="flex flex-col gap-1">
            <p class="display-md text-berry-700">08</p>
            <p class="eyebrow text-muted">Themes</p>
          </div>
          <div class="flex flex-col gap-1">
            <p class="display-md text-berry-700">∞</p>
            <p class="eyebrow text-muted">Conversations</p>
          </div>
        </div>
      </div>

      <aside class="lg:col-span-5">
        <div class="bg-berry-900 text-white p-8 sm:p-10 flex flex-col gap-12 shadow-card relative overflow-hidden">
          <img src="<?= h(asset('images/hero_bg.png')) ?>" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover opacity-25" />
          <div class="absolute inset-0" style="background: linear-gradient(160deg, rgba(10,36,59,0.95) 0%, rgba(20,75,125,0.80) 100%);"></div>

          <div class="relative flex flex-col gap-5">
            <span class="pill pill-dark self-start">
              <span class="dot"></span>
              Save the date
            </span>
            <div class="flex flex-col gap-2 pt-2">
              <p class="display-lg text-white leading-none" style="line-height: 1;">29 May 2026</p>
              <p class="eyebrow text-white/60">Friday · 09:00 AM IST</p>
            </div>
            <p class="body-md text-white/70 max-w-[360px]">Indian Institute of Technology Bombay<br/>Mumbai, India</p>
          </div>

          <div class="relative pt-10 border-t border-white/15">
            <p class="eyebrow text-lemon-300 mb-6">Begins in</p>
            <div class="grid grid-cols-4 gap-3 sm:gap-4" data-countdown>
              <?php foreach (['days', 'hours', 'minutes', 'seconds'] as $unit): ?>
                <div class="flex flex-col gap-2">
                  <span class="font-mono text-3xl sm:text-4xl font-medium tabular-nums text-white leading-none" data-cd="<?= h($unit) ?>">--</span>
                  <span class="font-mono text-xs uppercase tracking-[0.25em] text-white/50"><?= h($unit) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </aside>

    </div>
  </div>
</section>

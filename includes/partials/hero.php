<?php /** @var string $theme */ /** @var array $event */ ?>
<section id="top" class="relative min-h-[88vh] flex items-center overflow-hidden bg-silver text-black">
  <img src="<?= h(asset('images/hero_bg.png')) ?>" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover opacity-30" />
  <div class="absolute inset-0 bg-gradient-to-r from-silver via-silver/90 to-silver/70"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-silver via-transparent to-silver/60"></div>
  <div class="relative w-full max-w-[1312px] mx-auto px-6 py-24 sm:py-32">
    <div class="flex flex-col gap-7 max-w-[860px]">
      <p class="eyebrow text-kiwi-800 flex items-center gap-3">
        <span class="size-1.5 rounded-full bg-kiwi-700"></span>
        <?= h($event['eyebrow']) ?>
      </p>
      <h1 class="display-2xl"><?= h($event['title']) ?></h1>
      <p class="headline-md text-black/90 max-w-prose"><?= h($event['subtitle']) ?></p>
      <p class="body-lg text-haze max-w-prose"><?= h($event['tagline']) ?></p>
      <div class="font-mono text-sm tracking-wide text-haze flex flex-wrap items-center gap-x-4 gap-y-1">
        <span><?= h($event['dateLabel']) ?></span>
      </div>
      <div class="flex flex-col sm:flex-row sm:items-center gap-4 mt-2">
        <a href="#about" class="group text-sm font-mono uppercase rounded-[24px] hover:rounded-none flex items-center justify-center transition-all duration-300 ease-out hover:scale-102 active:scale-[0.98] relative hover:pl-8 px-7 py-3.5 bg-kiwi-700 text-white">
          <span class="w-2 h-2 absolute left-4 opacity-0 transition-all duration-300 ease-out group-hover:opacity-100 bg-white"></span>
          About the Workshop
        </a>
        <a href="#schedule" class="text-sm font-mono uppercase tracking-wide text-black/70 hover:text-kiwi-800 transition-colors py-3.5 sm:px-2">View schedule →</a>
      </div>
      <div class="mt-8 pt-7 border-t border-black/12">
        <p class="font-mono text-[10px] tracking-[0.25em] uppercase text-haze mb-4">Workshop begins in</p>
        <div class="flex items-end gap-6 sm:gap-9" data-countdown>
          <?php foreach (['days', 'hours', 'minutes', 'seconds'] as $unit): ?>
            <div class="flex flex-col gap-1.5">
              <span class="font-mono text-3xl sm:text-5xl font-medium tabular-nums text-black leading-none" data-cd="<?= h($unit) ?>">--</span>
              <span class="font-mono text-[10px] tracking-[0.25em] uppercase text-haze"><?= h($unit) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

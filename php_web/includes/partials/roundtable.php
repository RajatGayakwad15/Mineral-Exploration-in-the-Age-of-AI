<?php /** @var array $roundtable */ ?>
<section id="roundtable" class="px-6 py-20 sm:py-32 bg-berry-900 text-white relative overflow-hidden">
  <div class="absolute inset-0 opacity-30" aria-hidden="true">
    <div class="hero-grid-bg" style="opacity: 0.4;"></div>
  </div>
  <div class="relative max-w-[1312px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
    <div class="lg:col-span-6 flex flex-col gap-8">
      <div class="flex flex-col gap-4 sm:gap-6">
        <div class="flex items-center gap-3">
          <span class="h-px w-8 bg-lemon-300"></span>
          <p class="eyebrow text-lemon-300"><?= h($roundtable['eyebrow']) ?></p>
        </div>
        <h2 class="display-xl max-w-[840px]"><?= h($roundtable['title']) ?></h2>
      </div>
      <div class="flex flex-col gap-6">
        <?php foreach ($roundtable['paragraphs'] as $p): ?>
          <p class="body-lg text-white/80"><?= h($p) ?></p>
        <?php endforeach; ?>
      </div>
      <div class="flex flex-wrap gap-3 pt-2">
        <span class="pill pill-dark"><span class="dot"></span>Academia</span>
        <span class="pill pill-dark"><span class="dot"></span>Government</span>
        <span class="pill pill-dark"><span class="dot"></span>Industry</span>
        <span class="pill pill-dark"><span class="dot"></span>International</span>
      </div>
    </div>
    <div class="lg:col-span-6">
      <div class="relative">
        <div class="absolute inset-0 bg-lemon-300" style="transform: translate(16px, 16px);"></div>
        <img src="<?= h(asset('images/image4.png')) ?>" alt="Collaborative roundtable discussion on global AI-driven mineral exploration" class="relative w-full aspect-[4/3] object-cover" loading="lazy" />
      </div>
    </div>
  </div>
</section>

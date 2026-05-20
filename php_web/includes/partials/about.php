<?php /** @var array $overview */ /** @var array $purpose */ ?>
<section id="about" class="px-6 py-20 sm:py-32 bg-beige text-ink">
  <div class="max-w-[1312px] mx-auto flex flex-col gap-20 sm:gap-32">

    <article class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
      <div class="lg:col-span-7 flex flex-col gap-8">
        <div class="flex flex-col gap-4 sm:gap-6">
          <div class="flex items-center gap-3">
            <span class="h-px w-8 bg-berry-500"></span>
            <p class="eyebrow text-berry-600"><?= h($overview['eyebrow']) ?></p>
          </div>
          <h2 class="display-xl max-w-[840px]"><?= h($overview['title']) ?></h2>
        </div>
        <div class="flex flex-col gap-6">
          <?php foreach ($overview['paragraphs'] as $p): ?>
            <p class="body-lg text-muted"><?= h($p) ?></p>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="lg:col-span-5">
        <div class="relative">
          <div class="absolute inset-0 translate-x-4 translate-y-4 bg-berry-500" style="transform: translate(16px, 16px);"></div>
          <img src="<?= h(asset('images/image2.png')) ?>" alt="Digital 3D geological model for AI-driven mineral exploration" class="relative w-full aspect-[4/3] object-cover" loading="lazy" />
        </div>
      </div>
    </article>

    <article class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
      <div class="lg:col-span-7 lg:order-last flex flex-col gap-8">
        <div class="flex flex-col gap-4 sm:gap-6">
          <div class="flex items-center gap-3">
            <span class="h-px w-8 bg-berry-500"></span>
            <p class="eyebrow text-berry-600"><?= h($purpose['eyebrow']) ?></p>
          </div>
          <h2 class="display-lg max-w-[840px]"><?= h($purpose['title']) ?></h2>
        </div>
        <div class="flex flex-col gap-6">
          <?php foreach ($purpose['paragraphs'] as $p): ?>
            <p class="body-lg text-muted"><?= h($p) ?></p>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="lg:col-span-5 lg:order-first">
        <div class="relative">
          <div class="absolute inset-0 bg-lemon-300" style="transform: translate(-16px, 16px);"></div>
          <img src="<?= h(asset('images/image1.png')) ?>" alt="Open-pit mining integrated with AI and data-driven exploration" class="relative w-full aspect-[4/3] object-cover" loading="lazy" />
        </div>
      </div>
    </article>

  </div>
</section>

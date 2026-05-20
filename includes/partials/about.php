<?php /** @var array $overview */ /** @var array $purpose */ ?>
<section id="about" class="px-6 py-20 sm:py-32 bg-silver-light text-black">
  <div class="max-w-[1312px] mx-auto flex flex-col gap-16 sm:gap-20">
    <article class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
      <div class="lg:col-span-7 flex flex-col gap-8 sm:gap-10">
        <div class="flex flex-col gap-4 sm:gap-6">
          <p class="eyebrow text-kiwi-700"><?= h($overview['eyebrow']) ?></p>
          <h2 class="display-xl max-w-[840px]"><?= h($overview['title']) ?></h2>
        </div>
        <div class="flex flex-col gap-6">
          <?php foreach ($overview['paragraphs'] as $p): ?>
            <p class="body-lg text-haze"><?= h($p) ?></p>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="lg:col-span-5 border border-black/10">
        <img src="<?= h(asset('images/image2.png')) ?>" alt="Digital 3D geological model for AI-driven mineral exploration" class="w-full aspect-[4/3] object-cover" loading="lazy" />
      </div>
    </article>
    <hr class="border-t border-black/10" />
    <article class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
      <div class="lg:col-span-7 flex flex-col gap-8 sm:gap-10">
        <div class="flex flex-col gap-4 sm:gap-6">
          <p class="eyebrow text-kiwi-700"><?= h($purpose['eyebrow']) ?></p>
          <h2 class="display-lg max-w-[840px]"><?= h($purpose['title']) ?></h2>
        </div>
        <div class="flex flex-col gap-6">
          <?php foreach ($purpose['paragraphs'] as $p): ?>
            <p class="body-lg text-haze"><?= h($p) ?></p>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="lg:col-span-5 border border-black/10">
        <img src="<?= h(asset('images/image1.png')) ?>" alt="Open-pit mining integrated with AI and data-driven exploration" class="w-full aspect-[4/3] object-cover" loading="lazy" />
      </div>
    </article>
  </div>
</section>

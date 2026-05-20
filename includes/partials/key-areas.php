<?php /** @var array $keyAreas */ ?>
<section id="discussion" class="px-6 py-20 sm:py-32 bg-silver text-black">
  <div class="max-w-[1312px] mx-auto flex flex-col gap-10 sm:gap-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-end">
      <div class="lg:col-span-5 flex flex-col gap-4 sm:gap-6">
        <p class="eyebrow text-kiwi-700"><?= h($keyAreas['eyebrow']) ?></p>
        <h2 class="display-xl"><?= h($keyAreas['title']) ?></h2>
      </div>
      <div class="lg:col-span-7 border border-black/10">
        <img src="<?= h(asset('images/image3.png')) ?>" alt="Drone and satellite geospatial mapping for mineral exploration" class="w-full aspect-[21/9] object-cover" loading="lazy" />
      </div>
    </div>
    <div class="p-5 sm:p-6 lg:p-8 bg-white/50 border border-black/10">
      <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
        <?php foreach ($keyAreas['items'] as $item): ?>
          <li class="flex gap-3">
            <span class="shrink-0 mt-2 size-1.5 bg-kiwi-700"></span>
            <span class="body-md text-haze"><?= h($item) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

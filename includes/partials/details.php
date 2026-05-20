<?php /** @var array $event */ /** @var array $outcomes */ ?>
<section id="details" class="px-6 py-20 sm:py-32 bg-silver text-black">
  <div class="max-w-[1312px] mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16">
    <div class="flex flex-col gap-8">
      <div class="flex flex-col gap-4 sm:gap-6">
        <p class="eyebrow text-kiwi-700">Venue &amp; Date</p>
        <h2 class="display-lg">Workshop details</h2>
      </div>
      <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-1">
          <p class="headline-sm">Date</p>
          <p class="body-lg text-haze"><?= h($event['dateShort']) ?></p>
        </div>
        <div class="flex flex-col gap-1">
          <p class="headline-sm">Venue</p>
          <p class="body-lg text-haze"><?= h($event['venue']) ?></p>
          <p class="body-md text-haze"><?= h($event['venueDetail']) ?></p>
        </div>
      </div>
    </div>
    <div class="flex flex-col gap-6 p-5 sm:p-6 lg:p-8 bg-white/50 border border-black/10">
      <p class="eyebrow text-kiwi-700"><?= h($outcomes['eyebrow']) ?></p>
      <h3 class="headline-md"><?= h($outcomes['title']) ?></h3>
      <ul class="flex flex-col gap-3">
        <?php foreach ($outcomes['items'] as $item): ?>
          <li class="flex gap-3">
            <span class="shrink-0 mt-2 size-1.5 bg-kiwi-700"></span>
            <span class="body-md text-haze"><?= h($item) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

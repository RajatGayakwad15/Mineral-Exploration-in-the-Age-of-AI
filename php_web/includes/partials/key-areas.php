<?php /** @var array $keyAreas */ ?>
<section id="discussion" class="px-6 py-20 sm:py-32 bg-white text-ink">
  <div class="max-w-[1312px] mx-auto flex flex-col gap-12 sm:gap-16">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-end">
      <div class="lg:col-span-7 flex flex-col gap-4 sm:gap-6">
        <div class="flex items-center gap-3">
          <span class="h-px w-8 bg-berry-500"></span>
          <p class="eyebrow text-berry-600"><?= h($keyAreas['eyebrow']) ?></p>
        </div>
        <h2 class="display-xl max-w-[840px]"><?= h($keyAreas['title']) ?></h2>
      </div>
      <div class="lg:col-span-5 flex">
        <p class="body-lg text-muted">Eight themes anchor the day, spanning the technologies, data systems, and partnerships that will define the next decade of exploration.</p>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
      <?php foreach ($keyAreas['items'] as $idx => $item):
        $n = str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
        $variant = $idx % 4;
        $cls = 'theme-card';
        if ($variant === 1) $cls .= ' alt';
        elseif ($variant === 3) $cls .= ' dark';
      ?>
        <article class="<?= h($cls) ?>">
          <p class="num"><?= h($n) ?> / 08</p>
          <p class="title"><?= h($item) ?></p>
        </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>

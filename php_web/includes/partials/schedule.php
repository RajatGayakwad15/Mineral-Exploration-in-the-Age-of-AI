<?php /** @var array $schedule */ ?>
<section id="schedule" class="px-6 py-20 sm:py-32 bg-beige text-ink">
  <div class="max-w-[1100px] mx-auto flex flex-col gap-12 sm:gap-16">

    <div class="flex flex-col gap-4 sm:gap-6">
      <div class="flex items-center gap-3">
        <span class="h-px w-8 bg-berry-500"></span>
        <p class="eyebrow text-berry-600"><?= h($schedule['eyebrow']) ?></p>
      </div>
      <h2 class="display-xl max-w-[840px]">A day shaped by dialogue.</h2>
      <p class="body-lg text-muted max-w-[640px] mt-2">Talks, panels, and a long-form roundtable, built around the people in the room.</p>
      <div class="flex flex-wrap gap-x-6 gap-y-2 mt-4">
        <p class="eyebrow text-muted">↳ <?= h($schedule['date']) ?></p>
        <p class="eyebrow text-muted">↳ <?= h($schedule['venue']) ?></p>
      </div>
    </div>

    <div class="timeline">
      <?php foreach ($schedule['items'] as $idx => $item):
        $featured = !empty($item['featured']);
        $isBreak = stripos($item['title'], 'tea') !== false
                || stripos($item['title'], 'lunch') !== false
                || stripos($item['title'], 'networking') === 0;
        $cls = 'timeline-item';
        if ($featured) $cls .= ' featured';
        elseif ($isBreak) $cls .= ' break';
      ?>
        <div class="<?= h($cls) ?>">
          <div class="timeline-time"><?= h($item['time']) ?></div>
          <div class="flex flex-col gap-2">
            <p class="timeline-title"><?= h($item['title']) ?></p>
            <?php if (!empty($item['theme'])): ?>
              <p class="timeline-meta"><span class="font-semibold text-ink">Theme · </span><?= h($item['theme']) ?></p>
            <?php endif; ?>
            <?php if (!empty($item['speaker'])): ?>
              <p class="timeline-meta"><span class="font-semibold text-ink">Speaker · </span><?= h($item['speaker']) ?></p>
            <?php endif; ?>
            <?php if (!empty($item['description'])): ?>
              <p class="timeline-meta"><?= h($item['description']) ?></p>
            <?php endif; ?>
            <?php if (!empty($item['bullets'])): ?>
              <ul class="flex flex-col gap-1.5 list-none mt-1">
                <?php foreach ($item['bullets'] as $bullet): ?>
                  <li class="flex gap-3 timeline-meta">
                    <span class="shrink-0 mt-2 size-1.5 bg-berry-500"></span>
                    <span><?= h($bullet) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

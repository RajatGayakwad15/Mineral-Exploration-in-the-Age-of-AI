<?php /** @var array $schedule */ ?>
<section id="schedule" class="px-6 py-20 sm:py-32 bg-silver text-black">
  <div class="max-w-[1312px] mx-auto flex flex-col gap-10 sm:gap-12">
    <div class="flex flex-col gap-4 sm:gap-6">
      <p class="eyebrow text-kiwi-700"><?= h($schedule['eyebrow']) ?></p>
      <h2 class="display-xl"><?= h($schedule['title']) ?></h2>
      <p class="font-mono text-sm tracking-wide text-haze"><?= h($schedule['date']) ?> · <?= h($schedule['venue']) ?></p>
    </div>
    <div class="overflow-x-auto border border-black/15">
      <table class="w-full min-w-[640px] border-collapse text-left">
        <thead>
          <tr class="bg-kiwi-700 text-white">
            <th scope="col" class="eyebrow px-4 py-4 sm:px-6 sm:py-5 w-[28%] sm:w-[22%] align-top">Time</th>
            <th scope="col" class="eyebrow px-4 py-4 sm:px-6 sm:py-5 w-[32%] sm:w-[28%] align-top">Session</th>
            <th scope="col" class="eyebrow px-4 py-4 sm:px-6 sm:py-5 align-top">Details</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($schedule['items'] as $idx => $item): ?>
            <?php
            $featured = !empty($item['featured']);
            $rowClass = 'border-t border-black/10';
            if ($featured) {
                $rowClass .= ' bg-white/60';
            } elseif ($idx % 2 === 1) {
                $rowClass .= ' bg-white/40';
            }
            ?>
            <tr class="<?= h($rowClass) ?>">
              <td class="font-mono text-sm px-4 py-4 sm:px-6 sm:py-5 align-top whitespace-nowrap text-kiwi-800"><?= h($item['time']) ?></td>
              <td class="px-4 py-4 sm:px-6 sm:py-5 align-top">
                <p class="<?= $featured ? 'headline-md' : 'headline-sm' ?>"><?= h($item['title']) ?></p>
                <?php if (!empty($item['theme'])): ?>
                  <p class="body-sm mt-2 text-haze"><span class="font-medium text-inherit">Theme:</span> <?= h($item['theme']) ?></p>
                <?php endif; ?>
                <?php if (!empty($item['speaker'])): ?>
                  <p class="body-sm mt-1 text-haze"><?= h($item['speaker']) ?></p>
                <?php endif; ?>
              </td>
              <td class="px-4 py-4 sm:px-6 sm:py-5 align-top body-md text-haze">
                <?php if (!empty($item['description'])): ?>
                  <p class="mb-2"><?= h($item['description']) ?></p>
                <?php endif; ?>
                <?php if (!empty($item['bullets'])): ?>
                  <ul class="flex flex-col gap-1.5 list-disc pl-4">
                    <?php foreach ($item['bullets'] as $bullet): ?>
                      <li><?= h($bullet) ?></li>
                    <?php endforeach; ?>
                  </ul>
                <?php elseif (empty($item['description']) && empty($item['theme']) && empty($item['speaker'])): ?>
                  <span class="opacity-50">—</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

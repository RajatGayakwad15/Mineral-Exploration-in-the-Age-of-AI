<?php /** @var array $event */ /** @var array $outcomes */ ?>
<section id="details" class="px-6 py-20 sm:py-32 bg-white text-ink">
  <div class="max-w-[1312px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">

    <article class="lg:col-span-5 flex flex-col gap-8 p-8 sm:p-10 bg-beige border border-ink/8">
      <div class="flex flex-col gap-4">
        <div class="flex items-center gap-3">
          <span class="h-px w-8 bg-berry-500"></span>
          <p class="eyebrow text-berry-600">Venue &amp; Date</p>
        </div>
        <h2 class="display-lg">Workshop details</h2>
      </div>
      <div class="flex flex-col gap-6 mt-2">
        <div class="flex items-start gap-5">
          <div class="size-12 shrink-0 flex items-center justify-center bg-berry-900 text-white">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter"><rect x="3" y="5" width="18" height="16"/><path d="M3 9h18M8 3v4M16 3v4"/></svg>
          </div>
          <div class="flex flex-col gap-1">
            <p class="eyebrow text-muted">Date</p>
            <p class="headline-md"><?= h($event['dateShort']) ?></p>
            <p class="body-md text-muted">09:00 AM to 05:00 PM IST</p>
          </div>
        </div>
        <hr class="border-t border-ink/10" />
        <div class="flex items-start gap-5">
          <div class="size-12 shrink-0 flex items-center justify-center bg-berry-900 text-white">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter"><path d="M12 22s-7-7.58-7-13a7 7 0 0 1 14 0c0 5.42-7 13-7 13Z"/><circle cx="12" cy="9" r="2.5"/></svg>
          </div>
          <div class="flex flex-col gap-1">
            <p class="eyebrow text-muted">Venue</p>
            <p class="headline-md"><?= h($event['venue']) ?></p>
            <p class="body-md text-muted"><?= h($event['venueDetail']) ?></p>
          </div>
        </div>
      </div>
      <div class="mt-auto pt-8 border-t border-ink/10 flex flex-col gap-5">
        <p class="eyebrow text-muted">Interested in attending?</p>
        <div class="flex flex-col gap-4 items-start">
          <a href="#register" class="link-arrow">
            Apply for an invite
            <svg viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <path d="M1 6h21M17.5 1.5L22 6l-4.5 4.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
          <a href="https://maps.google.com/?q=IIT+Bombay+Mumbai" target="_blank" rel="noopener" class="link-arrow">
            Open in maps
            <svg viewBox="0 0 24 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <path d="M1 6h21M17.5 1.5L22 6l-4.5 4.5" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
        </div>
      </div>
    </article>

    <article class="lg:col-span-7 flex flex-col gap-6 p-8 sm:p-10 bg-berry-900 text-white">
      <div class="flex items-center gap-3">
        <span class="h-px w-8 bg-lemon-300"></span>
        <p class="eyebrow text-lemon-300"><?= h($outcomes['eyebrow']) ?></p>
      </div>
      <h3 class="display-md text-white"><?= h($outcomes['title']) ?></h3>
      <ul class="flex flex-col gap-1 mt-4">
        <?php foreach ($outcomes['items'] as $idx => $item):
          $n = str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
        ?>
          <li class="grid items-baseline gap-4 py-4 border-t border-white/10" style="grid-template-columns: 56px 1fr;">
            <span class="font-mono text-sm text-lemon-300 tracking-wider"><?= h($n) ?></span>
            <span class="body-lg text-white/80"><?= h($item) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </article>

  </div>
</section>

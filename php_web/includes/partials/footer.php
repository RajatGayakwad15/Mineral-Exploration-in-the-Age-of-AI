<?php /** @var array $contact */ /** @var array<int, array{href: string, label: string}> $navLinks */ /** @var array $event */ ?>
<footer class="px-6 pt-20 pb-8 bg-berry-900 text-white">
  <div class="w-full max-w-[1312px] mx-auto flex flex-col gap-16">

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-12 md:gap-8">
      <div class="md:col-span-5 flex flex-col gap-5">
        <a class="flex items-center gap-3 text-white" href="#top">
          <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-white p-1.5">
            <img src="<?= h(asset('images/Indian_Institute_of_Technology_Bombay_Logo.svg.png')) ?>" alt="IIT Bombay" class="h-full w-full object-contain" loading="lazy" />
          </span>
          <span class="flex flex-col leading-tight">
            <span class="headline-md text-white">IIT Bombay</span>
            <span class="eyebrow text-lemon-300">AI · Geosciences</span>
          </span>
        </a>
        <p class="body-md text-white/60 max-w-[360px]">An invite-only convening on the future of intelligent mineral exploration · 29 May 2026.</p>
      </div>

      <nav class="md:col-span-4 flex flex-col gap-5" aria-label="Footer">
        <p class="eyebrow text-white/40">Explore</p>
        <ul class="grid grid-cols-2 gap-x-6 gap-y-3">
          <?php foreach ($navLinks as $link): ?>
            <li>
              <a class="body-md text-white/80 hover:text-white transition-colors" href="<?= h($link['href']) ?>"><?= h($link['label']) ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <div class="md:col-span-3 flex flex-col gap-5">
        <p class="eyebrow text-white/40">Reach us</p>
        <div class="flex flex-col gap-2">
          <a class="body-md text-white/80 hover:text-white transition-colors" href="mailto:<?= h($contact['email']) ?>"><?= h($contact['email']) ?></a>
          <p class="body-md text-white/60"><?= h($contact['phone']) ?></p>
          <p class="body-md text-white/60 mt-2"><?= h($contact['organization']) ?><br/>Mumbai, India</p>
        </div>
      </div>
    </div>

    <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row md:justify-between gap-4">
      <p class="body-xs text-white/40">© 2026 Indian Institute of Technology Bombay · Mineral Exploration in the Age of AI</p>
    </div>
  </div>
</footer>

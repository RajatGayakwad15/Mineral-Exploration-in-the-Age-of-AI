<?php /** @var array $contact */ /** @var array<int, array{href: string, label: string}> $navLinks */ ?>
<footer class="px-6 pt-20 pb-6 mt-auto bg-silver-dark text-black">
  <div class="w-full max-w-[1312px] mx-auto flex flex-col gap-6 md:flex-row md:justify-between md:items-center">
    <div class="flex flex-col gap-1">
      <p class="headline-sm"><?= h($contact['organization']) ?></p>
      <p class="body-sm opacity-70"><?= h($contact['email']) ?></p>
    </div>
    <div class="flex flex-wrap items-center gap-6 md:gap-8">
      <?php foreach ($navLinks as $link): ?>
        <a class="text-sm uppercase tracking-wide font-mono opacity-70 hover:opacity-100" href="<?= h($link['href']) ?>"><?= h($link['label']) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
  <p class="w-full max-w-[1312px] mx-auto body-xs opacity-50 mt-10">© 2026 IIT Bombay · Mineral Exploration in the Age of AI</p>
</footer>

<?php
/** @var string $theme */
/** @var array<int, array{href: string, label: string}> $navLinks */
$c = theme_nav($theme);
?>
<header class="px-6 py-4 sticky top-0 z-20 backdrop-blur border-b <?= h($c['wrap']) ?>">
  <div class="w-full max-w-[1312px] mx-auto flex items-center justify-between relative">
    <a class="flex items-center gap-3 shrink-0 <?= h($c['brand']) ?>" href="#top">
      <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white p-1">
        <img src="<?= h(asset('images/Indian_Institute_of_Technology_Bombay_Logo.svg.png')) ?>" alt="Indian Institute of Technology Bombay" width="40" height="40" class="h-full w-full object-contain" loading="eager" decoding="async" />
      </span>
      <span class="headline-sm hidden sm:inline">IIT Bombay</span>
    </a>
    <nav class="hidden md:flex gap-10 items-center absolute left-1/2 -translate-x-1/2">
      <?php foreach ($navLinks as $link): ?>
        <a class="eyebrow py-2 <?= h($c['link']) ?>" href="<?= h($link['href']) ?>"><?= h($link['label']) ?></a>
      <?php endforeach; ?>
    </nav>
    <a class="group text-sm font-mono uppercase rounded-[24px] hover:rounded-none flex items-center justify-center transition-all duration-300 ease-out hover:scale-102 active:scale-[0.98] relative hover:pl-8 px-4 py-2 <?= h($c['btn']) ?>" href="#register">
      <span class="w-2 h-2 absolute left-4 opacity-0 transition-all duration-300 ease-out group-hover:opacity-100 <?= h($c['pixel']) ?>"></span>
      Register
    </a>
  </div>
</header>

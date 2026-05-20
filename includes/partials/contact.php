<?php /** @var array $contact */ /** @var array $participation */ ?>
<section id="contact" class="px-6 py-20 sm:py-32 bg-silver-light text-black">
  <div class="max-w-[1312px] mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16">
    <div class="flex flex-col gap-6">
      <div class="flex flex-col gap-4 sm:gap-6">
        <p class="eyebrow text-kiwi-700"><?= h($participation['eyebrow']) ?></p>
        <h2 class="display-xl"><?= h($participation['title']) ?></h2>
      </div>
      <?php foreach ($participation['paragraphs'] as $p): ?>
        <p class="body-lg text-haze"><?= h($p) ?></p>
      <?php endforeach; ?>
    </div>
    <div class="flex flex-col gap-6 p-5 sm:p-6 lg:p-8 bg-white/50 border border-black/10">
      <p class="eyebrow text-kiwi-700">Contact</p>
      <h3 class="headline-md">Workshop coordination</h3>
      <div class="flex flex-col gap-4 body-md text-haze">
        <p><?= h($contact['coordinator']) ?></p>
        <p><?= h($contact['department']) ?></p>
        <p class="headline-sm text-inherit"><?= h($contact['organization']) ?></p>
        <p>Email: <a class="underline hover:opacity-80" href="mailto:<?= h($contact['email']) ?>"><?= h($contact['email']) ?></a></p>
        <p>Phone: <?= h($contact['phone']) ?></p>
      </div>
    </div>
  </div>
</section>

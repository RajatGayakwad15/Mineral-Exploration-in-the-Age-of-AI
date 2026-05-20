<?php /** @var array $contact */ /** @var array $participation */ ?>
<section id="contact" class="px-6 py-20 sm:py-32 bg-white text-ink">
  <div class="max-w-[1312px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">

    <div class="lg:col-span-6 flex flex-col gap-6">
      <div class="flex flex-col gap-4 sm:gap-6">
        <div class="flex items-center gap-3">
          <span class="h-px w-8 bg-berry-500"></span>
          <p class="eyebrow text-berry-600"><?= h($participation['eyebrow']) ?></p>
        </div>
        <h2 class="display-xl"><?= h($participation['title']) ?></h2>
      </div>
      <?php foreach ($participation['paragraphs'] as $p): ?>
        <p class="body-lg text-muted"><?= h($p) ?></p>
      <?php endforeach; ?>
    </div>

    <div class="lg:col-span-6">
      <div class="flex flex-col gap-6 p-8 sm:p-10 bg-beige border border-ink/8 h-full">
        <p class="eyebrow text-berry-600">Workshop coordination</p>
        <h3 class="display-md"><?= h($contact['organization']) ?></h3>
        <hr class="border-t border-ink/10" />
        <div class="flex flex-col gap-5">
          <div class="flex flex-col gap-1">
            <p class="eyebrow text-muted">Coordinator</p>
            <p class="body-lg"><?= h($contact['coordinator']) ?></p>
            <p class="body-md text-muted"><?= h($contact['department']) ?></p>
          </div>
          <div class="flex flex-col gap-1">
            <p class="eyebrow text-muted">Email</p>
            <a class="body-lg text-berry-600 underline hover:text-berry-700 transition-colors" href="mailto:<?= h($contact['email']) ?>"><?= h($contact['email']) ?></a>
          </div>
          <div class="flex flex-col gap-1">
            <p class="eyebrow text-muted">Phone</p>
            <p class="body-lg"><?= h($contact['phone']) ?></p>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

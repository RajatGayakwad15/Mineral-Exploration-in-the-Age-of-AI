<?php /** @var array $event */ ?>
<section class="relative px-6 py-20 sm:py-32 overflow-hidden bg-silver-light text-black">
  <div class="relative max-w-[1312px] mx-auto flex flex-col items-center text-center gap-8 sm:gap-12">
    <div class="flex flex-col gap-4 sm:gap-6 sm:items-center">
      <p class="eyebrow text-kiwi-700">Countdown</p>
      <h2 class="display-xl max-w-[720px]">Workshop begins in</h2>
      <p class="body-lg text-haze"><?= h($event['dateLabel']) ?></p>
    </div>
    <div class="grid grid-cols-4 gap-3 sm:gap-6 w-full max-w-[720px]" data-countdown>
      <?php foreach (['days', 'hours', 'minutes', 'seconds'] as $unit): ?>
        <div class="flex flex-col gap-2 py-6 sm:py-8 border border-black/15 bg-white/50">
          <span class="font-mono display-lg text-kiwi-800" data-cd="<?= h($unit) ?>">--</span>
          <span class="eyebrow text-haze"><?= h($unit) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<script>
(function () {
  const target = <?= (int) $event['targetUtcMs'] ?>;
  function pad(n) { return String(n).padStart(2, "0"); }
  function tick() {
    const diff = target - Date.now();
    let d = 0, h = 0, m = 0, s = 0;
    if (diff > 0) {
      const t = Math.floor(diff / 1000);
      d = Math.floor(t / 86400);
      h = Math.floor((t % 86400) / 3600);
      m = Math.floor((t % 3600) / 60);
      s = t % 60;
    }
    const v = { days: pad(d), hours: pad(h), minutes: pad(m), seconds: pad(s) };
    document.querySelectorAll("[data-countdown]").forEach(function (root) {
      Object.keys(v).forEach(function (k) {
        const el = root.querySelector('[data-cd="' + k + '"]');
        if (el) el.textContent = v[k];
      });
    });
  }
  tick();
  setInterval(tick, 1000);
})();
</script>

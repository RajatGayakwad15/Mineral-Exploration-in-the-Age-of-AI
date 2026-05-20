<?php /** @var array $event */ ?>
<section class="relative px-6 py-20 sm:py-32 overflow-hidden bg-berry-900 text-white">
  <div class="hero-grid-bg" style="opacity: 0.5;"></div>
  <div class="relative max-w-[1312px] mx-auto flex flex-col items-center text-center gap-10 sm:gap-12">
    <div class="flex flex-col gap-4 sm:gap-6 items-center">
      <span class="pill pill-dark">
        <span class="dot"></span>
        Countdown
      </span>
      <h2 class="display-xl max-w-[720px]">The workshop begins in</h2>
      <p class="body-lg text-white/60"><?= h($event['dateLabel']) ?></p>
    </div>
    <div class="grid grid-cols-4 gap-3 sm:gap-6 w-full max-w-[960px]" data-countdown>
      <?php foreach (['days', 'hours', 'minutes', 'seconds'] as $unit): ?>
        <div class="flex flex-col gap-3 py-8 sm:py-12 px-2 bg-white/5 border border-white/10">
          <span class="font-serif text-5xl sm:text-6xl tabular-nums text-white leading-none" style="font-size: clamp(2.5rem, 7vw, 5.5rem);" data-cd="<?= h($unit) ?>">--</span>
          <span class="eyebrow text-white/60"><?= h($unit) ?></span>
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

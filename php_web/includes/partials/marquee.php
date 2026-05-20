<?php
$themes = [
    'AI & Machine Learning',
    'Geospatial Intelligence',
    'Remote Sensing',
    'Digital Geosciences',
    'Earth Observation',
    'Exploration Workflows',
    'Data Interoperability',
    'Capacity Building',
];
?>
<div class="bg-white pt-12 sm:pt-16">
  <div class="marquee" aria-hidden="true">
    <div class="marquee-track">
      <?php for ($i = 0; $i < 2; $i++): ?>
        <?php foreach ($themes as $theme): ?>
          <span class="marquee-item">
            <span class="star">✦</span>
            <?= h($theme) ?>
          </span>
        <?php endforeach; ?>
      <?php endfor; ?>
    </div>
  </div>
</div>

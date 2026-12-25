<?php /** @var array $koryu */ ?>
<section class="page-head">
  <div class="eyebrow">Tier 2 · Koryū Archival Index · 古流柔術</div>
  <h1>Koryū (古流) Historical Archival Index</h1>
  <p class="lede">
    Respectful historical reference documenting public founders, eras, and catalogued <em>mokuroku</em> tiers—without publishing proprietary <em>densho</em> instructions.
  </p>
</section>

<div class="stack" style="display:grid; gap:16px;">
  <?php foreach ($koryu as $entry): ?>
    <article class="card">
      <h2><?= e($entry['school']) ?></h2>
      <p class="small muted" style="margin-bottom:8px;"><strong>Era &amp; Lineage:</strong> <?= e($entry['era']) ?></p>
      <p style="margin-bottom:6px;"><strong>Public Mokuroku Scope:</strong> <?= e($entry['public_mokuroku']) ?></p>
      <p class="small" style="margin-bottom:0;"><strong>Historical / Cross-Portal Note:</strong> <?= e($entry['lineage_link']) ?></p>
    </article>
  <?php endforeach; ?>
</div>

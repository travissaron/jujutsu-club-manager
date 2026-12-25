<?php /** @var array $principles */ ?>
<section class="page-head">
  <div class="eyebrow">Reihō &amp; Principles · 日本柔術</div>
  <h1>Reihō, Principles &amp; Duty of Care</h1>
  <p class="lede">
    Core principles of Japanese Jujutsu: yielding, balance-breaking (<em>Kuzushi</em>), safe partner care, and respectful Koryū boundaries.
  </p>
</section>

<div class="grid-2" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:16px;">
  <div class="card">
    <h2>Core Principles</h2>
    <ul style="line-height:1.65;">
      <?php foreach ($principles['pillars'] as $p): ?>
        <li style="margin-bottom:8px;">
          <strong><?= e($p['title']) ?>:</strong> <?= e($p['desc']) ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="card">
    <h2>Mat Etiquette &amp; Safety</h2>
    <ul style="line-height:1.65;">
      <?php foreach ($principles['etiquette'] as $rule): ?>
        <li style="margin-bottom:8px;"><?= e($rule) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>

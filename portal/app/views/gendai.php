<?php /** @var array $gendai */ ?>
<section class="page-head">
  <div class="eyebrow">Tier 1 · Gendai Jujutsu · 現代柔術</div>
  <h1>Gendai Jujutsu — Ukemi, Kansetsu, Nage &amp; Goshin</h1>
  <p class="lede">
    Standardized modern kyū/dan technical library covering breakfalls, joint locks, throws, chokes, and self-defence.
  </p>
</section>

<?php foreach ($gendai as $section): ?>
  <div class="card" style="margin-bottom:20px;">
    <h2><?= e($section['title']) ?></h2>
    <div class="table-wrap" style="overflow-x:auto;">
      <table class="data-table" style="width:100%; border-collapse:collapse;">
        <thead>
          <tr>
            <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Technique / System</th>
            <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Description</th>
            <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">Grade</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($section['items'] as $item): ?>
            <tr>
              <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600;"><?= e($item['name']) ?></td>
              <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($item['en']) ?></td>
              <td style="padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;"><span class="pill"><?= e($item['grade']) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endforeach; ?>

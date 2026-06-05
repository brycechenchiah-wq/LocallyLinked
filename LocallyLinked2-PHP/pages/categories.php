<!-- pick a category, then items show below -->
<div id="categoryGrid">
  <?php foreach (['Cars', 'Electronics', 'Clothes', 'Jewellery'] as $categoryName): ?>
    <a href="#categories-<?= rawurlencode($categoryName) ?>" class="category-card" data-category-link="<?= htmlspecialchars($categoryName) ?>">
      <h3><?= htmlspecialchars($categoryName) ?></h3>
    </a>
  <?php endforeach; ?>
</div>

<?php foreach ($categoryListingsMap as $categoryName => $categoryListings): ?>
  <div id="category-items-<?= htmlspecialchars($categoryName) ?>" class="category-items-panel" hidden>
    <p><a href="#categories" class="back-link">&larr; All categories</a></p>
    <h2><?= htmlspecialchars($categoryName) ?></h2>
    <?php if (empty($categoryListings)): ?>
      <p>No items in this category.</p>
    <?php else: ?>
      <?php foreach ($categoryListings as $item): ?>
        <?= renderListingCard($item, true) ?>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
<?php endforeach; ?>

<!-- home tab - shows one product from each category -->
<h2>Featured Products</h2>
<div id="featuredProducts">
<?php if (empty($featured)): ?>
  <p>No featured products yet. Sellers can add listings from the Listings tab.</p>
<?php else: ?>
  <?php foreach ($featured as $item): ?>
    <?= renderListingCard($item) ?>
  <?php endforeach; ?>
<?php endif; ?>
</div>

<div id="productDetails">
<?php if ($product): ?>
  <div class="product-card">
    <img src="<?= htmlspecialchars(imageUrl($product['image_url'] ?? null)) ?>"
         alt="<?= htmlspecialchars($product['name']) ?>" class="product-img">
    <h3><?= htmlspecialchars($product['name']) ?></h3>
    <p><?= htmlspecialchars($product['description'] ?? '') ?></p>
    <p>Price: R<?= number_format((float) $product['price'], 2) ?></p>
    <p>Seller: <?= htmlspecialchars($product['seller_name']) ?></p>
    <p>Contact: <?= htmlspecialchars($product['contact'] ?? '') ?></p>
    <form method="post" action="<?= htmlspecialchars(appRoot()) ?>/actions/add_to_cart.php">
      <input type="hidden" name="listing_id" value="<?= (int) $product['id'] ?>">
      <button type="submit">Add to Cart</button>
    </form>
  </div>
<?php else: ?>
  <p>Product not found.</p>
<?php endif; ?>
</div>

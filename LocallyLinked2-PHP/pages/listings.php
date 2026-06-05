<?php if ($currentUser && $currentUser['role'] === 'Seller'): ?>
  <div id="sellerForm">
    <h3>Create a Listing</h3>
    <form method="post" action="<?= htmlspecialchars(appRoot()) ?>/actions/add_listing.php" enctype="multipart/form-data">
      <input name="name" type="text" placeholder="Item Name" required>
      <input name="price" type="number" step="0.01" min="0" placeholder="Price" required>
      <input name="contact" type="text" placeholder="Contact Info" required>
      <textarea name="description" placeholder="Description" required></textarea>
      <select name="category" required>
        <option value="Cars">Cars</option>
        <option value="Electronics">Electronics</option>
        <option value="Clothes">Clothes</option>
        <option value="Jewellery">Jewellery</option>
      </select>
      <input name="image" type="file" accept="image/*">
      <button type="submit">Add Listing</button>
    </form>
  </div>

  <h3>Your Listings</h3>
  <div id="sellerListings">
    <?php if (empty($sellerListings)): ?>
      <p>You have no listings yet.</p>
    <?php else: ?>
      <?php foreach ($sellerListings as $item): ?>
        <div class="listing-card">
          <a href="<?= htmlspecialchars(pageUrl('product', ['id' => (int) $item['id']])) ?>">
            <img src="<?= htmlspecialchars(imageUrl($item['image_url'] ?? null)) ?>"
                 alt="<?= htmlspecialchars($item['name']) ?>" class="product-img">
            <h3><?= htmlspecialchars($item['name']) ?></h3>
          </a>
          <p><?= htmlspecialchars($item['description'] ?? '') ?></p>
          <p>Price: R<?= number_format((float) $item['price'], 2) ?></p>
          <form method="post" action="<?= htmlspecialchars(appRoot()) ?>/actions/remove_listing.php" style="display:inline;">
            <input type="hidden" name="listing_id" value="<?= (int) $item['id'] ?>">
            <button type="submit">Remove</button>
          </form>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
<?php elseif ($currentUser): ?>
  <p>Only sellers can create listings. Sign in as a Seller to add items.</p>
<?php else: ?>
  <p>Please <a href="#profile">sign in</a> as a Seller to create listings.</p>
<?php endif; ?>

<h2>All Listings</h2>
<div id="listingsContainer">
  <?php if (empty($allListings)): ?>
    <p>No listings available.</p>
  <?php else: ?>
    <?php foreach ($allListings as $item): ?>
      <div class="listing-card">
        <a href="<?= htmlspecialchars(pageUrl('product', ['id' => (int) $item['id']])) ?>">
          <img src="<?= htmlspecialchars(imageUrl($item['image_url'] ?? null)) ?>"
               alt="<?= htmlspecialchars($item['name']) ?>" class="listing-image">
          <h3><?= htmlspecialchars($item['name']) ?></h3>
        </a>
        <p><?= htmlspecialchars($item['description'] ?? '') ?></p>
        <p><strong>Price:</strong> R<?= number_format((float) $item['price'], 2) ?></p>
        <p><strong>Category:</strong> <?= htmlspecialchars($item['category']) ?></p>
        <p><strong>Contact:</strong> <?= htmlspecialchars($item['contact'] ?? '') ?></p>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

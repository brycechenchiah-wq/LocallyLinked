<!-- cart tab - payfast checkout is at the bottom -->
<?php if (!$currentUser): ?>
  <p>Please <a href="#profile">sign in</a> to view your cart.</p>
<?php elseif (empty($cartItems)): ?>
  <div id="cartItems">
    <p>Your cart is empty.</p>
  </div>
  <p><a href="#categories">Browse categories</a> to add items.</p>
<?php else: ?>
  <div id="cartItems">
    <?php foreach ($cartItems as $item): ?>
      <div class="cart-item">
        <img src="<?= htmlspecialchars(imageUrl($item['image_url'] ?? null)) ?>"
             alt="<?= htmlspecialchars($item['name']) ?>" class="product-img">
        <h3><?= htmlspecialchars($item['name']) ?></h3>
        <p>Price: R<?= number_format((float) $item['price'], 2) ?></p>
        <p>Qty: <?= (int) $item['quantity'] ?></p>
        <form method="post" action="<?= htmlspecialchars(appRoot()) ?>/actions/remove_from_cart.php">
          <input type="hidden" name="cart_id" value="<?= (int) $item['cart_id'] ?>">
          <button type="submit">Remove</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>

  <h3>Total: <span id="cartTotal">R<?= number_format($total, 2) ?></span></h3>

  <div id="checkoutForm">
    <h3>Checkout with PayFast</h3>
    <p>You will be redirected to the PayFast sandbox to complete your payment securely.</p>
    <form method="post" action="<?= htmlspecialchars(appRoot()) ?>/checkout.php">
      <button type="submit">Pay with PayFast</button>
    </form>
  </div>
<?php endif; ?>

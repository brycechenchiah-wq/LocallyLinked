<?php
// admin dashboard - only admins can see this tab
$categories = ['Cars', 'Electronics', 'Clothes', 'Jewellery'];
$roles = ['Buyer', 'Seller', 'Admin'];
?>

<div class="admin-panel">
  <p class="admin-intro">Manage users, listings, and view order analytics.</p>

  <section class="admin-section">
    <h2>Users</h2>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($adminUsers as $user): ?>
            <tr>
              <td><?= (int) $user['id'] ?></td>
              <td><?= htmlspecialchars($user['username']) ?></td>
              <td><?= htmlspecialchars($user['email']) ?></td>
              <td><?= htmlspecialchars($user['phone']) ?></td>
              <td>
                <form method="post" action="<?= htmlspecialchars(appRoot()) ?>/actions/admin_update_user.php" class="admin-inline-form">
                  <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                  <select name="role">
                    <?php foreach ($roles as $role): ?>
                      <option value="<?= htmlspecialchars($role) ?>" <?= $user['role'] === $role ? 'selected' : '' ?>>
                        <?= htmlspecialchars($role) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                  <button type="submit">Update Role</button>
                </form>
              </td>
              <td>
                <?php if ((int) $user['id'] !== (int) $currentUser['id']): ?>
                  <form method="post" action="<?= htmlspecialchars(appRoot()) ?>/actions/admin_delete_user.php" class="admin-inline-form"
                        onsubmit="return confirm('Delete this user and all related data?');">
                    <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                    <button type="submit" class="btn-danger">Delete</button>
                  </form>
                <?php else: ?>
                  <span class="admin-muted">Current account</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="admin-section">
    <h2>Listings</h2>
    <?php foreach ($adminListings as $listing): ?>
      <div class="admin-edit-card">
        <form method="post" action="<?= htmlspecialchars(appRoot()) ?>/actions/admin_update_listing.php">
          <input type="hidden" name="listing_id" value="<?= (int) $listing['id'] ?>">
          <div class="admin-form-grid">
            <label>
              Name
              <input type="text" name="name" value="<?= htmlspecialchars($listing['name']) ?>" required>
            </label>
            <label>
              Price (R)
              <input type="number" name="price" step="0.01" min="0.01" value="<?= htmlspecialchars((string) $listing['price']) ?>" required>
            </label>
            <label>
              Category
              <select name="category" required>
                <?php foreach ($categories as $category): ?>
                  <option value="<?= htmlspecialchars($category) ?>" <?= $listing['category'] === $category ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </label>
            <label>
              Contact
              <input type="text" name="contact" value="<?= htmlspecialchars($listing['contact'] ?? '') ?>" required>
            </label>
            <label class="admin-full-width">
              Description
              <textarea name="description" rows="3" required><?= htmlspecialchars($listing['description'] ?? '') ?></textarea>
            </label>
            <label class="admin-full-width">
              Image URL
              <input type="text" name="image_url" value="<?= htmlspecialchars($listing['image_url'] ?? 'images/placeholder.jpg') ?>">
            </label>
          </div>
          <div class="admin-card-actions">
            <button type="submit">Save Listing</button>
            <button type="submit"
                    formaction="<?= htmlspecialchars(appRoot()) ?>/actions/admin_delete_listing.php"
                    formmethod="post"
                    class="btn-danger"
                    onclick="return confirm('Delete this listing?');">
              Delete Listing
            </button>
          </div>
        </form>
      </div>
    <?php endforeach; ?>
  </section>

  <section class="admin-section">
    <h2>Orders</h2>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Payment Ref</th>
            <th>Customer</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($adminOrders)): ?>
            <tr><td colspan="6">No orders yet.</td></tr>
          <?php else: ?>
            <?php foreach ($adminOrders as $order): ?>
              <tr>
                <td><?= (int) $order['id'] ?></td>
                <td><?= htmlspecialchars($order['m_payment_id']) ?></td>
                <td><?= htmlspecialchars($order['username']) ?></td>
                <td>R<?= number_format((float) $order['amount'], 2) ?></td>
                <td><?= htmlspecialchars($order['status']) ?></td>
                <td><?= htmlspecialchars($order['created_at'] ?? '') ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="admin-section">
    <h2>Analytics by Category</h2>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Category</th>
            <th>Total Listings</th>
            <th>Total Value</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($adminAnalytics as $row): ?>
            <tr>
              <td><?= htmlspecialchars($row['category']) ?></td>
              <td><?= (int) $row['total_listings'] ?></td>
              <td>R<?= number_format((float) $row['total_value'], 2) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

  </main>
  <!-- bottom nav - switches tabs without reloading -->
  <footer class="tab-bar">
    <button type="button" data-view="home">Home</button>
    <button type="button" data-view="categories">Categories</button>
    <button type="button" data-view="cart">Cart</button>
    <button type="button" data-view="profile">Profile</button>
    <button type="button" data-view="listings">Listings</button>
    <?php if (isAdmin($currentUser ?? null)): ?>
    <button type="button" data-view="admin">Admin</button>
    <?php endif; ?>
  </footer>
  <script src="<?= htmlspecialchars(appRoot()) ?>/js/app.js"></script>
</body>
</html>

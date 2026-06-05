<!-- sign in / register or show profile if logged in -->
<?php if ($currentUser): ?>
  <div id="profileInfo">
    <h2>Welcome, <?= htmlspecialchars($currentUser['username']) ?></h2>
    <p>Role: <?= htmlspecialchars($currentUser['role']) ?></p>
    <p>Email: <?= htmlspecialchars($currentUser['email']) ?></p>
    <p>Phone: <?= htmlspecialchars($currentUser['phone']) ?></p>
  </div>
  <form method="post" action="<?= htmlspecialchars(appRoot()) ?>/actions/logout.php">
    <button type="submit">Sign Out</button>
  </form>
<?php else: ?>
  <div id="signInForm">
    <h3>Sign In</h3>
    <form method="post" action="<?= htmlspecialchars(appRoot()) ?>/actions/login.php">
      <input name="identifier" type="text" placeholder="Email or Phone" required>
      <input name="password" type="password" placeholder="Password" required>
      <button type="submit">Sign In</button>
    </form>
  </div>

  <div id="registerForm">
    <h3>Register</h3>
    <form method="post" action="<?= htmlspecialchars(appRoot()) ?>/actions/register.php">
      <input name="username" type="text" placeholder="Username" required>
      <input name="email" type="email" placeholder="Email" required>
      <input name="phone" type="text" placeholder="Phone" required>
      <input name="password" type="password" placeholder="Password" required>
      <select name="role" required>
        <option value="Buyer">Buyer</option>
        <option value="Seller">Seller</option>
      </select>
      <button type="submit">Register</button>
    </form>
  </div>
<?php endif; ?>

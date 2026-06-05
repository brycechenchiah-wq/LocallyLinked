<?php
// LocallyLinked - main page
// everything loads here so we only need one link for the whole site
require_once __DIR__ . '/includes/init.php';

$currentUser = getCurrentUser($mysqli);

// old links with ?view= still work, just redirect to the hash version
if (isset($_GET['view']) || isset($_GET['id']) || isset($_GET['category'])) {
    $view = $_GET['view'] ?? 'home';
    $params = [];

    if ($view === 'product' && !empty($_GET['id'])) {
        $params['id'] = (int) $_GET['id'];
        redirectToView('product', $params);
    }

    if ($view === 'categories' && !empty($_GET['category'])) {
        $params['category'] = $_GET['category'];
        redirectToView('categories', $params);
    }

    if ($view === 'home') {
        redirectToView('home');
    }

    redirectToView($view, $params);
}

// grab stuff for the home page + categories
$featured = getFeaturedByCategory($mysqli);
$categoryNames = ['Cars', 'Electronics', 'Clothes', 'Jewellery'];
$categoryListingsMap = [];

foreach ($categoryNames as $categoryName) {
    $categoryListingsMap[$categoryName] = getListings($mysqli, $categoryName);
}

$cartItems = [];
$cartTotal = 0.0;

// only load cart if someone is signed in
if ($currentUser) {
    $cartItems = getCartItems($mysqli, (int) $currentUser['id']);
    $cartTotal = getCartTotal($cartItems);
}

$allListings = getListings($mysqli);
$sellerListings = $currentUser && $currentUser['role'] === 'Seller'
    ? getSellerListings($mysqli, (int) $currentUser['id'])
    : [];

$adminUsers = [];
$adminListings = [];
$adminOrders = [];
$adminAnalytics = [];

// admin stuff - only if logged in as admin
if (isAdmin($currentUser)) {
    $adminUsers = getAllUsers($mysqli);
    $adminListings = $allListings;
    $adminOrders = getAllOrders($mysqli);
    $adminAnalytics = getCategoryAnalytics($mysqli);
}

$pageTitle = 'LocallyLinked';

require_once __DIR__ . '/includes/header.php';
?>

<!-- each section is a "tab" on the same page -->
<section id="view-home" class="app-view active" data-title="LocallyLinked">
  <?php require __DIR__ . '/pages/home.php'; ?>
</section>

<section id="view-categories" class="app-view" data-title="Categories">
  <?php require __DIR__ . '/pages/categories.php'; ?>
</section>

<section id="view-cart" class="app-view" data-title="Your Cart">
  <?php
  $total = $cartTotal;
  require __DIR__ . '/pages/cart.php';
  ?>
</section>

<section id="view-profile" class="app-view" data-title="Profile">
  <?php require __DIR__ . '/pages/profile.php'; ?>
</section>

<section id="view-listings" class="app-view" data-title="Seller Listings">
  <?php require __DIR__ . '/pages/listings.php'; ?>
</section>

<?php foreach ($allListings as $listing): ?>
  <?php $product = $listing; ?>
  <section id="view-product-<?= (int) $listing['id'] ?>" class="app-view" data-title="Product Details">
    <?php require __DIR__ . '/pages/product.php'; ?>
  </section>
<?php endforeach; ?>

<?php if (isAdmin($currentUser)): ?>
<section id="view-admin" class="app-view" data-title="Admin Dashboard">
  <?php require __DIR__ . '/pages/admin.php'; ?>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
session_start();

require_once __DIR__ . '/../backend/includes/functions.php';
$product = $_SESSION['add_product_confirmation'] ?? null;
unset($_SESSION['add_product_confirmation']);

$pageTitle = 'Product Preview';
require __DIR__ . '/../backend/includes/header.php';
?>

<main class="register-main">
  <section class="register-intro">
    <?php if (is_array($product)): ?>
      <p class="eyebrow">Product preview</p>
      <h1>Your product is ready to preview</h1>
      <p>This listing has not been saved to the catalog.</p>
    <?php else: ?>
      <p class="eyebrow">No preview available</p>
      <h1>Add a product to see its preview</h1>
      <p>Submit the add-product form to view a product card.</p>
    <?php endif; ?>
  </section>

  <?php if (is_array($product)): ?>
    <section class="product-grid" aria-label="Product preview">
      <article class="product-card">
        <?php if (!empty($product['image'])): ?>
          <img src="<?= htmlspecialchars($product['image'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
               alt="<?= htmlspecialchars($product['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
               width="600"
               height="400"
               style="max-width: 100%; height: auto;">
        <?php endif; ?>
        <p class="product-category"><?= htmlspecialchars($product['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <h2 class="product-title"><?= htmlspecialchars($product['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h2>
        <p class="product-price"><?= htmlspecialchars(formatPrice($product['price']), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <p class="product-description">Stock: <?= (int) $product['stock'] ?></p>
      </article>
    </section>
  <?php endif; ?>

  <p><a class="btn" href="add-product.php">Add another product</a></p>
</main>

<?php require __DIR__ . '/../backend/includes/footer.php'; ?>

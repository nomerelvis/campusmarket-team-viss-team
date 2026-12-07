<?php
/* ========== TASK B: START (setup) ========== */

// Load the formatPrice() helper function.
require_once __DIR__ . '/../backend/includes/functions.php';

// Load the products array from the data file.
$products = require __DIR__ . '/../backend/data/products.php';

/* ========== TASK B: END (setup) ========== */
?>  
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UniStoreHub | Product Catalog</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="icon" type="image/png" href="favcon.png">
  <script src="app.js" defer></script>
</head>
<body>

  <header>
    <a href="index.html" class="logo">UniStoreHub</a>
    <nav>
      <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="catalog.html" class="active">Catalog</a></li>
        <li><a href="register.html">Register</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="catalog-header">
      <h1>Product Catalog</h1>
      <p>Browse available items posted by fellow students.</p>
      <div class="catalog-tools">
        <label class="search-box">
          <span class="search-icon" aria-hidden="true">&#128269;</span>
          <span class="visually-hidden">Search products</span>
          <input type="search" id="product-search" placeholder="Search products..." autocomplete="off">
        </label>
        <label class="filter-box" for="category-filter">
          <span>Category</span>
          <select id="category-filter">
            <option value="All">All</option>
            <option value="Textbooks">Textbooks</option>
            <option value="Tech">Tech</option>
            <option value="Furniture">Furniture</option>
            <option value="Essentials">Essentials</option>
          </select>
        </label>
        <button class="cart-button" type="button" aria-label="Shopping cart, 0 items">
          <span class="cart-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" focusable="false">
              <path d="M3 4h2l2.1 10.1a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 1.9-1.4L20.5 8H6.1M10 20a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm8 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z" />
            </svg>
          </span>
          <span>Cart</span>
          <span class="cart-count" aria-live="polite">0</span>
        </button>
      </div>
      <p class="cart-total" aria-live="polite">Cart total: KES <span id="cart-total">0</span></p>
    </section>

    <section class="gallery-section" aria-label="Product slideshow">
      <div class="gallery-heading">
        <div>
          <p class="eyebrow">Selected finds</p>
          <h2>Browse the collection</h2>
        </div>
        <div class="gallery-controls">
          <button class="gallery-control" id="previous-slide" type="button" aria-label="Previous product">&#8592;</button>
          <span id="slide-count" aria-live="polite">0 / 0</span>
          <button class="gallery-control" id="next-slide" type="button" aria-label="Next product">&#8594;</button>
        </div>
      </div>
      <div id="product-gallery" class="product-gallery" aria-live="polite"></div>
      <p class="gallery-empty" id="gallery-empty" hidden>No products match this search and category. Try another filter.</p>
    </section>

    <section class="product-grid" id="product-grid" aria-label="Products">
      <?php /* ========== TASK B: START (product rendering) ========== */ ?>
      <?php // Loop through the products array and create one card per product. ?>
      <?php foreach ($products as $product): ?>
        <article class="product-card" data-id="<?= (int) $product['id'] ?>" data-category="<?= htmlspecialchars($product['category']) ?>">
          <?php // Product image and alt text. htmlspecialchars() makes the values safe to display. ?>
          <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['alt']) ?>" width="600" height="400" loading="lazy" style="max-width: 100%; height: auto;">
          <?php // Product details: category, name, description and condition (theme-specific field). ?>
          <p class="product-category"><?= htmlspecialchars($product['category']) ?></p>
          <h3><?= htmlspecialchars($product['name']) ?></h3>
          <p class="product-description"><?= htmlspecialchars($product['description']) ?></p>
          <p class="product-condition">Condition: <?= htmlspecialchars($product['condition']) ?></p>
          <?php // Price, formatted with the formatPrice() helper. ?>
          <p class="product-price"><?= htmlspecialchars(formatPrice($product['price'])) ?></p>
          <?php // Stock logic: 0 shows "Sold out", 1 to 5 shows "Only N left", above 5 shows nothing. ?>
          <?php if ($product['stock'] === 0): ?>
            <p class="stock-status sold-out">Sold out</p>
          <?php elseif ($product['stock'] <= 5): ?>
            <p class="stock-status low-stock">Only <?= (int) $product['stock'] ?> left</p>
          <?php endif; ?>
        </article>
      <?php endforeach; // End of the product loop. ?>
      <?php /* ========== TASK B: END (product rendering) ========== */ ?>
    </section>
    <div class="no-results" id="no-results" role="status" aria-live="polite" hidden>
      <p>No products match this search and category. Try another filter.</p>
    </div>
  </main>

  <footer>
    <p>&copy; 2026 UniStoreHub. All rights reserved.</p>
  </footer>

</body>
</html>
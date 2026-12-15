<?php
session_start();

require_once __DIR__ . '/../backend/includes/functions.php';
$products = require __DIR__ . '/../backend/data/products.php';
$categories = array_values(array_unique(array_column($products, 'category')));
$errors = [];
$productName = '';
$priceInput = '';
$category = '';
$stockInput = '';
$priceValue = null;
$stockValue = null;
$imagePath = null;

$getPostValue = static function (string $key): string {
    $value = $_POST[$key] ?? '';

    return is_string($value) ? trim($value) : '';
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productName = $getPostValue('product_name');
    $priceInput = $getPostValue('price');
    $category = $getPostValue('category');
    $stockInput = $getPostValue('stock');

    if ($productName === '') {
        $errors[] = 'Product name is required.';
    }

    if (
        $priceInput === ''
        || !is_numeric($priceInput)
        || !is_finite((float) $priceInput)
        || (float) $priceInput <= 0
    ) {
        $errors[] = 'Price must be a number greater than 0.';
    } else {
        $priceValue = (float) $priceInput;
    }

    if (!in_array($category, $categories, true)) {
        $errors[] = 'Choose a valid product category.';
    }

    if ($stockInput === '' || preg_match('/\A[0-9]+\z/', $stockInput) !== 1) {
        $errors[] = 'Stock must be a whole number greater than or equal to 0.';
    } else {
        $normalizedStock = ltrim($stockInput, '0');
        $normalizedStock = $normalizedStock === '' ? '0' : $normalizedStock;
        $maximumStock = (string) PHP_INT_MAX;

        if (
            strlen($normalizedStock) > strlen($maximumStock)
            || (
                strlen($normalizedStock) === strlen($maximumStock)
                && strcmp($normalizedStock, $maximumStock) > 0
            )
        ) {
            $errors[] = 'Stock is too large to process.';
        } else {
            $stockValue = (int) $normalizedStock;
        }
    }

    if (!isset($_FILES['product_image']) || !is_array($_FILES['product_image'])) {
        $errors[] = 'Choose an image for the product.';
    } else {
        $upload = $_FILES['product_image'];

        if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            $errors[] = 'Choose an image for the product.';
        } elseif (($upload['error'] ?? UPLOAD_ERR_UNKNOWN) !== UPLOAD_ERR_OK) {
            $errors[] = 'The product image could not be uploaded.';
        } elseif (($upload['size'] ?? 0) > 5 * 1024 * 1024) {
            $errors[] = 'The product image must be 5 MB or smaller.';
        } elseif (!is_uploaded_file($upload['tmp_name'] ?? '')) {
            $errors[] = 'The uploaded image is invalid.';
        } else {
            $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = $fileInfo ? finfo_file($fileInfo, $upload['tmp_name']) : false;
            if ($fileInfo) {
                finfo_close($fileInfo);
            }

            $extensionsByMime = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];

            $imageInfo = getimagesize($upload['tmp_name']);
            if (!isset($extensionsByMime[$mimeType]) || $imageInfo === false) {
                $errors[] = 'Upload a valid JPG, PNG, or WebP image.';
            }
        }
    }

    if ($errors === []) {
        $extension = $extensionsByMime[$mimeType];
        $uploadDirectory = __DIR__ . '/uploads/products';

        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
            $errors[] = 'The upload directory could not be created.';
        } else {
            $fileName = 'product-' . bin2hex(random_bytes(12)) . '.' . $extension;
            $destination = $uploadDirectory . '/' . $fileName;

            if (!move_uploaded_file($upload['tmp_name'], $destination)) {
                $errors[] = 'The product image could not be saved.';
            } else {
                $imagePath = 'uploads/products/' . $fileName;
            }
        }
    }

    if ($errors === []) {
        $_SESSION['add_product_confirmation'] = [
            'name' => $productName,
            'price' => $priceValue,
            'category' => $category,
            'stock' => $stockValue,
            'image' => $imagePath,
        ];
        session_write_close();
        header('Location: product-confirmation.php', true, 303);
        exit;
    }
}

$pageTitle = 'Add a Product';
require __DIR__ . '/../backend/includes/header.php';
?>

<main class="register-main">
  <section class="register-intro">
    <p class="eyebrow">Share a useful find</p>
    <h1>Add a product</h1>
    <p>List an item for the campus community. This preview will not be saved to the catalog.</p>
  </section>

  <?php if ($errors !== []): ?>
    <section class="form-errors" id="form-errors" role="alert" aria-labelledby="form-errors-title">
      <h2 id="form-errors-title">Please fix the following:</h2>
      <ul>
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php endif; ?>

  <form class="register-form add-product-form" id="add-product-form" method="post" action="add-product.php" enctype="multipart/form-data" novalidate>
    <div class="form-field">
      <label for="product_name">Product name</label>
      <input id="product_name" name="product_name" type="text" value="<?= htmlspecialchars($productName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
    </div>
    <div class="form-field">
      <label for="price">Price (KES)</label>
      <input id="price" name="price" type="text" inputmode="decimal" value="<?= htmlspecialchars($priceInput, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
    </div>
    <div class="form-field">
      <label for="category">Category</label>
      <select id="category" name="category" required>
        <option value="">Choose a category</option>
        <?php if ($category !== '' && !in_array($category, $categories, true)): ?>
          <option value="<?= htmlspecialchars($category, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" selected>
            Invalid category: <?= htmlspecialchars($category, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
          </option>
        <?php endif; ?>
        <?php foreach ($categories as $availableCategory): ?>
          <option value="<?= htmlspecialchars($availableCategory, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"<?= $category === $availableCategory ? ' selected' : '' ?>>
            <?= htmlspecialchars($availableCategory, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-field">
      <label for="stock">Stock quantity</label>
      <input id="stock" name="stock" type="text" inputmode="numeric" value="<?= htmlspecialchars($stockInput, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
    </div>
    <div class="form-field">
      <label for="product_image">Product image</label>
      <input id="product_image" name="product_image" type="file" accept="image/jpeg,image/png,image/webp" required>
      <small>JPG, PNG, or WebP. Maximum size: 5 MB.</small>
    </div>
    <button class="btn" type="submit">Preview product</button>
  </form>
</main>

<?php require __DIR__ . '/../backend/includes/footer.php'; ?>

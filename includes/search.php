<?php
// includes/search.php  (Task C)
// Filters the products array using the text the visitor typed and the chosen category.

function filterProducts(array $products, string $q, string $category): array
{
    $results = [];

    foreach ($products as $product) {
        // category check: skip products from other categories
        if ($category !== '' && $product['category'] !== $category) {
            continue;
        }

        // text check: look for the search text in name, description and category
        if ($q !== '') {
            $haystack = strtolower($product['name'] . ' ' . $product['description'] . ' ' . $product['category']);
            if (strpos($haystack, strtolower($q)) === false) {
                continue;
            }
        }

        $results[] = $product;   // passed both checks
    }

    return $results;
}

// Reads ?q= from the address safely (it could be missing or even an array like ?q[]=x)
function getSearchText(): string
{
    if (isset($_GET['q']) && is_string($_GET['q'])) {
        return trim($_GET['q']);
    }
    return '';
}

// Reads ?category= and only accepts it if it is a real category from the data
function getChosenCategory(array $categories): string
{
    if (isset($_GET['category']) && is_string($_GET['category']) && in_array($_GET['category'], $categories, true)) {
        return $_GET['category'];
    }
    return '';
}

<?php
/**
 * File: tests/ProductTest.php
 * Module: Product and Category Management
 * Description: Unit tests covering Product, product-service,
 *              Category, and category-service.
 */

require_once __DIR__ . '/TestRunner.php';
require_once __DIR__ . '/../src/classes/Product.php';
require_once __DIR__ . '/../src/classes/Category.php';
require_once __DIR__ . '/../src/services/product-service.php';
require_once __DIR__ . '/../src/services/category-service.php';

echo PHP_EOL . "--- PRODUCT AND CATEGORY TESTS ---" . PHP_EOL;

// =========================================================================
// [Product Class & Edge Values]
// =========================================================================
assertTrue(
    class_exists('Product'),
    'Product class exists'
);

$product = new Product(
    1,
    'Pilot G2 Gel Pen 0.5mm',
    'Smooth writing gel pen',
    6.50,
    50,
    'Pilot',
    1,
    'products/product-1.jpg'
);

assertEquals(1, $product->getProductId(), 'Product constructor sets productId');
assertEquals('Pilot G2 Gel Pen 0.5mm', $product->getProductName(), 'Product constructor sets productName');
assertEquals('Smooth writing gel pen', $product->getDescription(), 'Product constructor sets description');
assertEquals(6.50, $product->getPrice(), 'Product constructor sets price');
assertEquals(50, $product->getStockQuantity(), 'Product constructor sets stockQuantity');
assertEquals('Pilot', $product->getBrand(), 'Product constructor sets brand');
assertEquals(1, $product->getCategoryId(), 'Product constructor sets categoryId');
assertEquals('products/product-1.jpg', $product->getImageUrl(), 'Product constructor sets imageUrl');

$product->setProductId(2);
$product->setProductName('Faber-Castell 2B Pencil');
$product->setDescription('Graphite pencil');
$product->setPrice(1.20);
$product->setStockQuantity(100);
$product->setBrand('Faber-Castell');
$product->setCategoryId(2);
$product->setImageUrl('products/product-2.jpg');

assertEquals(2, $product->getProductId(), 'Product setProductId updates productId');
assertEquals('Faber-Castell 2B Pencil', $product->getProductName(), 'Product setProductName updates productName');
assertEquals('Graphite pencil', $product->getDescription(), 'Product setDescription updates description');
assertEquals(1.20, $product->getPrice(), 'Product setPrice updates price');
assertEquals(100, $product->getStockQuantity(), 'Product setStockQuantity updates stockQuantity');
assertEquals('Faber-Castell', $product->getBrand(), 'Product setBrand updates brand');
assertEquals(2, $product->getCategoryId(), 'Product setCategoryId updates categoryId');
assertEquals('products/product-2.jpg', $product->getImageUrl(), 'Product setImageUrl updates imageUrl');

$edgeProduct = new Product(3, 'Edge Item', 'Desc', -5.00, -3, 'Brand', 999, 'products/no-image.png');
assertEquals(-5.00, $edgeProduct->getPrice(), 'Product stores negative price without throwing');
assertEquals(-3, $edgeProduct->getStockQuantity(), 'Product stores negative stock without throwing');
$edgeProduct->setPrice('not-a-number');
assertEquals('not-a-number', $edgeProduct->getPrice(), 'Product setter accepts non-numeric string without throwing');

// =========================================================================
//  Category Class Tests]
// =========================================================================
assertTrue(
    class_exists('Category'),
    'Category class exists'
);

$category = new Category(1, 'Pens & Pencils');
assertEquals(1, $category->getCategoryId(), 'Category constructor sets categoryId');
assertEquals('Pens & Pencils', $category->getCategoryName(), 'Category constructor sets categoryName');

$category->setCategoryId(5);
$category->setCategoryName('Art Supplies');
assertEquals(5, $category->getCategoryId(), 'Category setCategoryId updates categoryId');
assertEquals('Art Supplies', $category->getCategoryName(), 'Category setCategoryName updates categoryName');

// =========================================================================
// [product-service Guard & CRUD Tests]
// searchProducts("'", 'all') or create/update/delete below.
// =========================================================================
assertTrue(function_exists('createProduct'), 'createProduct function exists');
assertTrue(function_exists('buildProductFromRow'), 'buildProductFromRow function exists');
assertTrue(function_exists('getAllProducts'), 'getAllProducts function exists');
assertTrue(function_exists('searchProducts'), 'searchProducts function exists');
assertTrue(function_exists('getCategoryNames'), 'getCategoryNames function exists');
assertTrue(function_exists('getProductById'), 'getProductById function exists');
assertTrue(function_exists('updateProduct'), 'updateProduct function exists');
assertTrue(function_exists('deleteProduct'), 'deleteProduct function exists');

$rowProduct = buildProductFromRow([
    'product_id' => 10,
    'product_name' => 'A4 Notebook',
    'description' => '80 pages',
    'price' => 2.80,
    'stock_quantity' => 200,
    'brand' => 'Campap',
    'category_id' => 3,
    'image_url' => 'products/product-3.jpg'
]);
assertTrue($rowProduct instanceof Product, 'buildProductFromRow returns Product instance');
assertEquals('A4 Notebook', $rowProduct->getProductName(), 'buildProductFromRow maps product_name');

assertNull(getProductById(-1), 'getProductById returns null for non-existent ID');
assertTrue(is_array(getAllProducts()), 'getAllProducts returns an array');
assertTrue(is_array(getCategoryNames()), 'getCategoryNames returns an array');
assertTrue(is_array(searchProducts("'", 'all')), 'searchProducts handles single apostrophe safely');

$categories = getAllCategories();
$validCategoryId = !empty($categories) ? (int)$categories[0]['category_id'] : 1;

$tempProduct = new Product(
    0,
    'UnitTest Temporary Marker',
    'Temporary test item',
    4.50,
    10,
    'TestBrand',
    $validCategoryId,
    'products/no-image.png'
);
$createdProductId = createProduct($tempProduct);
assertTrue($createdProductId > 0, 'createProduct inserts valid product and returns positive ID');

if ($createdProductId > 0) {
    $fetched = getProductById($createdProductId);
    assertTrue($fetched instanceof Product, 'getProductById retrieves created product');
    assertEquals('UnitTest Temporary Marker', $fetched->getProductName(), 'Fetched product name matches');

    $fetched->setProductName('UnitTest Updated Marker');
    $fetched->setPrice(5.00);
    $updated = updateProduct($fetched);
    assertTrue($updated, 'updateProduct updates existing product');

    $refetched = getProductById($createdProductId);
    assertEquals('UnitTest Updated Marker', $refetched->getProductName(), 'Updated product name persists');

    $deleted = deleteProduct($createdProductId);
    assertTrue($deleted, 'deleteProduct removes temporary test product');
    assertNull(getProductById($createdProductId), 'Deleted product no longer found');
}

// =========================================================================
// [category-service Tests]
// =========================================================================
assertTrue(function_exists('getAllCategories'), 'getAllCategories function exists');
assertTrue(function_exists('getCategoryById'), 'getCategoryById function exists');
assertTrue(function_exists('createCategory'), 'createCategory function exists');
assertTrue(function_exists('updateCategory'), 'updateCategory function exists');
assertTrue(function_exists('deleteCategory'), 'deleteCategory function exists');

assertNull(getCategoryById(-1), 'getCategoryById returns null for non-existent ID');
assertTrue(is_array(getAllCategories()), 'getAllCategories returns an array');

$createdCategoryId = createCategory('UnitTest Temp Category');
assertTrue($createdCategoryId > 0, 'createCategory inserts valid category and returns positive ID');

if ($createdCategoryId > 0) {
    $fetchedCat = getCategoryById($createdCategoryId);
    assertTrue(is_array($fetchedCat), 'getCategoryById returns row for created category');
    assertEquals('UnitTest Temp Category', $fetchedCat['category_name'], 'Fetched category name matches');

    $catUpdated = updateCategory($createdCategoryId, 'UnitTest Updated Category');
    assertTrue($catUpdated, 'updateCategory updates existing category');

    $refetchedCat = getCategoryById($createdCategoryId);
    assertEquals('UnitTest Updated Category', $refetchedCat['category_name'], 'Updated category name persists');

    $catDeleted = deleteCategory($createdCategoryId);
    assertTrue($catDeleted, 'deleteCategory removes temporary test category');
    assertNull(getCategoryById($createdCategoryId), 'Deleted category no longer found');
}

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    testSummary();
}
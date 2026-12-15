<?php
require_once 'includes/auth.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Position on Mavi's fit scale (0 = Skinny, 100 = Comfort). Null for an unknown fit.
function fitPosition(string $fit): ?int
{
    $positions = [
        'skinny' => 0, 'slim' => 10, 'straight' => 20, 'regular' => 20,
        'tapered' => 40, 'loose' => 60, 'relaxed' => 60,
        'baggy' => 80, 'wide' => 80, 'comfort' => 100,
    ];

    foreach ($positions as $keyword => $position) {
        if (stripos($fit, $keyword) !== false) {
            return $position;
        }
    }

    return null;
}

// Add to basket: receives product_id, size and action=add by POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $size = $_POST['size'] ?? '';
    $action = $_POST['action'] ?? '';

    if (!$productId) {
        header('Location: Products.php');
        exit;
    }

    // Check that this product really has the size. Never trust the browser's value.
    $validSize = false;
    if ($action === 'add' && is_string($size) && $size !== '') {
        $stmt = $pdo->prepare('SELECT size FROM product_sizes WHERE product_id = ? AND size = ?');
        $stmt->execute([$productId, $size]);
        $validSize = $stmt->fetchColumn();
    }

    if ($validSize !== false) {
        // HANDOFF.md section 9: $_SESSION['basket'][product_id][size] = quantity
        $quantity = ($_SESSION['basket'][$productId][$validSize] ?? 0) + 1;
        $_SESSION['basket'][$productId][$validSize] = $quantity;
        $_SESSION['shopping_message'] = ['ok' => true, 'text' => "Size $validSize added. Quantity in basket: $quantity."];
    } else {
        $_SESSION['shopping_message'] = ['ok' => false, 'text' => 'Choose an available size.'];
    }

    // Redirect so that refreshing the page does not add the item again.
    header('Location: Shopping.php?id=' . $productId);
    exit;
}

$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$product = false;

if ($productId) {
    $stmt = $pdo->prepare('SELECT id, name, description, price, fit, color FROM products WHERE id = ?');
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
}

if ($product) {
    $stmt = $pdo->prepare('SELECT image_path FROM product_images WHERE product_id = ? ORDER BY sort_order, id');
    $stmt->execute([$productId]);
    $images = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $stmt = $pdo->prepare('SELECT size FROM product_sizes WHERE product_id = ? ORDER BY CAST(size AS UNSIGNED), size');
    $stmt->execute([$productId]);
    $sizes = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $fitPosition = fitPosition($product['fit']);
    $inBasket = $_SESSION['basket'][$productId] ?? [];
} else {
    http_response_code(404);
}

$message = $_SESSION['shopping_message'] ?? null;
unset($_SESSION['shopping_message']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mavi | <?= $product ? e($product['name']) : 'Product not found' ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/shopping.css">
</head>
<body>

<?php require 'includes/header.php'; ?>

<main class="pd-page">

    <?php
    // Products.php keeps search and filters in the session, so a plain link restores them.
    $backUrl = 'Products.php';
    require 'includes/back.php';
    ?>

<?php if (!$product): ?>

    <section class="pd-missing">
        <img src="assets/images/marcus-1.jpg" alt="Mavi Jeans">
        <div>
            <h1>Product not found</h1>
            <p>This product may have been removed, or the link may be incorrect.</p>
            <a class="primary-button" href="Products.php">Back to Products</a>
        </div>
    </section>

<?php else: ?>

    <nav class="pd-breadcrumb" aria-label="Breadcrumb">
        <a href="Index.php">Home</a>
        <a href="Products.php">Products</a>
        <span><?= e($product['name']) ?></span>
    </nav>

    <div class="pd-layout">

        <section class="pd-gallery" aria-label="Product photos">
            <?php if ($images): ?>
                <?php if (count($images) > 1): ?>
                    <div class="pd-thumbs">
                        <?php foreach ($images as $i => $path): ?>
                            <button type="button" class="pd-thumb"
                                    data-src="<?= e($path) ?>"
                                    aria-label="Photo <?= $i + 1 ?>"
                                    aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>">
                                <img src="<?= e($path) ?>" alt="">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="pd-stage">
                    <img id="pd-main" src="<?= e($images[0]) ?>" alt="<?= e($product['name']) ?>">
                    <?php if (count($images) > 1): ?>
                        <button type="button" class="pd-arrow pd-prev" aria-label="Previous photo">&#8249;</button>
                        <button type="button" class="pd-arrow pd-next" aria-label="Next photo">&#8250;</button>
                        <span class="pd-counter" aria-live="polite">1 / <?= count($images) ?></span>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <p class="pd-no-image">No photos available for this product.</p>
            <?php endif; ?>
        </section>

        <section class="pd-info">

            <h1><?= e($product['name']) ?></h1>
            <p class="pd-description"><?= e($product['description']) ?></p>
            <p class="price pd-price"><?= number_format((float) $product['price'], 2, ',', '.') ?> TRY</p>

            <p class="pd-label"><b>Fit:</b> <?= e($product['fit']) ?></p>
            <p class="pd-label"><b>Color:</b> <?= e($product['color']) ?></p>
            <?php if ($images): ?>
                <div class="pd-swatch"><img src="<?= e($images[0]) ?>" alt=""></div>
            <?php endif; ?>

            <?php if ($message): ?>
                <p class="pd-message <?= $message['ok'] ? 'is-ok' : 'is-error' ?>" role="status">
                    <?= e($message['text']) ?>
                    <?php if ($message['ok']): ?>
                        <a href="Summary.php">View Basket</a>
                    <?php endif; ?>
                </p>
            <?php endif; ?>

            <?php if ($sizes): ?>
                <form method="POST" action="Shopping.php?id=<?= (int) $product['id'] ?>">
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <input type="hidden" name="action" value="add">

                    <fieldset class="pd-sizes">
                        <legend class="pd-label"><b>Size</b></legend>
                        <?php foreach ($sizes as $size): ?>
                            <label>
                                <input type="radio" name="size" value="<?= e($size) ?>" required>
                                <span><?= e($size) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>

                    <button class="primary-button pd-add" type="submit">Add to Basket</button>
                </form>
            <?php else: ?>
                <p class="pd-message is-error">No sizes available for this product.</p>
            <?php endif; ?>

            <?php if ($inBasket): ?>
                <p class="pd-in-basket">
                    In your basket:
                    <?php foreach ($inBasket as $size => $quantity): ?>
                        <span>Size <?= e((string) $size) ?> &times; <?= (int) $quantity ?></span>
                    <?php endforeach; ?>
                </p>
            <?php endif; ?>

            <?php if ($fitPosition !== null): ?>
                <div class="pd-fit">
                    <p class="pd-label"><b>Fit Guide</b></p>
                    <div class="pd-fit-line"><i style="left: <?= $fitPosition ?>%"></i></div>
                    <div class="pd-fit-names" aria-hidden="true">
                        <span>Skinny</span><span>Straight</span><span>Tapered</span>
                        <span>Loose</span><span>Baggy</span><span>Comfort</span>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Visual only, as on Mavi's page; these rows are intentionally not clickable. -->
            <ul class="pd-rows">
                <li>Product Details and Materials</li>
                <li>Payment Information</li>
                <li>Returns and Exchanges</li>
                <li>Find in Store</li>
            </ul>

        </section>

    </div>

    <script src="assets/js/shopping.js"></script>

<?php endif; ?>

</main>

</body>
</html>

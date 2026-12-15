<?php
require_once 'includes/auth.php';

/**
 * Format an integer kurus amount as a TRY currency string.
 */
function formatTry(int $kurus): string
{
    return number_format($kurus / 100, 2, ',', '.') . ' TRY';
}

/**
 * Validate and extract a safe internal return URL for Products.php or Shopping.php.
 */
function extractValidShoppingUrl(?string $candidate): ?string
{
    if ($candidate === null || $candidate === '') {
        return null;
    }

    $parts = parse_url($candidate);
    if ($parts === false || empty($parts['path'])) {
        return null;
    }

    $basename = basename($parts['path']);
    if (!in_array($basename, ['Products.php', 'Shopping.php'], true)) {
        return null;
    }

    return isset($parts['query']) && $parts['query'] !== ''
        ? $basename . '?' . $parts['query']
        : $basename;
}

if (!isset($_SESSION['basket']) || !is_array($_SESSION['basket'])) {
    $_SESSION['basket'] = [];
}

// Track the previous valid catalogue or product detail page across GET/POST cycles.
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $refererUrl = extractValidShoppingUrl($_SERVER['HTTP_REFERER'] ?? null);
    if ($refererUrl !== null) {
        $_SESSION['summary_back_url'] = $refererUrl;
    }
}

$backUrl = extractValidShoppingUrl($_SESSION['last_shopping_page'] ?? null)
    ?? extractValidShoppingUrl($_SESSION['summary_back_url'] ?? null)
    ?? 'Products.php';

// Handle basket quantity updates and item deletion via POST-Redirect-GET.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $size = trim((string) ($_POST['size'] ?? ''));
    $action = trim((string) ($_POST['action'] ?? ''));

    $allowedActions = ['increment', 'decrement', 'delete'];

    if ($productId && $productId > 0 && $size !== '' && in_array($action, $allowedActions, true)) {
        if (isset($_SESSION['basket'][$productId][$size])) {
            $currentQty = (int) $_SESSION['basket'][$productId][$size];

            if ($action === 'increment') {
                // Verify product and size still exist before incrementing.
                $checkStmt = $pdo->prepare(
                    'SELECT 1
                     FROM products p
                     INNER JOIN product_sizes ps ON ps.product_id = p.id
                     WHERE p.id = ? AND ps.size = ?
                     LIMIT 1'
                );
                $checkStmt->execute([$productId, $size]);

                if ($checkStmt->fetchColumn()) {
                    $_SESSION['basket'][$productId][$size] = max(1, $currentQty) + 1;
                }
            } elseif ($action === 'decrement') {
                if ($currentQty > 1) {
                    $_SESSION['basket'][$productId][$size] = $currentQty - 1;
                } else {
                    unset($_SESSION['basket'][$productId][$size]);
                }
            } elseif ($action === 'delete') {
                unset($_SESSION['basket'][$productId][$size]);
            }

            if (empty($_SESSION['basket'][$productId])) {
                unset($_SESSION['basket'][$productId]);
            }
        }
    }

    header('Location: Summary.php');
    exit;
}

// Fetch current product details, prices, and cover images from MySQL.
$basket = $_SESSION['basket'];
$productIds = [];
foreach ($basket as $pid => $sizes) {
    $pidInt = (int) $pid;
    if ($pidInt > 0 && is_array($sizes) && !empty($sizes)) {
        $productIds[] = $pidInt;
    }
}
$productIds = array_values(array_unique($productIds));

$productsById = [];
if (!empty($productIds)) {
    $placeholders = implode(', ', array_fill(0, count($productIds), '?'));
    $stmt = $pdo->prepare(
        "SELECT p.id, p.name, p.price, p.fit, p.color, pi.image_path
         FROM products p
         LEFT JOIN product_images pi
           ON pi.product_id = p.id AND pi.sort_order = 1
         WHERE p.id IN ($placeholders)"
    );
    $stmt->execute($productIds);

    foreach ($stmt->fetchAll() as $row) {
        $productsById[(int) $row['id']] = $row;
    }
}

$basketLines = [];
$grandTotalKurus = 0;
$totalItemsCount = 0;

foreach ($basket as $pid => $sizes) {
    $pidInt = (int) $pid;
    if (!isset($productsById[$pidInt]) || !is_array($sizes)) {
        continue;
    }

    $product = $productsById[$pidInt];
    $unitKurus = (int) round(((float) $product['price']) * 100);

    foreach ($sizes as $sizeKey => $qtyRaw) {
        $sizeStr = (string) $sizeKey;
        $qty = (int) $qtyRaw;
        if ($sizeStr === '' || $qty <= 0) {
            continue;
        }

        $lineKurus = $unitKurus * $qty;
        $grandTotalKurus += $lineKurus;
        $totalItemsCount += $qty;

        $basketLines[] = [
            'product_id' => $pidInt,
            'name' => $product['name'],
            'fit' => $product['fit'],
            'color' => $product['color'],
            'image_path' => $product['image_path'] ?: 'assets/images/marcus-1.jpg',
            'size' => $sizeStr,
            'quantity' => $qty,
            'unit_kurus' => $unitKurus,
            'line_kurus' => $lineKurus,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mavi | Basket Summary</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php require 'includes/header.php'; ?>

<main class="container">

    <div class="page-top-bar">
        <?php require 'includes/back.php'; ?>
    </div>

    <p class="eyebrow">SHOPPING BAG</p>
    <h1>Basket Summary</h1>

    <?php if (empty($basketLines)): ?>

        <section class="empty-basket">
            <div class="empty-basket-image">
                <img src="assets/images/marcus-1.jpg" alt="Mavi Jeans Collection">
            </div>
            <div class="empty-basket-content">
                <h2>Your basket is empty</h2>
                <p>Looks like you haven't added any jeans to your bag yet.</p>
                <p class="summary-total-line">
                    Grand Total: <strong><?= htmlspecialchars(formatTry(0)) ?></strong>
                </p>
                <a class="primary-button" href="Products.php">Browse Jeans</a>
            </div>
        </section>

    <?php else: ?>

        <div class="basket-layout">

            <section class="basket-list" aria-label="Basket items">
                <?php foreach ($basketLines as $line): ?>
                    <article class="basket-item">
                        <a class="basket-item-image"
                           href="Shopping.php?id=<?= $line['product_id'] ?>">
                            <img src="<?= htmlspecialchars($line['image_path']) ?>"
                                 alt="<?= htmlspecialchars($line['name']) ?>">
                        </a>

                        <div class="basket-item-details">
                            <h2>
                                <a href="Shopping.php?id=<?= $line['product_id'] ?>">
                                    <?= htmlspecialchars($line['name']) ?>
                                </a>
                            </h2>
                            <p class="basket-meta">
                                Fit: <?= htmlspecialchars($line['fit']) ?>
                                &middot;
                                Color: <?= htmlspecialchars($line['color']) ?>
                                &middot;
                                Size: <strong><?= htmlspecialchars($line['size']) ?></strong>
                            </p>
                            <p class="price">
                                Unit price: <?= htmlspecialchars(formatTry($line['unit_kurus'])) ?>
                            </p>

                            <div class="basket-actions">
                                <div class="quantity-controls">
                                    <form method="POST" action="Summary.php" class="inline-form">
                                        <input type="hidden" name="product_id" value="<?= $line['product_id'] ?>">
                                        <input type="hidden" name="size" value="<?= htmlspecialchars($line['size']) ?>">
                                        <input type="hidden" name="action" value="decrement">
                                        <button type="submit" class="qty-button" aria-label="Decrease quantity">-</button>
                                    </form>

                                    <span class="qty-value"><?= $line['quantity'] ?></span>

                                    <form method="POST" action="Summary.php" class="inline-form">
                                        <input type="hidden" name="product_id" value="<?= $line['product_id'] ?>">
                                        <input type="hidden" name="size" value="<?= htmlspecialchars($line['size']) ?>">
                                        <input type="hidden" name="action" value="increment">
                                        <button type="submit" class="qty-button" aria-label="Increase quantity">+</button>
                                    </form>
                                </div>

                                <form method="POST" action="Summary.php" class="inline-form">
                                    <input type="hidden" name="product_id" value="<?= $line['product_id'] ?>">
                                    <input type="hidden" name="size" value="<?= htmlspecialchars($line['size']) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button type="submit" class="delete-button">Remove</button>
                                </form>
                            </div>
                        </div>

                        <div class="basket-item-subtotal">
                            <span class="subtotal-label">Subtotal</span>
                            <span class="price"><?= htmlspecialchars(formatTry($line['line_kurus'])) ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>

            <aside class="basket-summary-card">
                <h2>Order Summary</h2>
                <div class="summary-row">
                    <span>Items</span>
                    <span><?= $totalItemsCount ?></span>
                </div>
                <div class="summary-row summary-grand-total">
                    <span>Grand Total</span>
                    <span class="price"><?= htmlspecialchars(formatTry($grandTotalKurus)) ?></span>
                </div>
                <a class="primary-button summary-continue" href="Products.php">
                    Continue Shopping
                </a>
            </aside>

        </div>

    <?php endif; ?>

</main>

</body>
</html>

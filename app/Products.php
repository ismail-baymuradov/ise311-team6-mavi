<?php
require_once 'includes/auth.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// "Filtreleri Temizle" bağlantısına basıldıysa kayıtlı filtreleri sıfırla.
if (isset($_GET['clear'])) {
    $_SESSION['catalogue'] = ['q' => '', 'fit' => '', 'color' => ''];
    header('Location: Products.php');
    exit;
}

// Arama/filtre değerlerini GET'ten al; yoksa (ör. Shopping.php'den geri
// dönüşte) session'dan al. Böylece seçimler korunur.
$q = $_GET['q'] ?? ($_SESSION['catalogue']['q'] ?? '');
$fit = $_GET['fit'] ?? ($_SESSION['catalogue']['fit'] ?? '');
$color = $_GET['color'] ?? ($_SESSION['catalogue']['color'] ?? '');

if (!is_string($q)) {
    $q = '';
}
if (!is_string($fit)) {
    $fit = '';
}
if (!is_string($color)) {
    $color = '';
}

// Aramayı en fazla 100 karakterle sınırla.
$q = trim($q);
$q = function_exists('mb_substr') ? mb_substr($q, 0, 100, 'UTF-8') : (preg_match('/^.{0,100}/us', $q, $match) ? $match[0] : '');

// Fit seçenekleri.
$fitStmt = $pdo->prepare(
    "SELECT DISTINCT fit FROM products
     WHERE fit IS NOT NULL AND fit <> ''
     ORDER BY fit"
);
$fitStmt->execute();
$fitOptions = $fitStmt->fetchAll(PDO::FETCH_COLUMN);

// Renk seçenekleri.
$colorStmt = $pdo->prepare(
    "SELECT DISTINCT color FROM products
     WHERE color IS NOT NULL AND color <> ''
     ORDER BY color"
);
$colorStmt->execute();
$colorOptions = $colorStmt->fetchAll(PDO::FETCH_COLUMN);

// GET/session'dan gelen fit ve rengi, listede yoksa boş say.
if (!in_array($fit, $fitOptions, true)) {
    $fit = '';
}
if (!in_array($color, $colorOptions, true)) {
    $color = '';
}

// Seçimleri session'a yaz (Shopping.php geri dönüşte okusun).
$_SESSION['catalogue'] = ['q' => $q, 'fit' => $fit, 'color' => $color];

// Tüm katalog ürünlerini çek.
$sql = "SELECT p.id, p.name, p.description, p.price, p.fit, p.color, pi.image_path
        FROM products AS p
        LEFT JOIN product_images AS pi
          ON pi.product_id = p.id AND pi.sort_order = 1
        WHERE 1 = 1";
$params = [];

if ($q !== '') {
    // LIKE içinde % ve _ karakterlerinin joker sayılmaması için kaçışla.
    $like = '%' . strtr($q, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
    $sql .= " AND (p.name LIKE :q_name ESCAPE '!' OR p.description LIKE :q_desc ESCAPE '!')";
    $params[':q_name'] = $like;
    $params[':q_desc'] = $like;
}

if ($fit !== '') {
    $sql .= " AND p.fit = :fit";
    $params[':fit'] = $fit;
}

if ($color !== '') {
    $sql .= " AND p.color = :color";
    $params[':color'] = $color;
}

$sql .= " ORDER BY p.id";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mavi Jeans | Jean Ürünleri</title>
    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>
    <?php require 'includes/header.php'; ?>

    <main class="container">
        <?php $backUrl = 'Index.php'; ?>
        <?php require 'includes/back.php'; ?>

        <h1>Jean Ürünleri</h1>

        <form class="catalogue-filter-form" method="get" action="Products.php">
            <div>
                <label for="q">Ara</label>
                <input type="search" id="q" name="q" maxlength="100"
                       value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="Ürün adı veya açıklama">
            </div>
            <div>
                <label for="fit">Fit</label>
                <select id="fit" name="fit">
                    <option value="">Tümü</option>
                    <?php foreach ($fitOptions as $fitOption): ?>
                        <option value="<?= htmlspecialchars($fitOption, ENT_QUOTES, 'UTF-8') ?>"<?= $fit === $fitOption ? ' selected' : '' ?>>
                            <?= htmlspecialchars($fitOption, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="color">Renk</label>
                <select id="color" name="color">
                    <option value="">Tümü</option>
                    <?php foreach ($colorOptions as $colorOption): ?>
                        <option value="<?= htmlspecialchars($colorOption, ENT_QUOTES, 'UTF-8') ?>"<?= $color === $colorOption ? ' selected' : '' ?>>
                            <?= htmlspecialchars($colorOption, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <button class="primary-button" type="submit">Filtrele</button>
                <a href="Products.php?clear=1">Filtreleri Temizle</a>
            </div>
        </form>

        <?php if (empty($products)): ?>
            <div class="error-message">
                <p>Aramanızla eşleşen ürün bulunamadı. Filtreleri temizleyip tekrar deneyin.</p>
                <a class="primary-button" href="Products.php?clear=1">Filtreleri Temizle</a>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <a class="product-card" href="Shopping.php?id=<?= (int) $product['id'] ?>">
                        <?php if (!empty($product['image_path'])): ?>
                            <img src="<?= htmlspecialchars($product['image_path'], ENT_QUOTES, 'UTF-8') ?>"
                                 alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">
                        <?php endif; ?>
                        <div class="product-info">
                            <h2><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <p>Fit: <?= htmlspecialchars($product['fit'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p>Renk: <?= htmlspecialchars($product['color'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p class="price"><?= number_format((float) $product['price'], 2, ',', '.') ?> TRY</p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>

<?php
require_once 'Config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['logout'])) {
        $_SESSION = [];
        session_destroy();

        header('Location: Index.php');
        exit;
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        'SELECT id, email, password_hash
         FROM users
         WHERE email = ?'
    );

    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['basket'] = [];

        header('Location: Index.php');
        exit;

    } else {
        $error = 'Invalid email or password.';
    }
}

$loggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mavi | Welcome</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php require 'includes/header.php'; ?>

<main class="welcome-layout">

    <div class="welcome-image">
        <img src="assets/images/marcus-1.jpg" alt="Mavi Jeans">
    </div>

    <section class="welcome-content">

        <p class="eyebrow">MAVI DENIM COLLECTION</p>
        <h1>Find your perfect fit.</h1>
        <p>Discover our collection of jeans, fits and colors.</p>

        <?php if ($loggedIn): ?>

            <h2>Welcome!</h2>

            <p>
                Signed in as
                <?= htmlspecialchars($_SESSION['email']) ?>
            </p>

            <a class="primary-button" href="Products.php">
                Explore Products
            </a>

        <?php else: ?>

            <h2>Sign in</h2>

            <?php if ($error): ?>
                <p class="error-message">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endif; ?>

            <form method="POST" class="login-form">

                <label for="email">Email address</label>
                <input type="email" id="email" name="email"
                       placeholder="Enter your email" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Enter your password" required>

                <button class="primary-button" type="submit">
                    Sign In
                </button>

            </form>

        <?php endif; ?>

    </section>

</main>

</body>
</html>

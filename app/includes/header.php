<header class="site-header">

    <a class="logo" href="Index.php">mavi</a>

    <nav>
        <a href="Index.php">Home</a>

        <?php if (isset($_SESSION['user_id'])): ?>

            <a href="Products.php">Products</a>
            <a href="Summary.php">Basket</a>

            <form method="POST"
                  action="Index.php"
                  class="logout-form">

                <button type="submit" name="logout">
                    Logout
                </button>

            </form>

        <?php endif; ?>
    </nav>

</header>

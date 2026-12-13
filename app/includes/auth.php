<?php

require_once __DIR__ . '/../Config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: Index.php');
    exit;
}

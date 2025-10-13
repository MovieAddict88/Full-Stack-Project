<?php
include_once 'templates/header.php';

if (isset($_GET['page'])) {
    $page = $_GET['page'];
    $page_path = 'views/' . $page . '.php';
    if (file_exists($page_path)) {
        include_once $page_path;
    } else {
        include_once 'views/home.php'; // Default to home if page not found
    }
} else {
    include_once 'views/home.php'; // Default to home
}

include_once 'templates/footer.php';
?>
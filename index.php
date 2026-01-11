<?php

$allowedPages = ['inicio', 'calculadora'];
$page = $_GET['page'] ?? 'inicio';

if (!in_array($page, $allowedPages, true)) {
    $page = 'inicio';
}

$pageFile = __DIR__ . "/pages/{$page}.php";

require __DIR__ . "/layouts/header.php";
?>
<main class="contenedor">
    <?php require $pageFile; ?>
</main>
<?php
require __DIR__ . "/layouts/footer.php";
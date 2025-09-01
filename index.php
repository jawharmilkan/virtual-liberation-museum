<?php
$page = $_GET['page'] ?? 'login'; // Default page = login
include "partials/header.php";
include "pages/$page.php";
include "partials/footer.php";
?>

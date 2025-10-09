<!DOCTYPE html>

<?php
$directory_prefix = "";
require_once($directory_prefix . "Assets/php/main.php");
?>

<html lang="en">


<head>
    <!-- Meta tags -->
    <meta charset="UTF-8">
    <meta name="author" content="David, Matija">
    <meta name="description" content="A catalog for DVD Samobor vehicles and equipment">
    <meta name="keywords" content="Catalog, DVD, Samobor, Vehicle, Equipment, 210, 220, 221, 280">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Title & Favicon -->
    <title> DVD Samobor Katalog </title>
    <link href="<?= $favicon_url ?>" rel="icon" type="image/svg+xml">

    <!-- CSS files -->
    <link href="<?= $index_css_url ?>" rel="stylesheet" type="text/css">
    <link href="<?= $navigation_css_url ?>" rel="stylesheet" type="text/css">

    <!-- Script files -->
    <script defer src="<?= $main_script_url ?>"></script>
    <script defer src="<?= $navigation_script_url ?>"></script>
</head>


<body>
    
    <main class="full_height">

        <img class="full_height full_width" src="<?= $main_image_url ?>" alt="Main Image">

    </main>

</body>

</html>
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
    <meta name="description" content="A website where you can play Tic Tac Toe">
    <meta name="keywords" content="Tic Tac Toe, Noughts and Crosses, Xs and Os, Game, Play">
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

    <!-- Header & Navigation -->
    <?php
    //include_once($navigation_php_url);
    ?>
    
    <main style="height: 100svh;">

        <img src="<?= $main_image_url ?>" alt="" style="height: auto;">

    </main>

</body>

</html>
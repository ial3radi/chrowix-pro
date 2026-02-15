<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="author" content="MdAasifShah">

    <!-- Title -->
    <title><?php echo esc_html(get_bloginfo('name')); ?></title>
	
    <!-- Included CSS -->
    <link rel="stylesheet" href="<?php echo CHROMAX_THEME_URI ?>/assets/vendors/css/animate.css">
    <link rel="stylesheet" href="<?php echo CHROMAX_THEME_URI ?>/assets/vendors/css/all.min.css">
    <!-- Theme CSS -->
    <link rel="stylesheet" href="<?php echo CHROMAX_THEME_URI ?>/assets/css/core.css">
    <link rel="stylesheet" href="<?php echo CHROMAX_THEME_URI ?>/assets/css/themes.css"> <!-- themes_backup_px -->

</head>

<body>

    <?php  get_template_part('template-parts/prebuilt-sections/section','comingsoon'); ?>

    <!--===// Start: Scripts
    =================================-->
    <script src="<?php echo CHROMAX_THEME_URI ?>/assets/vendors/js/jquery.min.js"></script>
    <script src="<?php echo CHROMAX_THEME_URI ?>/assets/vendors/js/jquery.countdown.min.js"></script>
    <script src="<?php echo CHROMAX_THEME_URI ?>/assets/vendors/js/wow.min.js"></script>
    <!-- End: Scripts
    =================================-->

</body>

</html>
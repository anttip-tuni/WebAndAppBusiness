<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?php bloginfo('stylesheet_url'); ?>">
    <?php wp_head(); ?>
</head>



<body <?php body_class(); ?>>

    <div id="wrapper">
        <header>
            <div id="branding"> <a href="<?php bloginfo('url'); ?>">
                    <h1>
                        <?php bloginfo('name'); ?>
                    </h1>
                </a>
            </div>
            <nav>
                <?php wp_nav_menu(array('theme_location' => 'primary-menu')); ?>

            </nav>
        </header>
       
        


  
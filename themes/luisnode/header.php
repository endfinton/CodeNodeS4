<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); /* WordPress head hook */ ?>
</head>
<body <?php body_class(); ?>>
    <header>
        <div class="container">
            <nav>
                <?php
                /* Display primary navigation menu */
                if ( has_nav_menu( 'primary' ) ) {
                    wp_nav_menu( array( 'theme_location' => 'primary' ) );
                }
                ?>
            </nav>
            <?php /* Display site title and link to home */ ?>
            <h1><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="text-decoration:none; color:inherit;"><?php bloginfo( 'name' ); ?></a></h1>
            <p><?php bloginfo( 'description' ); ?></p>
        </div>
    </header>

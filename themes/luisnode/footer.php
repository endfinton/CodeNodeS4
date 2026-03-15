    <footer>
        <div class="container">
            <nav class="footer-nav">
                <?php
                /* Display footer navigation menu */
                if ( has_nav_menu( 'footer' ) ) {
                    wp_nav_menu( array( 
                        'theme_location' => 'footer',
                        'container'      => false,
                        'menu_class'     => 'footer-menu'
                    ) );
                }
                ?>
            </nav>
            <?php /* Copyright notice with current year */ ?>
            <p>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</p>
        </div>
    </footer>
    <?php wp_footer(); /* WordPress footer hook */ ?>
</body>
</html>

<?php get_header(); /* Load header template */ ?>

<main class="container">
    <?php
    /* Start the WordPress loop */
    if ( have_posts() ) :
        while ( have_posts() ) : the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <div class="post-content">
                    <?php the_content(); ?>

                    <?php 
                    /* Auto-detect and display filled ACF fields */
                    if( function_exists('get_field_objects') ):
                        $fields = get_field_objects();
                        if( $fields ): ?>
                            <div class="project-info-box">
                                <?php foreach( $fields as $field ): 
                                    if( !empty($field['value']) ): ?>
                                        <p>🏷️ <strong><?php echo esc_html($field['label']); ?>:</strong> 
                                        <?php 
                                            if( is_array($field['value']) ) {
                                                echo esc_html(implode(', ', $field['value']));
                                            } else {
                                                echo $field['value']; 
                                            }
                                        ?>
                                        </p>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </article>
            <?php
        endwhile;
    else :
        echo '<p>No content found.</p>';
    endif;
    ?>
</main>

<?php get_footer(); /* Load footer template */ ?>

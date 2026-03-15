<?php get_header(); /* Load header template */ ?>

<main class="container">
    <?php
    /* Start the single post loop */
    if ( have_posts() ) :
        while ( have_posts() ) : the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('single-post-view'); ?>>
                
                <header class="post-header">
                    <h1 class="post-title"><?php the_title(); ?></h1>
                    <div class="post-meta">
                        <span class="post-date">📅 <?php echo get_the_date(); ?></span>
                        <span class="post-author">👤 <?php the_author(); ?></span>
                        
                        <?php 
                        /* Fetch and display ACF fields in meta area */
                        if( function_exists('get_field_objects') ):
                            $fields = get_field_objects();
                            if( $fields ):
                                foreach( $fields as $field ): 
                                    if( !empty($field['value']) ): ?>
                                        <span class="post-acf-meta">
                                            🏷️ <strong><?php echo esc_html($field['label']); ?>:</strong> 
                                            <?php 
                                                if( is_array($field['value']) ) {
                                                    echo esc_html(implode(', ', $field['value']));
                                                } else {
                                                    echo $field['value']; 
                                                }
                                            ?>
                                        </span>
                                    <?php endif;
                                endforeach;
                            endif;
                        endif; ?>
                    </div>
                </header>

                <?php /* Display featured image if exists */ ?>
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <div class="post-content">
                    <?php the_content(); ?>
                </div>

                <?php /* Next/Previous post navigation links */ ?>
                <nav class="post-navigation">
                    <div class="nav-links">
                        <div class="nav-previous"><?php previous_post_link('%link', '← Post anterior'); ?></div>
                        <div class="nav-next"><?php next_post_link('%link', 'Post siguiente →'); ?></div>
                    </div>
                </nav>

            </article>
            <?php
        endwhile;
    endif;
    ?>
</main>

<?php get_footer(); /* Load footer template */ ?>

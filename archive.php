<?php
get_header();
$paged = ( get_query_var('paged') ) ? get_query_var('paged') : 1;
?>



<section class="blog-page">
    <div class="container">
<div class="category-details">
	<h3><?php the_archive_title(); ?></h3>
<p><?php the_archive_description(); ?></p>
</div>
      


        <div class="row">
            <div class="col-md-8 col-md-offset-2">

                <?php if (have_posts()) : ?>
                    <?php while (have_posts()) : the_post(); ?>

                        <div class="blog-item">

                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium', ['class' => 'img-fluid']); ?>
                            <?php endif; ?>

                            <div class="date"><?php echo get_the_date(); ?></div>

                            <div class="down-content">
                                <h4><?php the_title(); ?></h4>

                                <span class="post-category">
                                    <?php
                                    $terms = get_the_terms(get_the_ID(), 'category');
                                    if ($terms && !is_wp_error($terms)) {
                                        foreach ($terms as $term) {
                                            echo '<span>' . esc_html($term->name) . '</span> ';
                                        }
                                    }
                                    ?>
                                </span>

                                <p><?php the_excerpt(); ?></p>

                                <div class="text-button">
                                    <a href="<?php the_permalink(); ?>">Continue Reading</a>
                                </div>
                            </div>

                        </div>

                    <?php endwhile; ?>
                <?php else : ?>
                    <p>No posts found.</p>
                <?php endif; ?>

            </div>
        </div>

        <!-- PAGINATION -->
        <div class="pagination">
            <?php
            global $wp_query;

            echo paginate_links(array(
                'total'     => $wp_query->max_num_pages,
                'current'   => $paged,
                'prev_text' => '« Prev',
                'next_text' => 'Next »'
            ));
            ?>
        </div>

    </div>
</section>

<section class="sign-up">
    <div class="container">
        <?php echo do_shortcode('[contact-form-7 id="c9d3737"]'); ?>
    </div>
</section>

<?php get_footer(); ?>

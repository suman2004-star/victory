<?php
/*
 Template Name: Blog
*/
get_header();

$paged = ( get_query_var('paged') ) ? get_query_var('paged') : 1;
?>

<!-- PAGE HEADING -->
<section class="page-heading">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Our Blog</h1>
                <p>You can feel free to use our template for any purpose of your websites.</p>
            </div>
        </div>
    </div>
</section>

<!-- BLOG PAGE -->
<section class="blog-page">
    <div class="container">

        <!-- ================= CATEGORY LIST ================= -->
        <div class="blog-categories">
            <?php
            $categories = get_terms(array(
                'taxonomy'   => 'category',
                'hide_empty' => true
            ));

            if (!empty($categories) && !is_wp_error($categories)) {
                foreach ($categories as $category) {
                    echo '<a href="' . esc_url(get_term_link($category)) . '" class="category-item">';
                    echo esc_html($category->name);
                    echo '</a> ';
                }
            }
            ?>
        </div>

        <div class="row">
            <div class="col-md-8 col-md-offset-2">

                <?php
                // ================= BLOG QUERY =================
                $args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 3,
                    'paged'          => $paged
                );

                $query = new WP_Query($args);

                if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post();
                ?>

                <!-- BLOG ITEM -->
                <div class="blog-item">

                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium', ['class' => 'img-fluid']); ?>
                    <?php endif; ?>

                    <div class="date"><?php echo get_the_date(); ?></div>

                    <div class="down-content">
                        <h4><?php the_title(); ?></h4>

                        <!-- POST CATEGORIES -->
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

                <?php
                    endwhile;
                endif;

                wp_reset_postdata();
                ?>

            </div>
        </div>

        <!-- ================= PAGINATION ================= -->
        <div class="pagination">
            <?php
            echo paginate_links(array(
                'total'     => $query->max_num_pages,
                'current'   => $paged,
                'prev_text' => '« Prev',
                'next_text' => 'Next »'
            ));
            ?>
        </div>

    </div>
</section>

<!-- NEWSLETTER -->
<section class="sign-up">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="heading">
                    <h2>Signup for our newsletters</h2>
                </div>
            </div>
        </div>

        <?php echo do_shortcode('[contact-form-7 id="c9d3737" title="Contact Form 2"]'); ?>
    </div>
</section>

<?php get_footer(); ?>

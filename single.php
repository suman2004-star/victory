<?php
get_header();
?>
<?php
 if(have_posts()) {
	while(have_posts()) {
		the_post();
		$blogdetails = get_field('blog_type_details');
		// print_r($blogdetails)
?>
<div class="container">
	<div class="single-post">
		<div class="row">
			<div class="col-12">
				<div class="post-image text-center">
					<?php if(has_post_thumbnail()) { ?>
					<?php the_post_thumbnail('medium', ['class' => 'img-fluid']); ?>
					<?php } ?>
				</div>
				<div class="down-content">
                            <h2><?php the_title() ?></h2>
                            <span><?php the_category(', '); ?> / <?php the_author(); ?></span>
                            <p><?php echo $blogdetails['blog'] ?></p>
                        </div>
			</div>
		</div>
	</div>
</div>
<?php
 } }
?>
<?php
get_footer()
?> 

	

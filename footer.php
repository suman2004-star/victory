<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package custom_project
 */

?>

	<footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <p>Copyright &copy; 2020 Victory</p>
                </div>
                <div class="col-md-4">
                   <ul class="social-icons">
    <?php if (get_theme_mod('footer_facebook_link')) : ?>
        <li><a href="<?php echo esc_url(get_theme_mod('footer_facebook_link')); ?>" target="_blank">
            <i class="fa fa-facebook"></i></a>
        </li>
    <?php endif; ?>

    <?php if (get_theme_mod('footer_twitter_link')) : ?>
        <li><a href="<?php echo esc_url(get_theme_mod('footer_twitter_link')); ?>" target="_blank">
            <i class="fa fa-twitter"></i></a>
        </li>
    <?php endif; ?>

    <?php if (get_theme_mod('footer_linkedin_link')) : ?>
        <li><a href="<?php echo esc_url(get_theme_mod('footer_linkedin_link')); ?>" target="_blank">
            <i class="fa fa-linkedin"></i></a>
        </li>
    <?php endif; ?>

    <?php if (get_theme_mod('footer_rss_link')) : ?>
        <li><a href="<?php echo esc_url(get_theme_mod('footer_rss_link')); ?>" target="_blank">
            <i class="fa fa-rss"></i></a>
        </li>
    <?php endif; ?>

    <?php if (get_theme_mod('footer_dribbble_link')) : ?>
        <li><a href="<?php echo esc_url(get_theme_mod('footer_dribbble_link')); ?>" target="_blank">
            <i class="fa fa-dribbble"></i></a>
        </li>
    <?php endif; ?>
</ul>

                </div>
                <div class="col-md-4">
                    <p>Design: Victory</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
    <script>window.jQuery || document.write('<script src="<?php echo get_template_directory_uri() ?>/js/vendor/jquery-1.11.2.min.js"><\/script>')</script>

    <script src="<?php echo get_template_directory_uri() ?>/js/vendor/bootstrap.min.js"></script>

    <script src="<?php echo get_template_directory_uri() ?>/js/plugins.js"></script>
    <script src="<?php echo get_template_directory_uri() ?>/js/main.js"></script>

    <script type="text/javascript">
    $(document).ready(function() {
        // navigation click actions 
        $('.scroll-link').on('click', function(event){
            event.preventDefault();
            var sectionID = $(this).attr("data-id");
            scrollToID('#' + sectionID, 750);
        });
        // scroll to top action
        $('.scroll-top').on('click', function(event) {
            event.preventDefault();
            $('html, body').animate({scrollTop:0}, 'slow');         
        });
        // mobile nav toggle
        $('#nav-toggle').on('click', function (event) {
            event.preventDefault();
            $('#main-nav').toggleClass("open");
        });
    });
    // scroll function
    function scrollToID(id, speed){
        var offSet = 0;
        var targetOffset = $(id).offset().top - offSet;
        var mainNav = $('#main-nav');
        $('html,body').animate({scrollTop:targetOffset}, speed);
        if (mainNav.hasClass("open")) {
            mainNav.css("height", "1px").removeClass("in").addClass("collapse");
            mainNav.removeClass("open");
        }
    }
    if (typeof console === "undefined") {
        console = {
            log: function() { }
        };
    }
    </script>
	<?php wp_footer(); ?>
</body>
</html>





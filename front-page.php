<?php
/** 
* front-page.php = 테마 구성의 필수파일 입니다. 
* @link https://k-thememarket.com/
* @package     ktheme_starter
* @author      Young-Bin <touchxe@gmail.com>
* @since       1.0.0
*
**/
get_header();
global $wp_query, $post, $wpdb;
$page_id = $post->ID;

$slider_width = get_theme_mod('slider_width','full');
$front_page_width = get_theme_mod('front_page_width','full');


?>

<!-- 슬라이더 시작 -->
<div class="theme-slider <?php echo $slider_width ?>">
<?php 
	if(get_theme_mod('slider_type','slick') == 'custom'){
			echo do_shortcode( get_theme_mod('slider_code') );
	}
	 if(get_theme_mod('slider_type','slick') == 'slick'){
			get_template_part( 'template-parts/slider-slick');
	}
?>
</div>
<!-- 슬라이더 마침 -->



<div class="front-page <?php echo $front_page_width ?>">
	<?php the_content(); ?>
		
</div>


<?php


get_footer();

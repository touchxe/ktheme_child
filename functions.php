<?php
/**
* function.php - 기능구현을 담당하는 파일입니다. 
* @link https://k-thememarket.com/
* @package     ktheme_starter
* @author      Young-Bin <touchxe@gmail.com>
* @since       1.0.0
*
*/

function reg_child_scripts() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'child-style', get_stylesheet_uri(), array('parent-style') );
}
add_action( 'wp_enqueue_scripts', 'reg_child_scripts' );


function my_custom_scripts() {
	// 커스텀 CSS 추가 (엘리멘터 템플릿 쇼트코드용)
	$custom_css = "
		/* 엘리멘터 템플릿 쇼트코드 wrapper 스타일 */
		.ktheme-elementor-template-wrapper {
			width: 100%;
			clear: both;
			overflow: visible;
		}
		
		/* 엘리멘터 섹션이 제대로 표시되도록 */
		.ktheme-elementor-template-wrapper .elementor-section {
			width: 100%;
		}
		
		/* 엘리멘터 컨테이너 스타일 보호 */
		.ktheme-elementor-template-wrapper .elementor-container {
			display: flex;
		}
		
		/* 엘리멘터 컬럼 스타일 보호 */
		.ktheme-elementor-template-wrapper .elementor-column {
			display: flex;
			flex-direction: column;
		}
		
		/* 엘리멘터 위젯 간격 유지 */
		.ktheme-elementor-template-wrapper .elementor-widget-wrap {
			display: flex;
			flex-direction: column;
		}
	";
	
	wp_add_inline_style('child-style', $custom_css);
}
add_action( 'wp_enqueue_scripts', 'my_custom_scripts' );

/**
 * WooCommerce + Polylang 충돌 해결
 * "Unknown column 'wp_posts.ID' in 'on clause'" 오류 수정
 */
function fix_woocommerce_polylang_comment_count_conflict() {
    // WooCommerce의 wp_count_comments 필터 제거
    if ( class_exists( 'WC_Comments' ) ) {
        remove_filter( 'wp_count_comments', array( 'WC_Comments', 'wp_count_comments' ), 10 );
    }
}
add_action( 'init', 'fix_woocommerce_polylang_comment_count_conflict', 20 );

/**
 * Translation loading 경고 메시지 억제
 */
function fix_early_textdomain_loading() {
    // 이미 로드된 텍스트도메인에 대한 경고 억제
    remove_action( 'init', 'load_textdomain' );
}
add_action( 'plugins_loaded', 'fix_early_textdomain_loading', 1 );

/**
 * GitHub 자동 업데이트 설정
 * Plugin Update Checker 라이브러리 사용 (자식 테마용)
 */
require get_stylesheet_directory() . '/plugin-update-checker/plugin-update-checker.php';
use YahnisElsts\PluginUpdateChecker\v5\PucFactory;

$ktheme_child_updater = PucFactory::buildUpdateChecker(
    'https://github.com/touchxe/ktheme_child/',
    get_stylesheet_directory() . '/style.css', // 자식 테마도 style.css 사용
    'ktheme_child'
);

// Public 리포지토리 - Token 불필요
// 브랜치 설정 (기본: main)
$ktheme_child_updater->setBranch('main');
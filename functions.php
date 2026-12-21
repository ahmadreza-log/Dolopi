<?php
// Load the component stylesheet before the generated utilities and refresh caches after edits.
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style( 'dolopi', get_stylesheet_uri(), [], filemtime( get_stylesheet_directory() . '/style.css' ) );
    wp_enqueue_style( 'dolopi-tailwind', get_theme_file_uri( 'assets/tailwind.css' ), [ 'dolopi' ], filemtime( get_theme_file_path( 'assets/tailwind.css' ) ) );
} );

const DOLOPI_ABOUT = 'دولوپی دستیار آشپزی شماست. با موادی که در خانه دارید، برای هر وعده یک غذای خوشمزه پیدا کنید. از غذاهای ایرانی و سالادهای تازه تا دسر و شیرینی، پیشنهادهای ما را ببینید و برای آشپزی امروزتان ایده بگیرید.';

// Expose the header menu and logo in the WordPress administration screens.
add_action( 'after_setup_theme', function () {
    register_nav_menu( 'primary', 'فهرست سربرگ' );
    add_theme_support( 'custom-logo', [ 'flex-width' => true, 'flex-height' => true ] );
} );

// Store the About content and list visibility independently for this theme.
add_action( 'customize_register', function ( $customizer ) {
    $section = 'dolopi_settings';
    $customizer->add_section( $section, [ 'title' => 'تنظیمات دولوپی' ] );
    $customizer->add_setting( 'dolopi_about_image', [ 'sanitize_callback' => 'esc_url_raw' ] );
    $customizer->add_control( new WP_Customize_Image_Control( $customizer, 'dolopi_about_image', [
        'section' => $section, 'label' => 'تصویر درباره ما',
    ] ) );
    $customizer->add_setting( 'dolopi_about', [
        'default' => DOLOPI_ABOUT, 'sanitize_callback' => 'sanitize_textarea_field',
    ] );
    $customizer->add_control( 'dolopi_about', [
        'section' => $section, 'label' => 'متن درباره ما', 'type' => 'textarea',
    ] );
    foreach ( [ 'dolopi_menu' => 'نمایش فهرست سربرگ', 'dolopi_categories' => 'نمایش فهرست دسته‌بندی‌ها' ] as $key => $label ) {
        $customizer->add_setting( $key, [ 'default' => true, 'sanitize_callback' => 'wp_validate_boolean' ] );
        $customizer->add_control( $key, [ 'section' => $section, 'label' => $label, 'type' => 'checkbox' ] );
    }
} );

// Use the same Site Identity image in both templates, falling back to the supplied artwork.
function dolopi_logo_url() {
    return wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'medium' ) ?: get_theme_file_uri( 'assets/brand.webp' );
}

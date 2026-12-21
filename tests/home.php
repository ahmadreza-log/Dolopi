<?php
if ( PHP_SAPI !== 'cli' ) exit;
$_SERVER['SERVER_NAME']='localhost';
$_SERVER['REQUEST_URI']='/';
chdir( dirname( __DIR__ ) );
require '../../../wp-load.php';
// Exercise the fallback links independently of the site's saved menu assignments.
wp_set_current_user(0);
add_filter('theme_mod_nav_menu_locations','__return_empty_array');
add_filter('pre_option_users_can_register', '__return_zero');
add_filter('theme_mod_dolopi_menu','__return_true');
function check_dolopi( $result, $label ) {
    if ( ! $result ) throw new Exception( $label );
}
ob_start();
require 'header.php';
$guest=ob_get_clean();
check_dolopi(str_contains($guest,'wp-login.php') && str_contains($guest,'class="account"') && substr_count($guest,'<li>')===4 && str_contains($guest,'<nav'),'guest');
// Registration policy must not add another visible account control.
add_filter('pre_option_users_can_register','__return_true');
add_filter('theme_mod_dolopi_menu','__return_false');
ob_start();
require 'header.php';
$open=ob_get_clean();
check_dolopi(str_contains($open,'wp-login.php') && !str_contains($open,'action=register') && !str_contains($open,'<nav'),'single guest control and hidden menu');
// Verify the profile destination and homepage settings in the same request.
wp_set_current_user(get_users(['number'=>1,'fields'=>'ID'])[0]);
add_filter('theme_mod_dolopi_categories','__return_false');
add_filter('theme_mod_dolopi_about',fn()=>'<test>');
add_filter('theme_mod_dolopi_about_image',fn()=>'https://example.org/test.jpg');
ob_start();
require 'header.php'; require 'front-page.php';
$html=ob_get_clean();
check_dolopi(str_contains($html,'profile.php') && str_contains($html,'class="account"'),'profile');
check_dolopi(!str_contains($html,'data-category=') && str_contains($html,'id="finder"'),'hidden categories');
check_dolopi(str_contains($html,'&lt;test&gt;') && str_contains($html,'https://example.org/test.jpg'),'about');
// The collapsed mobile toolbar reuses the desktop form and account destination.
check_dolopi(substr_count($guest, 'role="search"') === 1 && str_contains($guest, 'aria-controls="header-actions"') && str_contains($guest, 'id="header-actions"'), 'mobile menu');
check_dolopi(substr_count($html, 'aria-pressed="false">') >= 3 && str_contains($html, 'id="ingredients"'), 'ingredient picker');
echo "Passed\n";



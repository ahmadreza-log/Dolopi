<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <!-- WordPress prints theme styles and plugin metadata through wp_head. -->
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<!-- The RTL wrapper continues through the page content and closes in footer.php. -->
<div class="dolopi" dir="rtl" lang="fa" id="top">
<header class="w-full site-header">
    <div class="bar container mx-auto">
        <!-- Site Identity supplies the logo, with the PDF artwork as fallback. -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img class="brand" src="<?php echo esc_url( dolopi_logo_url() ); ?>" alt="دولوپی"></a>
        <!-- On phones the same menu, search and account link expand below the logo. -->
        <button class="menu-toggle" aria-expanded="false" aria-controls="header-actions" aria-label="فهرست">
            <svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                <path d="M7 13h30M7 22h30M7 31h30"/>
            </svg>
        </button>
        <div id="header-actions">
        <!-- Keep the four reference links until a primary menu is assigned. -->
        <?php if ( get_theme_mod( 'dolopi_menu', true ) ) : ?>
            <nav aria-label="فهرست اصلی">
                <?php if ( has_nav_menu( 'primary' ) ) : ?>
                    <?php wp_nav_menu( [ 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'navigation', 'depth' => 2 ] ); ?>
                <?php else : ?>
                    <ul class="navigation">
                    <?php foreach ( [ '' => 'صفحه اصلی', '#about' => 'درباره ما', '#contact' => 'تماس با ما', '#blog' => 'فود بلاگ' ] as $anchor => $title ) : ?>
                        <li><a href="<?php echo esc_url( home_url( '/' ) . $anchor ); ?>"><?php echo esc_html( $title ); ?></a></li>
                    <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
        <!-- Native WordPress search also works when the homepage script is unavailable. -->
        <form role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <input type="search" name="s" aria-label="جستجو" placeholder="بهم بگو چی داری، بهت بگم چی بپزی ..." value="<?php echo get_search_query(); ?>" required>
            <button aria-label="جستجو">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <circle cx="11.5" cy="11.5" r="9.5"/>
                    <path d="M18.5 18.5 22 22" stroke-linecap="round"/>
                </svg>
            </button>
        </form>
        <!-- The same account icon opens the profile or the WordPress login screen. -->
        <?php $signed_in = is_user_logged_in(); ?>
        <a class="account" href="<?php echo esc_url( $signed_in ? get_edit_profile_url() : wp_login_url( home_url( '/' ) ) ); ?>"
           aria-label="<?php echo $signed_in ? 'پروفایل من' : 'ورود'; ?>">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <circle cx="12" cy="6" r="4"/>
                <path d="M20 17.5c0 2.5 0 4.5-8 4.5s-8-2-8-4.5 3.58-4.5 8-4.5 8 2 8 4.5Z"/>
            </svg>
        </a>
        </div>
    </div>
</header>

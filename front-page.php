<?php
$assets = esc_url( get_theme_file_uri( 'assets/' ) );
$categories = [
	'steak' => 'غذاهای ایرانی', 'salad' => 'سالاد ها', 'pizza' => 'فست فود',
	'fish' => 'دریایی', 'sweets' => 'دسر و شیرینی', 'pan' => 'سه سوته ها',
];
$posts = [
	'ramadan' => [ '۱۶ کاری که به حفظ سلامتی در ماه رمضان کمک می‌کنند', 'در ماه پر برکت رمضان، مسلمانان به مهمانی خدا می‌روند. برای برنامه‌ریزی وعده‌های سحر و افطار از قبل فهرستی از غذاهای دلخواه خود تهیه کنید.' ],
	'pomegranate' => [ 'چرا نباید پوست انار را دور بریزیم؟', 'فصل پاییز رسیده و میوه‌های خوش‌رنگ و خوش‌طعم پاییزی از راه رسیده‌اند. از پوست انار برای رنگ‌آمیزی طبیعی پارچه و ساخت تزئینات پاییزی استفاده کنید.' ],
	'cheese' => [ 'طرز نگهداری از پنیر و جلوگیری از خراب شدن آن', 'پنیر یکی از خوراکی‌های اصلی ما ایرانیان برای صبحانه و شام است. پنیر را در ظرف دربسته و در یخچال نگهداری کنید و برای برداشتن آن از چاقوی تمیز استفاده کنید.' ],
];
$about = nl2br( esc_html( get_theme_mod( 'dolopi_about', DOLOPI_ABOUT ) ) );
wp_enqueue_script( 'dolopi', get_theme_file_uri( 'home.js' ), [], filemtime( get_theme_file_path( 'home.js' ) ), true );
get_header();
?>
<!-- Homepage sections use full-width wrappers and centered content. -->
<main>
<section class="w-full">
<!-- The Customizer supplies the About image and plain text. -->
<div class="hero container mx-auto px-4 lg:px-8">
	<div class="card intro" id="about"><img src="<?php echo esc_url( get_theme_mod( 'dolopi_about_image' ) ?: get_theme_file_uri( 'assets/bowl.webp' ) ); ?>" alt=""><h1>درباره دولوپی</h1><p><?= $about ?></p></div>
<!-- Slide buttons carry the image URL and accessible name used by home.js. -->
	<div class="slides"><img src="<?= $assets ?>noodles.webp" alt="سوپ نودل"><div class="dots">
	<?php foreach ( [ 'noodles'=>'سوپ نودل', 'kebab'=>'کباب تابه‌ای', 'soup'=>'سوپ شیر', 'burger'=>'برگر', 'pomegranate'=>'انار', 'cheese'=>'پنیر' ] as $key => $label ) : ?>
	<button data-src="<?= $assets . $key ?>.webp" aria-label="<?= $label ?>" aria-pressed="<?= 'noodles' === $key ? 'true' : 'false' ?>"></button>
	<?php endforeach; ?>
	</div></div>
</div>
</section>
<?php if ( get_theme_mod( 'dolopi_categories', true ) ) : ?>
<section class="w-full">
<div class="container mx-auto px-4 lg:px-8">
<!-- Optional category controls share their keys with the finder. -->
<h2>دسته بندی ها</h2>
<div tabindex="0" role="region" aria-label="دسته‌بندی‌ها" class="categories grid grid-cols-3 md:grid-cols-6 gap-2.5 lg:gap-5">
<?php foreach ( $categories as $key => $label ) : ?>
<button class="card" data-category="<?= $key ?>" aria-pressed="<?= 'steak' === $key ? 'true' : 'false' ?>"><img src="<?= $assets . $key ?>.webp" alt=""><?= $label ?></button>
<?php endforeach; ?>
</div>
</div>
</section>
<?php endif; ?>
<section class="w-full">
<div class="container mx-auto px-4 lg:px-8">
<!-- The next button cycles through suggestions for the selected category. -->
<div class="suggest">
	<div><h3>یه پیشنهاد خوشمزه</h3><strong>کباب تابه‌ای مرغ</strong>
	<p>میتونی این غذا رو برای <mark>ناهار</mark> یا <mark>شام</mark> آماده کنی</p>
	<button id="next">یکی دیگه بگو</button> <span>♥ ۱۰۰ نفر پیشنهاد داده‌اند</span></div>
	<img src="<?= $assets ?>kebab.webp" alt="">
</div>
</div>
</section>
<section class="w-full">
<div class="container mx-auto px-4 lg:px-8">
<!-- Featured recipe cards use the repeated sample from the PDF. -->
<h2>خوش خوراک ها</h2>
<div tabindex="0" role="region" aria-label="خوش خوراک‌ها" class="recipes grid grid-cols-2 md:grid-cols-4 gap-2.5 lg:gap-5">
<?php for ( $i = 0; $i < 4; $i++ ) : ?>
<article class="card"><img src="<?= $assets ?>soup.webp" alt=""><h3>سوپ شیر</h3><small>دسته بندی: میان وعده، پیش غذا</small><div><b>♥</b> ۲۶۳ نفر پیشنهاد داده‌اند</div></article>
<?php endfor; ?>
</div>
</div>
</section>
<section class="w-full">
<div class="container mx-auto px-4 lg:px-8">
<!-- Filter sample dishes by category, available ingredients and meal. -->
<form class="card finder" id="finder">
	<h3>یه جست و جوی خوشمزه</h3>
	<label><span>دسته بندی</span><select><?php foreach ( $categories as $key => $label ) : ?><option value="<?= $key ?>"><?= $label ?></option><?php endforeach; ?></select></label>
	<div class="ingredients">
        <label for="ingredients">چه موادی داری؟</label>
        <input id="ingredients" placeholder="برنج، گوجه فرنگی، تخم مرغ">
        <!-- Mobile shortcuts populate the same editable input used on desktop. -->
        <div class="ingredient-options">
            <?php foreach ( [ 'برنج', 'گوجه فرنگی', 'تخم مرغ' ] as $ingredient ) : ?>
                <button type="button" aria-pressed="false"><?php echo esc_html( $ingredient ); ?></button>
            <?php endforeach; ?>
        </div>
    </div>
	<label><span>وعده</span><select><option>همه وعده‌ها</option><option>صبحانه</option><option>ناهار</option><option>شام</option></select></label>
	<button><i></i> چی بپزم ؟</button>
</form>
<!-- Both homepage searches announce results here. -->
<output aria-live="polite"></output>
</div>
</section>
<section class="w-full">
<div class="container mx-auto px-4 lg:px-8">
<!-- Food blog cards use local photos and Persian excerpts. -->
<h2 id="blog">فود بلاگ</h2>
<div tabindex="0" role="region" aria-label="فود بلاگ" class="posts grid grid-cols-1 md:grid-cols-3 gap-2.5 lg:gap-5">
<?php foreach ( $posts as $key => [ $title, $copy ] ) : ?>
<article class="card"><img src="<?= $assets . $key ?>.webp" alt=""><h3><?= $title ?></h3><p><?= $copy ?></p><small>◯　۲۶۳ دیدگاه</small></article>
<?php endforeach; ?>
</div>
</div>
</section>
</main>
<!-- Footer with the shared logo, About text, sample comment and shortcuts. -->
<footer class="w-full bg-[#555] mt-20" id="contact">
<div class="bottom container mx-auto px-4 lg:px-8">
<a href="#top" aria-label="بازگشت به بالا">↑</a>
<img class="brand" src="<?php echo esc_url( dolopi_logo_url() ); ?>" alt="دولوپی">
<div><h3>درباره دولوپی</h3><?= $about ?></div>
<div><h3>آخرین نظرات</h3>فاطمه<blockquote>این دستور خیلی خوشمزه بود. ممنون که مرحله‌های آشپزی رو ساده توضیح دادید.</blockquote></div>
<div class="shortcuts"><h3>دسترسی سریع</h3><a href="#top">صفحه اصلی</a><a href="#about">درباره ما</a><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">تماس با ما</a><a href="#blog">فود بلاگ</a><a class="mobile-account" href="<?php echo esc_url( is_user_logged_in() ? get_edit_profile_url() : wp_login_url( home_url( '/' ) ) ); ?>">حساب کاربری</a></div>
</div>
<small class="copyright" aria-label="حق نشر">©</small>
</footer>
<?php get_footer(); ?>

<?php get_header(); ?>
<!-- WordPress search results for standard form submissions. -->
<?php if ( is_search() ) : ?>
    <main class="container mx-auto px-4 lg:px-8">
        <h1>نتایج جستجو برای «<?php echo get_search_query(); ?>»</h1>
        <?php if ( ! have_posts() ) : ?>
            <p>نتیجه‌ای پیدا نشد.</p>
        <?php endif; ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article>
        <?php endwhile; ?>
        <?php the_posts_pagination(); ?>
    </main>
<?php elseif ( is_singular() && have_posts() ) : the_post(); ?>
<!-- Single posts and pages reached from navigation or results. -->
    <main class="container mx-auto px-4 lg:px-8"><?php the_content(); ?></main>
<?php endif; ?>
<?php get_footer(); ?>

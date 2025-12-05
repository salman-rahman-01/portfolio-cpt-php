<?php get_header(); ?>
<main class="container">
    <h1>Portfolio Items</h1>
    <div class="portfolio-grid">
    <?php if(have_posts()) : while(have_posts()) : the_post(); ?>
        <div class="card">
            <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium'); ?></a>
            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        </div>
    <?php endwhile; endif; ?>
    </div>
</main>
<?php get_footer(); ?>

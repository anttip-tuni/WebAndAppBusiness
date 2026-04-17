
<?php get_header(); ?>

<?php 
$hero_bg_url = get_the_post_thumbnail_url(get_the_ID(), 'full');

if (! $hero_bg_url) {
    $hero_bg_url = get_template_directory_uri() . '/images/default-hero.jpg';
}
?>

 <div id="indexhero" class="heroimage" style="background-image: url('<?php echo esc_url($hero_bg_url); ?>');">


 </div>

   <main id="index">

    <div class="content">

            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

            <h1><?php the_title(); ?> </h1>

            <?php the_content(); ?>

            <?php endwhile; else: ?>

                <p>Sorry, no posts match your criteria.</p>

            <?php endif; ?>
        
        </div>

   </main>

<?php get_footer(); ?>
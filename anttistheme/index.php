
<?php get_header(); ?>

    <main>

        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <h1><?php the_title(); ?> </h1>

        <?php the_content(); ?>

        <?php endwhile; else: ?>

            <p>Sorry, no posts match your criteria.</p>

        <?php endif; ?>

    </main>

    <aside>

        <p>Categories:</p>

        <ul>
            <li>Products</li>
            <li>News</li>
            <li>Blog</li>
            <li>Manuals</li>
            <li>Downloads</li>
        </ul>

    

    </aside>

<?php get_footer(); ?>
<?php
/*
Template Name: My Template
*/

get_header();
?>

<main id="main-content">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <div class="content">
            <?php
            while (have_posts()) :
                the_post();
                the_content();
            endwhile;
            ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
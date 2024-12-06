<?php
/**
 * Template part for displaying home page content
 *
 * @package Car Auto Parts
 * @subpackage car_auto_parts
 */

?>

<div id="main-content" class="container">
  	<?php while ( have_posts() ) : the_post(); ?>
  		<?php the_content(); ?>
  	<?php endwhile; // end of the loop. ?>
</div>
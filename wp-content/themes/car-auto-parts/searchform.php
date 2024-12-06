<?php
/**
 * Template for displaying search forms in Car Auto Parts
 *
 * @package Car Auto Parts
 * @subpackage car_auto_parts
 */
?>

<?php $car_auto_parts_unique_id = esc_attr( uniqid( 'search-form-' ) ); ?>

<form method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">	
	<input type="search" id="<?php echo esc_attr( $car_auto_parts_unique_id ); ?>" class="search-field" placeholder="<?php echo esc_attr_x( 'Search &hellip;', 'placeholder', 'car-auto-parts' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
	<button type="submit" class="search-submit"><?php echo esc_html_x( 'Search', 'submit button', 'car-auto-parts' ); ?></button>
</form>
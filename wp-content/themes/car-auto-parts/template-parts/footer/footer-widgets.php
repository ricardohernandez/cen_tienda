<?php
/**
 * Displays footer widgets if assigned
 *
 * @package Car Auto Parts
 * @subpackage car_auto_parts
 */

?>
<?php

// Determine the number of columns dynamically for the footer (you can replace this with your logic).
$car_auto_parts_number_of_footer_columns = get_theme_mod('car_auto_parts_footer_columns', 4); // Change this value as needed.

// Calculate the Bootstrap class for large screens (col-lg-X) for footer.
$car_auto_parts_col_lg_footer_class = 'col-lg-' . (12 / $car_auto_parts_number_of_footer_columns);

// Calculate the Bootstrap class for medium screens (col-md-X) for footer.
$car_auto_parts_col_md_footer_class = 'col-md-' . (12 / $car_auto_parts_number_of_footer_columns);
?>
<div class="container">
    <aside class="widget-area row" role="complementary" aria-label="<?php esc_attr_e( 'Footer', 'car-auto-parts' ); ?>">
        <div class="<?php echo esc_attr($car_auto_parts_col_lg_footer_class); ?> <?php echo esc_attr($car_auto_parts_col_md_footer_class); ?>">
            <?php dynamic_sidebar('footer-1'); ?>
        </div>
        <?php
        // Footer boxes 2 and onwards.
        for ($car_auto_parts_i = 2; $car_auto_parts_i <= $car_auto_parts_number_of_footer_columns; $car_auto_parts_i++) :
            if ($car_auto_parts_i <= $car_auto_parts_number_of_footer_columns) :
                ?>
               <div class="col-12 <?php echo esc_attr($car_auto_parts_col_lg_footer_class); ?> <?php echo esc_attr($car_auto_parts_col_md_footer_class); ?>">
                    <?php dynamic_sidebar('footer-' . $car_auto_parts_i); ?>
                </div><!-- .footer-one-box -->
                <?php
            endif;
        endfor;
        ?>
    </aside>
</div>
<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Astra
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

?>
<?php astra_content_bottom(); ?>
	</div> <!-- ast-container -->
	</div><!-- #content -->
<?php 
	astra_content_after();
		
	astra_footer_before();
		
	astra_footer();
		
	astra_footer_after(); 
?>
	</div><!-- #page -->
<?php 
	astra_body_bottom();    
	wp_footer(); 
?>

<script>
	jQuery(document).ready(function($) {
		$('.astra-cart-drawer-title').each(function() {
			if ($.trim($(this).text()) === 'Shopping Cart') {
				$(this).text('Carrito de compras');
			}
		});

		$('.wpc-filters-button-text').each(function () {
			var currentText = $(this).text().trim(); // Obtener y limpiar el texto
			if (currentText.includes('Filtered')) {
				$(this).text(currentText.replace('Filtered', 'Filtrados'));
			}
		});


 
	});
</script>


	</body>
</html>

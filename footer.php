<?php
/**
 * The template for displaying the footer.
 * Copied from parent Astra footer.php — edit as needed.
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
	window.addEventListener('load', function() {
		var loader = document.getElementById('custom-page-loader');
		if (loader) {
			loader.classList.add('hidden');
		}
	});
</script>
</body>
</html>

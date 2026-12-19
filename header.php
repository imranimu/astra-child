<?php
/**
 * The header for Astra Child Theme.
 * Copied from parent Astra header.php — edit as needed.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

?><!DOCTYPE html>
<?php astra_html_before(); ?>
<html <?php language_attributes(); ?>>
<head>
	<?php astra_head_top(); ?>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
	<?php astra_head_bottom(); ?>
	<style>
		/* Custom Page Loader Overlay */
		#custom-page-loader {
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background-color: #ffffff; /* Apnar site er background color din */
			z-index: 99999;
			display: flex;
			justify-content: center;
			align-items: center;
			transition: opacity 0.5s ease, visibility 0.5s ease;
		}

		/* Loader Animation (Ekhane ekta simple spinner) */
		.loader-spinner {
			width: 50px;
			height: 50px;
			border: 5px solid #f3f3f3;
			border-top: 5px solid #ff6600; /* Apnar brand color din */
			border-radius: 50%;
			animation: spin 1s linear infinite;
		}

		@keyframes spin {
			0% { transform: rotate(0deg); }
			100% { transform: rotate(360deg); }
		}

		/* Hide loader when page is ready */
		#custom-page-loader.hidden {
			opacity: 0;
			visibility: hidden;
		}
	</style>
</head>

<body <?php astra_schema_body(); ?> <?php body_class(); ?>>
	<?php astra_body_top(); ?>
	<?php wp_body_open(); ?>

	<div id="custom-page-loader">
		<div class="loader-spinner"></div>
	</div>

	<a
		class="skip-link screen-reader-text"
		href="#content"
		title="<?php echo esc_attr( astra_default_strings( 'string-header-skip-link', false ) ); ?>">
			<?php echo esc_html( astra_default_strings( 'string-header-skip-link', false ) ); ?>
	</a>

	<div
	<?php
		echo wp_kses_post(
			astra_attr(
				'site',
				array(
					'id'    => 'page',
					'class' => 'hfeed site',
				)
			)
		);
		?>
	>
		<?php
		astra_header_before();

		astra_header();

		astra_header_after();

		astra_content_before();
		?>
		<div id="content" class="site-content">
			<div class="ast-container">
			<?php astra_content_top(); ?>

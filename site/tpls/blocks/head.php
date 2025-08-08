<?php
	// Comment out what you don't need
	ini_set('max_execution_time', 600);
	ini_set('memory_limit', '3G'); // or you could use 1G
	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);

	$bottom_js = $main_content = '';
?>
<!DOCTYPE HTML>
<html lang="en" class="no-js">
<head>
	<meta charset="utf-8">
	<title><?php echo $meta_title; ?></title>

	<!-- Begin Meta Tags -->
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<meta name="keywords" content="<?php echo $meta_keywords; ?>">
	<meta name="description" content="<?php echo $meta_description; ?>">
	<link rel="shortcut icon" type="image/x-icon" href="">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<!-- End Meta Tags -->

	<!-- Begin Font CSS -->
	<?php //<link rel="stylesheet" media="all" href="/assets/fonts/muli/stylesheet.css"> ?>
	<!-- End Font CSS -->

	<!-- Begin CSS -->
	<?php //<link href="/assets/css/font-awesome.min.css" rel="stylesheet"> ?>
	<?php //<link rel="stylesheet" href="/assets/css/bootstrap-width-only.css"> ?>
	<?php //<link rel="stylesheet" href="/assets/css/theme.css"> ?>
	<?php //<link rel="stylesheet" type="text/css" media="print" href="/assets/css/print.css"/>?>

	<?php if ( $bootstrap_grid == 1 ) { ?>
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/dev/bootstrap-grid.css" />
	<?php }

	if ( ( $simple_style == 1 ) || ( $debug == 1 ) ) { ?>
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/dev/sanitize.css" />
	<?php }
	if ( $simple_style == 1 ) { ?>
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/dev/trashy.css" />
	<?php }
	if ( $handdrawn_style == 1 ) { ?>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Pangolin" />
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/dev/trashy.theme.css" />
	<?php }
	if ( $show_structure == 1 ) { ?>
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/dev/trashy.boxes.css" />
	<?php }
	if ( $debug == 1 ) { ?>
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/dev/trashy.debug.css" />
	<?php } ?>

	<style>
		a.skip-to-content {
		    left:-999px;
		    position:absolute;
		    top:auto;
		    width:1px;
		    height:1px;
		    overflow:hidden;
		    z-index:-999;
		}
		a.skip-to-content:focus, a.skip-to-content:active {
		    color: #fff;
		    background-color:#000;
		    left: auto;
		    top: auto;
		    width: 30%;
		    height: auto;
		    overflow:auto;
		    margin: 10px 35%;
		    padding:5px;
		    border-radius: 15px;
		    border:4px solid #b9b9b9;
		    text-align:center;
		    font-size:1.2em;
		    z-index:999;
			font-family: sans-serif;
		}
		[aria-label="breadcrumbs"] [aria-hidden="true"]:after {
			content: "/";
		}
		.videoWrapper {
			position: relative;
			padding-bottom: 56.25%; /* 16:9 */
			padding-top: 25px;
			height: 0;
		}
		.videoWrapper iframe {
			position: absolute;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
		}
	</style>

	<!--[if gte IE 9]>
      <style type="text/css">
        .gradient {
           filter: none;
        }
      </style>
    <![endif]-->
	<!-- End CSS -->

	<!-- Begin Local JavaScript -->
	<?php /*
		<script type="text/javascript" src="/assets/javascripts/jquery-1.11.1.min.js"></script>
		<script type="text/javascript" src="/assets/javascripts/modernizr-2.6.2-respond-1.1.0.min.js"></script>
		<script type="text/javascript" src="/assets/javascripts/retina.min.js"></script>
		<script type="text/javascript" src="/assets/javascripts/bootstrap/dropdown.js"></script>
		<!-- Begin IE Only Hosted JavaScript -->

		<!-- End -  IE Only Hosted JavaScript -->
	<!-- Begin Template Specific JavaScript -->


	<!--<script type="text/javascript" src="js/theme-scripts.js"></script>-->
	<!-- End Template Specific JavaScript -->
	*/ ?>

	<!-- Schema created at https://technicalseo.com/seo-tools/schema-markup-generator/ -->

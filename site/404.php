<?php
	$page_class = 'will-it-grill';
	$title = "404 Page Not Found";
	$meta_title = '404 Page Not Found' . $title;
	$meta_keywords = '404' . $title;
	$meta_description = '404' . $title;

	include("includes/helper.php");
	include("includes/head.php");
?>
</head>

<body class="<?php echo $page_class; ?>">
<div id="header-wrap">
	<div class="container">
		<header id="main-header" class="row clearfix" role="banner" itemscope itemtype="http://schema.org/Restaurant"> 
			<?php include("includes/header.php"); ?>
		</header>
		<!-- end #main-header --> 
	</div>
</div>

<div class="divider"><hr class="visible-print" /></div>

<div id="main-content" class="clearfix" role="main">
	<div id="main-content-section" class="clearfix"> 
		<div id="grill-background"></div>
		<div class="container clearfix">
	
			<!-- Jump link for screen readers - Content link -->
			<?php echo $helper->accessibility_links('content'); ?>
					<div id="content-background" class="col-xs-12">
				<h1 itemprop="name" class="smaller"><span><?php echo $title; ?></span></h1>
               <!-- #content-start -->
				<div id="content-start">
					<h2>SEEMS LIKE SOMETHING'S GONE WRONG. WE WON'T STAND FOR THAT.</h2>
					<h3>WE'LL GET THIS ERROR FIXED IN NO TIME, IN THE MEANTIME, HEAD ON BACK TO THE <a href="/">HOMEPAGE</a>.</h3>
        			<p align="center"><img class="large-500" src="/assets/images/404-large-image.png" alt="404"></p>
				</div>
				<!--#content-end -->
			</div>
		</div>
	</div>
</div>
<!-- end #main-content -->

<div class="divider"><hr class="visible-print" /></div>

<div class="container">
	<footer id="main-footer" class="clearfix">
		<?php include("includes/footer.php"); ?>
	</footer>
	<!-- end #main-footer --> 
	
	<!-- Jump link for screen readers - End of page link -->
	<?php echo $helper->accessibility_links('end'); ?>
</div>
</body>
</html>

 
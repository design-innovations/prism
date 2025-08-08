</head>

<body class="<?php echo $page_class; ?>">
<header id="page-header" class="container" role="banner">
	<?php require(ROOT_PATH . "tpls/blocks/header.php"); ?>
</header>
<?php // end #page-header ?>

<?php require(ROOT_PATH . "snippets/print-divider.php"); ?>

<main id="mainbody" class="container" role="main">
	<article id="mainbody-inner" class="row">
		<?php // Jump link for screen readers - Content link ?>
		<?php echo $helper->accessibility_links('content'); ?>
		<?php echo $main_content; ?>
	</article>
</main>
<?php // end #main-content ?>

<?php require(ROOT_PATH . "snippets/print-divider.php"); ?>

<footer id="page-footer" class="clearfix" role="contentinfo">
	<div class="container">
		<?php require(ROOT_PATH . "tpls/blocks/footer.php"); ?>
	</div>
</footer>
<?php // end #page-footer ?>

<!-- Jump link for screen readers - End of page link -->
<?php echo $helper->accessibility_links('end');

if ( $bottom_js !== '' ) {
	echo $bottom_js;
}
?>
</body>
</html>

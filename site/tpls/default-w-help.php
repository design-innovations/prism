</head>

<body class="<?php echo $page_class; ?>">
<header id="page-header" class="container" role="banner">
	<div class="row clearfix">
		<?php require(ROOT_PATH . "tpls/blocks/header.php"); ?>
	</div>
</header>
<?php // end #page-header ?>

<?php require(ROOT_PATH . "snippets/print-divider.php"); ?>

<main id="mainbody" role="main">
	<div id="mainbody-inner" class="container">
		<article role="main" class="row clearfix">
			<?php // Jump link for screen readers - Content link ?>
			<?php echo $helper->accessibility_links('content'); ?>
			<?php echo $main_content; ?>
		</article>
		<aside role="complementary" class="container">
			<?php require(ROOT_PATH . "modules/help-sidebar.php"); ?>
		</aside>
	</div>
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
<?php echo $helper->accessibility_links('end'); ?>
</body>
</html>

<?php

//echo $_SERVER['REMOTE_ADDR'];
if ('198.109.214.131' === $_SERVER['REMOTE_ADDR'] ) {
	echo '<div id="debug-box"></div>';
}
?>

<?php /* Jump link for screen readers - Options link */ ?>
<?php echo $helper->accessibility_links('top'); ?>
<?php /*<nav class="sr-only quick-links hidden-print" aria-label="Keyboard shortcut links" role="navigation">
	<?php require(ROOT_PATH . "/modules/menu-keyboard-links.php"); ?>
</nav> */ ?>

<?php /* Jump link for screen readers - Top link 
<?php echo $helper->accessibility_links('assistance'); ?>
<nav class="row assistance-menu hidden-print" aria-label="Contact and support links">
	<?php require(ROOT_PATH . "/modules/menu-assistance.php"); ?>
</nav>
*/ ?>

<div class="row">
	<div class="logo-container">
		<?php /*echo '<p id="logo" itemprop="name">'; ?><a href="<?php echo BASE_URL; ?>"><img src="<?php echo BASE_URL; ?>assets/images/logo.png" alt="<?php echo $site_title; ?>" /></a><?php echo '</p>';*/ ?>
		<p id="logo" itemprop="name"><a href="<?php echo BASE_URL; ?>">Prism Framework</a></p>
	</div>

	<!-- Jump link for screen readers - Navigation link -->
	<?php echo $helper->accessibility_links('menu'); ?>
	<nav class="main-menu text-right hidden-print" aria-label="Primary navigation" role="navigation">
		<?php require(ROOT_PATH . "/tpls/blocks/menu.php"); ?>
	</nav>

</div>

<?php //require(ROOT_PATH . "snippets/print-divider.php"); ?>

<?php //require(ROOT_PATH . "modules/breadcrumb.php"); ?>

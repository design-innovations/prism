<?php
$page_class = 'homepage';
$meta_title = 'About Prism Framework';
$meta_keywords = '';
$meta_description = '';

require_once(realpath(dirname(__FILE__)."/../") . "/includes/helper.php");
require(ROOT_PATH . "tpls/blocks/head.php");

ob_start(); ?>
<h1>About Prism</h1>

<p><strong>Author:</strong> Jonathan Shroyer</p>

<p>Prism is a rapid development PHP framework focused on simplicity, clear structure, and fast local iteration. It provides a small set of conventions and helpers so you can build features quickly without boilerplate.</p>

<h3>Codebase overview</h3>
<ul>
  <li><strong>pages/</strong> Route-level views like <code>pages/index.php</code>.</li>
  <li><strong>tpls/</strong> Layouts and reusable blocks, e.g. <code>tpls/home.php</code> and <code>tpls/blocks/head.php</code>.</li>
  <li><strong>includes/</strong> Helpers and vendor libs, e.g. <code>includes/helper.php</code> and <code>includes/Michelf/</code>.</li>
  <li><strong>config.php</strong> Environment and paths consumed by <code>helper.php</code>.</li>
  <li><strong>assets/</strong> Static files (css, js, images) if present.</li>
</ul>

<h3>Rapid workflow</h3>
<ul>
  <li><strong>Built-in server:</strong> Run locally with PHP’s dev server for instant feedback.</li>
  <li><strong>Clean paths:</strong> <code>ROOT_PATH</code> and <code>BASE_URL</code> adapt between local and production.</li>
  <li><strong>Composable templates:</strong> Share head and layout across pages via <code>tpls/</code>.</li>
</ul>
<?php $main_content = ob_get_clean();

// Add extra head code here if needed

// Include main template
require(ROOT_PATH . "tpls/home.php");

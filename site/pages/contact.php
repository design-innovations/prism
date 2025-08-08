<?php
$page_class = 'history';
$meta_title = 'Prism Framework';
$meta_keywords = '';
$meta_description = '';

require_once(realpath(dirname(__FILE__)."/../") . "/includes/helper.php");
require(ROOT_PATH . "tpls/blocks/head.php");

ob_start(); ?>
<h1>Prism Framework</h1>
<p><strong>Author:</strong> Jonathan Shroyer</p>
<p>Prism is a rapid development PHP framework focused on simplicity, clear structure, and fast local iteration.</p>

<h3>Codebase overview</h3>
<ul>
  <li><strong>pages/</strong> Route-level views like <code>pages/index.php</code>.</li>
  <li><strong>tpls/</strong> Layouts and reusable blocks, e.g. <code>tpls/home.php</code> and <code>tpls/blocks/head.php</code>.</li>
  <li><strong>includes/</strong> Helpers and vendor libs, e.g. <code>includes/helper.php</code> and <code>includes/Michelf/</code>.</li>
  <li><strong>config.php</strong> Environment and paths consumed by <code>helper.php</code>.</li>
  <li><strong>assets/</strong> Static files (css, js, images) if present.</li>
</ul>
<?php $main_content = ob_get_clean();

// Add extra head code here if needed

// Include main template
require(ROOT_PATH . "tpls/default.php");

<?php
$page_class = 'homepage';
$meta_title = 'Prism Framework – Rapid Development';
$meta_keywords = '';
$meta_description = 'Prism is a rapid development PHP framework. Overview of the codebase and how to work locally.';

require_once(realpath(dirname(__FILE__)."/../") . "/includes/helper.php");
require(ROOT_PATH . "tpls/blocks/head.php");
ob_start(); ?>

<?php $module_id = (isset($module) && isset($module->id)) ? $module->id : 'demo'; ?>
<div id="menu-connected<?php echo htmlspecialchars($module_id); ?>" class="menu-items menu-items_food">
    <div class="menu-block">
        <div class="row">
            <div class="col-xs-12">
                <div class="row-inner">
                    <div class="row">
                        <div class="col-xs-8 col-md-8 col-lg-10">
                            <h1>Prism Framework</h1>
                            <p>Author: Jonathan Shroyer</p>
                            <h3>Overview</h3>
                            <p>Prism is a rapid development PHP framework focused on simplicity, clear structure, and fast local iteration.</p>
                            <h4>Codebase layout</h4>
                            <ul>
                                <li><strong>pages/</strong> Route-level views like <code>pages/index.php</code>.</li>
                                <li><strong>tpls/</strong> Layout and reusable blocks, e.g. <code>tpls/home.php</code> and <code>tpls/blocks/head.php</code>.</li>
                                <li><strong>includes/</strong> Framework helpers and vendor libs, e.g. <code>includes/helper.php</code> and <code>includes/Michelf/</code>.</li>
                                <li><strong>config.php</strong> Environment and path configuration consumed by <code>helper.php</code>.</li>
                                <li><strong>assets/</strong> Static files (css, js, images) if present.</li>
                            </ul>
                            <h4>Rapid workflow</h4>
                            <ul>
                                <li><strong>Local dev server:</strong> Use PHP built-in server to run the site quickly.</li>
                                <li><strong>Clear paths:</strong> <code>ROOT_PATH</code> and <code>BASE_URL</code> are set for local and production in <code>includes/helper.php</code>.</li>
                                <li><strong>Composable templates:</strong> Pages pull shared head and layout from <code>tpls/</code> for speed and consistency.</li>
                            </ul>
                        </div>
                        <div class="col-xs-4 col-md-4 col-lg-2">
                            <div class="text-right">
                                <p>&nbsp;</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php $main_content = ob_get_clean();

// Add extra head code here if needed

// Include main template
require(ROOT_PATH . "tpls/home.php");

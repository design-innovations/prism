<?php $current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>

<ul id="quick-links">
	<li><a accesskey="m" href="#menuanchor" tabindex="0">Skip to Main <u>M</u>enu [m]</a></li>
	<li><a accesskey="c" href="#contentanchor" tabindex="0">Skip to Article <u>C</u>ontent [c]</a></li>
	<li><a accesskey="4" href="#search">Search [4]</a></li>
	<li><a accesskey="t" href="#topanchor">Back to <u>T</u>op [t]</a></li>
	<li><a accesskey="k" href="accesskeys.php" target="_blank" rel="noopener noreferrer" aria-describedby="new-window">Full List of Access <u>K</u>eys [k]</a></li>
</ul>

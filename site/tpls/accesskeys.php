<?php $current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>

<h2 class="hidden-print sr-only">Accesskeys</h2>
<ul id="quick-links sr-only">
	<li><a accesskey="0" href="help.php">Help [0]</a></li>
	<li><a accesskey="1" href="index.php">Home [1]</a></li>
	<li><a accesskey="2" href="signup.php">Sign-up/Create Account [3]</a></li>
	<li><a accesskey="3" href="sitemap.php">Site Map [4]</a></li>
	<li><a accesskey="4" href="#search">Search [4]</a></li>
	<li><a accesskey="5" href="#license">License [5]</a></li>
	<li><a accesskey="6" href="#copyright">Copyright [6]</a></li>
	<li><a accesskey="7" href="#privacy">Privacy Policy [7]</a></li>
	<li><a accesskey="8" href="#terms-conditions">Terms &amp; Conditions [8]</a></li>
	<li><a accesskey="9" href="#contact">Contact Form and/or Details [9]</a></li>
	<li><a accesskey="k" href="accesskeys.php">Access <u>K</u>eys [k]</a></li>
	<li><a accesskey="p" href="#previous"><u>P</u>revious Article [p]</a></li>
	<li><a accesskey="n" href="#next"><u>N</u>ext Article [n]</a></li>
	<li><a accesskey="t" href="#topanchor">Back to <u>T</u>op [t]</a></li>
	<li><a accesskey="i" href="login.php">Log<u>i</u>n [i]</a></li>
	<li><a accesskey="o" href="logout.php">Log<u>o</u>ut [o]</a></li>
	<li><a accesskey="b" href="blog-news.php">Blog / News [b]</a></li>
	<li><a accesskey="f" href="syndication.php">Syndication <u>F</u>eed: RSS/Atom [f]</a></li>
	<li><a accesskey="s" href="#social"><u>S</u>ocial Media Sites / Networks [s]</a></li>
	<li><a accesskey="v" href="http://validator.w3.org/check?uri=<?php echo $current_url; ?>"><u>V</u>alidate [v]</a></li>
	<li><a accesskey="m" href="#menuanchor" tabindex="0">Main <u>M</u>enu [m]</a></li>
	<li><a accesskey="c" href="#contentanchor" tabindex="0">Main <u>C</u>ontent [c]</a></li>
</ul>

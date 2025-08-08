<?php
	$queryString =  $_SERVER['QUERY_STRING'];   
	header("Location: pages".$queryString);
	die();
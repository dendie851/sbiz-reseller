<?php 
	include '../login/auth.php';
	include '../lib/connection.php';
	include '../lib/message.class.php';

	$query = "select *
		from reseller_information
		where id = '1' ";
	$tmp = mysql_query($query) or die(mysql_error());
	$data = mysql_fetch_array($tmp);


	include '../lib/connection-close.php';
?>

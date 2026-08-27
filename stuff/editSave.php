<?php 
	include '../login/auth.php';
	include 'editValidate.php';
	include '../lib/connection.php';
	include '../lib/general.class.php';
	
	$resellerId = $_SESSION['loginMemberId'];	
	$id = general::secureInput($_POST['id']);
	$price = general::secureInput($_POST['price']);	

	$query = "update reseller_stuff
		set price = '$price'
	    where id = '$id'
	     and reseller_id = '$resellerId'";

	mysqli_query($con, $query) or die (mysqli_error($con));

	include '../lib/connection-close.php';

	header('Location:index.php?msg=editSuccess');
?>

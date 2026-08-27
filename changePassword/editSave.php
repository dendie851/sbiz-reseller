<?php 
	include '../login/auth.php';
	include 'editValidate.php';
	include '../lib/connection.php';
	include '../lib/general.class.php';

	$resellerId = $_SESSION['loginMemberId'];
	$password = general::secureInput(trim($_POST['password']));
	$passwordNew = general::secureInput(trim($_POST['passwordNew']));
	$passwordNewConf = general::secureInput(trim($_POST['passwordNewConf']));

	$passwordNew = general::secureInput(md5($passwordNew));
	$query = "update reseller
		set password = '$passwordNew'
		where id='$resellerId'";

	mysqli_query($con, $query);

	include '../lib/connection-close.php';

	header('Location:edit.php?msg=passwordNewSuccess');
?>

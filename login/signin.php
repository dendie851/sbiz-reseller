<?php 
	session_start();

	include '../lib/connection.php';
	include '../lib/general.class.php';	

	$username = trim(general::secureInput($_POST['username']));
	$password = md5(trim(general::secureInput($_POST['password'])));

	$query = "select count(username) as jml
		from reseller
		where username ='$username'
		  and password = '$password'
		  and is_delete = '0'
		  and is_active = '1'";

	$tmp = mysqli_query($con, $query) or die (mysqli_error($con));
	$data = mysqli_fetch_array($tmp);


	include '../lib/connection-close.php';

	if($data['jml'] == 1) {
		include '../lib/connection.php';

		$query = "update reseller 
		 	set last_login = now()
			where username ='$username'";
		mysqli_query($con, $query) or die (mysqli_error($con));

		$query = "select id, name
			from reseller as r
			where username ='$username'";

		$tmp = mysqli_query($con, $query) or die (mysqli_error($con));
		$dataReseller = mysqli_fetch_array($tmp);
				
		include '../lib/connection-close.php';

		$_SESSION['login'] = $username;
		$_SESSION['loginPrivilage'] = '';
		$_SESSION['loginPosition'] = '';
		$_SESSION['loginMemberId'] = $dataReseller['id'];
		$_SESSION['loginAccessCategory'] = '';
		$_SESSION['loginApp'] = 'simpleSBiZ-Reseller';

		header('Location:../home/index.php');
	} else {
		header('Location:../login/index.php?msg=loginFailed');
	}
?>

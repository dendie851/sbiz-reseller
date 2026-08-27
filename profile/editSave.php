<?php 
	include '../login/auth.php';
	include 'editValidate.php';
	include '../lib/connection.php';
	include '../lib/general.class.php';

	$id = $_SESSION['loginMemberId'];
	$name = general::secureInput($_POST['name']);
	$countryCode = general::secureInput($_POST['countryCode']);
	$phone = general::secureInput($_POST['phone']);
	$city = general::secureInput($_POST['city']);
	$email = general::secureInput($_POST['email']);
	$bankName = general::secureInput(trim($_POST['bankName'])); 
	$bankAccountName = general::secureInput($_POST['bankAccountName']);
	$bankAccountNumber = general::secureInput($_POST['bankAccountNumber']);
	
	$query = "update reseller
		set name = '$name',
		  country_code = '$countryCode',
		  phone_number= '$phone',
		  city = '$city',	
		  email = '$email',
		  date_input = now(),
		  is_delete = '0'
	    where id = '$id'";		

	mysqli_query($con, $query) or die (mysqli_error($con));

	$query = "insert reseller_bank
		  set reseller_id = '$id',
		    bank_name = '$bankName',
		    account_name= '$bankAccountName',
		    account_number = '$bankAccountNumber'
		  on duplicate key update 
		    bank_name = '$bankName',
		    account_name= '$bankAccountName',
		    account_number = '$bankAccountNumber'
	    ";		

	mysqli_query($con, $query) or die (mysqli_error($con));


	include '../lib/connection-close.php';

	header('Location:edit.php?msg=editSuccess');
?>

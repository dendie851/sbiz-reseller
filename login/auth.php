<?php 
	@session_start();
	error_reporting(E_ERROR | E_WARNING | E_PARSE);
	
	if(!$_SESSION['login']) {
		header('Location:../login/index.php');
	} else {
		if($_SESSION['loginApp'] != 'simpleSBiZ-Reseller') {
			header('Location:../login/index.php');
		}
	}	
?>

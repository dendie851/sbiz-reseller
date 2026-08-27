<?php 
	include '../login/auth.php';
	include '../lib/connection.php';
	include '../lib/general.class.php';

	$resellerId = $_SESSION['loginMemberId'];
	$id = general::secureInput($_REQUEST['id']);

	$query = "select rs.id as id, s.name, s.stock, s.stock_min_alert,s.nickname,s.is_hidden, rs.point, s.price as price_publish,
			(select name from location as c where c.id = s.location_id) as location_name,					     
			(select name from const as c where c.id = s.const_id) as const_name,
			(select name from stuff_category as sc where sc.id = s.category_id) as category_name,
			rs.price_basic as price_basic_for_reseller, rs.price, rs.fee_reseller_nominal, rs.fee_reseller_percent,
			rs.link_product_brosur			
		from stuff as s		
		inner join reseller_stuff as rs 
		  on rs.stuff_id = s.id
		  and rs.is_delete = '0'		  		  
		where s.is_delete = '0'
		and rs.id = '$id'
		and rs.reseller_id = '$resellerId'";
	$tmp = mysqli_query($con, $query) or die (mysqli_query());
	$data = mysqli_fetch_array($tmp);

	include '../lib/connection-close.php';
?>

<?php 
	include '../login/auth.php';
	include '../lib/connection.php';
	include '../lib/split.class.php';
	include '../lib/message.class.php';
	include '../lib/general.class.php';

	$resellerId = $_SESSION['loginMemberId'];
	$keyword = general::secureInput(str_replace(' ','',trim($_REQUEST['keyword'])));
	$categoryId = isset($_REQUEST['categoryId']) ? general::secureInput($_REQUEST['categoryId']) : 'x';
	$record = isset($_GET['SplitRecord']) ? general::secureInput($_GET['SplitRecord']) : 0;

	$loginAccessCategory =  '0';
	$where .= $categoryId != 'x' ? " and s.category_id = '$categoryId'" : " ";
	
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
		and (replace(s.name, ' ', '' ) like '%$keyword%' or replace(s.nickname, ' ', '' ) like '%$keyword%') 
		  $where
		and rs.reseller_id = '$resellerId'  
		order by s.name
		limit $record,25";

	$data = mysqli_query($con, $query) or die(mysqli_error($con));
		
	$query = "select count(s.id) as total
		from stuff as s		
		inner join reseller_stuff as rs 
		  on rs.stuff_id = s.id
		  and rs.is_delete = '0'		  		  
		where s.is_delete = '0'
		and (replace(s.name, ' ', '' ) like '%$keyword%' or replace(s.nickname, ' ', '' ) like '%$keyword%') 
		  $where
		and rs.reseller_id = '$resellerId'";

	$dataTotal = mysqli_query($con, $query) or die(mysqli_error($con));
	$total = mysqli_fetch_array($dataTotal);

	$split = new Split('index.php',$total['total'],25,25);

	$query = "select id,name 
		from stuff_category
		where is_delete = '0'
		  and id in (select s.category_id
			from stuff as s		
			inner join reseller_stuff as rs 
			  on rs.stuff_id = s.id
			  and rs.is_delete = '0'		  		  
			where s.is_delete = '0'
			and rs.reseller_id = '$resellerId'
			group by s.category_id)
		order by name";
	$dataCategory = mysqli_query($con, $query) or die (mysqli_error($con));
	
	include '../lib/connection-close.php';
?>

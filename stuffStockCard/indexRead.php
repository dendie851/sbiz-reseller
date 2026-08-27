<?php 
	include '../login/auth.php';
	include '../lib/connection.php';
	include '../lib/split.class.php';
	include '../lib/message.class.php';
	include '../lib/general.class.php';

	$resellerId = $_SESSION['loginMemberId'];
	$_REQUEST['operator'] =  isset($_REQUEST['operator']) ? $_REQUEST['operator'] : '2';   
	$_REQUEST['stock'] =  isset($_REQUEST['stock']) ? $_REQUEST['stock'] : '-1';   
	
	$keyword = general::secureInput(str_replace(' ','',$_REQUEST['keyword']));
	$operator = isset($_REQUEST['operator']) ? general::secureInput($_REQUEST['operator']) : '2';
	$stock = isset($_REQUEST['stock']) ? general::secureInput($_REQUEST['stock']) : '-1';
	$categoryId = isset($_REQUEST['categoryId']) ? $_REQUEST['categoryId'] : explode(',',$_REQUEST['categoryIdChoose']) ;	

	if(count($categoryId) > 0) {
		$categoryIdChoose = '';
		foreach($categoryId as $val) {
			$categoryIdChoose = $categoryIdChoose.$val.',';
		}
		$categoryIdChoose = substr($categoryIdChoose,0,strlen($categoryIdChoose)-1);
	} else {
		$categoryIdChoose = $_REQUEST['categoryIdChoose'] ;
	}

	$fundId = isset($_REQUEST['fundId']) ? $_REQUEST['fundId'] : 'x';	

	$where .= strlen($categoryIdChoose) > 0 ? " and category_id in ($categoryIdChoose)" : " ";

	if($operator == '4') {
		$where .= " and stock_min_alert >= stock ";

	} else {
		if($operator == '1') {
			$operatorStock = '=';
		}

		if($operator == '2') {
			$operatorStock = '>';
		}

		if($operator == '3') {
			$operatorStock = '<';
		}

		$where .=  "  and stock $operatorStock $stock ";
	}

	$record = isset($_GET['SplitRecord']) ? strlen($_GET['SplitRecord']) > 0 ? $_GET['SplitRecord'] : 0 : 0;
	$recordMax = isset($_GET['recordMax']) ? strlen($_GET['recordMax']) > 0 ? $_GET['recordMax'] : 25 : 25;

	$query = "select s.id, s.name, s.stock, s.stock_min_alert, s.price, s.price_basic, s.nickname,
			(select name from location as c where c.id = s.location_id) as location_name,					     
			(select name from const as c where c.id = s.const_id) as const_name,
			(select name from stuff_category as sc where sc.id = s.category_id) as category_name
		from stuff as s		
		where s.is_delete = '0'
		  and (replace(s.name, ' ', '' ) like '%$keyword%' or replace(s.nickname, ' ', '' ) like '%$keyword%') 
		  and s.id in (select r.stuff_id from reseller_stuff as r where r.reseller_id = '$resellerId' and r.is_delete = '0')
		  $where
		order by category_name, s.name
		limit $record,$recordMax ";

	$data = mysqli_query($con, $query) or die(mysqli_error($con).'asd');
	
	$query = "select count(id) as total
		from stuff		
		where is_delete = '0'
		and (replace(name, ' ', '' ) like '%$keyword%' or replace(nickname, ' ', '' ) like '%$keyword%') 
		and id in (select r.stuff_id from reseller_stuff as r where r.reseller_id = '$resellerId' and r.is_delete = '0')
		  $where
		order by name";
	$dataTotal = mysqli_query($con, $query) or die(mysqli_error($con));
	$total = mysqli_fetch_array($dataTotal);

	$split = new Split('index.php',$total['total'],25,25);


	$query = "select count(id) as total
		from stuff		
		where is_delete = '0'
		and (replace(name, ' ', '' ) like '%$keyword%' or replace(nickname, ' ', '' ) like '%$keyword%') 
		and id in (select r.stuff_id from reseller_stuff as r where r.reseller_id = '$resellerId' and r.is_delete = '0')		
		  $where";

	$query = mysqli_query($con, $query) or die(mysqli_error($con));
	$tmp = mysqli_fetch_array($query);
	$dataTotalAssetItem = $tmp['total'];


	$query = "select sum(stock * price) as total,
		sum(stock * price_basic) as total_basic
		from stuff		
		where is_delete = '0'
		  $where";

	$query = mysqli_query($con, $query) or die(mysqli_error($con));
	$tmp = mysqli_fetch_array($query);
	$dataTotalAssetValue = $tmp['total'];
	$dataTotalAssetValueBasic = $tmp['total_basic'];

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


	$whereCategoryPrint .= strlen($categoryIdChoose) > 0 ? " and id in ($categoryIdChoose)" : " ";

	$query = "select id,name 
		from stuff_category
		where is_delete = '0'
		  $whereCategoryPrint
		order by name";
	$dataCategoryPrint = mysqli_query($con, $query) or die (mysqli_error($con));

	include '../lib/connection-close.php';
?>

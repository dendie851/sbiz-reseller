<?php 
	include '../login/auth.php';
	include '../lib/connection.php';
	include '../lib/message.class.php';
	include '../lib/split.class.php';	
	include '../lib/general.class.php';	

	$resellerId = $_SESSION['loginMemberId']; 
	
	/*	
	$tmp = explode('/',$_REQUEST['dateFrom']);
	$dateFrom  = $tmp[2].'-'.$tmp[1].'-'.$tmp[0];
	$tmp = explode('/',$_REQUEST['dateTo']);
	$dateTo  = $tmp[2].'-'.$tmp[1].'-'.$tmp[0];
	*/

	$dateFrom  = general::secureInput($_REQUEST['dateFrom']);
	$dateTo  = general::secureInput($_REQUEST['dateTo']);

	$statusOrder = isset($_REQUEST['statusOrder']) ? general::secureInput($_REQUEST['statusOrder']) : 'x';
	$statusPayment = isset($_REQUEST['statusPayment']) ? general::secureInput($_REQUEST['statusPayment']) : 'x';
	$categoryId = isset($_REQUEST['categoryId']) ? $_REQUEST['categoryId'] : explode(',',$_REQUEST['categoryIdChoose']) ;	
	
	$where = '';
	
	$where .= $statusPayment != 'x' ? " and status_payment = '$statusPayment '" : "";	
	if($statusOrder == 'x') {
		$where .= " ";
	} else if ($statusOrder == '4') {
		$where .= " and status_order in ('4')";	
	} else {
		$where .= " and status_order in ('0','1','2','3')";	
	}

	if(count($categoryId) > 0) {
		$categoryIdChoose = '';
		foreach($categoryId as $val) {
			$categoryIdChoose = $categoryIdChoose.$val.',';
		}
		$categoryIdChoose = substr($categoryIdChoose,0,strlen($categoryIdChoose)-1);
	} else {
		$categoryIdChoose = $_REQUEST['categoryIdChoose'] ;
	}

	$where .= strlen($categoryIdChoose) > 0 ? " and category_id in ($categoryIdChoose)" : "  ";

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
	
		
	$query = "select s.id as stuff_id, s.name as stuff_name, s.nickname, sum(sod.amount) as amount_total, sod.stuff_id,
			(select c.name from const as c where c.id = s.const_id) as satuan,
			sum(sod.price * sod.amount) as price_total,
			sod.price, sod.price_basic
		from sales_order_detail as sod	
		inner join sales_order as so
		  on so.id = sod.sales_order_id 
		inner join stuff as s
		  on s.id = sod.stuff_id
		where so.is_delete = '0'
		  and so.status_complate_stuff = '1'
		  and (so.date_order >= '$dateFrom' and so.date_order <= '$dateTo')
		  and so.reseller_id = '$resellerId'
		  and so.is_reseller = '1'
		  $where
		group by s.id
		order by amount_total desc, s.category_id, s.name";

	$data = mysqli_query($con, $query) or die(mysqli_error($con));	

	$whereCategoryPrint .= strlen($categoryIdChoose) > 0 ? " and id in ($categoryIdChoose)" : " ";

	$query = "select id,name 
		from stuff_category
		where is_delete = '0'
		  $whereCategoryPrint
		order by name";
	$dataCategoryPrint = mysqli_query($con, $query) or die (mysqli_error($con));
		
	include '../lib/connection-close.php';
?>

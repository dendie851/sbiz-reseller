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

	$isReseller = isset($_REQUEST['isReseller']) ? $_REQUEST['isReseller'] : 'x';
	$tipeOrder = isset($_REQUEST['tipeOrder']) ? $_REQUEST['tipeOrder'] : 'x';
	$stuffId = $_REQUEST['stuffId'];	

	$where = '';
	/*
	$where .= $tipeOrder != 'x' ? " and tipe_order = '$tipeOrder '" : "";
	
	if($isReseller == 'x') {
		$where .= " ";
	} else if ($isReseller == '0') {
		$where .= " and client_id > 0 ";	
	} else {
		$where .= " and client_id = 0 ";		
	}
	*/
					
	$query = "select so.id, sod.amount, sod.stuff_id, so.name as nama_pembeli,
				so.no_order, date_format(so.date_order,'%d-%m-%Y') as date_order, sod.name,
				sod.name, sod.nickname
			  from sales_order_detail as sod 
			  inner join sales_order as so
				on so.id = sod.sales_order_id
				  and so.is_delete = '0'
				  and so.status_complate_stuff = '1'
			  where sod.stuff_id = '$stuffId'
				$where
		  		and so.reseller_id = '$resellerId'
		  		and so.is_reseller = '1'				
				and (so.date_order >= '$dateFrom' and so.date_order <= '$dateTo')
			  order by sod.amount desc";	

	$data = mysqli_query($con, $query) or die (mysqli_error($con));
	
	include '../lib/connection-close.php';
?>

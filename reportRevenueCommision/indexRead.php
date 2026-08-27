<?php 
	include '../login/auth.php';
	include '../lib/connection.php';
	include '../lib/message.class.php';
	include '../lib/general.class.php';
	include '../lib/split.class.php';	

	$resellerId = $_SESSION['loginMemberId'];

	if(isset($_REQUEST['pageFrom'])) {
		$query = "select date_format(min(date_order),'%Y/%m/%d') as dt
		from sales_order
		where is_delete = '0'
		  and reseller_id in ($resellerId)
		  and is_reseller = '1'";
		$tmp = mysqli_query($con, $query) or die(mysqli_error($con));			
		$dt = mysqli_fetch_array($tmp);

		/*	
		$_REQUEST['dateFrom'] = isset($dt['dt']) ? $dt['dt'] : date('d/m/Y');
		$_REQUEST['dateTo'] = date('d/m/Y');
		*/

		$_REQUEST['dateFrom'] = isset($dt['dt']) ? $dt['dt'] : date('Y/m/d');
		$_REQUEST['dateTo'] = date('Y/m/d');

		$_REQUEST['tipeOrder'] = 'x';
		$_REQUEST['statusOrder'] = 'x';
		$_REQUEST['statusPayment'] = 'x';		

		$tmp = explode('/',isset($dt['dt']) ? $dt['dt'] : date('d/m/Y'));
		$dateFrom  = general::secureInput($tmp[2].'-'.$tmp[1].'-'.$tmp[0]);
		$dateTo = date('Y-m-d');
	} else {
		/*
		$tmp = explode('/',$_REQUEST['dateFrom']);
		$dateFrom  = general::secureInput($tmp[2].'-'.$tmp[1].'-'.$tmp[0]);
		$tmp = explode('/',$_REQUEST['dateTo']);
		$dateTo  = general::secureInput($tmp[2].'-'.$tmp[1].'-'.$tmp[0]);
		*/		
		$dateFrom  = general::secureInput($_REQUEST['dateFrom']);
		$dateTo  = general::secureInput($_REQUEST['dateTo']);
	}



	$tipeOrder = isset($_REQUEST['tipeOrder']) ? general::secureInput($_REQUEST['tipeOrder']) : 'x';
	$statusOrder = isset($_REQUEST['statusOrder']) ? general::secureInput($_REQUEST['statusOrder']) : 'x'; 
	$statusPayment = isset($_REQUEST['statusPayment']) ? general::secureInput($_REQUEST['statusPayment']) : 'x'; 

	$where = '';
	$where .= $statusOrder != 'x' ? " and status_order = '$statusOrder '" : "";	
	$where .= $statusPayment != 'x' ? " and status_payment = '$statusPayment '" : "";	

	$query = "select id, count(id) as total_transaction, reseller_id, status_payment_commision_reseller,
	          sum((amount_sale - ((amount_sale / 100) * discount_persen)) + shipping_cost) as total_nilai,  
			  (select m.name from reseller as m where m.id = sales_order.sales_id) as reseller_name,
			  reseller_id,date_format(date_order,'%d %M %Y') as date_order_frm,
	          date_format(date_order,'%d%/%m/%Y') as date_order_frm_2,			   
			  sum(amount_fee_reseller) as total_fee_reseller,
			  sum((select sum(sod.amount * sod.reseller_point) from sales_order_detail as sod where sod.sales_order_id = sales_order.id)) as total_point_reseller
		from sales_order
		where is_delete = '0'
		  and (date_order >= '$dateFrom' and date_order <= '$dateTo')
		  and reseller_id in ($resellerId)
		  and is_reseller = '1'
		  $where
		group by date_order   
		order by date_order asc";
	$data = mysqli_query($con, $query) or die(mysqli_error($con));			
	$query = "select id,name from reseller
	 		  where is_delete = '0'";
	$cmbReseller = mysqli_query($con, $query) or die(mysqli_error($con));	

	include '../lib/connection-close.php';
?>

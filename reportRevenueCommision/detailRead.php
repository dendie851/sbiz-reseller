<?php 
	include '../login/auth.php';
	include '../lib/connection.php';
	include '../lib/message.class.php';
	include '../lib/split.class.php';
	include '../lib/general.class.php';


	$tmp = explode('/',$_REQUEST['dateFrom']);
	$dateFrom  = general::secureInput($tmp[2].'-'.$tmp[1].'-'.$tmp[0]);
	$tmp = explode('/',$_REQUEST['dateTo']);
	$dateTo  = general::secureInput($tmp[2].'-'.$tmp[1].'-'.$tmp[0]);
	$statusOrder = isset($_REQUEST['statusOrder']) ? general::secureInput($_REQUEST['statusOrder']) : 'x';
	$statusPayment = isset($_REQUEST['statusPayment']) ? general::secureInput($_REQUEST['statusPayment']) : 'x';
	$resellerId = $_SESSION['loginMemberId'];

	$where = '';
	$where .= $statusOrder != 'x' ? " and status_order = '$statusOrder '" : "";	
	$where .= $statusPayment != 'x' ? " and status_payment = '$statusPayment '" : "";	
					
	$query = "select id, no_order, name,
	            ((amount_sale - ((amount_sale / 100) * discount_persen)) + shipping_cost) as total_nilai,
	            date_format(date_order,'%d %b %Y') as date_order_frm,
	            amount_fee_reseller,
			  	(select sum(sod.amount * sod.reseller_point) from sales_order_detail as sod where sod.sales_order_id = so.id) as total_point_reseller
			  from sales_order as so
			  where so.reseller_id = '$resellerId'
	  			and so.is_delete = '0'		
	  			and so.is_reseller = '1'
				$where
				and (so.date_order >= '$dateFrom' and so.date_order <= '$dateTo')
			  order by so.date_order,so.no_order  ";	

	$data = mysqli_query($con, $query) or die (mysqli_error($con));
	
	include '../lib/connection-close.php';
?>

<?php 
	include '../login/auth.php';
	include '../lib/connection.php';	
	include 'editValidate.php';
	include '../lib/connection.php';
	include '../lib/general.class.php';

	$userLogin = $_SESSION['login'];
	$resellerId = $_SESSION['loginMemberId'];

	$id	 = general::secureInput($_POST['id']);
	$tipeOrder = general::secureInput($_POST['tipeOrder']);
	$clientId = general::secureInput($_POST['clientId']);
	$expeditionId = general::secureInput($_POST['expeditionId']);
	$periodeOrderId = ($tipeOrder == 0) ? 0 : general::secureInput($_POST['periodeOrderId']);
	
	$name = general::secureInput($_POST['name']);
	$address = general::secureInput($_POST['address']);
	$phone = general::secureInput($_POST['phone']);
	$statusOrder = general::secureInput($_POST['statusOrder']);	
	$descriptionPayment = general::secureInput($_POST['descriptionPayment']);
	$discount	 = general::secureInput(abs($_POST['discount']));
	$costShipping	 = general::secureInput($_POST['costShipping']);
	$isCod	 = general::secureInput($_POST['isCod']);

	/*	
	$tmp = explode('/',$_REQUEST['dateOrder']);
	$dateOrder  = general::secureInput($tmp[2].'-'.$tmp[1].'-'.$tmp[0]);
	$tmp = explode('/',$_REQUEST['datePayment']);
	$datePayment = general::secureInput($tmp[2].'-'.$tmp[1].'-'.$tmp[0]);
	*/

	$dateOrder  = general::secureInput($_REQUEST['dateOrder']);
	$datePayment = general::secureInput($_REQUEST['datePayment']);

	$arrfinSourceFund = explode('~',$_POST['finSourceFundId']);
	$finSourceFundId = $arrfinSourceFund[0];
	$descriptionPayment = $arrfinSourceFund[1];


	$year = date('y');	
	$query = "select max(no_order) + 1 as no_new
			  from sales_order 
			  where substr(no_order,1,2) = '$year'";
	$tmp = mysqli_query($con, $query) or die (mysqli_error($con));
	$dataNoOrder =  mysqli_fetch_array($tmp); 
	$noOrder = $dataNoOrder['no_new']; 

	if($_SESSION['loginPosition'] != '1') {		
	  $statusOrder = $statusMarketplace == '1' ? '2' : $statusOrder;	
	  $statusPayment = $statusMarketplace == '1' ? '1' : '0';	
	}

	if(in_array($statusOrder,array('0','4'))) {
		$query = "update sales_order
			  set client_id = '$clientId',
				  expedition_id = '$expeditionId',
				  period_order_id = '$periodeOrderId',
				  name = '$name',
				  phone = '$phone',
				  address_shipping = '$address',
		          fin_source_fund_id = '$finSourceFundId',
		          description_payment = '$descriptionPayment',		  		  
				  description_shipping = '$descriptionShipping',
				  shipping_cost = '$costShipping',
				  tipe_order = '0',
				  date_payment = '$datePayment',
				  date_order = '$dateOrder',
				  status_order = '$statusOrder',
				  status_close = '0',
				  is_cod = '$isCod'
			  where id = '$id'
			  and reseller_id = '$resellerId'";
    } else {
		$query = "update sales_order
			  set client_id = '$clientId',
				  expedition_id = '$expeditionId',
				  period_order_id = '$periodeOrderId',
				  name = '$name',
				  phone = '$phone',
				  address_shipping = '$address',
				  fin_source_fund_id = '$finSourceFundId',
				  description_payment = '$descriptionPayment',		  		  
				  description_shipping = '$descriptionShipping',
				  shipping_cost = '$costShipping',
				  tipe_order = '0',
				  date_payment = '$datePayment',
				  date_order = '$dateOrder',
				  status_close = '0',
				  is_cod = '$isCod'				  
			  where id = '$id'
			  and reseller_id = '$resellerId'";    	
    }			  

	mysqli_query($con, $query) or die (mysqli_error($con));

	$query = "select sum(amount * reseller_fee_nominal) as total_reseller_fee_nominal,
		  sum((amount * price) * (reseller_fee_percent/100)) as total_reseller_fee_percent
		from  sales_order_detail
		where sales_order_id = '$id'";
		  
	$qry = mysqli_query($con, $query) or die (mysqli_error($con));
	$tmp = mysqli_fetch_array($qry);

	$totalFeeReseller = ($tmp['total_reseller_fee_nominal'] + $tmp['total_reseller_fee_percent']);	

	$query = "update sales_order
		set amount_fee_reseller = '$totalFeeReseller'
		where id = '$id'";
	mysqli_query($con, $query) or die (mysqli_error($con));	

	$query = "select sum(amount * price) as total,
		  sum(amount * price_basic) as total_basic 
		from  sales_order_detail
		where sales_order_id = '$id'";
		  
	$qry = mysqli_query($con, $query) or die (mysqli_error($con));
	$tmp = mysqli_fetch_array($qry);

	$total = $tmp['total'];	
	$totalBasic = $tmp['total_basic'];	

	$query = "update sales_order
		set amount_sale = '$total',
		  amount_basic_sale = '$totalBasic'
		where id = '$id'";
	mysqli_query($con, $query) or die (mysqli_error($con));		
	
	$query = "select id, no_order 
	          from sales_order 
			  where id = '$id' ";
	$tmpSale = mysqli_query($con, $query) or die (mysqli_error($con));	
	$dataSale = mysqli_fetch_array($tmpSale);
	$historySalesOrderId = $dataSale['id'];
	$historySalesOrderNoOrder = $dataSale['no_order'];


	include '../lib/connection-close.php';

	header('Location:index.php?msg=editSuccess');
?>

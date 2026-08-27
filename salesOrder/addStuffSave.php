<?php 
	include '../login/auth.php';
	include '../lib/connection.php';
	include '../lib/general.class.php';
	
	$resellerId = $_SESSION['loginMemberId'];	
	$amount = general::secureInput($_REQUEST['amount']);
	$priceBasic = general::secureInput($_REQUEST['priceBasic']);
	$price = general::secureInput($_REQUEST['price']);
	$stuffId = general::secureInput($_REQUEST['stuffId']);
	$id = general::secureInput($_REQUEST['id']);
	$priceResellerToCustomer = general::secureInput($_REQUEST['priceResellerToCustomer']);
	$point = general::secureInput($_REQUEST['point']);
		
	$query = "select s.id, s.name, s.nickname stock, s.stock_min_alert, s.price, s.price_basic, s.nickname, s.fee_sales,
		  rs.fee_reseller_nominal, rs.fee_reseller_percent 					
		from stuff as s		
		inner join reseller_stuff as rs
		 on rs.stuff_id = s.id 
		 and rs.reseller_id = '$resellerId'
		 and rs.is_delete = '0'
		where s.id = '$stuffId'";
	$tmp = mysqli_query($con, $query) or die(mysqli_error($con));
	$dataStuff = mysqli_fetch_array($tmp);

	$stuffName = $dataStuff['name'];
	$stuffNickname = $dataStuff['nickname'];
	$stuffFeeResellerNominal = $dataStuff['fee_reseller_nominal'];
	$stuffFeeResellerPercent = $dataStuff['fee_reseller_percent'];
		
	$query = "insert sales_order_detail
		set sales_order_id = '$id',
		  stuff_id = '$stuffId',
		  amount = '$amount',
		  price = '$price',
		  price_basic = '$priceBasic',
		  price_reseller_to_customer = '$priceResellerToCustomer',
		  name = '$stuffName ',
		  nickname = '$stuffNickname',
		  fee_sales = '0',
		  reseller_point = '$point',
		  reseller_fee_nominal = '$stuffFeeResellerNominal',
		  reseller_fee_percent = '$stuffFeeResellerPercent'"; 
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
	  sum(amount * price_basic) as total_basic, 
	  sum(amount * price_reseller_to_customer) as total_price_reseller_to_customer  
	from  sales_order_detail
	where sales_order_id = '$id'";
		  
	$qry = mysqli_query($con, $query) or die (mysqli_error($con));
	$tmp = mysqli_fetch_array($qry);

	$total = $tmp['total'];	
	$totalBasic = $tmp['total_basic'];	
	$totalPriceResellerToCustomer = $tmp['total_price_reseller_to_customer'];

	$query = "update sales_order
		set amount_sale = '$total',
		  amount_basic_sale = '$totalBasic',
		  amount_reseller_to_customer = '$totalPriceResellerToCustomer'
		where id = '$id'";
	mysqli_query($con, $query) or die (mysqli_error($con));	


	$query = "update stuff
		set stock = stock - '$amount'
		where id = '$stuffId'";
	mysqli_query($con, $query) or die (mysqli_error($con));	
	
	
	$query = "select no_order,client_id 
		from sales_order
		where id = '$id'";
	$tmp = mysqli_query($con, $query) or die (mysqli_error($con));			
	$dataNoOrder = mysqli_fetch_array($tmp);
	$noOrder = $dataNoOrder['no_order'];	
	$clientId = $dataNoOrder['client_id'];
	
	$descriptionHistory = "Pejualan Barang dgn No Sales Order : $noOrder";
	
	$query = "insert stuff_history
		set stuff_id = '$stuffId',
		  tipe = '0',
		  amount = '-$amount',
		  date = now(),
		  description = '$descriptionHistory',
		  price = '$price',	
		  client_id = '0',
		  reseller_id = '$resellerId',
		  sales_order_id = '$id'";		
	mysqli_query($con, $query) or die (mysqli_error($con));		  

	
	include '../lib/connection-close.php';
	
	include 'addSaveStuffSuccess.php';	
?>

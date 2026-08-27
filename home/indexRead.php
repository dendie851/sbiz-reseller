<?php 
	include '../login/auth.php';
	include '../lib/connection.php';
	include '../lib/message.class.php';

	$resellerId = $_SESSION['loginMemberId'];
	$whereSalesId = $salesId != '1'? " and reseller_id = '$resellerId' " : "";	

	$query = "select date_order, date_format(date_order,'%b %d') as date_order_frm, count(id) as total 
		from sales_order
		where is_delete = '0'
		  and status_order != '4'
		  and status_payment = '1'
		  and is_reseller = '1'
		$whereSalesId		
	    group by date_order	    
		order by date_order desc  
	    limit 0,15";
	$tmp = mysqli_query($con, $query) or die(mysqli_error($con));

	$grafikLabelTemp = array();
	$grafikValTemp = array();

	while($val = mysqli_fetch_array($tmp)) {
	   $grafikLabelTemp[] = "'".$val['date_order_frm']."'";
	   $grafikValTemp[] = "'".$val['total']."'";
	}

	$grafikLabelTemp = array_reverse($grafikLabelTemp,true);
	$grafikValTemp = array_reverse($grafikValTemp, true);

	$grafikLabelTransaksi = '['.implode(',', $grafikLabelTemp).']';
	$grafikValTransaksi = '['.implode(',', $grafikValTemp).']';


	$query = "select date_order, date_format(date_order,'%b %d') as date_order_frm, 
		  sum(amount_fee_reseller) as total	
		from sales_order
		where is_delete = '0'
		  and status_order != '4'
		  and status_payment = '1'
		  and is_reseller = '1'		  
		$whereSalesId
	    group by date_order	    
		order by date_order desc  
	    limit 0,15";
	$tmp = mysqli_query($con, $query) or die(mysqli_error($con));

	$grafikLabelTemp = array();
	$grafikValTemp = array();

	while($val = mysqli_fetch_array($tmp)) {
	   $grafikLabelTemp[] = "'".$val['date_order_frm']."'";
	   $grafikValTemp[] = "'".$val['total']."'";
	}

	$grafikLabelTemp = array_reverse($grafikLabelTemp,true);
	$grafikValTemp = array_reverse($grafikValTemp, true);
	
	$grafikLabelRupiah = '['.implode(',', $grafikLabelTemp).']';
	$grafikValRupiah = '['.implode(',', $grafikValTemp).']';


	$query = "select rf.id, rf.reseller_id, rf.reseller_bank_id, rf.from_bank, rf.total_withdraw, rf.date_transfer, rf.no_payment,
		  date_format(rf.date_transfer,'%d %M %Y') as date_transfer_frm, no_payment,
		  (select r.name from reseller as r where r.id = rf.reseller_id) as reseller_name,
		  (select concat(b.bank_name,' ',b.account_name,'<br />',b.account_number) as bank_name from reseller_bank as b where b.id = rf.reseller_bank_id) as reseller_bank
		from reseller_withdraw_fee as rf
		where rf.is_delete = '0'
		  $whereSalesId
		order by date_transfer desc,reseller_name asc
		limit 0,10";
	$dataPaymentCommision = mysqli_query($con, $query) or die(mysqli_error($con));	

	$query = "select rf.id, rf.reseller_id, rf.reseller_bank_id, rf.from_bank, rf.total_withdraw, rf.date_transfer, rf.no_payment,
		  date_format(rf.date_transfer,'%d %M %Y') as date_transfer_frm, no_payment,
		  (select r.name from reseller as r where r.id = rf.reseller_id) as reseller_name,
		  (select concat(b.bank_name,' ',b.account_name,'<br />',b.account_number) as bank_name from reseller_bank as b where b.id = rf.reseller_bank_id) as reseller_bank
		from reseller_withdraw_cod as rf
		where rf.is_delete = '0'
		  $whereSalesId
		order by date_transfer desc,reseller_name asc
		limit 0,10";
	$dataPaymentCod= mysqli_query($con, $query) or die(mysqli_error($con));	


	$query = "select sum(sod.amount * sod.reseller_point) as total
		from sales_order as so	
		inner join sales_order_detail as sod
		  on sod.sales_order_id = so.id
		where so.is_delete = '0'
		  and so.reseller_id = '$resellerId'
		  and so.is_reseller = '1'";
	$tmp = mysqli_query($con, $query) or die(mysqli_error($con));
	$dataPoint = mysqli_fetch_array($tmp);

	$query = "select r.id, r.name, r.phone_number, r.country_code, r.city, r.date_input, r.last_login, username, email,
			    date_format(r.date_input,'%d %M %Y') as date_input_format,
			    date_format(r.last_login,'%d %M %Y') as last_login_format, is_active, is_dropshipper
			  from reseller as r
		  	  where r.is_delete = '0' 	 
		  	   and id = '$resellerId'";
	$tmp = mysqli_query($con, $query) or die (mysqli_error($con));
	$dataProfileReseeler = mysqli_fetch_array($tmp);

	include '../lib/connection-close.php';
?>

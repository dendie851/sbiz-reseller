	<?php ob_start(); ?>
	<?php include 'editRead.php' ?>

    
    <div class="pt-3"></div>
	<div class="container">
    	<div class="card mb-3">
         <div class="card-body">
            <form action="edit.php" method="post" id="frm">		
			<input type="hidden" name="id" value="<?php echo $id ?>" />            	

	        <div class="titlepage"><h1>EDIT PENJUALAN</h1></div>
	            <div class="row g-3">	             
	               <div class="buttonarea" style="text-align:right">
					<input type="button" value="PRINT FAKTUR PENJUALAN" onclick="window.open('print.php?id=<?php echo $dataHeader['id'] ?>')" class="btn m-1 btn-primary">
				   </div>
					<div class="boxfilter">               
					   <h5>JENIS PEMBELIAN</h5>					
						<table width="100%">
							<tbody><tr>
								<td>NO SALES ORDER</td>
								<td><b><?php echo $dataHeader['no_order'] ?></b></td>
								<td>&nbsp;</td>
								<td>&nbsp;</td>
							</tr><tr>
							</tr>
							</tbody>
						</table>
					</div>
					<div class="boxfilter" id="detailDataBuyer">   
					   <h5>DATA PEMBELI</h5>					
						<table width="100%">
							<tbody><tr>
								<td valign="top">NAMA<br>
									<input class="form-control" name="name" type="text" value="<?php echo isset($_POST['name']) ? $_POST['name'] : $dataHeader['name'] ?>" />
									<div style="color:red"><?php echo isset($msgError['name']) ? $msgError['name'] : '' ?></div>
								</td>
								<td  valign="top">TELEPON<br>
									<input class="form-control" name="phone" type="text" value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : $dataHeader['phone'] ?>" style="width:280px"   />
									<div style="color:red"><?php echo isset($msgError['phone']) ? $msgError['phone'] : '' ?></div>
								</td>												
							</tr>
							<tr>
								<td colspan="2" valign="top">ALAMAT PENGIRIMAN<br>
									<textarea class="form-control" name="address" style="width:100%; height:50px"><?php echo isset($_POST['address']) ? $_POST['address'] : $dataHeader['address_shipping'] ?></textarea>
									<div style="color:red"><?php echo isset($msgError['address']) ? $msgError['address'] : '' ?></div>
								</td>
							</tr>
							<tr id="viaEkspedisiData3">
								<td>KODE POS <br />
									<input type="hidden" value="0" name="postalCode">
									<input class="form-control" readonly style="width: 100%; height: 35px; background-color: #cccccc" name="ekpedisiPostalCode" type="text" value="<?php echo $dataHeader['postal_code'] ?>" />
									<div style="color:red"><?php echo isset($msgError['ekspedisiPostalCode']) ? $msgError['ekspedisiPostalCode'] : '' ?></div>
								</td>
								<td>&nbsp;<br />
									<span class="button">
										<input class="btn m-1 btn-info" style="width: 100%" type="button" link="postalCode.php?id=<?php echo $id ?>" data-title="CARI KODE POS" data-width="100%" data-height="400" style="margin-left: 2px; margin-top:-1px; height: 37px" value="CARI KODE POS" />								
									</span>
								</td>	
							</tr>
							<tr id="viaEkspedisiData2">
								<td>PROVINSI<br />
									<input class="form-control" readonly style="background-color: #cccccc" name="province" type="text" value="<?php echo $dataHeader['province'] ?>" />
									<div style="color:red"><?php echo isset($msgError['province']) ? $msgError['province'] : '' ?></div>
								</td>
								<td>KOTA <br />
									<input class="form-control" readonly style="background-color: #cccccc" name="city" type="text" value="<?php echo $dataHeader['city'] ?>" style="width:280px"  />
									<div style="color:red"><?php echo isset($msgError['city']) ? $msgError['city'] : '' ?></div>
								</td>												
							</tr>
							<tr id="viaEkspedisiData1">
								<td>KECAMATAN <br />
									<input class="form-control" name="districts" readonly style="background-color: #cccccc" type="text" value="<?php echo $dataHeader['districts'] ?>" />
									<div style="color:red"><?php echo isset($msgError['districts']) ? $msgError['districts'] : '' ?></div>
								</td>
								<td>KELURAHAN <br />
									<input class="form-control" name="districts_sub" readonly style="background-color: #cccccc" type="text" value="<?php echo $dataHeader['districts_sub'] ?>" />
									<div style="color:red"><?php echo isset($msgError['districts_sub']) ? $msgError['districts'] : '' ?></div>
								</td>
							</tr>

							</tbody>
						</table>					
					</div>
					<div class="boxfilter">               
					   <h5>STATUS PENJUALAN</h5>					
						<table width="100%">
						<tbody>
						<tr>
							<td>STATUS PENJUALAN<br>
								<?php if(in_array($dataHeader['status_order'],array('0','4'))): ?>
									<select id="statusOrder" name="statusOrder" class="form-select form-control-clicked" >
										<option value="4" <?php echo '4' == (isset($_REQUEST['statusOrder']) ? $_REQUEST['statusOrder'] : $dataHeader['status_order']) ? 'selected' : '' ?>>Belum Bayar</option>
										<option value="0" <?php echo '0' == (isset($_REQUEST['statusOrder']) ? $_REQUEST['statusOrder'] : $dataHeader['status_order']) ? 'selected' : '' ?>>Pemesanan / Sudah Bayar</option>
									</select>
								<?php else: ?>
									<input type="hidden" name="statusOrder" value="<?php echo $dataHeader['status_order'] ?>">
									<?php $dataStatusOrder = array('1'=>'Pengemasan','2'=>'Pengiriman','3'=>'Selesai') ?>
									<b><?php echo $dataStatusOrder[$dataHeader['status_order']] ?></b>
								<?php endif; ?>
							</td>
							<td>TGL PEMESANAN<br>
								<input class="form-control form-control-clicked" id="dateOrder" name="dateOrder" name="dateOrder" type="date" value="<?php echo isset($_REQUEST['dateOrder']) ? $_REQUEST['dateOrder'] : $dataHeader['date_order'] ?>">						
								<div style="color:red; font-size: 10px"><?php echo isset($msgError['dateOrder']) ? $msgError['dateOrder'] : '' ?></div>		
							</td>						
						</tr>		

						<tr>
							<td width="" valign="top">TGL PEMBAYARAN<br>
								<input class="form-control form-control-clicked" id="datePayment" name="datePayment" name="datePayment" type="date" value="<?php echo isset($_REQUEST['datePayment']) ? $_REQUEST['datePayment'] : $dataHeader['date_payment'] ?>">						
								<div style="color:red; font-size: 10px"><?php echo isset($msgError['datePayment']) ? $msgError['datePayment'] : '' ?></div>		
							</td>
							<td width="">TGL PENGEMASAN<br>
								<input class="form-control form-control-clicked" id="datePacking" name="datePacking" name="datePacking" type="date" value="<?php echo isset($_REQUEST['datePacking']) ? $_REQUEST['datePacking'] : $dataHeader['date_packing'] ?>" disabled>						
								<div style="color:red; font-size: 10px"><?php echo isset($msgError['datePacking']) ? $msgError['datePacking'] : '' ?></div>		
							</td>												
						</tr>					
						<tr>
							<td width="" valign="top">VALIDASI PEMBAYARAN<br>							
								<select class="form-select form-control-clicked" id="statusPayment" name="statusPayment" <?php echo $_SESSION['loginPosition'] != '1' ? 'disabled' : '' ?>>
									<option value="0" <?php echo 0 == (isset($_REQUEST['statusPayment']) ? $_REQUEST['statusPayment'] : $dataHeader['status_payment']) ? 'selected' : '' ?>>Belum Valid</option>
									<option value="1" <?php echo 1 == (isset($_REQUEST['statusPayment']) ? $_REQUEST['statusPayment'] : $dataHeader['status_payment']) ? 'selected' : '' ?>>Sudah Valid</option>
								</select>				
							</td>
							<td width="">TGL PENGIRIMAN<br>
								<input class="form-control form-control-clicked" id="datePacking" name="dateShipping" name="dateShipping" type="date" value="<?php echo isset($_REQUEST['dateShipping']) ? $_REQUEST['dateShipping'] : $dataHeader['date_shipping'] ?>" readonly <?php echo $_SESSION['loginPosition'] != '1' ? 'disabled' : '' ?>>						
								<div style="color:red; font-size: 10px"><?php echo isset($msgError['dateShipping']) ? $msgError['dateShipping'] : '' ?></div>		
							</td>												
						</tr>
						<tr>
							<td valign="top">KET PEMBAYARAN<br>
								<select name="finSourceFundId" class="form-control form-control-clicked">
									<option value="0">&nbsp;</option>
									<?php while($valFoundSource = mysqli_fetch_array($dataFoundSource)): ?> 
										<?php $finSourceFundCompare = isset($_REQUEST['finSourceFundId']) ? ($valFoundSource[0].'~'.$valFoundSource[1]) : $valFoundSource[0] ?>
										<option value="<?php echo $valFoundSource[0] ?>~<?php echo $valFoundSource[1] ?>" <?php echo  $finSourceFundCompare == (isset($_REQUEST['finSourceFundId']) ? $_REQUEST['finSourceFundId'] : $dataHeader['fin_source_fund_id']) ? 'selected' : '' ?>><?php echo $valFoundSource[1] ?></option>								
									<?php endwhile; ?>
								</select>	
								<div style="color:red"><?php echo isset($msgError['finSourceFundId']) ? $msgError['finSourceFundId'] : '' ?></div>		
								<textarea  name="descriptionPayment" style="display: none"><?php echo isset($_POST['descriptionPayment']) ? $_POST['descriptionPayment'] : $dataHeader['description_payment'] ?></textarea>


							</td>												
							<td width="" valign="top">NO RESI PENGIRIMAN<br>
								<input disabled="" name="noResi" type="text" value="<?php echo isset($_POST['noResi']) ? $_POST['noResi'] : $dataHeader['no_resi'] ?>" size="5"" class="form-control">						
							</td>												
						</tr>	
						<tr>
							<td width="" valign="top" colspan="2">TIPE PEMBAYARAN<br>
								<select id="isCod" name="isCod"  onchange="setShowHideExpedition(this.value)" class="form-select form-control-clicked" >
									<option value="0" <?php echo '0' == (isset($_REQUEST['isCod']) ? $_REQUEST['isCod'] : $dataHeader['is_cod']) ? 'selected' : '' ?>>Transfer</option>
									<!--
									<option value="1" <?php echo '1' == (isset($_REQUEST['isCod']) ? $_REQUEST['isCod'] : $dataHeader['is_cod']) ? 'selected' : '' ?>>COD</option>
									-->
								</select>																				
							</td>												
						</tr>	
					</tbody></table>
				</div>

				<div class="boxfilter"  id="detailStuff">               
					<a name="databarang"></a> 
					<h5>DATA BARANG</h5>												 
		            <div class="buttonarea">
						<?php if($_SESSION['loginPosition'] == '1'): ?>									
							<span class="button">
								<input class="btn m-1 btn-success"  type="button" link="addStuff.php?id=<?php echo $id ?>" data-title="TAMBAH BARANG" data-width="100%" data-height="400" value="TAMBAH BARANG" />
							</span>
						<?php else: ?>
							<?php if(in_array($dataHeader['status_order'],array(1,2,3))): ?>
								<input class="btn m-1 btn-secodary" type="button" value="TAMBAH BARANG" disabled />
							<?php else: ?>
								<span class="button">
									<input class="btn m-1 btn-success"  type="button" link="addStuff.php?id=<?php echo $id ?>" data-title="TAMBAH BARANG" data-width="100%" data-height="400" value="TAMBAH BARANG" />
								</span>
							<?php endif; ?>								
						<?php endif; ?>	
					</div>

					<div class="boxtabel">				 
							<table width="100%" border="1">
							<thead>			
								<tr>
									<th scope="col" align="center" style="font-size:11px">NO</th>
									<th scope="col" align="center" style="font-size:11px">NAMA BARANG</th>
									<th scope="col" align="center" style="font-size:11px">QTY</th>							
									<th scope="col" align="center" style="font-size:11px">HARGA UNTUK RESELLER</th>
									<th scope="col" align="center" style="font-size:11px">JUMLAH</th>
									<th scope="col"></th>
								</tr>	
							</thead>					
							<tbody>
								<?php $i=1; ?> 
								<?php $total = 0 ?>
								<?php while($val = mysqli_fetch_array($dataDetail)): ?>
									<tr>
										<td align="center" data-label="NO"><?php echo $i ?></td>
										<td data-label="NAMA BARANG">
											<?php echo $val['name'] ?><br /><small>(<?php echo $val['nickname'] ?>)</small><br /><br />
											<small style="font-size: 9px; color: green">[Harga Reseller ke Pembeli <?php echo number_format($val['price_reseller_to_customer'],0,'','.') ?>]</small>										
										</td>
										<td align="center" data-label="QTY">
											<?php if($_SESSION['loginPosition'] == '1'): ?>									
												<span class="button">
													<a href="editStuff.php?id=<?php echo $id ?>&salesDetilId=<?php echo $val['id'] ?>&qty=<?php echo $val['amount'] ?>"  data-title="EDIT JUMLAH BARANG" data-width="350" data-height="200"><?php echo $val['amount'] ?></a>
												</span>
											<?php else: ?>
												<?php if(in_array($dataHeader['status_order'],array(2,3))): ?>
													<?php echo $val['amount'] ?>
												<?php else: ?>
													<span class="button">
														[ <a href="editStuff.php?id=<?php echo $id ?>&salesDetilId=<?php echo $val['id'] ?>&qty=<?php echo $val['amount'] ?>"  data-title="EDIT JUMLAH BARANG" data-width="100%" data-height="260" style="font-size: 12px; color: blue"><?php echo $val['amount'] ?></a>
														] 
													</span>
												<?php endif; ?>								
											<?php endif; ?>	
										</td>
										<td align="center" data-label="HARGA UNTUK RESELLER">
											<?php echo number_format($val['price'],0,'','.') ?><br /><br />
											<small style="font-size: 9px; color: green">[ <?php echo number_format($val['price_reseller_to_customer'],0,'','.') ?> ]</small>									
										</td>	
										<td align="center" data-label="JUMLAH">
											<?php echo number_format($val['price'] * $val['amount'] ,0,'','.') ?><br /><br />										
											<small style="font-size: 9px; color: green">[ <?php echo number_format($val['price_reseller_to_customer']  * $val['amount'],0,'','.') ?> ]</small>																		
										</td>								
										<td align="center">	
											<?php if($_SESSION['loginPosition'] == '1'): ?>									
												<span class="button">
													<input type="button" link="deleteStuff.php?id=<?php echo $id ?>&salesOrderDetilId=<?php echo $val['id'] ?>&qty=<?php echo $val['amount'] ?>" data-title="KONFIRMASI HAPUS" data-width="100%" data-height="100" class="btn m-1 btn-creative btn-danger" style="width: 100%; font-size: 9px;"  value="HAPUS BARANG" />
												</span>
											<?php else: ?>
												<?php if(in_array($dataHeader['status_order'],array(1,2,3))): ?>
													<input type="button" data-title="KONFIRMASI HAPUS" data-width="320" data-height="100"  style="width: 100%; font-size: 9px;"  value="HAPUS BARANG" disabled class="btn m-1 btn-creative btn-disabled" />
												<?php else: ?>
													<span class="button">
														<input type="button" link="deleteStuff.php?id=<?php echo $id ?>&salesOrderDetilId=<?php echo $val['id'] ?>&qty=<?php echo $val['amount'] ?>" data-title="KONFIRMASI HAPUS" data-width="100%" data-height="100" class="btn m-1 btn-creative btn-danger" style="width: 100%; font-size: 9px;"   value="HAPUS BARANG" />
													</span>
												<?php endif; ?>								
											<?php endif; ?>	
										</td>
									</tr>	
									<?php $total = $total + ($val['price'] * $val['amount']) ?>
									<?php $totalResellerToCustomer = $totalResellerToCustomer + ($val['price_reseller_to_customer'] * $val['amount']) ?>

								<?php $i++; ?>
								<?php endwhile; ?>
							</tbody>
							<tfoot>	
						      <!--
								<tr>
									<td align="left" colspan="4"><b>TOTAL</b></td>
									<td align="center"><b>110.000</b></td>
									<td>&nbsp;</td>
								</tr>
								<tr>
									<td align="left" colspan="2"><b>DISKON</b></td>
									<td colspan="2" align="right"><input onkeyup="calcDiscount(110000)" style="text-align:center; font-size:15px; height:30px; width:100px" type="text" name="discount" id="discount" value="0" size="3" /> %</td>
									<td align="center" width="20%"><span id="labelDiskon">0</span></td>
									<td></td>
								</tr>	
								<tr>
									<td colspan="6">&nbsp;</td>
								</tr>
								<tr>
									<td align="left" colspan="4"><b>TOTAL SETELAH DISKON</b></td>
									<td align="center"><b><span id="labelTotal">110.000</b></span></td>
									<td>&nbsp;</td>
								</tr>
								-->						
								<tr>
									<td align="left" colspan="4"><b>BIAYA KIRIM</b> 
									</td>
									<td align="center"><input onkeyup="updateTotal(<?php echo $total ?>,<?php echo $totalResellerToCustomer ?>)" class="form-control" name="costShipping" id="costShipping" style="text-align:center; font-size:15px;  fontheight:30px; width:100px" type="text" value="<?php echo isset($_POST['costShipping']) ? $_POST['costShipping'] : $dataHeader['shipping_cost'] ?>" size="5" /></td>
									<td align="center">
										<select id="expeditionId" name="expeditionId" class="form-control">
											<?php while($valExpedition = mysqli_fetch_array($cmbExpedition)): ?>
												<?php // if(in_array($valExpedition[0], array(3,23))): ?> 
													<option value="<?php echo $valExpedition[0] ?>" <?php echo $valExpedition[0] == (isset($_REQUEST['expeditionId']) ? $_REQUEST['expeditionId'] : $dataHeader['expedition_id']) ? 'selected' : '' ?>><?php echo $valExpedition[1] ?></option>								
												<?php // endif; ?>											
											<?php endwhile; ?>
										</select>				
									</td>
								</tr>												
								<tr>
									<th style="text-align:left" width="5%" colspan="4">GRAND TOTAL</th>
									<th style="font-size:15px;">
										<b><span id="labelGrandTotal"><?php echo number_format($total,0,'','.') ?></span></b><br />
										<div style="font-size: 10px; color: white; margin: 10px 0px 5px 0px">[ <span id="labelGrandTotal2"><?php echo number_format($totalResellerToCustomer,0,'','.') ?></span> ]</div>
									</th>
									<th>&nbsp;</th>
								</tr>	
							</tfoot>
						</table>
						 </div>
					</div>	

            		<div class="buttonarea">
						<?php if($_SESSION['loginPosition'] == '1'): ?>									
							<input class="btn m-1 btn-info" type="button" value="SIMPAN" onclick="frmSave()" <?php echo  $dataHeader['status_payment'] == '1' ? 'disabled' : '' ?>  />
						<?php else: ?>
							<?php if(in_array($dataHeader['status_order'],array(1,2,3))): ?>
								<input class="btn m-1 btn-info" type="button" value="SIMPAN" onclick="frmSave()" <?php echo  $dataHeader['status_payment'] == '1' ? 'disabled' : '' ?>  />
							<?php else: ?>
								<input  class="btn m-1 btn-info" type="button" value="SIMPAN" onclick="frmSave()" <?php echo  $dataHeader['status_payment'] == '1' ? 'disabled' : '' ?> />
							<?php endif; ?>								
						<?php endif; ?>	
						<input class="btn m-1 btn-light" type="button" value="BATAL" onclick="window.location='index.php?type=0'" />
					</div>	
				</div>					 
			</div>
			</form>	
		</div>	
	</div>	


	<script type="text/javascript">

	//calcDiscount('<?php echo $total ?>');
	updateTotal('<?php echo $total ?>','<?php echo $totalResellerToCustomer ?>');
	
	/*
	$(document).ready(function() {
		$(function() {
				$( "#dateOrder" ).datepicker({
					dateFormat : 'dd/mm/yy',
					changeMonth : true,
					changeYear : true,
					yearRange: '-2y:c+nn',
					maxDate: '0d',
				}); 
				<?php $tmp = isset($_REQUEST['dateOrder']) ? strlen(trim($_REQUEST['dateOrder'])) == 0 ?  '' : explode('/',$_REQUEST['dateOrder']) : explode('/',$dataHeader['date_order_frm']) ?>
				<?php if($tmp[0] != '00'): ?>	
					$("#dateOrder" ).datepicker("setDate", <?php if(is_array($tmp)) : ?> new Date(<?php echo ($tmp[2]) ?>,<?php echo ($tmp[1]-1) ?>,<?php echo $tmp[0] ?>) <?php else: ?> null <?php endif; ?>);
				<?php endif; ?>
			});
	});
	
	$(document).ready(function() {
		$(function() {
				$( "#datePacking" ).datepicker({
					dateFormat : 'dd/mm/yy',
					changeMonth : true,
					changeYear : true,
					yearRange: '-2y:c+nn',
					maxDate: '0d',
				}); 
				
				<?php $tmp = isset($_REQUEST['datePacking']) ? strlen(trim($_REQUEST['datePacking'])) == 0 ?  '' : explode('/',$_REQUEST['datePacking']) : explode('/',$dataHeader['date_packing_frm']) ?>
				<?php if($tmp[0] != '00'): ?>	
					$("#datePacking" ).datepicker("setDate", <?php if(is_array($tmp)) : ?> new Date(<?php echo ($tmp[2]) ?>,<?php echo ($tmp[1]-1) ?>,<?php echo $tmp[0] ?>) <?php else: ?> null <?php endif; ?>);
				<?php endif; ?>
			});
	});

	$(document).ready(function() {
		$(function() {
				$( "#dateShipping" ).datepicker({
					dateFormat : 'dd/mm/yy',
					changeMonth : true,
					changeYear : true,
					yearRange: '-2y:c+nn',
					maxDate: '0d',
				}); 
				
				<?php $tmp = isset($_REQUEST['dateShipping']) ? strlen(trim($_REQUEST['dateShipping'])) == 0 ?  '' : explode('/',$_REQUEST['dateShipping']) : explode('/',$dataHeader['date_shipping_frm']) ?>
				<?php if($tmp[0] != '00'): ?>				
					$("#dateShipping" ).datepicker("setDate", <?php if(is_array($tmp)) : ?> new Date(<?php echo ($tmp[2]) ?>,<?php echo ($tmp[1]-1) ?>,<?php echo $tmp[0] ?>) <?php else: ?> null <?php endif; ?>);
				<?php endif; ?>
			});
	});

	$(document).ready(function() {
		$(function() {
				$( "#datePayment" ).datepicker({
					dateFormat : 'dd/mm/yy',
					changeMonth : true,
					changeYear : true,
					yearRange: '-2y:c+nn',
					maxDate: '0d',
				}); 
				<?php $tmp = isset($_REQUEST['datePayment']) ? strlen(trim($_REQUEST['datePayment'])) == 0 ?  '' : explode('/',$_REQUEST['datePayment']) : explode('/',$dataHeader['date_payment_frm']) ?>	
				<?php if($tmp[0] != '00'): ?>
					$("#datePayment" ).datepicker("setDate", <?php if(is_array($tmp)) : ?> new Date(<?php echo ($tmp[2]) ?>,<?php echo ($tmp[1]-1) ?>,<?php echo $tmp[0] ?>) <?php else: ?> null <?php endif; ?>);
				<?php endif; ?>	
			});
	});
	*/
		var iframe = '';
		var dialog = '';
		$(function () {
			var iframe = $('<iframe id="externalSite" class="externalSite" frameborder="0" marginwidth="0" marginheight="0" allowfullscreen></iframe>');
			var dialog = $("<div></div>").append(iframe).appendTo("body").dialog({
				autoOpen: false,
				modal: true,
				resizable: false,
				width: "auto",
				height: "auto",
				close: function () {
					iframe.attr("src", "");
				}
			});
			$(".button a").on("click", function (e) {
				e.preventDefault();
				var src = $(this).attr("href");
				var title = $(this).attr("data-title");
				var width = $(this).attr("data-width");
				var height = $(this).attr("data-height");
				iframe.attr({
					width: +width,
					height: +height,
					src: src
				});	
				dialog.dialog("option", "title", title).dialog("open");
			});
			
			$(".button input").on("click", function (e) {
				e.preventDefault();
				var src = $(this).attr("link");
				var title = $(this).attr("data-title");
				var width = $(this).attr("data-width");
				var height = $(this).attr("data-height");
				iframe.attr({
					width: +width,
					height: +height,
					src: src
				});	
				dialog.dialog("option", "title", title).dialog("open");
			});
			
		});
		
		function showPeriodePemesanan(p) {
			/*
			if(p == 0) { 
				document.getElementById('periodePemesananLabel').style.display='none';		
				document.getElementById('periodePemesananCmb').style.display='none';		
			} else {
				document.getElementById('periodePemesananLabel').style.display='';		
				document.getElementById('periodePemesananCmb').style.display='';		
			}
			*/
		}
		
		showPeriodePemesanan(<?php echo $_REQUEST['tipeOrder'] ?>);

		<?php if(isset($_REQUEST['jumpTo'])): ?>
			document.getElementById("detailStuff").scrollIntoView(true);			
		<?php endif; ?>	

		function calcDiscount(p) { 
			//var vDiscount = document.getElementById('discount').value;
			var vDiscount = 0;
			var r = 0;
			r = (p / 100) * vDiscount;				
			//document.getElementById('labelDiskon').innerHTML = r; 
			//$('#labelDiskon').simpleMoneyFormat();	
	
			updateTotal(p);	
		}	
		function updateTotal(p,p2) {
			/*
			var lDiskon = document.getElementById('labelDiskon').innerHTML;
			var lDiskon = 0;

			lDiskon  = lDiskon.replace(".","");
			lDiskon  = lDiskon.replace(".","");
			lDiskon  = lDiskon.replace(".","");

			
			var total  =  p - lDiskon; 
			
			document.getElementById('labelTotal').innerHTML = total;
			$('#labelTotal').simpleMoneyFormat();

			updateGrandTotal(total);	
			*/

			updateGrandTotal(p,p2);	

		}
		
		function updateGrandTotal(p,p2) {
			var costShipping =   document.getElementById('costShipping').value;

			costShipping  =  parseInt(costShipping.replace(".","")); 

			var total  =  parseInt(p) + parseInt(costShipping); 			
			document.getElementById('labelGrandTotal').innerHTML = total;			
			$('#labelGrandTotal').simpleMoneyFormat();			

			var total2  =  parseInt(p2) + parseInt(costShipping); 
			document.getElementById('labelGrandTotal2').innerHTML = total2;			
			$('#labelGrandTotal2').simpleMoneyFormat();			

		}
		
		
		function frmSave() {
			parent.document.getElementById('frm').action = 'editSave.php';
			parent.document.getElementById('frm').submit();
		}
		
		/*
		function closeModal(frameElement) {
			//alert('dari parent');
			//dialog("close");
			dialog.modal("hide");
			//alert(dialog.dialog.dialog("open"));
			//dialog.dialog("close")
			//$('#externalSite').modal().hide();
			/*
			if (frameElement) {
				var dialog = $(frameElement).closest(".modal");
				alert (dialog)
				if (dialog.length > 0) {
					alert('ok');
					dialog.modal("hide");
				}
			}
			
		} */

		function closeModal(frameElement) { alert('hai');
			 if (frameElement) {
				var dialog = $('externalSite').closest(".modal");
				if (dialog.length > 0) {
					dialog.modal("hide");
				}
			 }
		}		

		function setMarketPlace(p) {
			if(p == 1) {				
			  var d = new Date();
			  var now = d.getDate() + '/' +d.getMonth() + '/' + d.getFullYear();

			  $('#marketplace').prop("disabled",false);			  
			  $('#statusOrder').val(2);
			  $('#statusPayment').val(1);			  
			  $("#datePayment" ).datepicker("setDate", new Date(d.getFullYear,d.getMonth(),d.getDate()));
			  $("#datePacking" ).datepicker("setDate", new Date(d.getFullYear,d.getMonth(),d.getDate()));
			} else {
			  $('#marketplace').prop("disabled",true);
			  $('#marketplace').val('');
			  $('#statusOrder').val(4);
			  $('#statusPayment').val(0);			  
			  $("#datePayment" ).val('');
			  $("#datePacking" ).val('');
			}
		}	

		//setMarketPlace(<?php echo isset($_REQUEST['statusMarketplace']) ? $_REQUEST['statusMarketplace'] : $dataHeader['status_marketplace'] ?>)

		function setShowHideExpedition(p) {
			if(p == 0) {				
			  $('#expeditionId').show();			  
			} else {
			  $('#expeditionId').hide();			  				
			}  
		}

		setShowHideExpedition($('#isCod').val());
	</script>
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/main.php' ?>

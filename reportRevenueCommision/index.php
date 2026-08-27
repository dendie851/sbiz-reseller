<?php include 'indexRead.php' ?>
<?php ob_start(); ?>        
    <div class="pt-3"></div>
	<div class="container">
        <div class="card mb-3">
          <div class="card-body">
	        <div class="titlepage"><h1>LAPORAN PENJUALAN, KOMISI, POIN</h1></div>
            <div class="row g-3">
				<!-- Filtering data-->

				<div class="boxfilter">               
				<h5>FILTER</h5>
				<form action="index.php" method="get">
					<table width="100%">
						<tbody>
							<tr>
								<td align="left">
									<div style="margin-bottom: 10px;">STATUS PENJUALAN</div>
									<select name="statusOrder" style="width:100%" class="form-control">
										<option value="x" <?php echo 'x' == (isset($_REQUEST['statusOrder']) ? $_REQUEST['statusOrder'] :'') ? 'selected' : '' ?>>Semua</option>							
										<option value="4" <?php echo '4' == (isset($_REQUEST['statusOrder']) ? $_REQUEST['statusOrder'] : $statusOrder) ? 'selected' : '' ?>>Belum Bayar</option>
										<option value="0" <?php echo '0' == (isset($_REQUEST['statusOrder']) ? $_REQUEST['statusOrder'] : $statusOrder) ? 'selected' : '' ?>>Pemesanan / Sudah Bayar</option>
										<option value="1" <?php echo '1' == (isset($_REQUEST['statusOrder']) ? $_REQUEST['statusOrder'] : $statusOrder) ? 'selected' : '' ?>>Pengemaasan</option>
										<option value="2" <?php echo '2' == (isset($_REQUEST['statusOrder']) ? $_REQUEST['statusOrder'] : $statusOrder) ? 'selected' : '' ?>>Pengiriman</option>
										<option value="3" <?php echo '3' == (isset($_REQUEST['statusOrder']) ? $_REQUEST['statusOrder'] : $statusOrder) ? 'selected' : '' ?>>Selesai</option>
									</select>				

								</td>
								<td align="left">
									<div style="margin-bottom: 10px;">VALIDASI PEMBAYARAN</div>
									<select name="statusPayment" style="width:100%" class="form-control">
										<option value="x" <?php echo 'x' == (isset($_REQUEST['statusPayment']) ? $_REQUEST['statusPayment'] :$statusPayment) ? 'selected' : '' ?>>Semua</option>							
										<option value="1" <?php echo '1' == (isset($_REQUEST['statusPayment']) ? $_REQUEST['statusPayment'] : $statusPayment) ? 'selected' : '' ?>>Sudah di Validasi</option>
										<option value="0" <?php echo '0' == (isset($_REQUEST['statusPaymenet']) ? $_REQUEST['statusPayment'] : $statusPayment) ? 'selected' : '' ?>>Belum di Validasi</option>
									</select>				
								</td>
							</tr>				
							<tr>
								<td align="left">
									<div style="margin-bottom: 10px;">DARI TANGGAL</div>
									<input class="form-control form-control-clicked" id="DateFrom" name="dateFrom" type="date" value="<?php echo $_REQUEST['dateFrom'] ?>" />						
								</td>
								<td align="left">
									<div style="margin-bottom: 10px;">SAMPAI TANGGAL</div>
									<input class="form-control form-control-clicked" id="DateFrom" name="dateTo" type="date" value="<?php echo $_REQUEST['dateTo'] ?>" />
								</td>
							</tr>
							<tr>
								<td valign="bottom" colspan="2">
						   			<input type="submit" value="FILTER" style="width: 100%" class="btn btn-primary w-100">
								</td>															
							</tr>	
						</tbody>
					</table>
				</form>
			</div>

			<br />
			<?php if(!isset($_REQUEST['dateFrom'])) : ?>
			    <div class="alert custom-alert-2 alert-warning alert-dismissible fade show" role="alert"><i class="bi bi-x-circle"></i>
			     	<?php echo message::getMsg('filterData') ?>
			    </div>  		
			<?php else: ?>	
				<?php if(mysqli_num_rows($data) < 1) : ?>
				    <div class="alert custom-alert-2 alert-warning alert-dismissible fade show" role="alert"><i class="bi bi-x-circle"></i>
						<?php echo message::getMsg('emptySuccess') ?>
				    </div>  		
				<?php else: ?>
					<div class="boxtabel">                   	
							<p style="text-align:right">
								<input type="button" class="btn btn-secondary" value="PRINT" onclick="window.open('print.php?statusOrder=<?php echo $statusOrder ?>&statusPayment=<?php echo $statusPayment ?>&dateFrom=<?php echo urlencode($_REQUEST['dateFrom']) ?>&dateTo=<?php echo urlencode($_REQUEST['dateTo']) ?>&strSalesId=<?php echo $strSalesId ?>')" />
								<input type="button" class="btn btn-success "  value="EXPORT KE EXCEL" onclick="window.open('excel.php?statusOrder=<?php echo $statusOrder ?>&statusPayment=<?php echo $statusPayment ?>&dateFrom=<?php echo urlencode($_REQUEST['dateFrom']) ?>&dateTo=<?php echo urlencode($_REQUEST['dateTo']) ?>&strSalesId=<?php echo $strSalesId ?>')" />
							</p>		

							<table width="100%">
								<thead>			
									<tr>
										<th scope="col" align="center" width="%">NO</th>						
										<th scope="col" align="center" width="%">TGL TRANSFER</th>						
										<th scope="col" align="center" width="%">JUMLAH TRANSAKSI</th>
										<th scope="col" align="center" width="%">JUMLAH NILAI TRANSAKSI <br />UNTUK RESELLER</th>													
										<th scope="col" align="center" width="%">KOMISI RESELLER</th>
										<th scope="col" align="center" width="%">POINT RESELLER</th>
										<th></th>
									</tr>	
								</thead>
								<tbody>
									<?php $i=1; ?>
									<?php $totalTransaksi = 0; ?>
									<?php $totalNilaiJual = 0; ?>
									<?php $totalKomisi = 0; ?>
									<?php $totalPoint = 0; ?>	
									<?php while($val = mysqli_fetch_array($data)): ?>																	
										<tr>
											<td align="center" data-label="NO"><?php echo $i ?></td>
											<td align="center" data-label="TGL TRANSFER"><?php echo $val['date_order_frm'] ?></td>
											<td align="center" data-label="JUMLAH TRANSAKSI"><?php echo $val['total_transaction'] ?></td>
											<td align="center" data-label="JUMLAH NILAI TRANSAKSI"><?php echo number_format($val['total_nilai'],0,'','.') ?></td>
											<td align="center" data-label="KOMISI RESELLER"><?php echo number_format($val['total_fee_reseller'],0,'','.') ?></td>
											<td align="center" data-label="POINT RESELLER"><?php echo $val['total_point_reseller'] ?></td>
											<td align="center">
												<span class="button"> 
													<a data-title="DETAIL" class="btn m-1 btn-outline-primary" data-width="100%" data-height="400" href="detail.php?resellerId=<?php echo $val['reseller_id'] ?>&statusOrder=<?php echo $statusOrder ?>&statusPayment=<?php echo $statusPayment ?>&dateFrom=<?php echo urlencode($val['date_order_frm_2']) ?>&dateTo=<?php echo urlencode($val['date_order_frm_2']) ?>" />DETAIL</a>
												</span>													
											</td>	
										</tr>
										<?php $totalTransaksi = $totalTransaksi + $val['total_transaction'] ?>	
										<?php $totalNilaiJual = $totalNilaiJual + $val['total_nilai'] ?>
										<?php $totalKomisi = $totalKomisi + $val['total_fee_reseller'] ?>
										<?php $totalPoint =  $totalPoint + $val['total_point_reseller'] ?>
										<?php $i++; ?>									
									<?php endwhile; ?>									
			          			</tbody>
								<tfoot>
									<th colspan="2">&nbsp;</th>
									<th><?php echo number_format($totalTransaksi,0,'','.') ?> <sup>Transaksi</sup></th>
									<th><?php echo number_format($totalNilaiJual,0,'','.') ?> <sup>Nilai</sup></th>
									<th><?php echo number_format($totalKomisi,0,'','.') ?>    <sup>Komisi</sup></th>
									<th><?php echo $totalPoint ?> 							  <sup>Point</sup></th>
									<th>&nbsp;</th>
								</tfoot>	
							</table>									
						</div>
					<?php endif; ?>
			<?php endif; ?>	
		</div>
	</div>			
	
	<script type="text/javascript">
		/*
		$(document).ready(function() {
		$(function() {
				$( "#dateFrom" ).datepicker({
					dateFormat : 'dd/mm/yy',
					changeMonth : true,
					changeYear : true,
					yearRange: '-100y:c+nn',
					maxDate: '0d',
				}); 
				<?php $tmp = strlen(trim($_REQUEST['dateFrom'])) == 0 ?  '' : explode('/',$_REQUEST['dateFrom']) ?>
				$("#dateFrom" ).datepicker("setDate", <?php if(is_array($tmp)) : ?> new Date(<?php echo ($tmp[2]) ?>,<?php echo ($tmp[1]-1) ?>,<?php echo $tmp[0] ?>) <?php else: ?> null <?php endif; ?>);
			});


		$(function() {
				$( "#dateTo" ).datepicker({
					dateFormat : 'dd/mm/yy',
					changeMonth : true,
					changeYear : true,
					yearRange: '-100y:c+nn',
					maxDate: '0d',
				});

				<?php $tmp = strlen(trim($_REQUEST['dateTo'])) == 0 ?  '' : explode('/',$_REQUEST['dateTo']) ?>
				$("#dateTo" ).datepicker("setDate", <?php if(is_array($tmp)) : ?> new Date(<?php echo ($tmp[2]) ?>,<?php echo ($tmp[1]-1) ?>,<?php echo $tmp[0] ?>) <?php else: ?> null <?php endif; ?>);
			});
		});
		*/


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
	</script>	
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/main.php' ?>

<?php include 'indexRead.php' ?>
<?php ob_start(); ?>        
    <div class="pt-3"></div>
	<div class="container">
        <div class="card mb-3">
          <div class="card-body">
	        <div class="titlepage"><h1>PEMBAYARAN LEBIH BAYAR COD</h1></div>
            <div class="row g-3">
				<!-- Filtering data-->

				<div class="boxfilter">               
				<h5>FILTER</h5>
				<form action="index.php" method="get">
					<table width="100%">
						<tbody>
							<tr>
								<td align="left" colspan="2">
									<div style="margin-bottom: 10px;">NO PEMBAYARAN</div>
									<input class="form-control" placeholder=""name="keyword" type="text" value="<?php echo $_REQUEST['keyword'] ?>" />		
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
							<table width="100%">
								<thead>			
									<tr>
										<th scope="col" align="center" width="%">TGL TRANSFER</th>						
										<th scope="col" align="center" width="%">NO PEMBAYARAN</th>
										<th scope="col" align="center" width="%">RESELLER</th>
										<th scope="col" align="center" width="%">BANK TUJUAN</th>													
										<th scope="col" align="center" width="%">KETERANGAN</th>
										<th scope="col" align="center" width="%">TOTAL TRANSFER</th>
										<th></th>										
									</tr>	
								</thead>
								<tbody>
									<?php $i=1; ?>
									<?php $totalTransaksi = 0; ?>
									<?php $totalNilaiJual = 0; ?>
									<?php $totalKomisi = 0; ?>
									<?php while($val = mysqli_fetch_array($data)): ?>																	
										<tr>
											<td align="center" data-label="TGL TRANSFER"><?php echo $val['date_transfer_frm'] ?></td>
											<td align="center" data-label="NO PEMBAYARAN"><?php echo $val['no_payment'] ?></td>
											<td align="center" data-label="RESELLER"><?php echo strtoupper($val['reseller_name']) ?>&nbsp;</td>
											<td align="center" data-label="BANK TUJUAN"><?php echo $val['reseller_bank'] ?>&nbsp;</td>
											<td align="center" data-label="KETERANGAN"><?php echo $val['from_bank'] ?>&nbsp;</td>
											<td align="center" data-label="TOTAL TRANSFER"><?php echo number_format($val['total_withdraw'],0,'','.') ?>&nbsp;</td>							
											<td align="center">
												<span class="button"> 
													<a data-title="DETAIL" data-width="100%" data-height="400" href="detail.php?id=<?php echo $val['id'] ?>" />[ DETAIL ]</a>
												<span>
											</td>	
										</tr>	
										<?php $totalKomisi = $totalKomisi + $val['total_withdraw'] ?>
										<?php $i++; ?>
									<?php endwhile; ?>
			          			</tbody>
								<tfoot>
									<th colspan="5">TOTAL</th>
									<th><?php echo number_format($totalKomisi,0,'','.') ?></th>
									<th>&nbsp;</th>
								</tfoot>	
							</table>									
						</div>
					<?php endif; ?>
			<?php endif; ?>	
		</div>
	</div>			
	
	<!--
	<p style="text-align:center; padding:10px">
		<?php
			echo $split->splitPage($_GET['SplitLanjut'],array('keyword='.$keyword,'isReseller='.$isReseller,'statusClose='.$statusClose,'statusOrder='.$statusOrder,'statusPayment='.$statusPayment,'dateFrom='.$_REQUEST['dateFrom'],'dateTo='.$_REQUEST['dateTo']));
			echo '<br /><br />';
			echo 'Hal <b>',$split->NoPage($_GET['SplitRecord']),'</b> dari <b>',$split->totalPage().'</b>';a
		?>
	</p>			
	-->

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

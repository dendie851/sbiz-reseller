<?php include 'indexRead.php' ?>
<?php ob_start(); ?>

 <div class="pt-3"></div>
	<div class="container">
        <div class="card mb-3">
          <div class="card-body">
	        <div class="titlepage"><h1>STATUS PENJUALAN</h1></div>
            <div class="row g-3">
				<!-- Filtering data-->
				<div class="boxfilter">               
				<h5>FILTER</h5>
				<form action="index.php" method="get">			   
					<table width="100%">
						<tr>
							<td >KATA KUNCI
								<br />
								<input  class="form-control" placeholder="" name="keyword" type="text" value="<?php echo $_REQUEST['keyword'] ?>"/><br />
								<small style="font-size:8px"><i>NAMA PEMBELI / NO SALES ORDER / NO RESI</i></small>
							</td>
							<td width="" valign="top">STATUS PENJUALAN <br />
								<select class="form-select form-control-clicked"  name="statusOrder">
									<option value="x" <?php echo 'x' == (isset($_REQUEST['statusOrder']) ? $_REQUEST['statusOrder'] :'') ? 'selected' : '' ?>>Semua</option>							
									<option value="4" <?php echo '4' == (isset($_REQUEST['statusOrder']) ? $_REQUEST['statusOrder'] : $statusOrder) ? 'selected' : '' ?>>Belum Bayar</option>
									<option value="0" <?php echo '0' == (isset($_REQUEST['statusOrder']) ? $_REQUEST['statusOrder'] : $statusOrder) ? 'selected' : '' ?>>Pemesanan / Sudah Bayar</option>
									<option value="1" <?php echo '1' == (isset($_REQUEST['statusOrder']) ? $_REQUEST['statusOrder'] : $statusOrder) ? 'selected' : '' ?>>Pengemaasan</option>
									<option value="2" <?php echo '2' == (isset($_REQUEST['statusOrder']) ? $_REQUEST['statusOrder'] : $statusOrder) ? 'selected' : '' ?>>Pengiriman</option>
									<option value="3" <?php echo '3' == (isset($_REQUEST['statusOrder']) ? $_REQUEST['statusOrder'] : $statusOrder) ? 'selected' : '' ?>>Selesai</option>
								</select>				
							</td>
						</tr>
						<tr>
							<td>DARI TANGGAL <br />
								<input name="dateFrom" class="form-control form-control-clicked" id="DateFrom" type="date" value="<?php echo $_REQUEST['dateFrom'] ?>" />
							</td>
							<td>SAMPAI TANGGAL <br />
								<input name="dateTo"  class="form-control form-control-clicked" id="DateFrom" type="date" value="<?php echo $_REQUEST['dateTo'] ?>"  />
							</td>							
						</tr>		
						<tr>
							<td colspan="2"><input type="submit" value="FILTER" style="width: 100%; margin-top:20px" class="btn btn-primary w-100" /></td>
						</tr>	
					</table>
				</form>
				</div>
			</div>

			<br />
			<?php if(mysqli_num_rows($data) < 1) : ?>
			    <div class="alert custom-alert-2 alert-warning alert-dismissible fade show" role="alert"><i class="bi bi-x-circle"></i>
					<?php echo message::getMsg('emptySuccess') ?>
			    </div>  		
			<?php else: ?>
				 <div class="boxtabel">                   					
			      	<table width="100%">
						<thead>			
							<tr>
								<th scope="col" align="center">NO SO</th>
								<th scope="col" align="center">ORDER</th>
								<th scope="col" align="center">BAYAR</th>
								<th scope="col" align="center">PENGEMASAN</th>
								<th scope="col" align="center">PENGIRIMAN</th>

							</tr>	
						</thead>
						<tbody>
							<?php $i = isset($_REQUEST['SplitRecord']) ? $_REQUEST['SplitRecord'] + 1  : 1  ?>
							<?php while($val = mysqli_fetch_array($data)): ?>							
								<tr>
									<td data-label="NO SO" align="left">
										<?php echo $val['no_order'] ?>
										<br /><span style="font-size: 10px; font-weight: bold"><?php echo $val['name'] ?></span>
									</td>
									<td data-label="ORDER" align="left">
									  <?php if(in_array($val['status_order'],array('0','1','2','3'))): ?>
									     <?php echo $val['date_order_frm'] ?>
									  <?php else: ?>
									  	 -
									  <?php endif; ?>											
									</td>	
									<td data-label="BAYAR" align="left">
									  <?php if(in_array($val['status_order'],array('0','1','2','3','4'))): ?>
										  <?php if(strlen($val['date_payment_frm']) > 6): ?>
											  <?php echo $val['date_payment_frm'] ?>	
											  <?php if($val['status_payment'] == '1' ): ?>
											  	  <br /><span style="color: green">Sudah di Validasi</span>
											  <?php else: ?> 	  
											  	  <br /><span style="color: red">Belum di Validasi</span>
											  <?php endif; ?>	  
									      <?php else: ?>
											  -						      
									      <?php endif; ?>		  
									   <?php else: ?>
									      -
									   <?php endif; ?>   										
									</td>	
									<td data-label="PENGEMASAN" align="left">
									  <?php if(in_array($val['status_order'],array('1','2','3'))): ?>
										  <?php if(strlen($val['date_packing_frm']) > 6): ?>
											  <?php echo $val['date_packing_frm'] ?>
										  <?php else: ?>
										  		-
										  <?php endif; ?>		
									  <?php else: ?>
									  	  -
									  <?php endif; ?>											
									</td>	
									<td data-label="PENGEMASAN" align="left">
									  <?php if(in_array($val['status_order'],array('2','3'))): ?>
										  <?php if(strlen($val['date_shipping_frm']) > 6): ?>
											  <?php echo $val['date_shipping_frm'] ?>										
											  <br /><span style="color: green"><?php echo $val['expedition_name'] ?></span>
											  <?php if(strlen($val['no_resi']) > 0 ): ?>
											      <br /><small style="font-size:10px">NO RESI: <?php echo $val['no_resi'] ?>
										      <?php endif; ?>												
										  <?php else: ?>
										  		-
										  <?php endif; ?>		
									   <?php else: ?>
									   		-
									   <?php endif; ?>											
									</td>																			
								</tr>
								<?php $i++; ?>	
							<?php endwhile; ?>								
						</tbody>
					</table>		
				</div>	
				<p style="text-align:center; padding:10px">
					<?php
						echo $split->splitPage($_GET['SplitLanjut'],array('keyword='.$keyword,'isReseller='.$isReseller,'statusClose='.$statusClose,'statusOrder='.$statusOrder,'statusPayment='.$statusPayment,'dateFrom='.$_REQUEST['dateFrom'],'dateTo='.$_REQUEST['dateTo']));
						echo '<br /><br />';
						echo 'Hal <b>',$split->NoPage($_GET['SplitRecord']),'</b> dari <b>',$split->totalPage().'</b>';a
					?>
				</p>			
			<?php endif; ?>	

			<script type="text/javascript">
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
			</script>		
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/main.php' ?>

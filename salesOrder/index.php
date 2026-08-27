<?php include 'indexRead.php' ?>
<?php ob_start(); ?>

 <div class="pt-3"></div>
	<div class="container">
        <div class="card mb-3">


          <div class="card-body">
	        <div class="titlepage"><h1>PENJUALAN</h1></div>
            <div class="row g-3">
		     <?php if(isset($_GET['msg'])) : ?>
		     <div class="alert custom-alert-2 alert-success alert-dismissible fade show" role="alert"><i class="bi bi-x-circle"></i>
		     	<?php echo message::getMsg($_GET['msg']) ?>
		      <button class="btn btn-close btn-close-white position-relative p-1 ms-auto" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
		     </div>
			 <?php endif; ?>

				<!-- Filtering data-->
				<div class="boxfilter">               
				<h5>FILTER</h5>
				<form action="index.php" method="get">			   
					<table width="100%">
						<tr>
							<td >KATA KUNCI
								<br />
								<input class="form-control" placeholder=""name="keyword" type="text" value="<?php echo $_REQUEST['keyword'] ?>"/><br />
								<small style="font-size:8px"><i>NAMA PEMBELI / NO SALES ORDER / NO RESI</i></small>
							</td>
							<td width="" valign="top">STATUS PENJUALAN <br />
								<select class="form-select form-control-clicked" name="statusOrder">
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
								<input class="form-control" type="date" name="dateFrom" id="dateFrom" value="<?php echo $_REQUEST['dateFrom'] ?>" />
							</td>
							<td>SAMPAI TANGGAL <br />
								<input class="form-control" type="date" name="dateTo" id="dateTo" value="<?php echo $_REQUEST['dateTo'] ?>"   />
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
			<p><input class="btn btn-info w-100"  type="button" value="TAMBAH" onclick="window.location='add.php'" /></p>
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
								<th scope="col" align="center" width="5%">NO</th>
								<th scope="col" align="center" width="%">TGL PEMESANAN</th>
								<th scope="col" align="center" width="%">NO SALES ORDER</th>						
								<th scope="col" align="center" width="%">NAMA PEMBELI</th>
								<th scope="col" align="center" width="%">TIPE PEMBAYARAN</th>
								<th scope="col" align="center" width="">JUMLAH</th>
								<th></th>
							</tr>	
						</thead>
						<tbody>
							<?php $i = isset($_REQUEST['SplitRecord']) ? $_REQUEST['SplitRecord'] + 1  : 1  ?>
							<?php $i= ((1 * $record) + 1); ?>
							<?php while($val = mysqli_fetch_array($data)): ?>
								<tr>
									<td data-label="NO" align="center"><?php echo $i ?></td>
									<td data-label="TGL PEMESANAN" align="center"><?php echo $val['date_order_frm'] ?></td>
									<td data-label="NO SALES ORDER"  align="center">
										<?php echo $val['no_order'] ?>
									    <br />	
									    <small style="font-size:10px">
									    	<?php $arrStatusOrder = array('0'=>'order','1'=>'packing','2'=>'shipping','3'=>'selesai','4'=>'order belum bayar' )  ?>									    	
									    	<small>Status Penjualan : <b><?php echo strtoupper($arrStatusOrder[$val['status_order']]) ?></b></small>									    		
									    </small>										
										<?php if(strlen($val['no_resi']) > 0 ): ?>
											<br /><small style="font-size:10px">NO RESI: <?php echo $val['no_resi'] ?></small>
										<?php endif; ?>				
									</td>
									<td data-label="NAMA PEMBELI"  align="center">
										<?php echo $val['name'] ?>
									</td>
									<td data-label="TIPE PEMBAYARAN" align="center">
										<?php echo $val['is_cod'] == '1' ? 'COD' : 'TRANSFER' ?>
										<?php if(strlen($val['expedition_name']) > 0 ): ?>
											<br />								
											<small style="font-size: 11px">
											  KURIR : <?php echo $val['expedition_name'] ?>
											</small>
										<?php endif; ?>	
									</td>							
									<td data-label="JUMLAH" align="center">
										<?php echo number_format($val['jml'],0,'','.')?><br />
										<small style="font-size: 10px">Pembayaran : <?php echo $val['description_payment'] ?></small>		
									</td>							
									<td align="center">
									<input class="btn m-1 btn-creative btn-success" type="button" value="EDIT" onclick="window.location='edit.php?id=<?php echo $val['id'] ?>'" />
										<?php if($_SESSION['loginPosition'] == '1'): ?>									
											<input class="btn m-1 btn-creative btn-danger" type="button" value="HAPUS" onclick="confirm('Anda yakin akan menghapus ?') ? window.location='delete.php?id=<?php echo $val['id'] ?>' : false"   <?php echo $val['status_payment'] == '1' ? 'disabled' : '' ?>/>
										<?php else: ?>
											<?php if(in_array($val['status_order'],array(2,3))): ?>
												<input class="btn m-1 btn-creative btn-danger" type="button" value="HAPUS" onclick="confirm('Anda yakin akan menghapus ?') ? window.location='delete.php?id=<?php echo $val['id'] ?>' : false"  <?php echo $val['status_payment'] == '1' ? 'disabled' : '' ?> />
											<?php else: ?>
												<input class="btn m-1 btn-creative btn-danger" type="button" value="HAPUS" onclick="confirm('Anda yakin akan menghapus ?') ? window.location='delete.php?id=<?php echo $val['id'] ?>' : false"  <?php echo $val['status_payment'] == '1' ? 'disabled' : '' ?>  />
											<?php endif; ?>								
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
			</script>			
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/main.php' ?>

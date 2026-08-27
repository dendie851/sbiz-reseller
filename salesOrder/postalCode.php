<?php ob_start(); ?>
	<?php include 'postalCodeRead.php' ?>

 	<div class="modal-content">
	     <div class="modal-body">
				<!-- Filtering data-->
				<div class="boxfilter">               
				   <h5>FILTER</h5>
						<form action="postalCode.php" method="get">
						<input type="hidden" name="id" value="<?php echo $_REQUEST['id'] ?>" />
						<table width="100%">
							<tbody>			
								<tr>
									<td>
										KATA KUNCI <br />
										<input class="form-control" name="keyword" type="text" value="<?php echo $_REQUEST['keyword'] ?>" style="width:100%"/><br />
										<small><i>KODE POS/ KELUARAH / KECAMATAN / KOTA / KAB / PROVINSI</i></small>
									</td>
								</tr>
								<tr>
									<td>
										<input type="submit" value="FILTER" class="btn btn-primary w-100">
									</td>
								</tr> 
							</tbody>
						</table>
					</form>
				</div>
	        
				<?php if(isset($_GET['msg'])) : ?>
				    <div class="alert custom-alert-2 alert-warning alert-dismissible fade show" role="alert"><i class="bi bi-x-circle"></i>
						<?php echo message::getMsg('emptySuccess') ?>
				    </div>  		
				<?php endif ?>

				<div class="boxtabel" style="margin-top:30px">
				<?php if(mysqli_num_rows($data) < 1) : ?>
				    <div class="alert custom-alert-2 alert-warning alert-dismissible fade show" role="alert"><i class="bi bi-x-circle"></i>
						<?php echo message::getMsg('emptySuccess') ?>
				    </div>  		
				<?php else: ?>
					<table width="100%">
					<thead>			
						<tr>
							<th scope="col" align="center" width="5%">NO</th>
							<th scope="col" align="center" width="15%">KODE POS</th>
							<th scope="col" align="center" width="15%">KELURAHAN</th>
							<th scope="col" align="center" width="15%">KECAMATAN</th>
							<th scope="col" align="center" width="15%">KOTA/KAB</th>
							<th scope="col" align="center" width="15%">PROVINSI</th>
							<th>&nbsp;</th>							
						</tr>	
					</thead>
					<?php $i = isset($_REQUEST['SplitRecord']) ? $_REQUEST['SplitRecord'] + 1  : 1  ?>
					<?php while($val = mysqli_fetch_array($data)): ?>
						<tr>
							<td data-label="NO" align="center"><?php echo $i ?></td>
							<td data-label="KODE POS" style="font-size: 12px" align="center">
								<?php echo $val['zip_code'] ?>&nbsp;
							</td>
							<td data-label="KELURAHAN" align="center">
								<?php echo $val['subdistrict_name'] ?>&nbsp;
							</td>
							<td data-label="KECAMATAN" style="font-size: 12px" align="center">
								<?php echo $val['disctrict_name'] ?>&nbsp;
							</td>
							<td data-label="KOTA/KAB" style="font-size: 12px" align="center">
								<?php echo $val['city_name'] ?>&nbsp;
							</td>
							<td data-label="PROVINSI" style="font-size: 12px" align="center">
								<?php echo $val['province_name'] ?>&nbsp;
							</td>
							<td style="font-size: 12px" align="center">
								<input class="btn m-1 btn-info" type="button" value="PILIH" onclick="choose('<?php echo $val['id'] ?>','<?php echo $_REQUEST['id'] ?>')" />								
							</td>
						</tr>	
					<?php $i++; ?>
					<?php endwhile; ?>
					<script type="text/javascript">				
						function choose(p,p2) {
							window.location='postalCodeSave.php?jumpTo=detailDataBuyer&districtsId=' + p + '&id=' + p2; 
						}
					</script>
				<?php endif; ?>		
			</tbody></table>	
			<p style="text-align:center; z">
				<?php
					echo $split->splitPage($_GET['SplitLanjut'],array('keyword='.$keyword,'id='.$_REQUEST['id'],'categoryId='.$categoryId,'isBundling='.$isBundling));
					echo '<br /><br />';
					echo 'Hal <b>',$split->NoPage($_GET['SplitRecord']),'</b> dari <b>',$split->totalPage().'</b>';
				?>
			</p>											
	     </div>
	</div>     

	<script type="text/javascript" src="../asset/js/jquery.lightbox-0.5.min.js"></script>
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/popup.php' ?>	

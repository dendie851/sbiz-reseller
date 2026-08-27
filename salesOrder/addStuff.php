<?php ob_start(); ?>
	<?php include 'addStuffRead.php' ?>

 	<div class="modal-content">
	     <div class="modal-body">
				<!-- Filtering data-->
				<div class="boxfilter">               
				   <h5>FILTER</h5>
				   	<form action="addStuff.php" method="get">
						<input type="hidden" name="id" value="<?php echo $_REQUEST['id'] ?>" />				   		
						<table width="100%">
								<tbody><tr>
									<td>KATEGORI<br>
										<select name="categoryId" class="form-select form-control-clicked">
											<option value="x">-- Semua --</option>
											<?php while($val = mysqli_fetch_array($dataCategory)): ?>
												<option value="<?php echo $val['id'] ?>" <?php echo $val['id'] == (isset($_REQUEST['categoryId']) ? $_REQUEST['categoryId'] : '') ? 'selected' : '' ?>><?php echo $val['name'] ?></option>
											<?php endwhile; ?>
										</select>				
									</td>
								</tr>			
								<tr>
									<td>KATA KUNCI<br>
										<input name="keyword" type="text" value="<?php echo $_REQUEST['keyword'] ?>" class="form-control"><br>
										<small><i>NAMA BARANG / JUDUL PRODUK</i></small>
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
					<table width="100%" border="1">
					<thead>			
						<tr>
							<th scope="col" align="center" width="5%">NO</th>
							<th scope="col" align="center" width="38%">NAMA BARANG</th>
							<th scope="col" align="center" width="20%" style="font-size: 10px">HARGA UNTUK RESELLER</th>
							<th scope="col" align="center"" width="15%">STOK</th>
							<th scope="col" align="center">&nbsp;</th>
						</tr>	
					</thead>
					<?php $i = isset($_REQUEST['SplitRecord']) ? $_REQUEST['SplitRecord'] + 1  : 1  ?>
					<?php while($val = mysqli_fetch_array($data)): ?>
						<tr> 
							<td align="center"  data-label="NO"><?php echo $i ?></td>
							<td align="left"  data-label="NAMA BARANG">
								<?php echo $val['name'] ?><br />
								<?php if(strlen($val['nickname']) > 0): ?>
									<small style="font-size:9px; padding-left:5px"><?php echo $val['nickname'] ?></small><br />
								<?php endif; ?>	
								<small style="font-size:9px; padding-left:5px">(<?php echo $val['category_name'] ?>)</small><br /><br />	
								<small style="font-size: 9px; color: green">[Harga Reseller ke Pembeli <?php echo number_format($val['price_reseller_to_customer'],0,'','.') ?>]</small>
							</td>
							<td align="center"  data-label="HARGA UNTUK RESELLER">
								<?php echo number_format($val['price_basic_for_reseller'],0,'','.') ?> / <?php echo $val['const_name'] ?>
							</td>
							<td align="center"  data-label="STOK">
								<?php echo $val['stock'] ?>
								<?php echo $val['const_name'] ?>								
							</td>
							<td align="center">
								<?php if($val['stock'] > 0): ?>
									JUMLAH BELI<input class="form-control" type="number"  min="1" max="<?php echo $val['stock'] ?>" value="1" id="amount_<?php echo $i ?>" name="amount" size="1"  style="text-align:center;"  />
									<input type="button" value="PILIH" onclick="choose('amount_<?php echo $i ?>','<?php echo $val['id'] ?>','<?php echo $val['price_basic_store'] ?>','<?php echo $val['price_basic_for_reseller'] ?>','<?php echo $_REQUEST['id'] ?>','<?php echo $val['price_reseller_to_customer'] ?>','<?php echo $val['point'] ?>','<?php echo $val['stock'] ?>')" style="font-size:10px" class="btn m-1 btn-success" />
								<?php else: ?>
									JUMLAH BELI <input class="form-control" disabled type="text" value="0" id="amount_<?php echo $i ?>" name="amount" size="1" style="text-align:center" />
									<input type="button" value="PILIH" disable style="font-size:10px" class="btn m-1 btn-success-disabled" />
								<?php endif; ?>	

								<script type="text/javascript">				
									function choose(p,p2,p3,p4,p5,p6,p7,p8) {
										var amount = document.getElementById(p).value;
										if(amount < 1) {
											alert('Mohon mengisikan jumlah minimum 1 pcs');	
										} else {
											if(amount > p8) {
											   alert('Mohon maaf, stok tidak mencukupi, maksimum ' + p8 + ' pcs');	
											} else {
												window.location='addStuffSave.php?jumpTo=detailStuff&amount=' + amount +'&stuffId=' + p2 + '&priceBasic=' + p3 + '&price=' + p4 + '&id=' + p5 + '&priceResellerToCustomer=' + p6 + '&point=' + p7; 
											}											
										}	
									}
								</script>								
							</td>
						</tr>	
					<?php $i++; ?>
					<?php endwhile; ?>

				<?php endif; ?>		
			</tbody></table>	

			<p style="text-align:center; padding:10px">
				<?php
					echo $split->splitPage($_GET['SplitLanjut'],array('keyword='.$keyword,'id='.$_REQUEST['id'],'categoryId='.$categoryId));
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

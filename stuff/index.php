<?php ob_start(); ?>
	<?php include 'indexRead.php' ?>
    <div class="pt-3"></div>
	 <div class="container">
      	<div class="card mb-3">
         	<div class="card-body">
	         	<div class="titlepage"><h1>BARANG</h1></div>
             	<div class="row g-3">
                            
				<!-- Filtering data-->
				<div class="boxfilter">                   
				    <h5>Filter</h5>
				    <form action="index.php" method="get">
					<table width="100%">
						<tbody>
							<tr>
								<td>KATEGORI<br>
									<select name="categoryId" class="form-control">
										<option value="x">-- Semua --</option>
										<?php while($val = mysqli_fetch_array($dataCategory)): ?>
											<option value="<?php echo $val['id'] ?>" <?php echo $val['id'] == (isset($_REQUEST['categoryId']) ? $_REQUEST['categoryId'] : '') ? 'selected' : '' ?>><?php echo $val['name'] ?></option>
										<?php endwhile; ?>
									</select>		
									<small>&nbsp;</small>		
								</td>
								<td>KATA KUNCI<br>
									<input class="form-control" name="keyword" type="text" value="<?php echo $_REQUEST['keyword'] ?>" style="width:90%" /><br />
									<small><i>NAMA BARANG / JUDUL PRODUK</i></small>
								</td>
							</tr>
							<tr>
								<td colspan="2">
									<input type="submit" value="FILTER" style="width: 100%" class="btn btn-primary w-100" />
								</td>
							</tr>
						</tbody>
					</table>
					</form>				
				</div>
			</div>

			<br />

		    <?php if(isset($_GET['msg'])) : ?>
		     <div class="alert custom-alert-2 alert-success alert-dismissible fade show" role="alert"><i class="bi bi-x-circle"></i>
		     	<?php echo message::getMsg($_GET['msg']) ?>
		      <button class="btn btn-close btn-close-white position-relative p-1 ms-auto" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
		    </div>
			<?php endif; ?>
			
			<?php if(mysqli_num_rows($data) < 1) : ?>
			    <div class="alert custom-alert-2 alert-warning alert-dismissible fade show" role="alert"><i class="bi bi-x-circle"></i>
					<?php echo message::getMsg('emptySuccess') ?>
			    </div>  						
			<?php else: ?>	
				<div class="boxtabel">                  					
		      		<table width="100%">
						<thead>			
							<tr>
								<th scope="col" align="center" width="5%" >NO</th>
								<th scope="col" align="center" width="20%">NAMA BARANG</th>
								<th scope="col" align="center" width="">HARGA PUBLISH</th>
								<th scope="col" align="center" width="">HARGA <br>UNTUK RESELLER</th>
								<th scope="col" align="center" width="">HARGA JUAL</th>
								<th scope="col" align="center" width="">KOMISI PERSEN</th>
								<th scope="col" align="center" width="">KOMISI NOMINAL</th>
								<th scope="col" align="center" width="">POIN</th>
								<th scope="col" align="center" width="">&nbsp;</th>
							</tr>	
						</thead>
						<tbody>
							<?php $i = isset($_REQUEST['SplitRecord']) ? $_REQUEST['SplitRecord'] + 1  : 1  ?>
							<?php while($val = mysqli_fetch_array($data)): ?>							
								<tr>
									<td data-label="NO" align="center" style="font-size: 11px"><?php echo $i ?></td>
									<td data-label="NAMA BARANG" align="left">
										<?php echo $val['name'] ?><br />
										<?php if(strlen($val['nickname']) > 0): ?>
											<small style="font-size:9px;"><?php echo $val['nickname'] ?></small><br />
										<?php endif; ?>	
										<small style="font-size:9px;">(<?php echo $val['category_name'] ?>)</small>	

										<?php if(strlen($val['link_product_brosur']) > 0): ?>
											<small style="font-size:9px;">
											   <br />Brosur : <a href="<?php echo $val['link_product_brosur'] ?>" target="_blank"><?php echo $val['link_product_brosur'] ?></a>
											</small>
										<?php endif; ?>																					
									</td>
									<td data-label="HARGA PUBLISH" align="left">
										<?php echo number_format($val['price_publish'],0,'','.') ?> / <br /><?php echo $val['const_name'] ?>										
									</td>
									<td data-label="HARGA UNTUK RESELLER" align="left">
										<?php echo number_format($val['price_basic_for_reseller'],0,'','.') ?> / <br /><?php echo $val['const_name'] ?>
									</td>
									<td data-label="HARGA JUAL" align="left">
										<?php echo number_format($val['price'],0,'','.') ?> / <br /><?php echo $val['const_name'] ?>
									</td>
									<td data-label="KOMISI PERSEN" align="left">
										<?php echo number_format($val['fee_reseller_persen'],0,'','.') ?> / <br /><?php echo $val['const_name'] ?>
									</td>
									<td data-label="KOMISI NOMINAL" align="left">
										<?php echo number_format($val['fee_reseller_nominal'],0,'','.') ?> / <br /><?php echo $val['const_name'] ?>
									</td>
									<td data-label="POIN" align="left">
										<?php echo number_format($val['point'],0,'','.') ?> POIN / <br /><?php echo $val['const_name'] ?>
									</td>	
									<td data-label="" align="left">
										<input type="button" value="EDIT" onclick="window.location='edit.php?id=<?php echo $val['id'] ?>'" class="btn m-1 btn-creative btn-success" style="font-size:10px" />																			
									</td>													
								</tr>
							<?php endwhile; ?>		
						</tbody>	
					</table>					
				</div>

				<p style="text-align:center; padding:10px">
					<?php
						echo $split->splitPage($_GET['SplitLanjut'],array('keyword='.$keyword,'status='.$status,'categoryId='.$categoryId));
						echo '<br /><br />';
						echo 'Hal <b>',$split->NoPage($_GET['SplitRecord']),'</b> dari <b>',$split->totalPage().'</b>';
					?>
				</p>					
			<?php endif; ?>
		</div>					
	</div>					
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/main.php' ?>	

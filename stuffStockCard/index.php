<?php ob_start(); ?>
	<?php include 'indexRead.php' ?>

    <div class="pt-3"></div>
	<div class="container">
        <div class="card mb-3">
          <div class="card-body">
	        <div class="titlepage"><h1>KARTU STOK</h1></div>
            <div class="row g-3">
				<!-- Filtering data-->

				<div class="boxfilter">               
				<h5>FILTER</h5>
				<form action="index.php" method="get">			   
					<table width="100%" border="0">
							<tbody><tr>
								<td width="45%" valign="top">
									<table width="100%">
										<tbody><tr>
											<td>KATEGORI</td>
										</tr>
										<tr>
											<td>																									 
												<select class="form-select form-control-clicked" id="multipleSelect2" name="categoryId[]" multiple="" size="3"  multiple style="width:250px">
													<?php while($val = mysqli_fetch_array($dataCategory)): ?>
														<option <?php echo in_array($val['id'],$categoryId) ? ' selected ' : '' ?> value="<?php echo $val['id'] ?>" <?php echo $val['id'] == (isset($_REQUEST['categoryId']) ? $_REQUEST['categoryId'] : '') ? 'selected' : '' ?>><?php echo $val['name'] ?></option>
													<?php endwhile; ?>
												</select>				
											</td>
										</tr>						
									</tbody></table>
								</td>
								<td valign="top">
									<table width="100%">
										<tbody><tr>
											<td>NAMA BARANG<br>
												<input name="keyword" type="text" value="<?php echo $_REQUEST['keyword'] ?>"  class="form-control" />
											</td>
										</tr>
										<tr>
											<td valign="top">TAMPILKAN STOK<br>
												<select name="operator" onchange="operatorSelect(this.value)" class="form-control" style="width:100px" >
													<option value="1" <?php echo isset($_REQUEST['operator']) ? $_REQUEST['operator']  == '1' ? 'selected' : ''  : '' ?>>=</option> 
													<option value="2" <?php echo isset($_REQUEST['operator']) ? $_REQUEST['operator']  == '2' ? 'selected' : ''  : '' ?>>></option> 
													<option value="3" <?php echo isset($_REQUEST['operator']) ? $_REQUEST['operator']  == '3' ? 'selected' : ''  : '' ?>><</option> 
													<option value="4" <?php echo isset($_REQUEST['operator']) ? $_REQUEST['operator']  == '4' ? 'selected' : ''  : '' ?>>< Min Stok</option> 
												</select>
												<input style="text-align:center;width:50px" name="stock" id="stock" type="text" size="4" value="<?php echo isset($_REQUEST['stock']) ? $_REQUEST['stock'] : '-1' ?>" class="form-control" />
											</td>
										</tr>
									</tbody></table>	
								</td>
							</tr>	
							<tr>
								<td colspan="2">
									<input type="submit" value="FILTER" class="btn btn-primary w-100">
								</td>
							</tr>
						</tbody>
					</table>
				</form>
				</div>
			</div>

			<br />
			<!-- informasi poin-->
			<div class="boxinformasi">
             <div class="row">
			     <div class="col-6 borderkanan">
					TOTAL ASET
			      </div>
			      <div class="col-6 poin">
					<span>Jumlah Item Barang</span>
					<h3><?php echo $dataTotalAssetItem ?> <span>Buah</span></h3>
			       </div>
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
								<th scope="col" align="center" width="5%" >NO</th>
								<th scope="col" align="center">NAMA BARANG</th>
								<th scope="col" align="center">Sisa Stok</th>
							</tr>	
						</thead>
						<tbody>
							<?php $i = isset($_REQUEST['SplitRecord']) ? $_REQUEST['SplitRecord'] + 1  : 1  ?>
							<?php while($val = mysqli_fetch_array($data)): ?>							
								<tr>
									<td data-label="No" align="center" style="font-size: 11px"><?php echo $i ?></td>
									<td data-label="Nama Barang" align="left" style="font-size: 11px">
										<?php echo $val['name'] ?><br />
										<small style="font-size:9px; padding-left:5px">(<?php echo $val['nickname'] ?>)</small>
										<small style="font-size:9px; padding-left:5px">(<?php echo $val['category_name'] ?>)</small>								
									</td>
									<td data-label="Sisa Stok">
										<?php echo $val['stock'] ?>
										<?php echo $val['const_name'] ?>										
									</td>							
								</tr>
								<?php $i++; ?>	
							<?php endwhile; ?>								
						</tbody>
					</table>		
				</div>	

				<p style="text-align:center; padding:10px">
				<?php
					echo $split->splitPage($_GET['SplitLanjut'],array('keyword='.$keyword,'operator='.$operator,'stock='.$stock,'categoryIdChoose='.urlencode($categoryIdChoose)));
					echo '<br /><br />';
					echo 'Hal <b>',$split->NoPage($_GET['SplitRecord']),'</b> dari <b>',$split->totalPage().'</b>';
				?>
				</p>				
			<?php endif; ?>	


	<script type="text/javascript" src="../asset/js/jquery.lightbox-0.5.min.js"></script>

	<script type="text/javascript">
		function operatorSelect(val) {
			if(val == 4) {
				document.getElementById('stock').disabled = true;
			} else {
				document.getElementById('stock').disabled = false;
			}

		}
		operatorSelect(<?php echo $operator ?>)
	</script>
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/main.php' ?>	

<?php ob_start(); ?>
<?php include 'editRead.php' ?>
    <div class="pt-3"></div>
	<div class="container">
	    <div class="card mb-3">
	        <div class="card-body">

	        <div class="titlepage"><h1>EDIT BARANG</h1></div>
		        <div class="row g-3">           
					<div class="boxfilter">  
						<form action="editSave.php" method="post" enctype="multipart/form-data">
							<input name="id" type="hidden" value="<?php echo $data['id'] ?>" />		
							<table width="100%">
								<tr >
									<td>KATEGORI</td>
									<td><?php echo $data['category_name'] ?></td>
								</tr>		
								<tr >
									<td valign="top">NAMA BARANG</td>
									<td><?php echo $data['name'] ?></td>
								</tr>
								<tr >
									<td valign="top">JUDUL PRODUK</td>
									<td><?php echo $data['nickname'] ?></td>
								</tr>			
								<tr >
									<td valign="top">ALAMAT BROSUR PRODUK</td>
									<td><a href="<?php echo $data['link_product_brosur'] ?>" target="_blank"><?php echo $data['link_product_brosur'] ?></a></td>
								</tr>			
								<tr >
									<td valign="top">HARGA PUBLISH</td>
									<td><?php echo number_format($data['price_publish'],0,'','.') ?>  / <?php echo $data['const_name'] ?></td>
								</tr>			
								<tr >
									<td valign="top">HARGA UNTUK RESELLER</td>
									<td><?php echo number_format($data['price_basic_for_reseller'],0,'','.') ?>  / <?php echo $data['const_name'] ?></td>
								</tr>			
								<tr >
									<td valign="top">HARGA JUAL</td>
									<td>
										<input name="price" type="text" value="<?php echo isset($_POST['price']) ? $_POST['price'] : $data['price'] ?>" size="6" class="form-control" />
										<small>Contoh: 25000</small>
										<div style="color:red"><?php echo isset($msgError['price']) ? $msgError['price'] : '' ?></div>
										
									</td>
								</tr>
								<tr >
									<td valign="top">KOMISI PERSEN</td>
									<td><?php echo $data['fee_reseller_percent'] ?>% / <?php echo $data['const_name'] ?></td>
								</tr>			
								<tr >
									<td valign="top">KOMISI NOMINAL</td>
									<td><?php echo number_format($data['fee_reseller_nominal'],0,'','.') ?> / <?php echo $data['const_name'] ?></td>
								</tr>
								<tr >
									<td valign="top">POINT</td>
									<td><?php echo number_format($data['point'],0,'','.') ?> / <?php echo $data['const_name'] ?></td>
								</tr>
							</table>
							<hr />
							<input type="submit" value="SIMPAN" class="btn m-1 btn-info"/>
							<input type="button" value="BATAL" onclick="window.location='index.php'" class="btn m-1 btn-light" />
						</form>						
					</div>
				</div>
			</div>
		</div>
	</div>			

<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/main.php' ?>

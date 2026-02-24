<?php ob_start(); ?>
	<?php include 'editRead.php' ?>

	<div class="container">
	    <div class="card mb-3">
	        <div class="card-body">
		    <div class="titlepage"><h1>PROFIL</h1></div>

			    <?php if(isset($_GET['msg'])) : ?>
			     <div class="alert custom-alert-2 alert-success alert-dismissible fade show" role="alert"><i class="bi bi-x-circle"></i>
			     	<?php echo message::getMsg($_GET['msg']) ?>
			      <button class="btn btn-close btn-close-white position-relative p-1 ms-auto" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
			    </div>
				<?php endif; ?>

	            <div class="row g-3">
				<!-- Filtering data-->
				<div class="boxfilter">               				   
					<div id="body">			   
							<form action="editSave.php" method="post">
								<input name="id" type="hidden" value="<?php echo $data['id'] ?>" />			
								<table width="100%">
									<tbody><tr>
										<td width="23%" valign="top">NAMA</td>
										<td>
											<input name="name" type="text" value="<?php echo isset($_POST['name']) ? $_POST['name'] : $data['name'] ?>" placeholder="emailsaya@google.com" class="form-control"  />
											<div style="color:red"><?php echo isset($msgError['name']) ? $msgError['name'] : '' ?></div>
										</td>
									</tr>
									<tr>
										<td valign="top">HANDPHONE</td>
										<td>
											<input name="countryCode" type="text"  size="1" value="<?php echo isset($_POST['countryCode']) ? $_POST['countryCode'] : $data['country_code'] ?>" class="form-control" style="width: 50px" />
											<input name="phoneHidden" type="hidden" value="<?php echo $data['country_code'] ?><?php echo $data['phone_number'] ?>" placeholder="87899609023" size="14" class="form-control"   />
											<input name="phone" type="text" value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : $data['phone_number'] ?>" placeholder="87899609023" size="14" class="form-control" style="width:180px"   />
											<div style="color:red"><?php echo isset($msgError['countryCode']) ? $msgError['countryCode'] : '' ?></div>
											<div style="color:red"><?php echo isset($msgError['phone']) ? $msgError['phone'] : '' ?></div>					
										</td>
									</tr>
									<tr>
										<td valign="top">EMAIL</td>
										<td>
											<input class="form-control"  name="email" type="text" value="<?php echo isset($_POST['email']) ? $_POST['email'] : $data['email'] ?>" placeholder="emailsaya@google.com"  class="form-control"   />
											<div style="color:red"><?php echo isset($msgError['email']) ? $msgError['email'] : '' ?></div>
										</td>
									</tr>
									<tr>
										<td width="20%" valign="top">KOTA</td>
										<td>
											<input name="city" type="text" value="<?php echo isset($_POST['city']) ? $_POST['city'] : $data['city'] ?>"  class="form-control"   />
										</td>
									</tr>
									<tr>
										<td width="20%" valign="top">TIPE</td>
										<td>
											<input name="isDropshipper" readonly disabled type="text" value="<?php echo $data['is_dropshipper'] == 1 ? 'Drophipper' : 'Reseller Stok'  ?>"  class="form-control"   />
										</td>
									</tr>
								</tbody></table>
								<br>
								<hr>
								<h5 class="judulform">AKUN BANK UNTUK MENERIMA PEMBAYARAN KOMISI RESELLER</h5>
								<hr>
								<br>
								<table width="100%">
									<tbody><tr>
										<td width="23%" valign="top">BANK</td>
										<td>
											<input  class="form-control"   name="bankName" type="text" value="<?php echo isset($_POST['bankName']) ? $_POST['bankName'] : $dataBank['bank_name'] ?>" />
											<div style="color:red"><?php echo isset($msgError['bankName']) ? $msgError['bankName'] : '' ?></div>
										</td>
									</tr>
									<tr>
										<td valign="top">NAMA PEMILIK AKUN</td>
										<td>
											<input class="form-control"   name="bankAccountName" type="text" value="<?php echo isset($_POST['bankName']) ? $_POST['bankAccountName'] : $dataBank['account_name'] ?>"  />
											<div style="color:red"><?php echo isset($msgError['bankAccountName']) ? $msgError['bankAccountName'] : '' ?></div>
										</td>
									</tr>
									<tr>
										<td valign="top">NOMOR REKENING</td>
										<td>
											<input class="form-control"   name="bankAccountNumber" type="text" value="<?php echo isset($_POST['bankAccountNumber']) ? $_POST['bankAccountNumber'] : $dataBank['account_number'] ?>"  />
											<div style="color:red"><?php echo isset($msgError['bankAccountName']) ? $msgError['bankAccountNumber'] : '' ?></div>
										</td>
									</tr>
								</tbody></table>	

								<hr>
								<input type="submit" value="SIMPAN" class="btn btn-primary w-100">
							</form>
					</div>
				</div>
			</div>
		</div>
	</div>				
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/main.php' ?>

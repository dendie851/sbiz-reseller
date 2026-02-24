<?php include 'editRead.php' ?>

<?php ob_start(); ?>
    <div class="pt-3"></div>
	<div class="container">
        <div class="card mb-3">
          <div class="card-body">
	        <div class="titlepage"><h1>UBAH PASSWORD</h1></div>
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
						<form action="editSave.php" method="post" abineguid="0E5717829B03492297B4376E21D8E1C3">
							<input name="id" type="hidden" value="11">			

							<table width="100%">
								<tbody>
									<tr>
										<td valign="top">PASSWORD SEKARANG</td>
										<td>
											<input name="password" type="password" value="<?php echo isset($_POST['password']) ? $_POST['password'] : '' ?>" class="form-control" />
											<div style="color:red"><?php echo isset($msgError['password']) ? $msgError['password'] : '' ?></div>
										</td>
									</tr>

									<tr>
										<td valign="top">PASSWORD BARU</td>
										<td>
											<input name="passwordNew" type="password" value="<?php echo isset($_POST['passwordNew']) ? $_POST['passwordNew'] : '' ?>" class="form-control" />
											<div style="color:red"><?php echo isset($msgError['passwordNew']) ? $msgError['passwordNew'] : '' ?></div>
										</td>
									</tr>
									<tr>
										<td  valign="top">KONFIRMASI PASSWORD BARU</td>
										<td>
											<input name="passwordNewConf" type="password" value="<?php echo isset($_POST['passwordNewConf']) ? $_POST['passwordNewConf'] : '' ?>" class="form-control"/>
											<div style="color:red"><?php echo isset($msgError['passwordNewConf']) ? $msgError['passwordNewConf'] : '' ?></div>
										</td>
									</tr>
								</tbody>
							</table>


							<hr>
							<input type="submit" value="UBAH PASSWORD" class="btn btn-primary w-100">
						</form>
					</div>
				</div>
			</div>	
		  </div>
		</div>  	
	</div>	
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/main.php' ?>	

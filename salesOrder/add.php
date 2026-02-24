<?php ob_start(); ?>
<?php include 'addRead.php' ?>

<div class="pt-3"></div>
	<div class="container">
        <div class="card mb-3">
          <div class="card-body">
	        <div class="titlepage"><h1>TAMBAH PENJUALAN</h1></div>
            <div class="row g-3">            	
				<div class="boxfilter">     
					<form action="add.php" method="post" onsubmit="this.action='addSave.php'; this.submit()">
						<table width="100%">
							<tr>
								<td  valign="top">NAMA<br />
									<input class="form-control" name="name" type="text" value="<?php echo isset($_POST['name']) ? $_POST['name'] : $dataClient['name'] ?>" />
									<div style="color:red"><?php echo isset($msgError['name']) ? $msgError['name'] : '' ?></div>
								</td>
								<td valign="top">TELEPON<br />
									<input class="form-control" name="phone" type="text" value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : $dataClient['phone'] ?>" placeholder="62..." />
									<div style="color:red"><?php echo isset($msgError['phone']) ? $msgError['phone'] : '' ?></div>
								</td>												
							</tr>
							<tr>
								<td colspan="2">TGL PEMESANAN <br />
									<input name="dateOrder" class="form-control" class="form-control form-control-clicked" id="dateOrder" type="date" value="<?php echo isset($_POST['dateOrder']) ? $_POST['dateOrder'] : date('Y-m-d') ?>" />						
									<div style="color:red"><?php echo isset($msgError['dateOrder']) ? $msgError['dateOrder'] : '' ?></div>
								</td>											
							</tr>	
							<tr>
								<td colspan="2" >ALAMAT PENGIRIMAN</br>
									<textarea class="form-control" name="address" style="height:70px;"><?php echo isset($_POST['address']) ? $_POST['address'] : $dataClient['address'] ?></textarea>
									<div style="color:red"><?php echo isset($msgError['address']) ? $msgError['address'] : '' ?></div>
								</td>
							</tr>					
						</table>
						<div class="buttonarea">
							<input class="btn m-1 btn-info" type="submit" value="SIMPAN & LANJUTKAN MEMILIH BARANG"/>
							<input  class="btn m-1 btn-light" type="button" value="BATAL" onclick="window.location='index.php?type=0'" />

						</div>	
					</form>				
				</div>	
            </div>
          </div>
        </div>
    </div>
 </div>           	

<!--
<script type="text/javascript">
$(document).ready(function() {
	$(function() {
			$( "#dateOrder" ).datepicker({
				dateFormat : 'dd/mm/yy',
				changeMonth : true,
				changeYear : true,
				yearRange: '-2y:c+nn',
				maxDate: '0d',
			}); 
			<?php $tmp = strlen(trim($_REQUEST['dateOrder'])) == 0 ?  '' : explode('/',$_REQUEST['dateOrder']) ?>
			$("#dateOrder" ).datepicker("setDate", <?php if(is_array($tmp)) : ?> new Date(<?php echo ($tmp[2]) ?>,<?php echo ($tmp[1]-1) ?>,<?php echo $tmp[0] ?>) <?php else: ?> null <?php endif; ?>);
		});
});

	function showPeriodePemesanan(p) {
		if(p == 0) { 
			document.getElementById('periodePemesananLabel').style.display='none';		
			document.getElementById('periodePemesananCmb').style.display='none';		
		} else {
			document.getElementById('periodePemesananLabel').style.display='';		
			document.getElementById('periodePemesananCmb').style.display='';		
		}
	}
	
	showPeriodePemesanan(<?php echo $_REQUEST['tipeOrder'] ?>);
</script>
-->
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/main.php' ?>

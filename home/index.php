<?php ob_start(); ?>
	<?php include 'indexRead.php' ?>
    <div class="pt-3"></div>
    <div class="container">
        <div class="card mb-3">
	        <div class="card-body">
				<div class="titlepage"><h1>DASHBOARD</h1></div>
	            <div class="row g-3">                            
					<!-- informasi poin-->
					<div class="boxinformasi">
	                 <div class="row">
					     <div class="col-5 borderkanan">
							Selamat Datang <br />
							<b>
								<?php echo $dataProfileReseeler['name'] ?>
								(<?php echo $dataProfileReseeler['is_dropshipper'] == '1' ? 'Drophipper' : 'Reseller Stock' ?>)
							</b>
					      </div>
					      <div class="col-6 poin">
							<span>Total Poin</span>
							<h3> 
								<a href="../reportRevenueCommision/index.php?pageFrom=home" style="color: white">
									<?php echo isset($dataPoint['total']) ? $dataPoint['total'] : 0 ?>
									<span>poin</span>
								</a>	
							</h3>
					       </div>
					  </div>                    
					</div>

					<!-- informasi grafik-->
					<!--
					<div class="boxgrafik">                   
					   <p>* Di bawah ini adalah grafik penjualan dengan status penjualan sudah bayar dan sudah di validasi bayar</p>                  				   
					    <?php if(in_array($_SESSION['loginPosition'],array('1'))): ?>
				  	 	   <p>* Jumlah pendapatan rupiah dihitung dengan rumus total (Harga Jual - Diskon) pada hari tertentu</p>		
					   	<?php else: ?>
					   	   <p>* Grafik di bawah ini adalah semua hasil penjualan dari <?php echo $_SESSION['loginPosition'] == '1' ? 'semua sales' : 'Anda'  ?></p>				   	   
						<?php endif ;?>

					    <div class="grafik">
						  <canvas id="canvas"></canvas>
					    </div>

					    <div class="grafik">
						  <canvas id="canvas-2"></canvas>
					    </div>
					</div>
					-->
			 	</div>


		 	<!-- tabel-->
			 <div class="boxtabel">
				 <h5>10 PEMBAYARAN TERAKHIR KOMISI</h5>
				 <?php if(mysqli_num_rows($dataPaymentCommision) < 1) : ?>
				     <div class="alert custom-alert-2 alert-warning alert-dismissible fade show" role="alert"><i class="bi bi-x-circle"></i>
						Belum Ada Pembayaran Komisi				      	 
				     </div>
				 <?php else: ?>
	          		<table>
					  <thead>
						<tr>
						  <th scope="col">Tgl Transfer</th>
						  <th scope="col">No Pembayaran</th>
						  <th scope="col">Reseller</th>
						  <th scope="col">Bank Tujuan</th>
						  <th scope="col">Total Transfer</th>
						</tr>
					  </thead>
					  <tbody>
						<?php $i=1; ?>
						<?php $totalTransaksi = 0; ?>
						<?php $totalNilaiJual = 0; ?>
						<?php $totalKomisi = 0; ?>
						<?php while($val = mysqli_fetch_array($dataPaymentCommision)): ?>
						<tr>
						  <td data-label="Tgl Transfer"><?php echo $val['date_transfer_frm'] ?>&nbsp;</td>
						  <td data-label="No Pembayaran"><?php echo $val['no_payment'] ?>&nbsp;</td>
						  <td data-label="Reseller"><?php echo strtoupper($val['reseller_name']) ?>&nbsp;</td>
						  <td data-label="Bank Tujuan"><?php echo $val['from_bank'] ?>&nbsp;</td>
						  <td data-label="Total Transfer"><?php echo number_format($val['total_withdraw'],0,'','.') ?>&nbsp;</td>
						</tr>
						<?php $totalKomisi = $totalKomisi + $val['total_withdraw'] ?>
						<?php endwhile; ?>
					  </tbody>
					  <tfoot>
						  <tr>
						  <th colspan="4">TOTAL</th>
						  <th><?php echo number_format($totalKomisi,0,'','.') ?></th>
						  </tr>
					  </tfoot>
	          		</table>
          		 <?php endif; ?>

				 <h5>10 PEMBAYARAN TERAKHIR COD</h5>
				 <?php if(mysqli_num_rows($dataPaymentCod) < 1) : ?>
				     <div class="alert custom-alert-2 alert-warning alert-dismissible fade show" role="alert"><i class="bi bi-x-circle"></i>
						Belum Ada Pembayaran COD			      	 
				     </div>
				 <?php else: ?>
	          		<table>
					  <thead>
						<tr>
						  <th scope="col">Tgl Transfer</th>
						  <th scope="col">No Pembayaran</th>
						  <th scope="col">Reseller</th>
						  <th scope="col">Bank Tujuan</th>
						  <th scope="col">Total Transfer</th>
						</tr>
					  </thead>
					  <tbody>
						<?php $i=1; ?>
						<?php $totalTransaksi = 0; ?>
						<?php $totalNilaiJual = 0; ?>
						<?php $totalKomisi = 0; ?>
						<?php while($val = mysqli_fetch_array($dataPaymentCod)): ?>
						<tr>
						  <td data-label="Tgl Transfer"><?php echo $val['date_transfer_frm'] ?>&nbsp;</td>
						  <td data-label="No Pembayaran"><?php echo $val['no_payment'] ?>&nbsp;</td>
						  <td data-label="Reseller"><?php echo strtoupper($val['reseller_name']) ?>&nbsp;</td>
						  <td data-label="Bank Tujuan"><?php echo $val['from_bank'] ?>&nbsp;</td>
						  <td data-label="Total Transfer"><?php echo number_format($val['total_withdraw'],0,'','.') ?>&nbsp;</td>
						</tr>
						<?php $totalKomisi = $totalKomisi + $val['total_withdraw'] ?>
						<?php endwhile; ?>
					  </tbody>
					  <tfoot>
						  <tr>
						  <th colspan="4">TOTAL</th>
						  <th><?php echo number_format($totalKomisi,0,'','.') ?></th>
						  </tr>
					  </tfoot>
	          		</table>
          		 <?php endif; ?>

			 </div>
		 	 <!-- tabel-->
			</div>
		</div>	 	
	</div>	  		


	<script src="../asset/js/chart.js-2.9.3/dist/Chart.min.js"></script>
	<script src="../asset/js/chart.js-2.9.3/samples/utils.js"></script>

	<style>
	canvas {
		-moz-user-select: none;
		-webkit-user-select: none;
		-ms-user-select: none;
	}
	</style>
	
	<script type="text/javascript">		
		Chart.defaults.global.tooltips.callbacks.label = function(tooltipItem, data) {
		    return tooltipItem.yLabel.toLocaleString("id-US");
		};

		Chart.scaleService.updateScaleDefaults('linear', {
		    ticks: {
		        callback: function (value, index, values) {
		            return value.toLocaleString();
		        }
		    }
		});

		var color = Chart.helpers.color;
		var barChartData = {
			labels:<?php echo $grafikLabelTransaksi ?>,
			datasets: [{
				label: 'Transaksi',
				backgroundColor: color(window.chartColors.red).alpha(0.5).rgbString(),
				borderColor: window.chartColors.red,
				borderWidth: 2,
				data: <?php echo $grafikValTransaksi ?>					
			}]
		};

		var color = Chart.helpers.color;
		var barChartDataRupiah = {
			labels:<?php echo $grafikLabelRupiah ?>,
			datasets: [{
				label: 'Rupiah',
				backgroundColor: color(window.chartColors.blue).alpha(0.5).rgbString(),
				borderColor: window.chartColors.blue,
				borderWidth: 2,
				data: <?php echo $grafikValRupiah ?>					
			},]
		};

		window.onload = function() {
			var ctx = document.getElementById('canvas').getContext('2d');
			window.myBar = new Chart(ctx, {
				type: 'bar',
				data: barChartData,
				options: {
					responsive: true,
					legend: {
						position: 'top',
					},
					title: {
						display: true,
						text: 'Grafik Penjualan (Jumlah Transaksi)'
					}
				}
			});


			var ctx2 = document.getElementById('canvas-2').getContext('2d');
			window.myBar = new Chart(ctx2, {
				type: 'bar',
				data: barChartDataRupiah,
				options: {
					responsive: true,
					legend: {
						position: 'top',
					},
					title: {
						display: true,
						text: 'Grafik Penjualan (Jumlah Komisi)'
					}
				}
			});

		};
	</script>					
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/main.php' ?>

<?php ob_start(); ?>
	<?php include 'detailRead.php' ?>
	<?php if(mysqli_num_rows($data) < 1) : ?>
		<div class="alert custom-alert-2 alert-warning alert-dismissible fade show" role="alert"><i class="bi bi-x-circle"></i>
			<?php echo message::getMsg('emptySuccess') ?>
		</div>  		
	<?php else: ?>
		<div class="boxtabel">                   	
				<table width="100%">
					<thead>			
						<tr>
							<th scope="col" align="center" width="%">NO</th>						
							<th scope="col" align="center" width="%">NO SALES ORDER</th>						
							<th scope="col" align="center" width="%">TGL PENJUALAN</th>
							<th scope="col" align="center" width="%">NAMA PEMBELI</th>
							<th scope="col" align="center" width="%">KOMISI</th>
						</tr>	
					</thead>
					<tbody>
						<?php $j=1 ?>
						<?php $jumlah = 0 ?>
						<?php $totalKomisi = 0 ?>
						<?php while($rowdataSub = mysqli_fetch_array($data)): ?>
							<tr>
								<td data-label="NO" align="center"><?php echo $j ?></td>
								<td data-label="NO SALES ORDER" align="center"><a target="_blank" href="../salesOrder/print.php?id=<?php echo $rowdataSub['sales_order_id'] ?>"><?php echo $rowdataSub['no_order'] ?></a></td>
								<td data-label="TGL PENJUALAN" align="center"><?php echo $rowdataSub['date_order_frm'] ?></td>
								<td data-label="NAMA PEMBELI" align="center"><?php echo $rowdataSub['name'] ?></td>
								<td data-label="KOMISI" align="center"><b><?php echo number_format($rowdataSub['amount_fee_reseller'],0,0,'.') ?></b></td>
							</tr>	
							<?php $jumlah = $jumlah + $rowdataSub['total_nilai'] ?>
							<?php $totalKomisi = $totalKomisi + $rowdataSub['amount_fee_reseller'] ?>						
							<?php $j++ ?>	
						<?php endwhile; ?>
		  			</tbody>
					<tfoot>
						<th colspan="4">TOTAL</th>
						<th><?php echo number_format($totalKomisi,0,'','.') ?></th>
					</tfoot>	
				</table>									
		</div>
	<?php endif; ?>	
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/popup.php' ?>

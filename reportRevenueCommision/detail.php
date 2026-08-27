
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
					<th scope="col" align="center" width="%">NILAI TRANSAKSI</th>													
					<th scope="col" align="center" width="%">KOMISI RESELLER</th>
					<th scope="col" align="center" width="%">POINT RESELLER</th>
					<th scope="col" align="center" width="%">DETAIL POINT</th>
				</tr>	
			</thead>
			<tbody>
				<?php $j=1 ?>
				<?php $jumlah = 0 ?>
				<?php $totalKomisi = 0 ?>
				<?php $totalPoint = 0; ?>					
				<?php while($rowdataSub = mysqli_fetch_array($data)): ?>
					<tr>
						<td data-label="NO"><?php echo $j ?></td>
						
						<td data-label="NO SALES ORDER"><a target="_blank" href="../salesOrder/print.php?id=<?php echo $rowdataSub['id'] ?>"><?php echo $rowdataSub['no_order'] ?></a></td>
						<td data-label="TGL PENJUALAN">
							<?php echo $rowdataSub['date_order_frm'] ?> <br />
							(<?php echo $rowdataSub['name'] ?>)
						</td>
						<td data-label="NILAI TRANSAKSI"><b><?php echo number_format($rowdataSub['total_nilai'],0,0,'.') ?></b></td>
						<td data-label="KOMISI RESELLER"><b><?php echo number_format($rowdataSub['amount_fee_reseller'],0,0,'.') ?></b></td>
						<td data-label="POINT RESELLER"><b><?php echo $rowdataSub['total_point_reseller'] ?></b></td>									
						<td data-label="DETAIL POINT"><a target="_blank" href="point.php?id=<?php echo $rowdataSub['id'] ?>">[&nbsp;DETAIL&nbsp;]</a></td>
					</tr>	
					<?php $jumlah = $jumlah + $rowdataSub['total_nilai'] ?>
					<?php $totalKomisi = $totalKomisi + $rowdataSub['amount_fee_reseller'] ?>
					<?php $totalPoint =  $totalPoint + $rowdataSub['total_point_reseller'] ?>												
					<?php $j++ ?>	
				<?php endwhile; ?>
  			</tbody>
			<tfoot>				
				<th colspan="3">&nbsp;</th>
				<th><?php echo number_format($jumlah,0,'','.') ?> <sup>Nilai</sup></th>
				<th><?php echo number_format($totalKomisi,0,'','.') ?>    <sup>Komisi</sup></th>
				<th><?php echo $totalPoint ?> 							  <sup>Point</sup></th>
				<th>&nbsp;</th>
			</tfoot>	
		</table>									
</div>
<?php endif; ?>
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/popup.php' ?>

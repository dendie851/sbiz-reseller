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
					<th scope="col" align="center" width="%">JUMLAH JUAL</th>
				</tr>	
			</thead>
			<tbody>
				<?php $j=1 ?>
				<?php while($rowdataSub = mysqli_fetch_array($data)): ?>
					<tr>
						<td data-label="NO"><?php echo $j ?></td>
						
						<td data-label="NO SALES ORDER"><a target="_blank" href="../salesOrder/print.php?id=<?php echo $rowdataSub['id'] ?>"><?php echo $rowdataSub['no_order'] ?></a></td>
						<td data-label="TGL PENJUALAN">
							<?php echo $rowdataSub['date_order'] ?>
						</td>
						<td data-label="NAMA PEMBELI"><?php echo $rowdataSub['nama_pembeli'] ?></b></td>
						<td data-label="JUMLAH JUAL"><?php echo $rowdataSub['amount'] ?> PCS</td>
					</tr>	
					<?php $jumlah = $jumlah + $rowdataSub['amount'] ?>
					<?php $j++ ?>	
				<?php endwhile; ?>
  			</tbody>
			<tfoot>				
				<th colspan="4">JUMLAH JUAL</th>
				<th><?php echo number_format($jumlah,0,'','.') ?><sup> PCS</sup></th>
			</tfoot>	
		</table>									
	</div>
	<?php endif; ?>	
<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/popup.php' ?>

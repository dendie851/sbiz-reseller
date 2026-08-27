<?php ob_start(); ?>
<?php include 'pointRead.php' ?>
  <div class="pt-3"></div>
	<div class="container">
    <div class="card mb-3">
      <div class="card-body">

       <div class="titlepage"><h1>DETAIL POINT</h1></div>
        <div class="row g-3">            
			<div class="boxfilter">               
			   <h5>JENIS PEMBELIAN</h5>					
				<table width="100%">
					<tbody><tr>
						<td>NO SALES ORDER</td>
						<td><b><?php echo $dataHeader['no_order'] ?></b></td>
						<td>TGL PEMBELIAN</td>
						<td><?php echo $dataHeader['date_order_frm'] ?></td>
					</tr>
					</tbody>
				</table>
			</div>


			<div class="boxfilter">               
			   <h5>DATA PEMBELI</h5>					
				<table width="100%">
					<tbody><tr>
						<td  valign="top">NAMA<br>
							<?php echo $dataHeader['name'] ?>
						</td>
						<td width="15%" valign="top">TELEPON<br>
							<?php echo $dataHeader['phone'] ?>
						</td>												
					</tr>
					<tr>
						<td colspan="2" valign="top">ALAMAT PENGIRIMAN<br>
							<?php echo $dataHeader['address_shipping'] ?>
							<div style="margin-top:5px;; margin-left: 10px">
								<?php echo ucwords(strtolower($dataHeader['province'])) ?>, <?php echo ucwords(strtolower($dataHeader['city'])) ?>, 
								<?php echo ucwords(strtolower($dataHeader['districts'])) ?>, <?php echo ucwords(strtolower($dataHeader['districts_sub'])) ?>,
								<?php echo ucwords(strtolower($dataHeader['postal_code'])) ?>
						    </div>												
						</td>
					</tr>
					</tbody>
				</table>					
			</div>
		</div>

		<div class="boxfilter">               
			<h5>DATA BARANG</h5>	
			 <div class="boxtabel">				 
				<table width="100%" border="1">
				<thead>			
					<tr>
						<th scope="col" align="center" style="font-size:11px">NO</th>
						<th scope="col" align="center" style="font-size:11px">NAMA BARANG</th>
						<th scope="col" align="center" style="font-size:11px">QTY</th>							
						<th scope="col" align="center" style="font-size:11px">HARGA JUAL</th>
						<th scope="col" align="center" style="font-size:11px">JML</th>
						<th scope="col" align="center" style="font-size:11px">POIN</th>
						<th scope="col" align="center" style="font-size:11px">JML POIN</th>
					</tr>	
				</thead>					
				<tbody>
					<?php $i=1; ?>
					<?php $total = 0 ?>
					<?php while($val = mysqli_fetch_array($dataDetail)): ?>
						<tr>
							<td style=" " align="center" ><?php echo $i ?></td>
							<td style=" ">
								<?php if($val['is_bundling'] == '1'): ?>
									<?php echo $val['name'] ?><br />
								    <?php 
								    	include '../lib/connection.php';
								    	$query = "select b.id, b.stuff_id, b.qty, s.name
											 from sales_order_detail_bundling as b
											 inner join stuff as s
											   on s.id = b.stuff_id
											 where sales_order_detail_id = '{$val['id']}'
											 order by id asc";
										$rstDetailBundling = mysqli_query($con, $query) or die (mysqli_error($con));
										include '../lib/connection-close.php';
									?>
									<div style="margin-top: 10px"><b >Bundling Detail :</b></div>
									<?php while($dataDetailBundling = mysqli_fetch_array($rstDetailBundling)): ?>
										<small style="font-size: 10px"><?php echo $dataDetailBundling['name'] ?> (<?php echo $dataDetailBundling['qty'] ?>),</small>	
									<?php endwhile; ?>											
								<?php else: ?>	
									<?php echo $val['name'] ?><br /><small>(<?php echo $val['nickname'] ?>)</small>
								<?php endif; ?>	
							</td>
							<td style=" " align="center">
								<?php echo $val['amount'] ?>
							</td>
							<td style=" " align="center">Rp. <?php echo number_format($val['price'],0,'','.') ?></td>	
							<td style=" " align="center">Rp. <?php echo number_format($val['price'] * $val['amount'] ,0,'','.') ?></td>								
							<td style=" " align="center"><?php echo $val['reseller_point'] ?></td>								
							<td style=" " align="center"><?php echo $val['reseller_point'] * $val['amount'] ?></td>								
						</tr>	
						<?php $total = $total + ($val['price'] * $val['amount']) ?>
						<?php $totalPoint = $totalPoint + ($val['reseller_point'] * $val['amount']) ?>
					<?php $i++; ?>
					<?php endwhile; ?>
				<tfoot>	
					<tr>
						<td  align="left" colspan="3	"><b>TOTAL</b></td>
						<td style=" "align="center"><b>Rp. <?php echo number_format($total,0,'','.') ?></b></td>
						<td style=" " colspan="3"></td>	
					</tr>						
					<tr>
						<td  align="left" colspan="2"><b>DISKON</b></td>
						<td style=" " colspan="2" align="center"><?php echo $dataHeader['discount_persen'] ?> %</td>
						<td style=" " align="center" >
							<span id="labelDiskon">Rp. <?php echo  number_format(($total/100) * $dataHeader['discount_persen'],0,'','.') ?></span>
						</td>
						<td style=" " colspan="2"></td>	
					</tr>	
					<tr>
						<td  align="left" colspan="2"><b>DISKON NOMINAL</b></td>
						<td style=" " colspan="2" align="center"></td>
						<td style=" " align="center" >
							<span id="labelDiskonAmount">Rp. <?php echo  number_format($dataHeader['discount_amount'],0,'','.') ?></span>
						</td>
						<td style=" " colspan="2"></td>	
					</tr>	

					<tr>
						<td  align="left" colspan="4"><b>TOTAL SETELAH DISKON</b></td>
						<td style=" " align="center"><b><span id="labelTotal">Rp. <?php echo number_format(($total - (($total/100) * $dataHeader['discount_persen'])) - $dataHeader['discount_amount'] ,0,'','.') ?></b></span></td>
						<td style=" " colspan="2"></td>	
					</tr>						
					<tr>
						<td  align="left" colspan="4"><b>BIAYA KIRIM</b></td>
						<td  style=" "align="center">Rp. <?php echo number_format($dataHeader['shipping_cost'],0,'','.') ?></td>
						<td style=" " colspan="2"></td>	
					</tr>												
					<tr>
						<td  style="text-align:left" colspan="4">GRAND TOTAL</td>
						<td style=" " >
							Rp. <?php echo number_format((($total - (($total/100) * $dataHeader['discount_persen'])) - $dataHeader['discount_amount']) + $dataHeader['shipping_cost'],0,'','.') ?>
						</td>
						<td style=" ">&nbsp;</td>	
						<td style=" "><?php echo $totalPoint ?> Poin</td>	
					</tr>	
				</tfoot>
				</table>
			 </div>
		</div>			
		</div>
      </div>
    </div>
  </div>


<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include '../template/main.php' ?>

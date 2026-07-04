<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>Kode Supplier</th>
				<th>Nama</th>
				<th>Alamat</th>
				<th>Kota</th>
				<th>Kontak PIC</th>
				<th>NPWP</th>
				<th>Kunci</th>
				<th>Konsy</th>
				<th>PKP</th>
				<th>Limit</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($suplier_data as $suplier)
		{
			?>
			<tr ondblclick="show_detail('<?php echo $suplier->SpANo ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td><?php echo $suplier->SpANo ?></td>
				<td><?php echo $suplier->SpNm ?></td>
				<td width="50px"><?php echo $suplier->SpAlmt ?></td>
				<td><?php echo $suplier->SpKota ?></td>
				<td><?php echo $suplier->SpCP ?></td>
				<td><?php echo $suplier->SpNPWP ?></td>
				<td><?php echo $suplier->SpLock ?></td>
				<td><?php echo $suplier->SpKonsy ?></td>
				<td><?php echo $suplier->SpPKP ?></td>
				<td><?php echo $suplier->SpLimitPOBulanan ?></td>
			</tr>
			<?php
		}
		?>
	</tbody>
</table>
</div>

<div class="col-md-8">
	<?php echo $pagination ?>
</div>

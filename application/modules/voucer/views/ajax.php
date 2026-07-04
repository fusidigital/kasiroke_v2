<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>Tanggal</th>
				<th>Tanggal Batas</th>
				<th>Voucher</th>
				<th>Nominal</th>
				<th>Keterangan</th>
				<th>Locked</th>
				<th>Digunakan Untuk</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($voucer_data as $voucer)
		{
			?>
			<tr ondblclick="show_detail('<?php echo $voucer->VoNo ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td><?php echo $voucer->VoTglTrans ?></td>
				<td><?php echo $voucer->VoTglExp ?></td>
				<td><?php echo $voucer->VoNo ?></td>
				<td><?php echo rp($voucer->VoRp) ?></td>
				<td><?php echo $voucer->VoKet ?></td>
				<td><?php echo $voucer->VoLock ?></td>
				<td><?php echo $voucer->BSOANo ?></td>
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

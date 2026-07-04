<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>Kode Akun</th>
				<th>Nama Akun</th>
				<th>Debet</th>
				<th>Kredit</th>
				<th>Periode</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($jurnal_data as $jurnal)
		{
			?>
			<tr ondblclick="show_detail('<?php echo $jurnal->AcPKd ?>','<?php echo $jurnal->periode ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td><?php echo $jurnal->AcPKd ?></td>
				<td><?php echo $jurnal->AcPNm ?></td>
				<td><?php echo $jurnal->saldoD ?></td>
				<td><?php echo $jurnal->saldoK ?></td>
				<td><?php echo $jurnal->periode ?></td>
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

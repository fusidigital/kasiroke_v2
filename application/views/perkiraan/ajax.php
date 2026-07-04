<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th class="text-center">No</th>
				<th class="text-center">Kode Akun</th>
				<th>Akun Perkiraan</th>
				<th>Sub Perkiraan</th>
				<th>Group Perkiraan</th>
				<th>Karyawan</th>
				<th class="text-center">Lock</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($perkiraan_data as $perkiraan)
		{
			?>
			<tr ondblclick="show_detail('<?php echo $perkiraan->AcPKd ?>')">
				<td class="text-center"><?php echo ++$start ?></td>
				<td class="text-center"><?php echo $perkiraan->AcPKd ?></td>
				<td><?php echo $perkiraan->AcPNm ?></td>
				<td><?php echo $perkiraan->AcSNm ?></td>
				<td><?php echo $perkiraan->AcGNm ?></td>
				<td><?php echo $perkiraan->StKr ?></td>
				<td class="text-center"><?php echo style_yn($perkiraan->AcPLock) ?></td>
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

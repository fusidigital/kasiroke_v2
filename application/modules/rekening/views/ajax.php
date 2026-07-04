<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th>ID Bank</th>
				<th>Kode Bank</th>
				<th>Bank</th>
				<th>Rekening</th>
				<th>Akun Perkiraan</th>
				<th>Keterangan</th>
				<th>Lock</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($rekening_data as $rekening)
		{
			?>
			<tr ondblclick="show_detail('<?php echo $rekening->BnANo ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td><?php echo $rekening->BnANo ?></td>
				<td><?php echo $rekening->BnKd ?></td>
				<td><?php echo $rekening->BnNm ?></td>
				<td><?php echo $rekening->BnRek ?></td>
				<td><?php echo $rekening->AcPKd ?></td>
				<td><?php echo $rekening->BnKet ?></td>
				<td><?php echo $rekening->BnLock ?></td>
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

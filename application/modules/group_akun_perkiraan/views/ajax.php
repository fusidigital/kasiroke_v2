<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<th data="AcGKd">No</th>
			<th data="AcGKd">Kode Group Perkiraan</th>
			<th data="AcGNm">Group Perkiraan</th>
			<th data="AcGNL">Neraca/LR</th>
			<th data="AcGDK">D/K</th>
			<th data="AcGLock">Lock</th>
		</tr>
	</thead>
	<tbody><?php
	foreach ($group_akun_perkiraan_data as $group_akun_perkiraan)
	{
		?>
		<tr ondblclick="show_detail('<?php echo $group_akun_perkiraan->AcGKd ?>')">
			<td width="20px"><?php echo ++$start ?></td>
			<td><?php echo $group_akun_perkiraan->AcGKd ?></td>
			<td><?php echo $group_akun_perkiraan->AcGNm ?></td>
			<td><?php echo $group_akun_perkiraan->AcGNL ?></td>
			<td><?php echo $group_akun_perkiraan->AcGDK ?></td>
			<td><?php echo $group_akun_perkiraan->AcGLock ?></td>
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
<script type="text/javascript">
	$(".table thead th").click(function() {
		$('#kolom').val($(this).attr("data"));
		getData(0);
	});
</script>
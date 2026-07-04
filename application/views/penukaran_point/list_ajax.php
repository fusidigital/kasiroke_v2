<div class="table-responsive" >
	<table class="table table-bordered">
		<thead>
			<tr>
				<th data="a.PnANo">No</th>
				<th data="a.PnTgl">Tanggal</th>
				<th data="a.PnANo">No. Transaksi#</th>
				<th data="b.CsANo">Kode Customer</th>
				<th data="b.CsNm">Nama Customer</th>
				<th data="b.CsMbNo">No. Kartu</th>
				<th data="b.CsMbNm">Nama di Kartu</th>
				<th data="a.PnKet"style="width: 300px;">Keterangan</th>
			</tr>
		</thead>
		<tbody><?php
		$i=0;
		foreach ($data as $row) {  $i++; ?>
			<tr ondblclick="show_detail('<?php echo $row->PnANo ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td><?php echo $row->PnTgl ?></td>
				<td><?php echo $row->PnANo ?></td>
				<td><?php echo $row->CsANo ?></td>
				<td><?php echo $row->CsNm ?></td>
				<td><?php echo $row->CsMbNo ?></td>
				<td><?php echo $row->CsMbNm ?></td>
				<td><?php echo $row->PnKet ?></td>
			</tr>
		<?php } ?>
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
<div class="form-group col-sm-6">
	<button class="btn btn-danger" type="button" onclick="ambildata()"><i class="fa fa-check"><b> 2</b></i> Ambil Data Ke Temporary (<?php echo $total_rows ?>) Data</button>
	<?php echo $pagination ?>
</div>
<div class="table-responsive">
	<table class="table table-bordered" id="tbl_produk">
		<thead>
			<tr>
				<th class="text-center">No</th>
				<th class="text-center">SO Tipe</th>
				<th class="text-center">No SO</th>
				<th class="text-center">Tanggal SO</th>
				<th class="text-center">Total</th>
				<th class="text-center">Bayar</th>
				<th class="text-center">Kode Cust</th>
				<th class="text-center">Customer</th>
				<th class="text-center">Surat Jalan</th>
			</tr>
		</thead>
		<tbody><?php $seq=0;
		foreach ($final_data as $final)
		{
			$seq++;
			?>
			<tr>
			<td width="20px" class="text-center"><?php echo ++$start ?>
			<input type="hidden" class="insoano" name="soano[<?php echo $seq ?>]" value="<?php echo $final->SOANo ?>">
			<input type="hidden" class="invalue" name="value[<?php echo $seq ?>]" value="<?php echo $final->SOValue ?>">
			<input type="hidden" class="intotbyr" name="totbyr[<?php echo $seq ?>]" value="<?php echo $final->SOTotByr ?>">
			</td>
			<td class="text-center"><?php echo $final->SOTipe ?></td>
			<td><a target="_blank" href="<?php echo base_url('so').'?q='.$final->SOANo ?>"><?php echo $final->SOANo ?></a></td>
			<td class="text-center"><?php echo tgl($final->SOTgl) ?></td>
			<td class="text-right"><?php echo rp($final->SOValue) ?></td>
			<td class="text-right"><?php echo rp($final->SOTotByr) ?></td>
			<td><?php echo $final->CsANo ?></td>
			<td><?php echo $final->SOCsNm ?></td>
			<td><?php echo $final->sj ?></td>
		</tr>
		<?php
	}
	?>
</tbody>
</table>
</div>
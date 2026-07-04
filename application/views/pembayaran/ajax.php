<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
        <tr>
        <th>No</th>
		<th>ID Pembayaran</th>
		<th>Kode Pembayaran</th>
		<th>Keterangan</th>
		<th>Akun Perkiraan</th>
		<th>Transaksi</th>
		<th>jenis</th>
		<th>Lock</th>
		<th>Maks</th>
        </tr>
        </thead>
    <tbody><?php
foreach ($pembayaran_data as $pembayaran)
{
    ?>
    <tr ondblclick="show_detail('<?php echo $pembayaran->TBANo ?>')">
			<td width="20px"><?php echo ++$start ?></td>
			<td><?php echo $pembayaran->TBANo ?></td>
			<td><?php echo $pembayaran->TBKd ?></td>
			<td><?php echo $pembayaran->TBKet ?></td>
			<td><?php echo $pembayaran->AcPKd ?></td>
			<td><?php echo $pembayaran->TBTrans ?></td>
			<td><?php echo $pembayaran->TBJenis ?></td>
			<td><?php echo $pembayaran->TBLock ?></td>
			<td><?php echo $pembayaran->TBMaks ?></td>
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

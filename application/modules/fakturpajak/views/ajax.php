<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
            <th data="No">No</th>

            <th data="npwp_lawan">NPWP</th>

            <th data="nama">NAMA</th>

            <th data="no_faktur">NOMOR FAKTUR</th>

            <th data="tanggal">TANGGAL FAKTUR</th>

            <th data="masa">MASA</th>

            <th data="tahun">TAHUN</th>

            <th data="dpp">DPP</th>

            <th data="ppn">PPN</th>

            <th data="ppnbm">PPnBM</th>

            <th data="referensi">REFRENSI</th>

            <th data="create_at">TANGGAL REKAM</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach($data_fakturpajak as $fp) { ?>
				<tr ondblclick="show_detail('<?=$fp->id_fakturpajak?>')">
					<td width="20px"><?php echo ++$start ?></td>
					<td style="text-align: center;"><?=substr($fp->npwp_lawan,0,2).'.'.substr($fp->npwp_lawan,2,3).'.'.substr($fp->npwp_lawan,5,3).'.'.substr($fp->npwp_lawan,8,1).'-'.substr($fp->npwp_lawan,9,3).'.'.substr($fp->npwp_lawan,12,3)?></td>
					<td><?=$fp->nama?></td>
					<td style="text-align: center;"><?=substr($fp->no_faktur,0,3).'.'.substr($fp->no_faktur,3,3).'.'.substr($fp->no_faktur,6,2).'.'.substr($fp->no_faktur,8,(strlen($fp->no_faktur)-8))?></td>
                    
					<td style="text-align: right;"><?=$fp->tanggal?></td>
                    <td style="text-align: right;"><?=$fp->masa?></td>
                    <td style="text-align: right;"><?=$fp->tahun?></td>
                    <td style="text-align: right;"><?=rp($fp->dpp)?></td>
                    <td style="text-align: right;"><?=rp($fp->ppn) ?></td>
                    <td style="text-align: right;"><?=rp($fp->ppnbm)?></td>
                    <td style="text-align: right;"><?=$fp->referensi?></td>
                    <td style="text-align: right;"><?=$fp->create_at?></td>
				</tr>
			<?php } ?>
		</tbody>
	</table>
</div>

<div class="col-md-8">
	<?php echo $pagination ?>
</div>

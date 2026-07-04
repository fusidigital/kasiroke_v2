<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>No</th>
				<th class="text-center">Print</th>
				<th>No SQ</th>
				<th>Keterangan</th>
				<th>Kiriman</th>
				<th>PB</th>
				<th>Kode Produk</th>
				<th>Produk</th>
				<th>Seri</th>
				<th>Jumlah</th>
				<th>Sales</th>
				<th>Gudang</th>
				 <th>Set Barang</th>
			</tr>
		</thead>
		<tbody><?php
		foreach ($antriansq_data as $antriansq)
		{
			$kirim = $antriansq->DSOKirim;
            if ($antriansq->DSOKirim=="I") {
                $kirim = "INDENT";
            }elseif($antriansq->DSOKirim=="K"){
                $kirim = "KIRIM Gudang: ".$antriansq->DSOGdg;
            }elseif($antriansq->DSOKirim=="D"){
                $kirim = "DO AMBIL"." Gudang:"." ".$antriansq->DSOGdg;
            }elseif($antriansq->DSOKirim=="P"){
                $kirim = "PO by SO";
            }elseif($antriansq->DSOKirim=="B"){
                $kirim = "BWL : ".$antriansq->DSOGdg;
            }
			?>
			<tr ondblclick="show_detail('<?php echo $antriansq->SOANo ?>')">
				<td width="20px"><?php echo ++$start ?></td>
				<td class="text-center"><button class="btn btn-sm btn-default" type="button" onclick="print_sq('<?php echo $antriansq->SOANo ?>')"><i class="fa fa-print"></i> Print</button></td>
				<td><?php echo $antriansq->SOANo ?></td>
				<td><?php echo $antriansq->SOKet ?></td>
				<td><?php echo $kirim ?></td>
				<td><?php echo $antriansq->pb ?></td>
				<td><?php echo $antriansq->PdANo ?></td>
				<td><?php echo $antriansq->PdNm ?></td>
				<td><?php echo $antriansq->PdSeri ?></td>
				<td><?php echo $antriansq->DSOQty ?></td>
				<td><?php echo $antriansq->SaNm ?></td>
				<td><strong><span class="budget bg-red"><?php echo $antriansq->DSOGdg ?></span></strong></td>
				<td><a onclick="set_barang()" class="btn btn-danger btn-sm" href="#">Set Barang</a></td>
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

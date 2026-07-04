<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis Ref</th>
                <th>Ref</th>
                <th>Barcode</th>
                <th>Nama Produk</th>
                <th>Seri</th>
                <th>GD</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th class="text-center success">Stok</th>
            </tr>
        </thead>
        <tbody><?php $tot=0; $keluar=0;
        foreach ($data as $row)
        { $tot += $row->masuk; $keluar += $row->keluar;
            ?>
            <tr>
              <td><?php echo ++$start ?></td>
              <td><?php echo $row->ket ?></td>
              <td><?php echo $row->no_trans ?> <button class="btn btn-xs pull-left btn-success" onclick="show_detail($(this));"><i class="fa fa-arrow-circle-down"></i> Ganti Gudang</button></td>
              <td><?php echo $row->PdANo ?></td>
              <td><?php echo substr($row->PdNm,0,40) ?></td>
              <td><?php echo $row->PdSeri ?></td>
              <td><?php echo $row->GdKd ?> <span style="display: none" class="gdano"><?php echo $row->GdANo ?></span>
              </td>
              <td class="text-right"><?php echo rp($row->masuk) ?></td>
              <td class="text-right"><?php echo rp($row->keluar) ?></td>
              <td class="text-right success">
                <?= $tot-$keluar; ?>
          </td>
          
   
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

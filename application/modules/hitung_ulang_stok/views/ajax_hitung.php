<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">Barcode</th>
                <th class="text-center">Nama Produk</th>
                <th class="text-center">Seri</th>
                <th class="text-center">GD</th>
                <th class="text-center">St Awal</th>
                <th class="text-center">Masuk</th>
                <th class="text-center">Keluar</th>
                <th class="text-center success">Hasil Hitung</th>
                <th class="text-center warning">Saat Ini</th>
                <th class="text-center danger">Selisih</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody><?php
        foreach ($data as $row)
        {
            ?>
            <tr>
              <td class="text-center"><?php echo ++$start ?></td>
              <td class="text-center"><?php echo $row->PdANo ?></td>
              <td><?php echo substr($row->PdNm,0,40) ?></td>
              <td><?php echo $row->PdSeri ?></td>
              <td class="text-center"><?php echo $row->GdKd ?> <span style="display: none" class="gdano"><?php echo $row->GdANo ?></span>
              </td>
              <td class="text-right"><?php echo rp($row->awal) ?></td>
              <td class="text-right"><?php echo rp($row->masuk) ?></td>
              <td class="text-right"><?php echo rp($row->keluar) ?></td>
              <td class="text-right success"><button class="btn btn-xs pull-left btn-success" onclick="show_detail($(this));"><i class="fa fa-arrow-circle-down"></i> Detail</button> <?php echo rp($row->stok_hitung) ?>
          </td>
          <td class="text-right warning"><?php echo rp($row->stoksistem) ?></td>
          <td class="text-right danger"><?php echo rp($row->stok_hitung-$row->stoksistem) ?></td>
          <td class="text-center">
            <button class="btn btn-xs btn-primary" onclick="terapkan($(this));"><i class="fa fa-check"></i></button>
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

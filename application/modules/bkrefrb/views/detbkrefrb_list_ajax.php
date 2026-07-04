<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th class="text-center">No</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center">BK #</th>
        <th class="text-center">Gudang</th>
        <th class="text-center">Keterangan</th>
        <th class="text-center">Kode Supplier</th>
        <th class="text-center">Nama Supplier</th>
        <th class="text-center">Total</th>
      </tr>
    </thead>
    <tbody><?php
      if (isset($data)) {
        $i=0;
        foreach ($data as $row)
          { $i++;
            ?>
            <tr ondblclick="show_detail('<?php echo $row->BKANo ?>')">
              <td width="20px"><?php echo ++$start ?></td>
              <td class="text-center"><?php echo $row->BKTgl ?></td>
              <td class="text-center"><?php echo $row->BKANo ?></td>
              <td class="text-center"><?php echo $row->GdKd ?></td>
              <td><?php echo $row->BKKet ?></td>
              <td class="text-center"><?php echo $row->SpANo ?></td>
              <td class="text-left"><?php echo $row->SpNm ?></td>
              <td class="text-right"><?php echo rp($row->total) ?></td>
            </tr>
            <?php
          }
        }
        ?>
      </tbody>
    </table>
  </div>

  <div class="col-md-8">
    <?php echo $pagination ?>
  </div>
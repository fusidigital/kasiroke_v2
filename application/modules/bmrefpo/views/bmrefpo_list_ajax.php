<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th class="text-center">No</th>
        <th class="text-center">Tanggal SJ</th>
        <th class="text-center">Tanggal Datang</th>
        <th class="text-center">Nomor Barang Datang #</th>
        <th class="text-center">Gudang</th>
        <th class="text-center">SJ Supplier</th>
        <th class="text-center">Keterangan</th>
        <th class="text-center">Kode Supplier</th>
        <th class="text-center">Nama Supplier</th>
      </tr>
    </thead>
    <tbody><?php
      if (isset($data)) {
        $i=0;
        foreach ($data as $row)
          { $i++;
            ?>
           <tr ondblclick="show_detail('<?php echo $row->BMANo ?>')">
              <td width="20px"><?php echo ++$start ?></td>
              <td class="text-center"><?php echo $row->BMTglSj ?></td>
              <td class="text-center"><?php echo $row->BMTgl ?></td>
              <td class="text-center"><?php echo $row->BMANo ?></td>
              <td class="text-center"><?php echo $row->GdKd ?></td>
              <td><?php echo $row->BMSJSupp ?></td>
              <td><?php echo $row->BMKet ?></td>
              <td class="text-center"><?php echo $row->SpANo ?></td>
              <td><?php echo $row->SpNm ?></td>
            </tr>
            <?php
          }
        }
        ?>
      </tbody>
    </table>
  </div>

  <div class="col-md-6">
    <?php echo $pagination ?>
  </div>
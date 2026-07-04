<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th class="text-center">No</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center">Surat Jalan #</th>
        <th class="text-center">Mobil</th>
        <th class="text-center">Sopir</th>
        <th class="text-center">Tujuan</th>
        <th class="text-center">Alamat</th>
        <th class="text-center">Keterangan</th>
        <th class="text-center">Status Lunas</th>
      </tr>
    </thead>
    <tbody><?php
      if (isset($surat_jalan_data)) { $i=0;
        foreach ($surat_jalan_data as $row)
          { $i++;
            ?>
            <tr ondblclick="show_detail('<?php echo $row->SJANo ?>')" <?= $row->status_lunas=="Sudah"?"class='success'":"" ?>>
              <td class="text-center"><?php echo ++$start ?></td>
              <td class="text-center"><?php echo ($row->SJTgl) ?></td>
              <td class="text-center"><?php echo $row->SJANo ?></td>
              <td ><?php echo $row->SJMobil ?></td>
              <td ><?php echo $row->SJSopir ?></td>
              <td ><?php echo $row->SJKpd ?></td>
              <td ><?php echo $row->SJAlmt ?></td>
              <td ><?php echo $row->SJKet ?></td>
              <td style="text-align:center"><?php echo $row->status_lunas ?> Lunas</td>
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
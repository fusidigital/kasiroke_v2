<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th class="text-center">Pilih</th>
        <th class="text-center">No</th>
        <th class="text-center">Approve</th>
        <th class="text-center">App User</th>
        <th class="text-center">Approve Tgl</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center">Surat Jalan #</th>
        <th class="text-center">Mobil</th>
        <th class="text-center">Sopir</th>
        <th class="text-center">Tujuan</th>
        <th class="text-center">Alamat</th>
        <th class="text-center">Keterangan</th>
      </tr>
    </thead>
    <tbody><?php
      if (isset($surat_jalan_data)) { $i=0;
        foreach ($surat_jalan_data as $row)
          { $i++;
            ?>
            <tr ondblclick="show_detail('<?php echo $row->SJANo ?>')" <?php echo ($row->SJAppUsr!='')?"class='success'":"class='danger'" ?>>
              <td class="text-center"><input type="checkbox" name="app['<?php echo $i ?>']" value="<?php echo $row->SJANo ?>"></td>
              <td class="text-center"><?php echo ++$start ?></td>
              <td class="text-center"><?php echo ($row->SJAppUsr!='')?"YA":"TIDAK" ?></td>
              <td><?php echo $row->UsrNm ?></td>
              <td><?php echo last_tgl($row->SJAppTime) ?></td>
              <td class="text-center"><?php echo ($row->SJTgl) ?></td>
              <td class="text-center"><?php echo $row->SJANo ?></td>
              <td ><?php echo $row->SJMobil ?></td>
              <td ><?php echo $row->SJSopir ?></td>
              <td ><?php echo $row->SJKpd ?></td>
              <td ><?php echo $row->SJAlmt ?></td>
              <td ><?php echo $row->SJKet ?></td>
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
<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th class="text-center">No</th>
        <!-- <th class="text-center">User</th> -->
        <!-- <th class="text-center">Tanggal</th> -->
        <th class="text-center">PI #</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center">Kode Supplier</th>
        <th class="text-center">Nama Supplier</th>
        <th class="text-center">PPh</th>
        <th class="text-center">Tarif PPh</th>
        <th class="text-center">PPh 4 (2)</th>
      </tr>
    </thead>
    <tbody>
      <?php if(isset($pi_data)) { $i=0;
        foreach ($pi_data as $row) { $i++;
          $final = $row->PITglFnlz!="" ? "success" : "";
          ?>
          <tr class="<?= $final ?>" ondblclick="show_detail('<?php echo $row->PIANo ?>', true)">
            <td width="20px" style="text-align: right;"><?= ++$start ?></td>
            <td class="text-center"><?= $row->PIANo ?></td>
            <td class="text-center"><?= tgl($row->PITgl) ?></td>
            <td class="text-center"><?= $row->SpANo ?></td>
            <td><?= $row->SpNm ?></td>
            <td class="text-center"><?= $row->PIPPh=='Y' ? '<span class="badge label-success">Ya</span>' : '<span class="badge label-danger">Tidak</span>' ?></td>
            <td class="text-center"><?= $row->PIPPh=='Y' ? $row->PITarifPPh.'%' : '-' ?></td>
            <td class="text-center"><?= $row->PIPPhE=='Y' ? '<span class="badge label-success">Ya</span>' : '<span class="badge label-danger">Tidak</span>' ?></td>
          </tr>
          <?php
        }
      }
      ?>
    </tbody>
  </table>
</div>

<div class="col-sm-6">
  <?php echo $pagination ?>
</div>
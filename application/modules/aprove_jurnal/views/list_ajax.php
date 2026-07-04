<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th class="text-center"><i class="fa fa-check-square-o" onclick="check_all()"></i></th>
        <th class="text-center">No</th>
        <th class="text-center">Status</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center">Jenis</th>
        <th class="text-center">Jurnal #</th>
        <th class="text-center">Voucher</th>
        <th class="text-center">Debit</th>
        <th class="text-center">Kredit</th>
        <th >Keterangan</th>
      </tr>
    </thead>
    <tbody><?php
      if (isset($jmdata)) { $i=0;
        foreach ($jmdata as $row)
          { $i++;
            ?>
            <tr ondblclick="show_detail('<?php echo $row->JmANo ?>')" <?php echo ($row->JmApprTgl!='00000000')?"class='success'":"class='danger'" ?>>
              <td class="text-center td-check">
                <input type="checkbox" class="ckpilih" name="pilih[<?= $i ?>]" value="Y">
                <input type="hidden" name="id[<?= $i ?>]" value="<?= $row->JmANo ?>">
              </td>
              <td class="text-center"><?php echo ++$start ?></td>
                <td class="text-center">
                  <?php if($row->JmApprTgl=='00000000') { 
                    echo 'Pending';
                  } else {
                    echo 'Approved by<br><b>'.(isset($row->UsrNm)?$row->UsrNm:'SYSTEM').'</b><br>@ '.last_tgl($row->JmApprTgl);
                  }?>
                </td>
              <td class="text-center"><?php echo ($row->JmTgl) ?></td>
              <td class="text-center"><?php echo ($row->JmJns) ?></td>
              <td class="text-center"><?php echo $row->JmANo ?></td>
              <td ><?php echo $row->JmVouc ?></td>
              <td class="text-right"><?php echo rp($row->DJmSaldoD) ?></td>
              <td class="text-right"><?php echo rp($row->DJmSaldoK) ?></td>
              <td ><?php echo $row->JmKet ?></td>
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
  <script type="text/javascript">
    $('table>tbody td:not(.td-check)').click(function() {
      cb = $(this).closest('tr').find('input[type=checkbox]')
      $(cb).prop('checked', !$(cb).is(':checked'))
    });

    var chkd = false;
    function check_all() {
      if (chkd==false) {
        $('#tbl_data .ckpilih').prop('checked',true);
        chkd = true;
      } else {
        $('#tbl_data .ckpilih').prop('checked',false);
        chkd = false;
      }
    }
  </script>
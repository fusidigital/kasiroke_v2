<div class="" >
  <table class="table table-bordered">
    <thead>
      <tr>
        <th class="text-center" nowrap>No</th>
        <th class="text-center" nowrap>User</th>
        <th class="text-center" nowrap>Tanggal</th>
        <th class="text-center" nowrap>#PO</th>
        <?php if(cek_akses('ms')=='1'){ ?>
        <th class="text-center" nowrap>#Supp</th>
        <th class="text-center" nowrap>Nama Supplier</th>
        <?php } ?>
        <th class="text-center" nowrap>Total</th>
        <th class="text-center" nowrap>Alasan</th>
        <th class="text-center" nowrap>Status</th>
        <th class="text-center" nowrap>Appv Limit Bulanan</th>
      </tr>
    </thead>
    <tbody><?php
    if (isset($data)) {
      $i=0;
      foreach ($data as $row)
        { $i++; $nm = explode(' ', $row->UsrNm); $nm = $nm[0];
      ?>
      <tr ondblclick="show_detail('<?php echo $row->POANo ?>')" class="<?= $row->sts=="Y"?"success":"danger" ?>">
        <td nowrap class="text-center"><?php echo ++$start ?></td>
        <td nowrap class="text-center"><?php echo $nm ?></td>
        <td nowrap class="text-center"><?php echo tgl($row->POTgl) ?></td>
        <td nowrap class="text-center"><a href="#" onclick="show_detail('<?php echo $row->POANo ?>')"><?php echo $row->POANo ?></a></td>
            <?php if(cek_akses('ms')=='1'){ ?>
        <td nowrap class="text-center"><?php echo $row->SpANo ?></td>
        <td nowrap><?php echo $row->SpNm ?></td>
        <?php } ?>
        <td nowrap class="text-right"><?php echo rp($row->POTotal) ?></td>
        <td><?php echo $row->POAppKet ?></td>
        <td nowrap class="text-center <?= $row->POAppDirUsr!=""?"success":"danger" ?>"><?php echo $row->POAppDirUsr==""?"Pending":"Approved By <b>".$row->POAppUsrNm."</b><br>@ ".last_tgl($row->POAppDirTime) ?></td>

        <td nowrap class="text-center"><?php echo $row->POAppDirUsr=="BLM"?"Pending":($row->POAppDirUsr==""?"Approved By SYSTEM":"Approved By <b>".$row->POAppDirUsrNm."</b><br>waktu :".last_tgl($row->POAppDirTime)) ?></td>
      </tr>
      <?php
    }
  }
  ?>
</tbody>
</table>
</div>

<div class="col-md-12">
  <?php echo $pagination ?>
</div>

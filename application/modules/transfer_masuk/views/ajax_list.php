<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <th data="t.TfANo">No</th>
      <th data="t.TfANo">JMTM Pmbulatn</th>
      <th data="t.TfANo">Transfer</th>
      <th data="t.TfRp">Nominal Rp</th>
      <th data="t.TfUsed">Digunakan Rp</th>
      <th data="t.TfTgl">Tanggal</th>
      <th data="b.BnANo">Kode Bank</th>
      <th data="b.Bnkd">Rekening Bank</th>
      <th data="b.BnRek">No. Rekening</th>
      <th data="t.TfNmBank">Bank Rekanan</th>
      <th data="t.TfKet">Keterangan</th>
      <th data="t.TfLock">Locked</th>
    </thead>
    <tbody>
      <?php
      foreach ($transfer_masuk_data as $transfer_masuk)
      {
        ?>
        <tr ondblclick="show_detail('<?php echo $transfer_masuk->TfANo ?>')">
         <td width="20px"><?php echo ++$start ?></td>
         <td class="text-center">
          <?php if ($transfer_masuk->TfRp-$transfer_masuk->TfUsed>0 && $transfer_masuk->TfRp-$transfer_masuk->TfUsed<=5000): ?>
          <button type="button" class="btn btn-primary btn-xs" onclick="create_jmtm('<?php echo $transfer_masuk->TfANo ?>','<?php echo tgl($transfer_masuk->TfTgl) ?>')">Create JMTM</button>
          <?php else : ?>
          <button type="button" disabled class="btn btn-primary btn-xs">Create JMTM</button>
          <?php endif ?>
        </td>
         <td><?php echo $transfer_masuk->TfANo ?></td>
         <td><?php echo rp($transfer_masuk->TfRp) ?></td>
         <td><?php echo rp($transfer_masuk->TfUsed) ?></td>
         <td><?php echo tgl($transfer_masuk->TfTgl) ?></td>
         <td><?php echo $transfer_masuk->BnANo ?></td>
         <td><?php echo $transfer_masuk->BnKd ?></td>
         <td><?php echo $transfer_masuk->BnRek ?></td>
         <td><?php echo $transfer_masuk->TfNmBank ?></td>
         <td><?php echo $transfer_masuk->TfKet ?></td>
         <td><?php echo $transfer_masuk->TfLock ?></td>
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
<script type="text/javascript">
  $(".table thead th").click(function() {
    $('#kolom').val($(this).attr("data"));
    getData(0);
  });
</script>
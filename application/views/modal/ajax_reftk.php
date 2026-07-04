<div class="table-responsive" >
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Pilih</th>
        <th>#Trnsfer</th>
        <th>Nominal</th>
        <th>Digunakan</th>
        <th>Tanggal Transaksi</th>
        <th>Kode Bank</th>
        <th>Rekening</th>
        <th>Keterangan</th>
        <th>Lock</th>
      </tr>
    </thead>
    <tbody>
      <?php
      foreach ($data as $tk)
      {
        ?>
        <tr>
          <td class="text-center">
            <button type="button" class="btn btn-info btn-xs pilih" >Pilih</button>
          </td>
          <td width="20px"><?php echo ++$start ?></td>
          <td><?php echo $tk->TfANo ?></td>
          <td><?php echo $tk->TfRp ?></td>
          <td><?php echo $tk->TfUsed ?></td>
          <td><?php echo $tk->TfTgl ?></td>
          <td><?php echo $tk->BnANo ?></td>
          <td><?php echo $tk->BnNm ?></td>
          <td><?php echo $tk->TfKet ?></td>
          <td><?php echo $tk->TfLock ?></td>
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
  $('#modal_cari_reftk button.pilih').click(function() {
    pilih_tk($(this).closest('tr'));
    $('#modal_cari_reftk').modal('hide');
  });
  $('#modal_cari_reftk table>tbody>tr').dblclick(function() {
    pilih_tk($(this));
    $('#modal_cari_reftk').modal('hide');
  });
</script>
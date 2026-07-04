<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th></th>
        <th>Kode Merek</th>
        <th>Merek</th>
        <th>Merk Lock</th>
      </tr>
    </thead>
    <tbody><?php
    foreach ($data as $merek)
    {
      ?>
      <tr>
        <td width="30px"><?php echo ++$start ?></td>
        <td class="text-center"><button type="button" class="btn btn-info btn-xs pilih" >Pilih</button></td>
        <td><?php echo $merek->MrANo ?></td>
        <td><?php echo $merek->MrNm ?></td>
        <td><?php echo $merek->MrLock ?></td>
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
  $('#modal_cari_merk button.pilih').click(function() {
    pilih_merk($(this).closest('tr'));
    $('#modal_cari_merk').modal('hide');
  });
  $('#modal_cari_merk table>tbody>tr').dblclick(function() {
    pilih_merk($(this));
    $('#modal_cari_merk').modal('hide');
  });
</script>
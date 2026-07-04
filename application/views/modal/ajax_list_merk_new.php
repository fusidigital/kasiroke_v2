<style>
  th {
    text-align: center;
  }
</style>
<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th onclick="slctall()">Pilih <input type="checkbox" id="cbtt" /></th>
        <th>Kode Merek</th>
        <th>Merek</th>
        <th>Merk Lock</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($data as $merek) { ?>
        <tr class="trdata">
          <td width="30px" style="text-align: right;"><?php echo ++$start ?></td>
          <td class="text-center"><input type="checkbox" class="cbmr" /></td>
          <td><?php echo $merek->MrANo ?></td>
          <td><?php echo $merek->MrNm ?></td>
          <td><?php echo $merek->MrLock ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
<div>
  <?php echo $pagination ?>
  <button class="btn btn-success" style="float: right; margin-top: 10px;" onclick="pilih_new(1)">Selesai</button>
</div>
<script type="text/javascript">
  // $('#modal_cari_merk button.pilih').click(function() {
    // pilih_merk($(this).closest('tr'));
    // $('#modal_cari_merk').modal('hide');
  // });
  // $('#modal_cari_merk table>tbody>tr').dblclick(function() {
  //   pilih_merk($(this));
  //   $('#modal_cari_merk').modal('hide');
  // });

  $('.trdata').click(function() {
    $(this).find('.cbmr').trigger('click')
  })
  $('.cbmr').click(function(e) { e.stopPropagation() })
  $('#cbtt').click(function(e) {
    e.stopPropagation()
    if($('#cbtt').is(':checked')) {
      $('.cbmr,#cbtt').prop("checked", true)
    } else {
      $('.cbmr,#cbtt').prop("checked", false)
    }
  })

  function slctall() {
    if($('#cbtt').is(':checked')) {
      $('.cbmr,#cbtt').prop("checked", false)
    } else {
      $('.cbmr,#cbtt').prop("checked", true)
    }
  }  
</script>
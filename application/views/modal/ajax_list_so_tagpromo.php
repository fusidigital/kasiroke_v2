<div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th data="a.TgANo">No</th>
          <th class="text-center">Pilih</th>
          <th data="a.TgANo">Kode Tag</th>
          <th data="a.TgNm">Nama Tag Promo</th>
          <th data="a.TgKet">Keterangan</th>
          <th >Locked</th>
        </tr>
      </thead>
      <tbody>
        <?php
        foreach ($tag_data as $row)
        {
          ?>
          <tr>
          <td><?php echo ++$start ?></td>
          <td class="text-center"><button type="button" class="btn btn-info btn-xs pilih" >Pilih</button></td>
          <td><?php echo $row->TgANo ?></td>
          <td><?php echo $row->TgNm ?></td>
          <td><?php echo $row->TgKet ?></td>
          <td><?php echo $row->TgLock ?></td>
        </tr>
        <?php
      }
      ?>
    </tbody>
  </table>
</div>

<div class="col-md-12">
  <?php echo $pagination ?>
</div>
</div>

<script type="text/javascript">
  $('#modal_cari_tagpromo button.pilih').click(function() {
    pilih($(this).closest('tr'));
    $('#modal_cari_tagpromo').modal('hide');
  });
  $('#modal_cari_tagpromo table>tbody>tr').dblclick(function() {
    pilih($(this));
    $('#modal_cari_tagpromo').modal('hide');
  });

</script>
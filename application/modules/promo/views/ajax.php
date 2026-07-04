<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th data="d.DcANo" width="30px">No</th>
        <th data="d.DcANo">Diskon#</th>
        <th data="d.DcJns">Tipe</th>
        <th data="d.DcTgl1">Periode</th>
        <th data="d.DcTgl2">Sampai</th>
        <th data="d.DcKet">Keterangan</th>
        <th data="d.DcLock">Locked</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $start = 0;
      foreach ($promo_data as $promo)
      {
        ?>
        <tr ondblclick="show_detail('<?php echo $promo->DcANo ?>')">
          <td><?php echo ++$start ?></td>
          <td><a href="#" onclick="show_detail('<?php echo $promo->DcANo ?>')"><?php echo $promo->DcANo ?></a></td>
          <td><?php echo $promo->DcAkum ?></td>
          <td><?php echo tgl($promo->DcTgl1) ?></td>
          <td><?php echo tgl($promo->DcTgl2) ?></td>
          <td><?php echo $promo->DcKet ?></td>
          <td><?php echo $promo->DcLock ?></td>
        </tr>
        <?php
      }
      ?>  </tbody>
    </table>
  </div>
  <div class="col-md-8">
    <?php echo $pagination ?>
    <b>NB : Tipe U = Promo umum, A=Member Akumulatif, B-Utamakan Promo Member, C-Utamakan Promo Umum</b>
  </div>

  <script type="text/javascript">
    $(".table thead th").click(function() {
      $('#kolom').val($(this).attr("data"));
      getData(0);
    });

  </script>

<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th class="text-center">No</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center">Kontrabon#</th>
        <th class="text-center">Total</th>
        <th class="text-center">Sisa Bayar</th>
        <th class="text-center">Kode Supplier</th>
        <th class="text-center">Nama Supplier</th>
        <th>TOP</th>
        <th class="text-center">Keterangan</th>
      </tr>
    </thead>
    <tbody><?php
      foreach ($kontrabon_data as $kontrabon)
      {
        ?>
        <tr ondblclick="show_detail('<?php echo $kontrabon->KBANo ?>')">
         <td class="text-center"><?php echo ++$start ?></td>
        <td class="text-center"><?php echo tgl($kontrabon->KBTgl) ?></td>
        <td class="text-center"><?php echo $kontrabon->KBANo ?></td>
        <td class="text-right"><?php echo rp($kontrabon->total) ?></td>
        <td class="text-right"><?php echo rp($kontrabon->sisa) ?></td>
        <td class="text-center"><?php echo $kontrabon->SpANo ?></td>
        <td><?php echo $kontrabon->SpNm ?></td>
        <td><?php echo $kontrabon->SpTOP ?></td>
        <td><?php echo $kontrabon->KBKet ?></td>

      </tr>
      <?php
    }
    ?>
  </tbody>
</table>
</div>

<div class="col-sm-12">
  <?php echo $pagination ?>
</div>

<script type="text/javascript">
  <?php if (count($kontrabon_data)<5): ?>
    $('.table-responsive').on('show.bs.dropdown', function () {
      $('.table-responsive').css( "overflow", "inherit" );
    });

    $('.table-responsive').on('hide.bs.dropdown', function () {
      $('.table-responsive').css( "overflow", "auto" );
    })
  <?php endif; ?>
</script>
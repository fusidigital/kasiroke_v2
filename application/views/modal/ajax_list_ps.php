<div class="table-responsive" style="margin-bottom: 0">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th data="a.SOANo">No</th>
          <th class="text-center">Pilih</th>
          <th class="text-center">Tanggal</th>
          <th class="text-center">Tipe SO</th>
          <th class="text-center">PO #</th>
          <th class="text-center">Kode Supplier</th>
          <th class="text-center">Nama Supplier</th>
          <th class="text-center">Tag</th>
          <th class="text-center">Kode Sales</th>
          <th class="text-center">Nama Sales</th>
          <th class="text-center">Customer</th>
          <th class="text-center">Alamat</th>
          <th class="text-center">Keterangan</th>
          <th class="text-center">Sopir</th>
          <th class="text-center">.</th>
          <th class="text-center">Pajangan</th>
          <th class="text-center">Memo</th>
          <th class="text-center">Booking</th>
          <th class="text-center">Tgl Booking</th>
        </tr>
      </thead>
      <tbody>
        <?php
        foreach ($ps_data as $row)
        {
          ?>
          <tr>
          <td><?php echo ++$start ?>
            <input type="hidden" name="csano" class="csano" value="<?php echo $row->CsANo ?>">
          </td>
          <td class="text-center"><button type="button" class="btn btn-info btn-xs pilih" >Pilih</button></td>
              <td class="text-center"><?php echo $row->POTgl ?></td>
              <td class="text-center"><?php echo $row->SOTipe ?></td>
              <td class="text-center"><?php echo $row->PSANo ?></td>
              <td class="text-center"><?php echo $row->SpANo ?></td>
              <td><?php echo $row->SpNm ?></td>
              <td class="text-center"><?php echo $row->POTag ?></td>
              <td class="text-center"><?php echo $row->SaANo ?></td>
              <td><?php echo $row->SaNm ?></td>
              <td><?php echo $row->SOCsNm ?></td>
              <td><?php echo $row->POAlmt ?></td>
              <td><?php echo $row->POKet ?></td>
              <td class="text-center"><?php echo $row->POSopir ?></td>
              <td class="text-center"><?php echo $row->POKonsy ?></td>
              <td class="text-center"><?php echo $row->POstPj ?></td>
              <td class="text-center"><?php echo $row->POstMemo ?></td>
              <td class="text-center"><?php echo $row->POBookTgl==''?"N":"Y" ?></td>
              <td class="text-center"><?php echo $row->POBookTgl ?></td>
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
  $(".table thead th").click(function() {
    $('#row').val($(this).attr('data'));
    $('#kolom').text($(this).text());
    getData_ps(0);
  });

  $('#modal_cari_ps button.pilih').click(function() {
    pilih_ps($(this).closest('tr'));
    $('#modal_cari_ps').modal('hide');
  });
  $('#modal_cari_ps table>tbody>tr').dblclick(function() {
    pilih_ps($(this));
    $('#modal_cari_ps').modal('hide');
  });

</script>
<div class="table-responsive" >
  <table class="table table-bordered" >
    <thead>
      <tr>
        <th data="a.POANo" class="text-center">No</th>
        <th data="a.POANo" class="text-center">Pilih</th>
        <th data="d.UsrNm" class="text-center">User</th>
        <th data="a.POANo" class="text-center">PO #</th>
        <th data="b.SPANo" class="text-center">Kode Supplier</th>
        <th data="b.SpNm" class="text-center">Nama Supplier</th>
        <th data="a.POANo" class="text-center">Tag</th>
        <th data="c.GdNm" class="text-center">Gudang</th>
        <th data="a.POAlmt" class="text-center">Alamat</th>
        <th data="a.POKet" class="text-center">Keterangan</th>
        <th data="a.POANo" class="text-center">Sopir</th>
        <th data="a.POANo" class="text-center">.</th>
        <th data="a.POBookTgl" class="text-center">Tgl Booking</th>
        <th data="a.POANo" class="text-center">Lock</th>
        
      </tr>
    </thead>
    <tbody>
      <?php
      if (isset($po_data)) {
        $i=0;
        foreach ($po_data as $row)
          { $i++; $nm = explode(' ', $row->UsrNm); $nm = $nm[0];
            ?>
            <tr>
	          <td class="text-center">
                <span style="display: none;" class="GdANo"><?php echo $row->GdANo ?></span>
                <span style="display: none;" class="GdNm"><?php echo $row->GdNm ?></span>
	            <button type="button" class="btn btn-info btn-xs pilih" >Pilih</button>
	          </td>
              <td width="20px" class="text-center"><?php echo ++$start ?></td>
              <td class="text-center"><?php echo $nm ?></td>
              <!-- <td class="text-center"><?php echo style_yn($row->poceker) ?></td> -->
              <td class="text-center"><?php echo tgl($row->POTgl) ?></td>
              <td class="text-center"><?php echo $row->POANo ?></td>
              <td class="text-center"><?php echo $row->SpANo ?></td>
              <td><?php echo $row->SpNm ?></td>
              <td><?php echo $row->POTag ?></td>
              <td class="text-center"><?php echo $row->GdKd ?></td>
              <td><?php echo $row->POAlmt ?></td>
              <td><?php echo $row->POKet ?></td>
              <td class="text-center"><?php echo $row->POSopir ?></td>
              <td class="text-center"><?php echo style_yn($row->POKonsy) ?></td>
              <td class="text-center"><?php echo tgl($row->POBookTgl) ?></td>
              <td class="text-center"><?php echo style_yn($row->POLock) ?></td>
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

  <script type="text/javascript">

    $(".table thead th").click(function() {
    $('#kolom_po').val($(this).attr('data'));
    getData_po(0);
  });

  $('#modal_cari_po button.pilih').click(function() {
    pilih($(this).closest('tr'));
    $('#modal_cari_po').modal('hide');
  });
  $('#modal_cari_po table>tbody>tr').dblclick(function() {
    pilih($(this));
    $('#modal_cari_po').modal('hide');
  });

  </script>
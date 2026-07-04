 <div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th class="text-center">No</th>
        <th class="text-center">User</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center">Tipe SO</th>
        <th class="text-center">PO #</th>
        <th class="text-center">Kode Supplier</th>
        <th class="text-center">Nama Supplier</th>
        <th class="text-center">Tag</th>
        <th class="text-center">Kode Sales</th>
        <th class="text-center">Nama Sales</th>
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
    <tbody><?php
      if (isset($po_data)) {
        $i=0;
        foreach ($po_data as $row)
          { $i++;
            ?>
            <tr ondblclick="show_detail('<?php echo $row->PSANo ?>')">
              <td class="text-center"><?php echo ++$start ?></td>
              <td class="text-center"><?php echo $row->UsrNm ?></td>
              <td class="text-center"><?php echo $row->POTgl ?></td>
              <td class="text-center"><?php echo $row->SOTipe ?></td>
              <td class="text-center"><a href="#" onclick="show_detail('<?php echo $row->PSANo ?>')"><?php echo $row->PSANo ?></a></td>
              <td class="text-center"><?php echo $row->SpANo ?></td>
              <td><?php echo $row->SpNm ?></td>
              <td class="text-center"><?php echo $row->POTag ?></td>
              <td class="text-center"><?php echo $row->SaANo ?></td>
              <td><?php echo $row->SaNm ?></td>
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
        }
        ?>
      </tbody>
    </table>
  </div>


  <div class="col-md-6">
    <?php echo $pagination ?>
  </div>
  <div class="col-md-6">
    <?php if(count($po_data)>0): ?>
      <h4 style="margin-top:0">Keterangan warna tabel:</h4>
      <table class="table table-bordered">
        <tr>
          <td>Putih</td>
          <td>BM Tersebut <strong>Belum BL/Pengakuan Pembelian</strong></td>
        </tr>
        <tr class="success">
          <td>Hijau</td>
          <td>BM Tersebut <strong>Sudah BL/Pengakuan Pembelian</strong></td>
        </tr>
      </table>
    <?php endif ?>
  </div>

  <script type="text/javascript">
  <?php if (count($po_data)>0): ?>
  var site = "<?php echo site_url();?>";
  $(document).ready(function() {
    row = $("#daftar table>tbody tr");
    ps = "";
    for (var i = 0; i < row.length; i++) {
      ps += $($(row[i]).find("td")[4]).text() + ";";
    }

    $.ajax({
      url: site+"porefsokonsi/get_status_bl",
      type: "post",
      data: {'ps':ps}
    })
    .done(function (data){
      psdata = JSON.parse(data);
      $($("#daftar table>tbody tr")[i]).removeClass("success");
      for (var i = 0; i < psdata.length; i++) {
        if ($($(row[i]).find("td")[4]).text() == psdata[i].psano) {
          if (psdata[i].sts=="SUDAH BL") {
            $($("#daftar table>tbody tr")[i]).addClass("success");
          } 
        } else {
          console.log($($(row[i]).find("td")[4]).text()+" | "+psdata[i].psano);
        }
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  });
<?php endif ?>
</script>


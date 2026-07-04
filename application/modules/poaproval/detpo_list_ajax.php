<div class="table-responsive" >
  <table class="table table-bordered">
    <thead>
      <tr>
        <th data="a.POANo" class="text-center">No</th>
        <th data="a.POANo" class="text-center">APROVE</th>
        <th data="a.POANo" class="text-center">APV USER</th>
        <th data="a.POANo" class="text-center">APV TANGGAL</th>
        <th data="d.UsrNm" class="text-center">User</th>
        <th data="a.POTgl" class="text-center">Tanggal</th>
        <th data="a.POTgl" class="text-center">JNS</th>
        <th data="a.POANo" class="text-center">PO #</th>
        <th data="b.SPANo" class="text-center">Kode Supp</th>
        <th data="b.SPNm" class="text-center">Nama Supplier</th>
        <th data="a.POTag" class="text-center">Tag</th>
        <th data="c.GdNm" class="text-center">Gudang</th>
        <th data="a.POAlmt" class="text-center">Alamat</th>
        <th data="a.POKet" class="text-center">Keterangan</th>
        <th data="a.POSopir" class="text-center">Sopir</th>
        <th data="a.POKonsy" class="text-center">.</th>
        <th data="a.POstPj" class="text-center">Pajangan</th>
        <th data="a.POstMemo" class="text-center">Memo</th>
        <th data="a.POBookTgl" class="text-center">Booking</th>
        <th data="a.POBookTgl" class="text-center">Tgl Booking</th>
        <th data="a.POKetRefSO" class="text-center">Ket. No. SO</th>
        <th data="a.POLock" class="text-center">Lock</th>
      </tr>
    </thead>
    <tbody><?php
    if (isset($po_data)) {
      $i=0;
      foreach ($po_data as $row)
        { $i++; $nm = explode(' ', $row->UsrNm); $nm = $nm[0];
      ?>
      <tr ondblclick="show_detail('<?php echo $row->POANo ?>')" <?php echo ($row->POAppUsr!='')?"class='success'":"class='danger'" ?>>
        <td width="20px" class="text-center"><?php echo ++$start ?></td>
        <td class="text-center"><?php echo $row->POAppUsr!=""?"YA":"TIDAK" ?></td>
        <td class="text-center"><?php echo $row->POAppUsr ?></td>
        <td class="text-center"><?php echo last_tgl($row->POAppTime) ?></td>
        <td ><?php echo $nm ?></td>
        <td class="text-center"><?php echo tgl($row->POTgl) ?></td>
        <td class="text-center"><?php echo $row->POJns ?></td>
        <td class="text-center"><?php echo $row->POANo ?></td>
        <td class="text-center"><?php echo $row->SpANo ?></td>
        <td><?php echo $row->SpNm ?></td>
        <td><?php echo $row->POTag ?></td>
        <td class="text-center"><?php echo $row->GdKd ?></td>
        <td><?php echo $row->POAlmt ?></td>
        <td><?php echo $row->POKet ?></td>
        <td class="text-center"><?php echo $row->POSopir ?></td>
        <td class="text-center"><?php echo style_yn($row->POKonsy) ?></td>
        <td class="text-center"><?php echo style_yn($row->POstPj) ?></td>
        <td class="text-center"><?php echo style_yn($row->POstMemo) ?></td>
        <td class="text-center"><?php echo style_yn($row->POBookTgl==''?"N":"Y") ?></td>
        <td class="text-center"><?php echo tgl($row->POBookTgl) ?></td>
        <td><?php echo $row->POKetRefSO ?></td>
        <td class="text-center"><?php echo style_yn($row->POLock) ?></td>
      </tr>
      <?php
    }
  }
  ?>
</tbody>
</table>
</div>

<div class="col-md-8">
  <?php echo $pagination ?>
</div>
<div class="col-md-4">
  <?php if(count($po_data)>0): ?>
    <h4 style="margin-top:0">Keterangan warna tabel:</h4>
    <table class="table table-bordered">
      <tr class="success">
        <td>Hijau</td>
        <td>PO Tersebut sudah di Approval</td>
      </tr>
      <tr class="danger">
        <td>Merah</td>
        <td>PO Tersebut Belum di Approval</td>
      </tr>
    </table>
  <?php endif ?>
</div>

<script type="text/javascript">
  $(".table thead th").click(function() {
    $('#kolom').val($(this).attr("data"));
    getData(0);
  });

  <?php if (count($po_data)>0): ?>
    var site = "<?php echo site_url();?>";
    $(document).ready(function() {
      row = $("table>tbody tr");
      po = "";
      for (var i = 0; i < row.length; i++) {
        po += $($(row[i]).find("td")[3]).text() + ";";
      }
      $.ajax({
        url: site+"po/get_status_bm",
        type: "post",
        data: {'po':po}
      })
      .done(function (data){
        podata = JSON.parse(data);
        $($(row)[i]).removeClass("success");
        for (var i = 0; i < podata.length; i++) {
          if ($($(row[i]).find("td")[3]).text() == podata[i].poano) {
            if (podata[i].qtypo-podata[i].qtybm == 0) {
              $($(row)[i]).addClass("success");
            } else if (podata[i].qtybm > 0) {
              $($(row)[i]).addClass("danger");
            } 
          } else {
            console.log($($(row[i]).find("td")[4]).text()+" | "+podata[i].poano);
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
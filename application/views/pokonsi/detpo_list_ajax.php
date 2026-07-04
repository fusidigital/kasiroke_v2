<div class="table-responsive">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th data="a.POANo" class="text-center">No</th>
        <th data="d.UsrNm" class="text-center">User</th>
        <th data="a.POTgl" class="text-center">Tanggal</th>
        <th data="a.POANo" class="text-center">PO #</th>
        <th data="b.SPANo" class="text-center">Kode Supplier</th>
        <th data="b.SPNm" class="text-center">Nama Supplier</th>
        <th data="a.POTag" class="text-center">Tag</th>
        <th data="c.GdNm" class="text-center">Gudang</th>
        <th data="a.POAlmt" class="text-center">Alamat</th>
        <th data="a.POKet" class="text-center">Keterangan</th>
        <th data="a.POSopir" class="text-center">MD</th>
        <th data="a.POKonsy" class="text-center">.</th>
        <th data="a.POstPj" class="text-center">Pajangan</th>
        <th data="a.POstMemo" class="text-center">Memo</th>
        <th data="a.POBookTgl" class="text-center">Booking</th>
        <th data="a.POBookTgl" class="text-center">Tgl Booking</th>
        <th data="a.POKetRefSO" class="text-center">Ket. No. SO</th>
        <th data="a.POLock" class="text-center">Lock</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (isset($po_data)) {
        $i=0;
        foreach ($po_data as $row) { 
          $i++;
          $nm = explode(' ', $row->UsrNm); $nm = $nm[0];
          ?>
          <tr ondblclick="show_detail('<?php echo $row->POANo ?>')">
            <td width="20px"><?php echo ++$start ?></td>
            <td class="text-center"><?php echo $nm ?></td>
            <td class="text-center"><?php echo tgl($row->POTgl) ?></td>
            <td class="text-center"><a href="#" onclick="show_detail('<?php echo $row->POANo ?>')"><?php echo $row->POANo ?></a></td>
            <td class="text-center"><?php echo $row->SpANo ?></td>
            <td><?php echo $row->SpNm ?></td>
            <td class="text-center"><?php echo $row->POTag ?></td>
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

<div class="col-sm-6">
  <?php echo $pagination ?>
</div>
<div class="col-sm-6" style="display: none">
  <?php if(count($po_data)>0): ?>
    <h4 style="margin-top:0">Keterangan warna tabel:</h4>
    <table class="table table-bordered">
      <tr>
        <td>Putih</td>
        <td>Pada PO Tersebut Belum ada satupun barang yang masuk</td>
      </tr>
      <tr class="success">
        <td>Hijau</td>
        <td>Pada PO Tersebut semua pesanan barang sudah masuk dan jumlahnya lengkap</td>
      </tr>
      <tr class="danger">
        <td>Merah</td>
        <td>Pada PO Tersebut sudah ada barang yang masuk namun belum lengkap sesuai pesanan</td>
      </tr>
    </table>
  <?php endif ?>
</div>

<script type="text/javascript">
  $(".table thead th").click(function() {
    $('#kolom').val($(this).attr("data"));
  })
  <?php if (count($po_data)>0) { ?>
    $(function() { get_bm() })
  <?php } ?>
</script>
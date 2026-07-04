<style type="text/css">
  tr.danger {
    border-color: red;
  }
</style>

<div class="table-responsive">
  <table class="table table-bordered table-responsive">
    <thead>
      <tr>
        <th class="text-center">Approve</th>
        <th class="text-center">Cabang</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center">Ref.</th>
        <th class="text-center">NO transaksi</th>
        <th class="text-center">Total</th>
        <th class="text-center">Kode Supplier</th>
        <th class="text-center">Nama Supplier</th>
        <th class="text-center">No Invoice</th>
        <th class="text-center">Keterangan</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 0;
      foreach ($bl_data as $bl) {
        $i++;
        $cls = "";
        if ($bl->stskb == 'BELUM KB') {
          $cls = "warning";
          if ($bl->hari >= 30) {
            $cls = "danger";
          }
        }

        // Mengganti karakter '/' dalam BLANo menjadi '-'
        $id_modal = str_replace('/', '-', $bl->BLANo);
        $id_modal = str_replace('.', '-', $id_modal);
      ?>
        <tr ondblclick="show_detail('<?php echo $bl->BLANo ?>')" class="<?= $cls ?>">
          <td class="text-center"><?php echo ($bl->id_cabang) ?></td>
          <td class="text-center">
         <!--    <button type="button" id="btn_apr" class="btn-sm btn btn-warning" title="Approve" onclick="approve('<?= $bl->BLANo; ?>')"><i class="fa fa-check"></i> Aprove</button> -->
          </td>
          <td class="hidden">
            <input type="text" value="<?= $bl->BLANo; ?>" id="bl<?= $bl->BLANo; ?>">
          </td>
          <td class="text-center"><?php echo ($bl->BLTgl) ?></td>
          <td class="text-center"><?php echo $bl->BLJnsRef ?></td>
          <td class="text-center"><?php echo $bl->BLANo ?></td>
          <td class="text-right"><?php echo rp($bl->BLTotal) ?></td>
          <td class="text-center"><?php echo $bl->SpANo ?></td>
          <td><?php echo $bl->SpNm ?></td>
          <td><?php echo $bl->BLInvoice ?></td>
          <td><?php echo $bl->BLKet ?></td>
        </tr>

        <!-- Modal -->
        <div class="modal fade" id="modal_<?= $id_modal ?>" tabindex="-1" role="dialog" aria-labelledby="modalFPLabel">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h4 class="modal-title" id="modalFPLabel">Edit Informasi Pajak</h4>
                <p class=""><?= $bl->BLANo; ?></p>
                <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> -->
              </div>
              <div class="modal-body">
                <!-- Form untuk mengisi data pajak -->
                <form>
                  <div class="form-group">
                    <label for="nofp">Nomor Faktur Pajak</label>
                    <input type="text" class="form-control" id="nofp<?= $id_modal ?>" <?= "$bl->DBLFaktur" ? "value='$bl->DBLFaktur' readonly" : "value=''" ?> placeholder="Nomor Faktur Pajak">
                  </div>
                  
                </form>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="simpanData('<?= $id_modal ?>')">Simpan</button>
              </div>
            </div>
          </div>
        </div>

      <?php  } ?>
    </tbody>
  </table>

</div>
<div class="col-md-8">
  <?php echo $pagination ?>
</div>

<script type="text/javascript">
  $(document).on('click', ".btn_pjk", function() {
    var kode = $(this).attr("data-kode");
    nofaktur = $("#fpjk" + kode).val();
    if (nofaktur != "") {
      $.ajax({
          url: "<?= site_url(); ?>blrefbm/update_nofaktur",
          type: "post",
          data: {
            'kode': kode,
            'nofaktur': nofaktur
          }
        })
        .done(function(data) {
          getData(0);
        })
        .fail(function(jqXHR, textStatus, errorThrown) {
          console.error("The following error occurred: " + textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
    } else {
      showMsg("Peringatan", "Silahkan isi data dahulu");
    }
  });

  function simpanData(BLANo) {
    var dblfaktur = $("#nofp" + BLANo).val();
    var dpp = $("#dpp" + BLANo).val();
    var ppn = $("#ppn" + BLANo).val();
    var masa = $("#masa" + BLANo).val();
    var tahun_penerbitan = $("#tahun_penerbitan" + BLANo).val();
    var masa_pakai = $("#masa_pakai" + BLANo).val();
    var tahun_pakai = $("#tahun_pakai" + BLANo).val();

    // Buat objek data yang akan dikirim ke server
    var postData = {
      BLANo: BLANo,
      dblfaktur: dblfaktur,
      dpp: dpp,
      ppn: ppn,
      masa: masa,
      tahun_penerbitan: tahun_penerbitan,
      masa_pakai: masa_pakai,
      tahun_pakai: tahun_pakai
    };

    // Kirim data ke server menggunakan AJAX
    $.ajax({
        url: "blrefbm/create_fp_action",
        type: "post",
        data: postData
      })
      .done(function(data) {
        if (data.trim() == "simpan") {
          showMsg("Informasi", "Data berhasil disimpan");
        } else {
          showMsg("Peringatan", data);
        }
        // Tutup modal setelah operasi selesai
        $("#modalFP" + BLANo).modal("hide");
      })
      .fail(function(jqXHR, textStatus, errorThrown) {
        console.error("The following error occurred: " + textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
  }
</script>
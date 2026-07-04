<div class="box box-primary">
  <div class="box-header">
  </div>
  <div class="box-body">
    <section class="col-md-4">
      <div class="form-group col-md-12">
        <label for="char">Ref. BM</label>
        <div class="input-group">
          <input type="text" class="form-control" name="BLANo" readonly id="BLANo" placeholder="Nomor PO Referensi" value="<?php echo $BLANo ?>" readonly />
          <div class="input-group-btn">
            <button type="button" onclick="javascript:window.open('<?php echo site_url("bmrefpo") ?>?q='+$('#BLANo').val().replace('/','_'),'_blank');" class="btn btn-default" title="Link PO / Purchase Order"><i class="fa fa-link"></i></button>
          </div>
        </div>
      </div>
      <div class="form-group">
        <div class="col-md-12">
          <label class="control-label">Keterangan</label>
          <div class="input-group">
            <div class="input-group-btn" style="min-width:120px">
              <textarea class="form-control " readonly name="BLKet" rows="4" id="BLKet"><?php echo $BLKet ?></textarea>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="col-md-4">
      <div class="form-group">
        <label for="char">Tanggal BL</label>
        <input type="text" class="form-control" readonly name="bl_tgl" id="bl_tgl" placeholder="Tanggal" value="<?php echo $BLTgl ?>" readonly />
      </div>
      <div class="form-group">
        <label for="char">No. Invoice</label>
        <input type="text" class="form-control" readonly name="invoice" id="invoice" placeholder="No Invoice" value="<?php echo $BLInvoice ?>" />
      </div>
    </section>
    <section class="col-md-4">
      <div class="form-group">
        <label for="char">Kontra Bon</label>
        <div class="input-group">
          <input type="text" class="form-control" readonly name="sts_kb" id="sts_kb" value="<?php echo $sts_kb ?>" />
          <div class="input-group-btn">
            <button type="button" onclick="javascript:window.open('<?php echo site_url("kontrabon") ?>?q='+$('#sts_kb').val().replace('/','_'),'_blank');" class="btn btn-default" onclick=""><i class="fa fa-link"></i></button>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label for="char">Total</label>
        <input type="text" class="form-control input-lg text-right" readonly name="total" id="total" value="0" />
      </div>
    </section>

    <div class="nav-tabs-custom col-md-12" id="po_tab">
      <ul class="nav nav-tabs">
        <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Referensi PO</a></li>
        <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
      </ul>
      <div class="tab-content">
        <!-- /.tab-pane -->
        <div class="tab-pane" id="tab1">
          <div class="row">
            <div class="col-md-6">
              <legend>Informasi Referensi PO</legend>
              <div class="form-horizontal">
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Ref PO</label>
                  <div class="col-sm-9">
                    <div class="input-group">
                      <input readonly type="text" name="POANo" id="POANo" class="form-control input-sm" value="<?php echo $POANo;?>">
                      <div class="input-group-btn">
                        <button type="button" class="btn btn-sm btn-default" onclick="javascript:window.open('<?php echo site_url("po") ?>?q='+$('#POANo').val().replace('/','_'),'_blank');"><i class="fa fa-link"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">.: </label>
                  <div class="col-sm-9">
                    <div class="input-inline">
                      <input type="text" name="konsi" id="pokonsi" value="<?php echo $POKonsi ?>" class="form-control input-sm" readonly>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Tanggal PO</label>
                  <div class="col-sm-9">
                    <div class="input-inline">
                      <input readonly type="text" name="tglpo" id="tglpo" class="form-control input-sm" value="<?php echo $POTgl;?>">
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Supplier</label>
                  <div class="col-sm-9">
                    <div class="input-group" style="width:100%">
                      <div class="input-group-btn" style="width:20%">
                        <input readonly type="text" name="spano" id="spano" class="form-control input-sm" value="<?php echo $spano;?>">
                      </div>
                      <input readonly type="text" name="spnm" id="spnm" class="form-control input-sm" value="<?php echo $spnm;?>">
                      <div class="input-group-btn">
                        <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier?q=") ?>'+$('#spano').val(),'_blank');" class="btn btn-sm btn-default" title="Link Supplier"><i class="fa fa-link"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Keterangan PO</label>
                  <div class="col-sm-9">
                    <textarea class="form-control input-sm" name="POKet" readonly rows="3" id="POKet"><?php echo $POKet ?></textarea>
                  </div>
                </div>
              </div>
            </div>
            <!-- bm -->
            <div class="col-md-6">
              <legend>Informasi Referensi BM</legend>
              <div class="form-horizontal">
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Tanggal BM</label>
                  <div class="col-sm-9">
                    <div class="input-inline">
                      <input readonly type="text" name="BMTgl" id="BMTgl" class="form-control input-sm" value="<?php echo $BMTgl;?>">
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Gudang</label>
                  <div class="col-sm-9">
                    <div class="input-group" style="width:100%">
                      <div class="input-group-btn" style="width:20%">
                        <input readonly type="text" name="GdKd" id="GdKd" class="form-control input-sm" value="<?php echo $GdKd;?>">
                        <input type="hidden" name="GdANo" id="GdANo" class="form-control input-sm" value="<?php echo $GdANo;?>">
                      </div>
                      <input readonly type="text" name="GdNm" id="GdNm" class="form-control input-sm" value="<?php echo $GdNm;?>">
                      <div class="input-group-btn">
                        <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang?q=") ?>'+$('#GdKd').val(),'_blank');" class="btn btn-sm btn-default" title="Link Supplier"><i class="fa fa-link"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-3 text-left">Keterangan BM</label>
                  <div class="col-sm-9">
                    <textarea class="form-control input-sm" name="BMKet" readonly rows="3" id="BMKet"><?php echo $BMKet ?></textarea>
                  </div>
                </div>
              </div>
            </div> <!-- col 6 -->
          </div>
        </div>

        <!-- /.tab-pane -->
        <div class="tab-pane active" id="tab2">
          <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>

          <button type="button" class="btn btn-xs btn-primary" data-toggle="modal" data-target="#modalItem"><i class="fa fa-plus"></i> Tambah Item</button>

          <div style="margin-top:15px;">
            <div class="table-responsive">
              <table class="table table-bordered " id="tbl_produk">
                <thead>
                  <tr>
                    <th class="text-center">Act</th>
                    <th class="text-center">Nomor Produk</th>
                    <th class="text-center">Nama Produk</th>
                    <th class="text-center">Merk</th>
                    <th class="text-center">Satuan</th>
                    <th class="text-center">Seri</th>
                    <th class="text-center">Qty PO</th>
                    <th class="text-center">Qty BM</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">TOTAL</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <!-- end tab -->
      </div> <!-- konten -->
    </div>
  </div>
</div>

<div class="modal fade" id="modalItem">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Tambah Item</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
        <form id="formItem">

          <div class="form-group">
            <label>PdANo</label>
            <input type="hidden" name="PdANo_add" id="PdANo_add" class="form-control" required>
            <input type="text" name="namaproduk" id="namaproduk" class="form-control" required>
          </div>

          <div class="form-group">
            <label>PdSeri</label>
            <input type="text" name="PdSeri_add" class="form-control">
          </div>

          <div class="form-group">
            <label>Qty</label>
            <input type="number" name="DBLQty_add" id="DBLQty_add" class="form-control">
          </div>

          <div class="form-group">
            <label>Harga</label>
            <input type="number" name="DBLHarga_add" id="DBLHarga_add" class="form-control">
          </div>

          <div class="form-group">
            <label>Total</label>
            <input type="number" name="DBLTotNet" id="DBLTotNet" class="form-control" readonly>
          </div>

        </form>
      </div>

      <div class="modal-footer">
        <button type="button" id="saveItem" class="btn btn-success">Simpan</button>
      </div>

    </div>
  </div>
</div>

<div class="modal fade" id="modalEdiitem" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <form id="formEditqty" method="POST">
        <div class="modal-header">
          <h4 class="modal-title">Edit Produk</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <input type="hidden" name="PdANo_" id="PdANo_">
          <div class="form-group">
            <label>NO Transaksi</label>
            <input type="text" id="blano_edit" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label>Seri</label>
            <input type="text" id="seri" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label>SEQ</label>
            <input type="text" id="DBLSeq_" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label>Produk</label>
            <input type="text" id="ProductName" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label>Qty Sebelum</label>
            <input type="text" id="qtypo" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label>Qty Edit</label>
            <input type="number" name="Newqty" id="Newqty" class="form-control currency text-right" required>
          </div>


        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Harga -->
<div class="modal fade" id="modalEditHarga" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <form id="formEditHarga" method="POST">
        <div class="modal-header">
          <h4 class="modal-title">Edit Harga Produk</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

          <input type="hidden" name="PdANo" id="PdANo">
          <div class="form-group">
            <label>NO Transaksi</label>
            <input type="text" id="blano_mdl" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label>SEQ</label>
            <input type="text" id="DBLSeq" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label>Produk</label>
            <input type="text" id="ProductName" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label>Qty</label>
            <input type="text" id="qtypo" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label>Harga Sebelum</label>
            <input type="text" id="OldPrice" class="form-control" readonly>
          </div>

          <div class="form-group">
            <label>Harga Edit</label>
            <input type="text" name="NewPrice" id="NewPrice" class="form-control currency text-right" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type='text/javascript'>
  var site = "<?php echo site_url();?>";
  var local = "en-US";

  $(document).ready(function(){
    function hitungTotal(){
      let qty = parseFloat($('#DBLQty_add').val()) || 0;
      let harga = parseFloat($('#DBLHarga_add').val()) || 0;
      $('#DBLTotNet').val(qty * harga);
    }

    $('#DBLQty_add, #DBLHarga_add').keyup(hitungTotal);
    $('#saveItem').click(function(){
      $.ajax({
        url: "<?= site_url('blrefbm/save_item_detbl') ?>",
        type: "POST",
        data: {
          BLANo: $('#BLANo').val(),
          PdANo: $('[name="PdANo_add"]').val(),
          PdSeri: $('[name="PdSeri_add"]').val(),
          DBLQty: $('#DBLQty_add').val(),
          DBLHarga: $('#DBLHarga_add').val(),
          DBLTotNet: $('#DBLTotNet').val(),
          GdANo: $('[name="GdANo"]').val(),
          GdKd: $('[name="GdKd"]').val(),
          POANo: $("#POANo").val(),
        },
        dataType: "json",
        success: function(res){
          if(res.status){
            showMsg("Informasi","Berhasil simpan!");
            $('#modalItem').modal('hide');
            tampil_pd();
          } else {
            showMsg("Peringatan","Gagal!");
          }
        },
        error: function(xhr){
          console.log(xhr.responseText);
          showMsg("Peringatan","Error!");
        }
      });
    });


  });

  $('#modalItem #namaproduk').autocomplete({
    serviceUrl: site+'autocomplete/cari_produk',
    autoSelectFirst:true,
    width: '1030px',
    onSelect: function (data){
      $('#PdANo_add').val(''+data.id);
      $('#namaproduk').val(''+data.nama);
    }
  });

  function edit_qty(btn) {
    let pdano = btn.data("pdano");
    let seri = btn.data("seri");
    let ProductName = btn.data("pdnm");
    let DBLSeq = btn.data("seq");
    let BLANo = $("#BLANo").val();
    let GdANo = $("#GdANo").val();
    console.log(BLANo);

    $.ajax({
      url: "<?php echo site_url('blrefbm/get_produk_detail'); ?>",
      type: "POST",
      data: { PdANo: pdano, BLANo: BLANo, DBLSeq: DBLSeq },
      dataType: "json",
      success: function(res){
        if(res.status){
          $("#modalEdiitem").modal("show");
          $("#modalEdiitem #PdANo_").val(pdano);
          $("#modalEdiitem #ProductName").val(ProductName);
          $("#modalEdiitem #OldPrice").val(res.data.DBLHarga);
          $("#modalEdiitem #qtypo").val(res.data.DBLQty);
          $("#modalEdiitem #DBLSeq_").val(DBLSeq);
          $("#modalEdiitem #blano_edit").val(BLANo);
          $("#modalEdiitem #seri").val(seri);

        } else {
          alert("Produk tidak ditemukan!");
        }
      }
    });

  }

  $("#formEditqty").on("submit", function(e){
    e.preventDefault();

    $.ajax({
      url: "<?php echo site_url('blrefbm/update_item_bl'); ?>",
      type: "POST",
      dataType: "json",
      data: {
        PdANo: $("#modalEdiitem #PdANo_").val(),
        poano: $("#POANo").val(),
        blano: $("#BLANo").val(),
        DBLQty: $("#modalEdiitem #Newqty").val(),
        DBLQty_old: $("#modalEdiitem #qtypo").val(),
        DBLSeq: $("#modalEdiitem #DBLSeq_").val(),
        GdANo: $("#GdANo").val(),
        seri: $("#modalEdiitem #seri").val(),
      },
      success: function(res){
        console.log(res);
        if (res.status) {
          $("#modalEdiitem").modal("hide");
          showMsg('Informasi', 'Harga berhasil diperbarui');
          tampil_pd();
        } else {
          showMsg('Error', "Gagal update harga: " + (res.message ?? 'Tidak diketahui'));
        }
      },
      error: function(xhr, status, error){
        console.log(xhr.responseText);
        showMsg('Error', 'Terjadi kesalahan sistem: ' + error);
      },
      complete: function(){
        console.log("Request update harga selesai");
      }
    });

  });

  function edit_harga(btn) {
    let pdano = btn.data("pdano");
    let ProductName = btn.data("pdnm");
    let DBLSeq = btn.data("seq");
    let BLANo = $("#BLANo").val();

    $.ajax({
      url: "<?php echo site_url('blrefbm/get_produk_detail'); ?>",
      type: "POST",
      data: { PdANo: pdano, BLANo: BLANo, DBLSeq: DBLSeq },
      dataType: "json",
      success: function(res){
        if(res.status){
          $("#modalEditHarga").modal("show");
          $("#modalEditHarga #PdANo").val(pdano);
          $("#modalEditHarga #ProductName").val(ProductName);
          $("#modalEditHarga #OldPrice").val(res.data.DBLHarga);
          $("#modalEditHarga #qtypo").val(res.data.DBLQty);
          $("#modalEditHarga #DBLSeq").val(DBLSeq);
          $("#blano_mdl").val($("#BLANo").val());

        } else {
          alert("Produk tidak ditemukan!");
        }
      }
    });
  }

  $("#formEditHarga").on("submit", function(e){
    e.preventDefault();

    $.ajax({
      url: "<?php echo site_url('blrefbm/update_harga_po'); ?>",
      type: "POST",
      dataType: "json",
      data: {
        PdANo: $("#modalEditHarga #PdANo").val(),
        poano: $("#POANo").val(),
        blano: $("#BLANo").val(),
        harga: $("#NewPrice").val(),
        DBLQty: $("#modalEditHarga #qtypo").val(),
        DBLSeq: $("#modalEditHarga #DBLSeq").val(),
        
      },
      success: function(res){
        if (res.status) {
          $("#modalEditHarga").modal("hide");
          showMsg('Informasi', 'Harga berhasil diperbarui');
          tampil_pd();
        } else {
          showMsg('Error', "Gagal update harga: " + (res.message ?? 'Tidak diketahui'));
        }
      },
      error: function(xhr, status, error){
    // xhr.responseText bisa dipakai untuk debug
    console.error("AJAX Error:", status, error, xhr.responseText);
    showMsg('Error', 'Terjadi kesalahan sistem: ' + error);
  },
  complete: function(){
    console.log("Request update harga selesai");
  }
});

  });


  tampil_pd();
  function tampil_pd() {
    BLANo = $('#BLANo').val();
    if (BLANo!="") {
      $.ajax({
        url: site+"blrefbm/get_produk/read",
        type: "post",
        data: {'BLANo':BLANo}
      })
      .done(function (data){
        $("#tbl_produk tbody").html(data);
        hitung_total();

      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }

  function hitung_total(){
    data = $("#tbl_produk tr td.tot");
    jml = 0;
    for (var i = 0; i < data.length; i++) {
      jml += parseFloat($(data[i]).text().replace(/[^0-9-.]/g,''));
    }
    $("#total").val(jml.toLocaleString(local, {minimumFractionDigits:2}));
  }
</script>
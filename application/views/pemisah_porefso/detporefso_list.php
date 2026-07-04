<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Pemisah Performa PO Referensi SO
    </h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"><a>Data PO Ref. SO</a></li>
    </ol>
  </section>

  <section class="content" style="margin-top: 0">
    <div class="action-container" style="margin-top: 8px; width: auto; padding-top: 200px;">
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()"><i class="fa fa-check "></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()"><i class="fa fa-times "></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <form id="frm" method="POST" action="<?php echo site_url('porefso/create_action') ?>">
        <div class="box box-primary">
          <div class="box-header">
            <input type="hidden" name="btn" value="<?php echo $button ?>">
            <input type="hidden" id="idtmp">
          </div>
          <div class="box-body form-horizontal">
            <div class="form-group col-sm-6">
              <label class="col-sm-3 control-label text-left">Po Ref. SO #</label>
              <div class="col-sm-9">
                <div class="input-group">
                  <div class="input-group-btn">
                    <button onclick="refporefso()" type="button" class="btn btn-info btn-sm"><i class="fa fa-search"></i></button>
                  </div>
                  <input type="text" autocomplete="off" class="form-control input-sm" name="PSANo" readonly id="PSANo" />
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("porefso?q=") ?>'+$('#PSANo').val().replace('/','_'),'_blank');" class="btn btn-default btn-sm" title="Link SO / Sales Order"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group col-sm-6">
              <label class="col-sm-offset-6 col-sm-3 control-label text-left">Tanggal</label>
              <div class="col-sm-3">
                <input type="text" class="form-control input-sm date" readonly name="po_tgl" id="po_tgl" placeholder="Tanggal" value="<?php echo $POTgl ?>" />
              </div>
            </div>

            <div class="form-group col-sm-6">
              <div class="col-sm-6">
                <label class="col-sm-6 control-label text-left">Supplier</label>
                <div class="col-sm-6">
                  <input type="text" readonly class="form-control input-sm input-sm required" required name="SpANo" id="SpANo" placeholder="ID Supplier" value="<?php echo $SpANo ?>" autocomplete="off">
                </div>
              </div>
              <div class="col-sm-6">
                <div class="input-group">
                  <input required type="text" readonly class="form-control input-sm input-sm required" name="SpNm" id="SpNm" placeholder="Nama Supplier" value="<?php echo $SpNm ?>">
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier?q=") ?>'+$('#SpANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
            </div>

            <div class="form-group col-sm-6">
              <label class="col-sm-offset-6 col-sm-3 control-label text-left">.</label>
              <div class="col-sm-3">
                <input type="text" readonly class="form-control input-sm sts" name="po_konsy" id="po_konsy" value="<?php echo $status_bl ?>">
              </div>
            </div>

            <div class="nav-tabs-custom" id="po_tab">
              <ul class="nav nav-tabs">
                <li class=""><a href="#tab0" data-toggle="tab" aria-expanded="false">Informasi Ref. SO</a></li>
                <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
                <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
              </ul>
              <div class="tab-content">
                <!-- /.tab-pane -->
                <div class="tab-pane" id="tab0">
                  <legend>Informasi Referensi SO</legend>
                  <div class="form-horizontal">
                    <div class="form-group">
                      <label class="control-label col-sm-1 text-left">Tanggal SO</label>
                      <div class="col-sm-3">
                        <input readonly type="text" readonly name="tgl_so" id="tgl_so" class="form-control input-sm" value="<?php echo $SOTgl;?>">
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="control-label col-sm-1 text-left">Customer</label>
                      <div class="col-sm-5">
                        <div class="input-group" style="width:100%">
                          <div class="input-group-btn" style="width:20%">
                            <input readonly type="text" name="csno" id="csno" class="form-control input-sm" value="<?php echo $csno;?>">
                          </div>
                          <input readonly type="text" name="csnm" id="csnm" class="form-control input-sm" value="<?php echo $csnm;?>">
                          <div class="input-group-btn">
                            <button type="button" onclick="javascript:window.open('<?php echo site_url("konsumen") ?>?q='+$('#csno').val(),'_blank');" class="btn btn-default btn-sm" title="Link Customer"><i class="fa fa-link"></i></button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="control-label col-sm-1 text-left">Alamat</label>
                      <div class="col-sm-5">
                        <textarea readonly class="form-control input-sm" name="so_alamat" id="so_alamat" rows="3"><?php echo $SOAlmt ?></textarea>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="control-label col-sm-1 text-left">Keterangan</label>
                      <div class="col-sm-5">
                        <textarea readonly class="form-control input-sm" name="so_ket" id="so_ket" rows="3"><?php echo $SOKet ?></textarea>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="tab-pane" id="tab1">
                  <legend>Keterangan PO</legend>
                  <div class="form-group">
                    <label class="checkbox-inline"><input disabled type="checkbox" name="memo" id="memo"  value="1" <?php echo $POstMemo=="Y"?"checked":"" ?> /> Memo</label>
                    <label class="checkbox-inline"><input disabled type="checkbox" name="pajangan" id="pajangan"  value="1" <?php echo $POstPj=="Y"?"checked":"" ?> /> Pajangan</label>
                    <label class="checkbox-inline form-inline">
                      <input disabled type="checkbox" readonly name="booking" id="booking" value="1" <?php echo ($POBookTgl!="" && $POBookTgl!="//")?"checked":"" ?> style="margin-top:12px;"> 
                      Booking: <input type="text" <?php echo ($POBookTgl!="" && $POBookTgl!="//")?"":"disabled" ?> name="po_book_tgl" id="book_tgl" class="form-control input-sm date" placeholder="Tanggal Booking" value="<?php echo $POBookTgl!='//'?$POBookTgl:"" ?>">
                    </label>
                  </div>
                  <div class="form-group">
                    <div class="col-sm-2">
                      <label class="control-label">ID Sales</label>
                      <input type="text" readonly class="form-control input-sm" name="SaANo" id="SaANo" value="<?php echo $SaANo ?>" />
                    </div>
                    <div class="col-sm-7">
                      <label class="control-label">Nama Sales</label>
                      <div class="input-group">
                        <input type="text" readonly class="form-control input-sm" name="SaNm" id="SaNm" value="<?php echo $SaNm ?>">
                        <div class="input-group-btn">
                          <button type="button" onclick="javascript:window.open('<?php echo site_url("sales") ?>?q='+$('#SaANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Sales"><i class="fa fa-link"></i></button>
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-3" style="height:56px;"></div>
                  </div>

                  <div class="form-group">
                   <label class="control-label">Alamat</label>
                   <textarea class="form-control input-sm" readonly name="po_alamat" required id="csalamat" rows="3"><?php echo $POAlmt ?></textarea>
                 </div>
                 <div class="form-group">
                  <label class="control-label">Keterangan</label>
                  <textarea class="form-control input-sm" readonly name="po_ket" id="po_ket" required rows="3"><?php echo $POKet ?></textarea>

                </div>
                <div class="form-group">
                  <label class="control-label">Sopir</label>
                  <input type="text" class="form-control input-sm" readonly name="po_sopir" id="po_sopir"  value="<?php echo $POSopir ?>" />
                </div>
              </div>
              <!-- /.tab-pane -->
              <div class="tab-pane active form-horizontal" id="tab2">
                <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>
 
              <div class="table-responsive">
                <table class="table table-bordered " id="tbl_produk">
                  <thead>
                    <tr>
                      <th class="text-center">No.</th>
                      <th class="text-center">.</th>
                      <th class="text-center">Kode Produk</th>
                      <th class="text-center">Nama Produk</th>
                      <th class="text-center">Merk</th>
                      <th class="text-center">Satuan</th>
                      <th class="text-center">Seri</th>
                      <th class="text-center">PO Awal</th>
                      <th class="text-center">PO Baru</th>
                      <th class="text-center">SJ</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>

            </div>
          </div> <!-- konten -->
        </div>

      </div>
      <div class="box-footer">
      </div>
    </div>
  </form>

</div>
</section>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type="text/javascript">
  function tampil_pd() {
    PSANo = $('#PSANo').val();
    $.ajax({
      url: site+"pemisah_porefso/get_produk_po",
      type: "post",
      data: {'PSANo':PSANo}
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function refporefso() {
    $("#modal_cari_ps").modal('show');
  }

  function batal() {
    $("#PSANo").val("");
    $("#tbl_produk tbody").html("");
    $('#SpNm').val("");
    $('#SpANo').val("");
    $('#po_konsy').val("");
  }

  function pilih_ps(tr){
    td = $(tr).find('td');
    $('#PSANo').val($(td[4]).text());
    $('#SpANo').val($(td[5]).text());
    $('#SpNm').val($(td[6]).text());
    $('#po_konsy').val($(td[14]).text());
    tampil_pd();
  }

  function valid() {
    //cek validasi qty po
    tr = $("#tbl_produk tbody>tr");
    if (tr.length<=0) {
      showMsg("Peringatan","Mohon masukan Referensi PO terlebih dahulu");
      return false;
    }
    kosong_semua = true;
    for(i=0; i<tr.length; i++){
      td = $(tr[i]).find('td');
      qty_lama = parseFloat($(td[7]).text().trim());
      qty_baru = parseFloat($(tr[i]).find('.qtypobaru').val());
      qty_lama = isNaN(qty_lama)?0:qty_lama;
      qty_baru = isNaN(qty_baru)?0:qty_baru;
      if (qty_baru>qty_lama) {
        showMsg("Peringatan","QTY PO Baru tidak boleh lebih besar dari QTY PO Lama");
        return false;
      }
      if (qty_baru>0) {
        kosong_semua = false;
      }
    }
    if (kosong_semua) {
      showMsg("Peringatan","QTY PO Baru tidak boleh kosong");
      return false;
    }
    return true;
  }

  function simpan() {
    if (valid()) {
      form = $('#frm');
      inp = $(form).find('input,textarea,select');
      var dtpost = {};
      for (var i = 0; i < inp.length; i++) {
        dtpost[$(inp[i]).attr('name')] = $(inp[i]).val();
        if ($(inp[i]).attr('type')=="radio") {
          dtpost[$(inp[i]).attr('name')] = $('input[name='+$(inp[i]).attr('name')+']:checked').val();
        }
      }
      $.ajax({
        url: site+"pemisah_porefso/simpan",
        type: "post",
        data: dtpost,
      })
      .done(function (data){
        dt = data.split(":");
        if (dt[0].trim() == "SUKSES") {
          aksi = function() {
            batal();
          }
          showMsg("Informasi","PO Baru sudah tersimpan dengan nomor "+dt[1],aksi);
        } else {
          showMsg("Peringatan",data);
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
        showMsg("Peringatan",jqXHR.responseText);
      });
    }
  }
</script>
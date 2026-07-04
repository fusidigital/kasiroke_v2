 <style type="text/css">
   *:fullscreen
   *:-ms-fullscreen,
   *:-webkit-full-screen,
   *:-moz-full-screen {
     overflow: auto !important;
   }
 </style>
 <form action="<?php echo $action; ?>" method="post">
  <div id="content" class="content-wrapper" style="background: #dde2e2;">
    <section class="content-header">
      <h1 class="pull-left"><?php echo date('d/m/Y') ?></h1>
      <h1>POINT OF SALES</h1>
    </section>
    <section class="content">
      <div class="box box-danger">
        <div class="box-header" style="padding: 0; margin: 0; height: 6px;">
        </div>
        <div class="box-body">
          <div class="col-sm-6">
            <div class="form-group" style="margin-bottom: 3px;">
              <span class="pull-left visible-md visible-lg" style="color: #fff; height: 81px; padding: 16px 10px; font-size: 25px; position: absolute;">Rp</span>
              <input type="text" name="SOValue" id="SOValue" class="form-control input-lg bg-black currency text-right" value="0" readonly tabindex="-1" style="min-height: 83px; font-size: 56px">
            </div>
            <div class="panel panel-warning">
              <div class="panel-body" style="padding: 5px;">
                <div class="col-sm-3">
                  ESC - Tutup Menu<br>
                  F1 - Daftar Produk<br>
                </div>
                <div class="col-sm-3">
                  F2 - Pembayaran<br>
                  F4 - Cetak Ulang<br>
                </div>
                <div class="col-sm-3">
                  F9 - Set Sales<br>
                  F10 - Set Member<br>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 form-horizontal">
            <div class="form-group">
              <input maxlength="11" autofocus placeholder="Scan/Input keranjang" type="text" name="refsq" id="refsq" class="bg-black form-control input-lg">
            </div>
            <div class="form-group">
              <label class="control-label col-sm-3 text-left">Sales (F9)</label>
              <div class="col-sm-9">
                <div class="input-group">
                  <div class="input-group-btn" style="min-width: 130px">
                    <input type="text" name="sano" class="form-control input-sm" id="sano" value="000001" readonly tabindex="-1">
                  </div>
                  <input type="text" name="sanm" class="form-control input-sm" id="sanm" value="SALES CONSULTAN" readonly tabindex="-1">
                  <input type="hidden" name="SOANo" id="SOANo" value="" />
                </div>
              </div>
            </div>

            <div class="form-group">
              <label class="control-label col-sm-3 text-left">Member (F10)</label>
              <div class="col-sm-9">
                <div class="input-group">
                  <div class="input-group-btn" style="min-width: 130px">
                    <input type="text" id="mbno" name="mbno" class="form-control input-sm" value="0000437" readonly tabindex="-1">
                  </div>
                  <input type="text" id="mbnm" name="mbnm" class="form-control input-sm" value="UMUM" readonly tabindex="-1">
                </div>
              </div>
            </div>

            <div class="form-group">
              <label class="control-label col-sm-3 text-left">Produk</label>
              <div class="col-sm-9">
                <div class="input-group">
                  <div class="input-group-btn" style="min-width: 130px">
                    <input type="text" name="pdano" class="form-control input-sm" id="pdano" tabindex="1">
                  </div>
                  <input type="text" name="pdnm" class="form-control input-sm" id="pdnm" readonly tabindex="-1">
                </div>
              </div>
            </div>
            <input type="hidden" name="pricelist" id="pricelist" value="0">
            <input type="hidden" name="hjkmin" id="hjkmin" value="0">
            <input type="hidden" name="hpp" id="hpp" value="0">
            <input type="hidden" name="pdfml" id="pdfml" value="N">
            <input type="hidden" name="inseq" id="inseq" value="0">
            <input type="hidden" name="SOTgl" id="SOTgl" value="<?php echo date('d/m/Y') ?>">

            <div class="form-group">  
              <div class="col-sm-offset-3 col-sm-9">
                <div class="input-group">
                  <div class="input-group-btn" style="min-width: 130px">
                    <input type="text" name="mrnm" class="form-control input-sm" id="mrnm" readonly tabindex="-1">
                  </div>
                  <input type="text" name="ket" class="form-control input-sm" id="pdket" readonly tabindex="-1">
                </div>
              </div>
            </div>
          </div>

          <div class="col-sm-9">
            <table class="table table-bordered table-hover" id="tbl_pos">
              <thead>
                <tr>
                  <th class="text-center">#</th>
                  <th class="text-center">Kode</th>
                  <th class="text-center">Nama Produk</th>
                  <th class="text-center">Merk</th>
                  <th class="text-center">Satuan</th>
                  <th class="text-center">Harga</th>
                  <th class="text-center">Qty</th>
                  <th class="text-center">Total</th>
                  <th class="text-center">PM</th>
                </tr>
              </thead>
              <tbody>

              </tbody>
            </table>
          </div>
          <input type="hidden" name="pdseri" id="pdseri" value="">
          <div class="col-sm-3 form-horizontal">
            <div class="form-group">
              <label class="control-label col-sm-2">Harga: </label>
              <div class="col-sm-10 ">
                <input type="text" name="pdharga" class="form-control input-sm currency text-right" id="hrgnet" readonly tabindex="-1">
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-sm-2">Qty: </label>
              <div class="col-sm-10 ">
                <div class="input-group">
                  <input type="number" name="soqty" id="qty" class="form-control input-sm" value="1" min="1" tabindex="2" onkeyup="hitung();"> 
                  <div class="input-group-btn" style="min-width: 150px"  >
                    <input type="text" name="pdsat" id="pdsat" class="form-control input-sm" readonly tabindex="-1">
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-sm-2">Total: </label>
              <div class="col-sm-10 ">
                <input type="text" name="subtotal" class="form-control input-sm currency text-right" id="subtotal" readonly tabindex="-1">
              </div>
            </div>
          </div>
        </div>
        <div class="box-footer">
          <b>Gudang : STORE</b> | <b>Kasir : <?php echo $this->session->userdata('username'); ?></b> |
          <b>IP : <?php echo $this->input->ip_address(); ?></b>
        </div>
      </div>
    </section>
  </div>

  <div class="modal fade bs-example-modal-lg" id="modalproduk" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Cari Produk </h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <div class="input-group">
              <input type="text" name="cari" class="form-control input-sm" id="key_produk">
              <div class="input-group-btn">
                <button type="button" class="btn btn-default btn-sm" onclick="cari_produk()"><i class="fa fa-search fa-fw"></i></button>
              </div>
            </div>
          </div>
          <table class="table table-bordered table-hover table-cari" id="tcari_produk">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Nama Produk</th>
                <th>Merk</th>
                <th>Harga</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Kode</td>
                <td>Nama Produk</td>
                <td>Merk</td>
                <td>Harga</td>
              </tr>
            </tbody>
          </table>
          <p class="text-right">
            <button type="button" class="btn btn-success" data-dismiss="modal">Tutup</button>
          </p>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade bs-example-modal-sm" id="modalerror" tabindex="-1" role="dialog" >
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content modal-warning">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title"><i class="fa fa-warning fa-fw"></i> Peringatan! </h4>
        </div>
        <div class="modal-body">
          <p style="font-size: 20px"><span class="isi_pesan"></span></p>
          <p class="text-right">
            <button type="button" id="btn_modalerror" class="btn btn-danger btn-sm" data-dismiss="modal" >OK</button>
          </p>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade bs-example-modal-md" id="modalsales" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Cari Sales </h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <div class="input-group">
              <input type="text" name="cari" class="form-control input-sm" id="key_sales">
              <div class="input-group-btn">
                <button type="button" class="btn btn-default btn-sm" onclick="cari_sales()"><i class="fa fa-search fa-fw"></i></button>
              </div>
            </div>
          </div>
          <table class="table table-bordered table-hover table-cari" id="tcari_sales">

          </table>
          <p class="text-right">
            <button type="button" class="btn btn-success" data-dismiss="modal">Tutup</button>
          </p>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade bs-example-modal-lg" id="modalmember" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Cari Member </h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <div class="input-group">
              <input type="text" name="cari" class="form-control input-sm" id="key_member">
              <div class="input-group-btn">
                <button type="button" class="btn btn-default btn-sm" onclick="cari_member()"><i class="fa fa-search fa-fw"></i></button>
              </div>
            </div>
          </div>
          <table class="table table-bordered table-hover table-cari" id="tcari_member">

          </table>
          <p class="text-right">
            <button type="button" class="btn btn-success" data-dismiss="modal">Tutup</button>
          </p>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade bs-example-modal-lg" id="modalbayar" role="dialog" aria-labelledby="konfirmHapus">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Pembayaran</h4>
        </div>
        <div class="modal-body">
          <div class="col-sm-12 bg-gray text-left" style="padding: 5px;margin-bottom: 5px;">
            <div class="col-sm-6">
             <button type="button" id="btn_edit_byr" class="btn btn-sm btn-default" onclick="bayar_edit()" title="Edit Pembayaran"><i class="fa fa-pencil "></i></button>
             <button type="button" id="btn_simpan_byr" class="btn btn-sm btn-info" onclick="simpan_bayarso()" title="Simpan Bayar"><i class="fa fa-check "></i></button>
             <button type="button" id="btn_close_byr" class="btn btn-sm btn-danger" onclick="bayar_close()" title="Batal"><i class="fa fa-close "></i></button>
           </div>
           <div class="col-sm-6">
            <span id="msgbyr" class="red" style="font-weight: 600;font-size: 20px;"></span>
          </div>
        </div> 
        <div class="col-sm-4 form-horizontal">
          <input  type="hidden" class="form-control input-sm required" name="no_pem" id="no_pem" />
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Tipe</label>
            <div class="col-sm-9">
              <select autofocus="true" onKeydown="Javascript: if (event.keyCode==13) $('#bayar_rp').focus();" class="form-control input-sm required" name="tipe" id="tipe" onchange="set_ref($(this).val())">
                <?php foreach ($data_tipebyr as $dtp): ?>
                  <option value="<?php echo $dtp->TBANo ?>" data-jns="<?php echo $dtp->TBJenis ?>"><?php echo $dtp->TBKd ?></option>
                <?php endforeach ?>
              </select>
            </div>
          </div>
          <div class="form-group">
            <style type="text/css">
              .select-editable {
                position: relative;
                width: 100%;
                height: 26px;
              }
              .select-editable select {
                position: absolute;
                top: 0px;
                left: 0px;
                width: 100%;
              }
              .select-editable input {
                position: absolute;
                top: 0px;
                left: 0px;
                width: calc(100% - 20px);
                border-right: none;
              }
              .select-editable select:focus, .select-editable input:focus {
               outline:none;
             }
           </style>
           <label class="col-sm-3 control-label text-left">Bank</label>
           <div class="col-sm-9">
            <input type="hidden" name="id_bank" id="id_bank">
            <div class="select-editable">
              <select class="form-control input-sm" onchange="$('#bank').val($(this).val())" name="plhbank" id="plhbank">
                <?php foreach ($data_bank as $dtb): ?>
                  <option value="<?php echo $dtb->BSOBank ?>"><?php echo $dtb->BSOBank ?></option>
                <?php endforeach ?>
              </select>
              <input type="text" class="form-control input-sm" name="bank" id="bank" value="" />
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-3 control-label text-left">Ket.</label>
          <div class="col-sm-9">
            <input type="text" class="form-control input-sm" name="ket_byr" id="ket_byr" style="position: absolute; width: 233%" />
          </div>
        </div>
      </div>
      <div class="col-sm-4 form-horizontal">
        <div class="form-group">
          <label class="control-label col-sm-3 text-left">Ref.</label>
          <div class="col-sm-9">
            <div class="input-group" style="width: 100%">
              <input type="text" class="form-control input-sm required" onkeydown="cari_ref(event)" name="refgiro" id="refgiro"  autocomplete="off" />
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-4 form-horizontal">
        <div class="form-group">
          <label class="control-label col-sm-6">Terbayar Rp :</label>
          <div class="col-sm-6">
            <input readonly  type="text" class="form-control text-right currency input-sm bg-blue bold" name="terbayar" id="terbayar" value="0" />
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-sm-6">Sisa Rp :</label>
          <div class="col-sm-6">
            <input readonly type="text" class="form-control text-right currency input-sm bg-blue" name="sisa" id="sisa" value="0" />
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-sm-6">Kembali Rp :</label>
          <div class="col-sm-6">
            <input readonly type="text" class="form-control text-right currency input-sm bg-blue" name="totkembali" id="totkembali" value="0" />
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-sm-6">Pembulatan Kembalian :</label>
          <div class="col-sm-6">
            <input readonly type="text" class="form-control text-right currency input-sm bg-blue" name="pembulatan" id="pembulatan" />
          </div>
        </div>
      </div>

      <div class="col-sm-4 form-horizontal">
        <div class="form-group">
          <label class="col-sm-3 control-label text-left">Bayar</label>
          <div class="col-sm-9">
            <input type="text" onkeyup="hitung_totbyr()" onchange="hitung_totbyr()" class="form-control text-right input-lg currency bayarok" name="bayar_rp" id="bayar_rp" value="0" />
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-3 control-label text-left">Biaya</label>
          <div class="col-sm-9">
            <div class="input-group">
              <input onclick="hitung_biaya()" onkeyup="hitung_biaya()" type="text" class="form-control input-sm" name="biaya" id="biaya" style="max-width: 80px;" value="0" />
              <span class="input-group-addon">% = Rp</span>
              <input disabled type="text" class="form-control input-sm text-right currency" name="biayarp" id="biayarp"  value="0" />
            </div>
          </div>
        </div>
      </div>

      <div class="col-sm-4 form-horizontal">
        <div class="form-group">
          <label class="col-sm-3 control-label text-left">Kembali</label>
          <div class="col-sm-9">
            <input disabled type="text" class="form-control text-right input-sm currency" name="kembali" id="kembali" />
          </div>
        </div>
      </div>

      <div class="table-responsive" style="margin-top:15px;">
        <table class="table table-bordered" id="table_bayarso">
          <thead>
            <tr id="grad">
              <th class="text-center">Tanggal</th>
              <th class="text-center">Tipe</th>
              <th class="text-center">Ref.No</th>
              <th class="text-center">Bank</th>
              <th class="text-center">Keterangan</th>
              <th class="text-center">Bayar</th>
              <th class="text-center">Kembali</th>
              <th class="text-center">Biaya (%)</th>
              <th class="text-center">Biaya (Rp)</th>
              <th class="text-center">TOTAL</th>
            </tr>
          </thead>
          <tbody>

          </tbody>
        </table>
      </div>
    </div>
    <div class="modal-footer" style="text-align: center;">
      <button type="button" class="btn btn-danger" id="btnsimpanall" onclick="simpanall()"> Selesai !</button>
    </div>

  </div>
</div>
</div>
</form>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type="text/javascript">
  var uid_ = "<?php echo substr($this->session->userdata('user_id'), strlen($this->session->userdata('user_id'))-2,strlen($this->session->userdata('user_id'))); ?>";
  var id_ = uid_+Math.floor(Date.now());

  function jsontoTable(myList, selector) {
    var columns = addAllColumnHeaders(myList, selector);
    for (var i = 0; i < myList.length; i++) {
      var row$ = $('<tr/>');
      for (var colIndex = 0; colIndex < columns.length; colIndex++) {
        var cellValue = myList[i][columns[colIndex]];
        if (cellValue == null) cellValue = "";
        row$.append($('<td/>').html(cellValue));
      }
      $(selector).append(row$);
    }
  }

  function addAllColumnHeaders(myList, selector) {
    var columnSet = [];
    var headerTr$ = $('<tr/>');
    for (var i = 0; i < myList.length; i++) {
      var rowHash = myList[i];
      for (var key in rowHash) {
        if ($.inArray(key, columnSet) == -1) {
          columnSet.push(key);
          headerTr$.append($('<th/>').html(key));
        }
      }
    }
    head = $('<thead/>').append(headerTr$);
    $(selector).append(head);
    return columnSet;
  }
</script>

<script type='text/javascript'>
  var site = "<?php echo base_url() ?>";
  var locale = "en-US";
  var formHasChanged = false;
  var submitted = false;
  $(document).on('change', 'form input, form select, form textarea', function (e) {
    formHasChanged = true;
  });

  $(document).ready(function () {
    uppercase();
    $("#pdano").focus();
    $("header").hide();
    $("#content").css("margin-top",'-40px');

    $(window).keydown(function(e){
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName !="button" ){
          e.preventDefault();
          return false;
        }
      }
    });

    window.onbeforeunload = function (e) {
      if (formHasChanged && !submitted) {
        var message = "You have not saved your changes.", e = e || window.event;
        if (e) {
          e.returnValue = message;
        }
        return message;
      }
    }
    $("form").submit(function() {
      submitted = true;
    });
    $('input.currency').change(function(event) {
      if(event.which >= 37 && event.which <= 40) return;
      $(this).val(function(index, value) {
        if (value=='') {return '0';}
        else
          return parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDigits: 2});
      });
    });
  });

  function valid_tbl() {
    inp = $('#tbl_pos tbody>tr');
    vldpd = false;
    if (inp.length>0) {vldpd = true;}
    if (!vldpd) {
      event.preventDefault();
      showMsg("Peringatan","Silahkan tambahkan minimal 1 produk");
    }
    return vldpd;
  }

  var prevent_key = [40,38];+
  $(document).keydown(function(key) {
    if (key.keyCode==40) { //down
      max = tabel_active($('table.table-cari'));
      if (tri<max-1) {
        tri++;
      }
    } else if(key.keyCode==38){ //up
      tabel_active($('table.table-cari'));
      if (tri>0) {
        tri--;
      }
    }

    //tombol enter
    if (key.keyCode==13) {
      tbl = null;
      table = $('table.table-cari');
      for (var i = 0; i < table.length; i++) {
        if ($(table[i]).is(':hidden')==false) {
          tbl = table[i];
        }
      }
      if (tbl!=null) {
        tr = $(tbl).find('tr.bg-success')[0];  
        $(tr).click();
      }
      if ($('#modalerror').is(':hidden')==false) {
        $('#modalerror').modal('hide');
        $('.modal-backdrop').remove();
        $('body').removeAttr('style');
        $('#pdano').focus();
      }
    }

    // Shortcut F
    if (key.keyCode==112) { //F1
      $('#modalproduk').modal('show');
      key.preventDefault();
      cari_produk();
      tri = 0;
    } else if(key.keyCode==113) { //F2
      if (valid_tbl()) {
        $('#modalbayar').modal('show');
        key.preventDefault();
        $('#tipe').focus();
        $("#tipe").val("0002");
        tri = 0;
      }
    } else if(key.keyCode==115) { //F4
      cetak_struk_kecil()
    } else if (key.keyCode==120) { //F9
      $('#modalsales').modal('show');
      key.preventDefault();
      cari_sales();
      tri = 0;
    } else if (key.keyCode==121) { //F10
      $('#modalmember').modal('show');
      key.preventDefault();
      cari_member();
      tri = 0;
    } else if(key.keyCode==27) { //esc
      window.location.href="<?php echo base_url(); ?>";
    }
  });

  $('#modalproduk').on('shown.bs.modal', function () {
    $("#key_produk").focus();
  });  
  $('#modalsales').on('shown.bs.modal', function () {
    $("#key_sales").focus();
  }); 
  $('#modalmember').on('shown.bs.modal', function () {
    $("#key_member").focus();
  }); 

  var tri = 0;
  function tabel_active(table) {
    tbl = null;
    for (var i = 0; i < table.length; i++) {
      if ($(table[i]).is(':hidden')==false) {
        tbl = table[i];
        tr = $(tbl).find('tbody>tr');
        $(tr).removeClass("bg-success");
        $(tr[tri]).addClass("bg-success");
      }
    }
    return $(tbl).find('tbody>tr').length;
  }

  $("#key_produk").keyup(function(key) {
    inp = String.fromCharCode(key.keyCode);
    if (/[a-zA-Z0-9-_ ]/.test(inp) || key.keyCode==8 || key.keyCode==46 || key.keyCode==13) {
      cari_produk();
    }
  });

  $("#key_sales").keyup(function(key) {
    inp = String.fromCharCode(key.keyCode);
    if (/[a-zA-Z0-9-_ ]/.test(inp) || key.keyCode==8 || key.keyCode==46 || key.keyCode==13) {
      cari_sales();
    }
  });

  $("#key_member").keyup(function(key) {
    inp = String.fromCharCode(key.keyCode);
    if (/[a-zA-Z0-9-_ ]/.test(inp) || key.keyCode==8 || key.keyCode==46 || key.keyCode==13) {
      cari_member();
    }
  });

  function cari_sales(){
    key = $("#key_sales").val();
    $.ajax({
      url: site+"pos/cari_sales",
      type: "GET",
      data: {'keyword':key}
    })
    .done(function (data){
      tdata = JSON.parse(data);
      $("#tcari_sales").html("");
      jsontoTable(tdata,"#tcari_sales");
      //aksi pada saat row tabel diklik
      $("#tcari_sales tbody>tr").click(function() {
        id = $($(this).find("td")[0]).text();
        nm = $($(this).find("td")[1]).text();
        $("#sano").val(id);
        $("#sanm").val(nm);
        $('#modalsales').modal('hide');
      });
      tri = 0;
      tabel_active($('table.table-cari'));
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
    });
  }

  function cari_member(){
    key = $("#key_member").val();
    $.ajax({
      url: site+"pos/cari_member",
      type: "GET",
      data: {'keyword':key}
    })
    .done(function (data){
      tdata = JSON.parse(data);
      $("#tcari_member").html("");
      jsontoTable(tdata,"#tcari_member");
      //aksi pada saat row tabel diklik
      $("#tcari_member tbody>tr").click(function() {
        id = $($(this).find("td")[0]).text();
        nm = $($(this).find("td")[1]).text();
        $("#mbno").val(id);
        $("#mbnm").val(nm);
        $('#modalmember').modal('hide');
      });
      tri = 0;
      tabel_active($('table.table-cari'));
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
    });
  }

  function cari_produk(){
    key = $("#key_produk").val();
    $.ajax({
      url: site+"pos/cari_produk",
      type: "GET",
      data: {'keyword':key}
    })
    .done(function (data){
      tdata = JSON.parse(data);
      $("#tcari_produk").html("");
      jsontoTable(tdata,"#tcari_produk");
      //aksi pada saat row tabel diklik
      $("#tcari_produk tbody>tr").click(function() {
        id = $($(this).find("td")[0]).text();
        nm = $($(this).find("td")[1]).text();
        mr = $($(this).find("td")[2]).text();
        hrg = $($(this).find("td")[4]).text();
        sat = $($(this).find("td")[5]).text();
        pl = $($(this).find("td")[3]).text();
        $("#pdano").val(id);
        $("#pdnm").val(nm);
        $("#mrnm").val(mr);
        $("#hrgnet").val(hrg);
        $("#pricelist").val(pl);
        $("#pdsat").val(sat);
        $('#modalproduk').modal('hide');
        $('#pdano').focus();
        hitung();
        cekpromo();
      });
      tri = 0;
      tabel_active($('table.table-cari'));
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    });
  }
  function get_maxseq() {
    tr = $("#tbl_pos tbody tr");
    max = 0;
    for (var i = 0; i < tr.length; i++) {
      seq = parseFloat($(tr[i]).find(".seq").text());
      if (seq>max) {
        max = seq;
      }
    }
    return max;
  }

  $("#pdano").keydown(function(key) {
    if (key.keyCode==13) {
      $.ajax({
        url: site+"pos/get_produk",
        type: "GET",
        data: {'keyword':$(this).val()}
      })
      .done(function (data){
        tdata = JSON.parse(data);
        if (tdata.id=='') {
          show_error("Produk tidak ditemukan");
          $('#pdano').focus();
        } else if (tdata.lock=='Y') {
          show_error("Produk dengan kode <strong>"+tdata.id+"</strong> sudah dikunci");
          $('#pdano').focus();
        } else {
          $("#pdano").val(tdata.id);
          $('#pdfml').val(tdata.fml);
          $("#pdnm").val(tdata.nm);
          $("#mrnm").val(tdata.mr);
          $('#hpp').val(tdata.hpp);
          $('#hjkmin').val(tdata.hjkmin);
          $("#pricelist").val(tdata.pl);
          $("#hrgnet").val(tdata.hrg);
          $("#pdsat").val(tdata.sat);
          $('#inseq').val(get_maxseq() + 1);
          hitung();
          cekpromo();
          add_detail();
        }
        
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
      });
    } else if(key.keyCode==9) {//tab
      if ($(this).val()!='') {
        $.ajax({
          url: site+"pos/get_produk",
          type: "GET",
          data: {'keyword':$(this).val()}
        })
        .done(function (data){
          tdata = JSON.parse(data);
          if (tdata.id=='') {
            show_error("Produk tidak ditemukan");
            $('#pdano').focus();
          } else if (tdata.lock=='Y') {
            show_error("Produk dengan kode <strong>"+tdata.id+"</strong> sudah dikunci");
            $('#pdano').focus();
          } else {
            $("#pdano").val(tdata.id);
            $('#pdfml').val(tdata.fml);
            $("#pdnm").val(tdata.nm);
            $("#mrnm").val(tdata.mr);
            $("#hrgnet").val(tdata.hrg);
            $("#pdsat").val(tdata.sat);
            $('#hjkmin').val(tdata.hjkmin);
            $('#hpp').val(tdata.hpp);
            $('#inseq').val(get_maxseq() + 1);
            $('#qty').focus();
            cekpromo();
            hitung();
            
          }
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
        });
      } else {
        show_error("Harap masukan kode produk");
        $('#pdano').focus();
      }
    }
  });

  $('#qty').keydown(function(key) {
    if(key.keyCode==9){
      $('#pdano').focus();
    } else if(key.keyCode==13){
      add_detail();
    }
  });

  $('#qty').click(function(e) {
    $(this).focus();
    e.preventDefault();
  });

  function show_error(pesan) {
    $("#modalerror .isi_pesan").html(pesan);
    $("#modalerror").modal("show");
    $("#modalerror button.btn-danger").focus();
  }

  function valid() {
    pdano = $("#pdano").val();
    qty = parseFloat($("#qty").val());
    hrg = parseFloat($("#hrgnet").val().replace(/[^0-9-.]/g,''));
    qty = isNaN(qty)?0:qty;
    hrg = isNaN(hrg)?0:hrg;
    vld = true;
    if (pdano=='') {
      show_error("Harap isi Kode Produk terlebih dahulu");
      vld = false;
    } else if (qty<1) {
      show_error("QTY Pembelian Minimal 1");
      vld = false;
    } else if (hrg<1) {
      show_error("Harga Produk tidak boleh kosong");
      vld = false;
    }
    return vld;
  }
  var ket="i";
  var seq = 0;
  var seq_byr = 0;
  var ket_byr ="i";
  function cekpromo(){
    PdANo = $('#pdano').val();
    SOTgl = $('#SOTgl').val();
    merk = $('#mrnm').val();
    $.ajax({
      url: site+"produk/cekpromo_so/",
      type: "post",
      data: { 'member':'c', 'PdANo':PdANo, 'SOTgl':SOTgl  }
    })
    .done(function(data){
      var row = JSON.parse(data);
      if (row.ket.trim()!= "") {
        showMsg("Informasi",row.ket);
        $('#hrgnet').val(row.hrg.toLocaleString(locale, {minimumFractionDigits: 2}));      
      }
      hitung();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus +"\n" + jqXHR.responseText, errorThrown);
    });
  }
  function update_qty(pdano,qty_up) {
    tr = $('#tbl_pos>tbody>tr');
    up = false;
    for (var i = 0; i < tr.length; i++) {
      pd = $($(tr[i]).find('td')[1]).text();
      if (pd==pdano) {
        qty = parseFloat($($(tr[i]).find('td')[6]).text());
        qty = isNaN(qty)?0:qty;
        qty += qty_up;
        hrg = parseFloat($($(tr[i]).find('td')[5]).text().replace(/[^0-9-.]/g,''));
        hrg = isNaN(hrg)?0:hrg;
        tot = qty*hrg;
        $($(tr[i]).find('td')[6]).text(qty);
        $($(tr[i]).find('td')[7]).text(tot.toLocaleString(locale, {minimumFractionDigits: 2}));
        up = true;
        break;
      }
    }
    return up;
  }

  function add_detail() {
    $('.has-error').removeClass("has-error");
    PdANo = $('#pdano').val();
    pdnama = $('#pdnm').val();
    DSOQty = $('#qty').val();
    merk  = $('#mrnm').val();
    satuan = $("#pdsat").val();
    PdFml = $("#pdfml").val();
    hjknet = $('#hrgnet').val();
    hjkmin = $('#hjkmin').val();
    hpp = $('#hpp').val();
    subtotal = $("#subtotal").val();
    inseq = $("#inseq").val();
    pdseri = $("#pdseri").val();
    DSOQty = isNaN(parseFloat(DSOQty))?0:parseFloat(DSOQty);
    if(DSOQty<=0){
      act = function() {
        $('#qty').addClass("has-error");
        $('#qty').focus();
      }
      showMsg('Peringatan','QTY Produk belum diisi',act);
    } else{
      seq++;
      if (PdFml=="Y") {
        $.ajax({
          url: site+"pos/get_formula",
          type: "post",
          data: {'id':PdANo,'harga':hjknet,'seq':seq, 'inseq':inseq, 'qty':DSOQty}
        })
        .done(function (data){
          $("#tbl_pos tbody").append(data);
          reset_pd();
          hitung_total();
          hitung_bayar();
          urut_seq();
          seq = $("#tbl_pos tbody tr").length;
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ textStatus, errorThrown);
          console.log(jqXHR);
        });
      } else {
        tdo = '<tr>';
        td =  '<td class="text-center">'+seq+'</td>'+
        '<td class="text-center">'+PdANo+'</td>'+
        '<td>'+pdnama+'</td>'+
        '<td>'+merk+'</td>'+
        '<td class="text-center">'+satuan+'</td>'+
        '<td class="text-right">'+
        '<span class="hjk">'+hjknet+'</span>'+
        '<span class="hjkmin" style="display:none">'+hjkmin+'</span>'+
        '<span class="hbeli" style="display:none">'+hpp+'</span>'+
        '<span class="seq" style="display:none">'+seq+'</span>'+
        '<input type="hidden" class="inPdANo" name="inPdANo['+seq+']" value="'+PdANo+'">'+
        '<input type="hidden" class="inpdseri" name="pdseri['+seq+']" value="'+pdseri+'">'+
        '<input type="hidden" class="innett" name="innett['+seq+']" value="'+hjknet+'">'+
        '<input type="hidden" class="inhjkmin" name="inhjkmin['+seq+']" value="'+hjkmin+'">'+
        '<input type="hidden" class="inDSOQty" name="inDSOQty['+seq+']" value="'+DSOQty+'">'+
        '<input type="hidden" class="inhpp" name="inhpp['+seq+']" value="'+hpp+'">'+
        '<input type="hidden" class="inseq" name="inseq['+seq+']" value="'+inseq+'">'+
        '</td>'+
        '<td class="text-right">'+DSOQty+'</span></td>'+
        '<td class="text-right">'+subtotal+'</span></td>'+
        '<td>N</td>';
        tdc = '</tr>';
        if (ket=="i") {
          $("#tbl_pos tbody").append(tdo+td+tdc);
        } else if (ket=="u") {
          tr = $("#tbl_pos tbody tr.info");
          $(tr).html(td);
          ket ="i";
          $("#produk").removeAttr("disabled");
        }
        reset_pd();
        hitung_total();
        hitung_bayar();
        urut_seq();
      }
    }
  }

  function urut_seq() {
    tr = $("#tbl_pos tbody tr");
    for (var i = 0; i < tr.length; i++) {
      nmr = i+1;
      td = $(tr[i]).find("td");
      $(tr[i]).attr("onclick","edit_pdSO($(this),"+nmr+")");
      $(td[0]).html(nmr);
      $(tr[i]).find("input.inPdANo").attr("name","inPdANo["+nmr+"]");
      $(tr[i]).find("input.innett").attr("name","innett["+nmr+"]");
      $(tr[i]).find("input.inhjkmin").attr("name","inhjkmin["+nmr+"]");
      $(tr[i]).find("input.inDSOQty").attr("name","inDSOQty["+nmr+"]");
      $(tr[i]).find("input.inhpp").attr("name","inhpp["+nmr+"]");
      $(tr[i]).find("input.inseq").attr("name","inseq["+nmr+"]");
      $(tr[i]).find("input.pdseri").attr("name","pdseri["+nmr+"]");
    }
  }

  $('input').focus(function(){
    $(this).select();
  });

  function hitung() {
    qty = parseFloat($("#qty").val());
    hrg = parseFloat($("#hrgnet").val().replace(/[^0-9-.]/g,''));
    qty = isNaN(qty)?0:qty;
    hrg = isNaN(hrg)?0:hrg;
    tot = qty*hrg;
    $("#subtotal").val(tot.toLocaleString(locale, {minimumFractionDigits: 2}));
  }

  function hitung_total() {
    tr = $('#tbl_pos tbody>tr');
    total = 0;
    for (var i = 0; i < tr.length; i++) {
      h = parseFloat($($(tr[i]).find('td')[7]).text().replace(/[^0-9-.]/g,''));
      total += h;
    }
    $('#SOValue').val(total.toLocaleString(locale, {minimumFractionDigits: 2}));
  }
  function reset_pd() {
    $("#pdano").val("");
    $("#pdnm").val("");
    $("#pdsat").val("");
    $("#qty").val("1");
    $("#mrnm").val("");
    $("#pdket").val("");
    $("#hrgnet").val("");
    $("#subtotal").val("");
    $("#pdano").focus();
  }
  function hitung_terbayar() {
    tr = $('#tbl_bayar tbody>tr');
    total = 0;
    for (var i = 0; i < tr.length; i++) {
      h = parseFloat($($(tr[i]).find('td')[3]).text().replace(/[^0-9-.]/g,''));
      total += h;
    }
    $('#terbayar').val(total.toLocaleString(locale, {minimumFractionDigits: 2}));
  }
  $('input.bayarok').keydown(function (e){
    if(e.keyCode == 13){
      simpan_bayarso();
    }
  });
// bayar
function bayar_baru() {
  if ($('#sisa').val() =="0.00" || $('#sisa').val()=="0" || $('#sisa').val().trim()=="") {
    showMsg("Peringatan","Transaksi SO Sudah Lunas");
  } else {
    ket_byr = "i";
    seq_byr = $("#modalbayar #table_bayarso tr").length;
    $("#modalbayar #no_pem").val("");
    $("#modalbayar #tanggal_byr").val("<?php echo date("d/m/Y"); ?>");
    $("#modalbayar #id_tipe").removeAttr("disabled").val("");
    $("#modalbayar #tipe").removeAttr("disabled").val("");
    $("#modalbayar #id_bank").removeAttr("disabled").val("");
    $("#modalbayar #bank").removeAttr("disabled").val("");
    $("#modalbayar #plhbank").removeAttr("disabled").val("");
    $("#modalbayar #ket_byr").removeAttr("disabled").val("");
    $("#modalbayar #bayar_rp").removeAttr("disabled").val("");
    $("#modalbayar #biaya").removeAttr("disabled").val("");
    $("#modalbayar #tanggal_byr").removeAttr("disabled");
    $("#modalbayar #refgiro").val("");
    $("#modalbayar #kembali").val("");
    $("#modalbayar #tempo").val("");
    $("#modalbayar #btn_baru_byr").attr("disabled",true);
    $("#modalbayar #btn_edit_byr").attr("disabled",true);
    $("#modalbayar #btn_hapus_byr").attr("disabled",true);
    $("#modalbayar #btn_simpan_byr").removeAttr("disabled");
    $("#modalbayar #btn_close_byr").removeAttr("disabled");
    $("#modalbayar #tipe").val("0002"); //cash
  }
}

function bayar_edit() {
  if ($("#modalbayar #no_pem").val()=="") {
    showMsg("Peringatan","Silahkan pilih data pembayaran terlebih dahulu");
  } else {
    if ($('#modalbayar #refgiro').val()!="") {
      $("#modalbayar #refgiro").removeAttr("disabled");
    }
    $("#modalbayar #id_tipe").removeAttr("disabled");
    $("#modalbayar #tipe").removeAttr("disabled");
    $("#modalbayar #id_bank").removeAttr("disabled");
    $("#modalbayar #bank").removeAttr("disabled");
    $("#modalbayar #plhbank").removeAttr("disabled");
    $("#modalbayar #ket_byr").removeAttr("disabled");
    $("#modalbayar #bayar_rp").removeAttr("disabled");
    $("#modalbayar #biaya").removeAttr("disabled");
    $("#modalbayar #tanggal_byr").removeAttr("disabled");
    $("#modalbayar #btn_baru_byr").attr("disabled",true);
    $("#modalbayar #btn_edit_byr").attr("disabled",true);
    $("#modalbayar #btn_hapus_byr").attr("disabled",true);
    $("#modalbayar #btn_simpan_byr").removeAttr("disabled");
    $("#modalbayar #btn_close_byr").removeAttr("disabled");
  }
}

function simpan_bayarso() {
  $(".form-group").removeClass("has-error");
  if ($('#SOValue').val()=="0.00") {
    showMsg('Peringatan','Total Masih Kosong');
  } else if($('#modalbayar #tipe').val()=="" || $('#modalbayar #tipe').val()==null){
    showMsg('Peringatan','Tipe Pembayaran masih Kosong');
    $('#tipe').closest(".form-group").addClass("has-error");
    $('#tipe').focus();
  } else if($('#bayar_rp').val().trim()=="0"){
    showMsg('Peringatan','Jumlah Bayar Masih Kosong');
    $('#bayar_rp').closest(".form-group").addClass("has-error");
    $('#bayar_rp').focus();
  } else{
    SOANo      = id_;
    BSOANo      = $('#no_pem').val();
    BSOTgl      = <?php echo date('Ymd') ?>;
    TBANo       = $('#tipe').val();
    var element = $("#tipe").find('option:selected'); 
    jenis       = element.attr("data-jns");
    tipe        = $("#tipe option:selected").text();
    ref    = $('#refgiro').val();
    bank     = $('#bank').val();
    byr_rp       = parseFloat($('#bayar_rp').val().replace(/[^0-9-.]/g,''));
    kembali      = parseFloat($('#kembali').val().replace(/[^0-9-.]/g,''));
    biaya_prs    = parseFloat($('#biaya').val().replace(/[^0-9-.]/g,''));
    biaya    = parseFloat($('#biayarp').val().replace(/[^0-9-.]/g,''));
    byr_rp = isNaN(byr_rp)?0:byr_rp;
    kembali = isNaN(kembali)?0:kembali;
    biaya = isNaN(biaya)?0:biaya;
    biaya_prs = isNaN(biaya_prs)?0:biaya_prs;
    keterangan_byr = $('#ket_byr').val();
    terbyr = $("#terbayar").val();
    totkbl = $("#totkembali").val();
    totbyr = parseFloat(terbyr.replace(/[^0-9-.]/g,'')) - parseFloat(totkbl.replace(/[^0-9-.]/g,''));

    if (ket_byr=="i") {
      seq_byr++;
    } 

    td_awl = '<tr onclick="read_byr($(this))">';
    td_isi =
    '<td class="text-center">'+BSOTgl+'</td>'+
    '<td class="text-center">'+
    '<span class="tipe"> '+tipe+' </span>'+
    '<span class="id_tipe" style="display:none;">'+TBANo+'</span>'+
    '<span class="user" style="display:none;"></span>'+
    '<span class="tgl" style="display:none;">'+BSOTgl+'</span>'+
    '<input type="hidden" class="inBSOANo" name="BSOANo[]" value="'+BSOANo+'">'+
    '<input type="hidden" class="inBSOTgl" name="BSOTgl[]" value="'+BSOTgl+'">'+
    '<input type="hidden" class="inTBANo" name="TBANo[]" value="'+TBANo+'">'+
    '<input type="hidden" class="injenis" name="injenis[]" value="'+jenis+'">'+
    '<input type="hidden" class="inBSORefNo" name="BSORefNo[]" value="'+ref+'">'+
    '<input type="hidden" class="inBSOBank" name="BSOBank[]" value="'+bank+'">'+
    '<input type="hidden" class="inBSOKet" name="BSOKet[]" value="'+keterangan_byr+'">'+
    '<input type="hidden" class="inBSORp" name="BSORp[]" value="'+byr_rp+'">'+
    '<input type="hidden" class="inBSOKbl" name="BSOKbl[]" value="'+kembali+'">'+
    '<input type="hidden" class="inBSOBiaya" name="BSOBiaya[]" value="'+biaya+'">'+
    '</td>'+
    '<td class="text-center">'+ref+'</td>'+
    '<td class="text-center">'+bank+'</td>'+
    '<td class="text-left">'+keterangan_byr+'</td>'+
    '<td class="text-right">'+rp(byr_rp)+'</td>'+
    '<td class="text-right">'+rp(kembali)+'</td>'+
    '<td class="text-right">'+rp(biaya_prs)+'</td>'+
    '<td class="text-right">'+rp(biaya)+'</td>'+
    '<td class="text-right text-bold">'+rp(byr_rp + biaya - kembali)+'</td>';
    td_akh = '</tr>';

    if (ket_byr=="i") {
      $("#table_bayarso tbody").append(td_awl+td_isi+td_akh);
    } else if(ket_byr=="u"){
      $("#table_bayarso tr.success").html(td_isi);
      ket_byr = "r";
      seq_byr = $("#table_bayarso tr").length;
      $("#table_bayarso tr.success").removeClass("success");
    }
    urut_seqbyr();
    reset_byr();
    hitung_bayar();
    $('#btnsimpanall').focus();
    sis = parseFloat($("#sisa").val().replace(/[^0-9-.]/g,''));
    sis = isNaN(sis)?0:sis;
    if (sis>0 && sis<100) {
      swal({
        title: "Konfirmasi Simpan Sisa",
        text: "Simpan sisa pembayaran sebesar Rp. "+sis+" sebagai SIS?",
        buttons: {
          cancel: "Tidak",
          ya: {
            text: "Ya simpan SIS",
            value: "ya",
          }
        },
      })
      .then((value) => {
        switch (value) {
          case "ya":
          input_sisa_otomatis();
          break;
        }
      });
    }
  }
}

function urut_seqbyr() {
  tr = $("#table_bayarso tbody tr");
  for (var i = 0; i < tr.length; i++) {
    $(tr[i]).find("input.inBSOANo").attr("name","BSOANo["+i+"]");
    $(tr[i]).find("input.inBSOTgl").attr("name","BSOTgl["+i+"]");
    $(tr[i]).find("input.inTBANo").attr("name","TBANo["+i+"]");
    $(tr[i]).find("input.injenis").attr("name","injenis["+i+"]");
    $(tr[i]).find("input.inBSORefNo").attr("name","BSORefNo["+i+"]");
    $(tr[i]).find("input.inBSOBank").attr("name","BSOBank["+i+"]");
    $(tr[i]).find("input.inBSOKet").attr("name","BSOKet["+i+"]");
    $(tr[i]).find("input.inBSORp").attr("name","BSORp["+i+"]");
    $(tr[i]).find("input.inBSOKbl").attr("name","BSOKbl["+i+"]");
    $(tr[i]).find("input.inBSOBiaya").attr("name","BSOBiaya["+i+"]");
  }
}

function input_sisa_otomatis() {
  bayar_baru();
  $('#tipe').val('0009');
  $('#id_tipe').val('0009');
  $('#bayar_rp').val($("#sisa").val());
  hitung_totbyr();
  simpan_bayarso();
}

function read_byr(a){
  ket_byr = "u";
  seq_byr = a[0].rowIndex;
  tr = $(a).closest('tr');
  $('tbody>tr').removeClass("info");
  $(tr).addClass("info");

  tgl           = $($(tr).find("td")[0]).text();
  id_tipe       = $($(tr).find("td .id_tipe")).text();
  refgiro       = $($(tr).find("td")[2]).text();
  bank          = $($(tr).find("td")[3]).text();
  keterangan_byr= $($(tr).find("td")[4]).text();
  bayar_rp      = $($(tr).find("td")[5]).text();
  kembali       = $($(tr).find("td")[6]).text();
  biayaper      = $($(tr).find("td")[7]).text();
  biayarp       = $($(tr).find("td")[8]).text();

  $('#modalbayar #tanggal_byr').val(tgl);
  $('#modalbayar #id_tipe').val(id_tipe);
  $('#modalbayar #tipe').val(id_tipe);
  $('#modalbayar #refgiro').val(refgiro);
  $('#modalbayar #id_bank').val(bank);
  $('#modalbayar #bank').val(bank);
  $('#modalbayar #plhbank').val(bank);
  $('#modalbayar #ket_byr').val(keterangan_byr);
  $('#modalbayar #bayar_rp').val(bayar_rp);
  $('#modalbayar #kembali').val(kembali);
  $('#modalbayar #biaya').val(biayaper);
  $('#modalbayar #biayarp').val(biayarp);
}

function bayar_edit() {
  if ($("#modalbayar #bayar_rp").val()=="" || $("#modalbayar #bayar_rp").val()=="0") {
    showMsg("Peringatan","Silahkan pilih data pembayaran terlebih dahulu");
  } else {
    ket_byr = "u";
    $("#modalbayar #table_bayarso tr.info").removeClass("info").addClass("success");
    if ($('#modalbayar #refgiro').val()!="") {
      $("#modalbayar #refgiro").removeAttr("disabled");
    }
    $("#modalbayar #id_tipe").removeAttr("disabled");
    $("#modalbayar #tipe").removeAttr("disabled");
    $("#modalbayar #id_bank").removeAttr("disabled");
    $("#modalbayar #bank").removeAttr("disabled");
    $("#modalbayar #plhbank").removeAttr("disabled");
    $("#modalbayar #ket_byr").removeAttr("disabled");
    $("#modalbayar #bayar_rp").removeAttr("disabled");
    $("#modalbayar #biaya").removeAttr("disabled");
    $("#modalbayar #tanggal_byr").removeAttr("disabled");
    $("#modalbayar #btn_baru_byr").attr("disabled",true);
    $("#modalbayar #btn_edit_byr").attr("disabled",true);
    $("#modalbayar #btn_hapus_byr").attr("disabled",true);
    $("#modalbayar #btn_simpan_byr").removeAttr("disabled");
    $("#modalbayar #btn_close_byr").removeAttr("disabled");
  }
}

function bayar_hapus() {
  if ($("#modalbayar #bayar_rp").val()=="" || $("#modalbayar #bayar_rp").val()=="0") {
    showMsg("Peringatan","Silahkan pilih data pembayaran terlebih dahulu");
  } else {
    swal({
      title: "Konfirmasi Hapus Pembayaran",
      text: "Yakin hapus pembayaran "+$("#modalbayar #tipe option:selected").text()+" Rp. "+$("#modalbayar #bayar_rp").val()+"?",
      buttons: {
        cancel: "Tidak",
        ya: {
          text: "Ya Hapus",
          value: "ya",
        }
      },
    })
    .then((value) => {
      switch (value) {
        case "ya":
        $("#modalbayar #table_bayarso tr.info").remove();
        urut_seqbyr();
        bayar_close();
        hitung_bayar();
        break;
      }
    });
  }
}

function bayar_close() {
  ket_byr = "r";
  $(".form-group").removeClass("has-error");
  $("#modalbayar #no_pem").val("");
  $("#modalbayar #refgiro").attr("disabled",true).val("");
  $("#modalbayar #kembali").val("");
  $("#modalbayar #biayarp").val("");
  $("#modalbayar #id_tipe").attr("disabled",true).val("");
  $("#modalbayar #tipe").attr("disabled",true).val("");
  $("#modalbayar #id_bank").attr("disabled",true).val("");
  $("#modalbayar #bank").attr("disabled",true).val("");
  $("#modalbayar #plhbank").attr("disabled",true).val("");
  $("#modalbayar #ket_byr").attr("disabled",true).val("");
  $("#modalbayar #bayar_rp").attr("disabled",true).val("");
  $("#modalbayar #biaya").attr("disabled",true).val("");
  $("#modalbayar #tanggal_byr").attr("disabled",true);
  $("#modalbayar #tempo").attr("disabled",true).val("");
  $("#modalbayar #btn_baru_byr").removeAttr("disabled");
  $("#modalbayar #btn_edit_byr").removeAttr("disabled");
  $("#modalbayar #btn_hapus_byr").removeAttr("disabled");
  $("#modalbayar #btn_simpan_byr").attr("disabled",true);
  $("#modalbayar #btn_close_byr").attr("disabled",true);
  $('#modalbayar #table_bayarso tr').removeClass("info").removeClass("success");
}

function reset_byr() {
  $('#modalbayar #terbayar').val('0');
  $('#modalbayar #totkembali').val('0');
  $('#modalbayar #sisa').val('0');
  $('#modalbayar #tempo').val('');
  $('#modalbayar #id_tipe').val('');
  $('#modalbayar #tipe').val('');
  $('#modalbayar #refgiro').val('');
  $('#modalbayar #id_bank').val('');
  $('#modalbayar #bank').val('');
  $('#modalbayar #plhbank').val('');
  $('#modalbayar #ket_byr').val('');
  $('#modalbayar #bayar_rp').val('');
  $('#modalbayar #kembali').val('');
  $('#modalbayar #biayarp').val('');
  $('#modalbayar #pesan').text('');
  $('#modalbayar #biaya').text('');
}

function cari_ref(e) {
  if(e.keyCode === 13){
    id = $("#modalbayar #refgiro").val();
    tipe = $("#modalbayar #tipe option:selected").text();
    url = "";
    if (tipe.trim()=="VOC") {
      url = "so/cari_voc";
    } else if(tipe.trim()=="GIR") {
      url = "so/cari_gir";
    } else if(tipe.trim()=="TRF") {
      url = "so/cari_trf";
    } else if(tipe.trim()=="RET") {
      url = "so/cari_ret";
    }

    $.ajax({
      url: site+url,
      type: "post",
      data: {
        'REFID':id
      }
    })
    .done(function (data){
      try{
        data = JSON.parse(data);
        $("#modalbayar #id_bank").val(data.idbank);
        $("#modalbayar #bank").val(data.bank);
        $("#modalbayar #plhbank").val(data.bank);
        $("#modalbayar #bayar_rp").val(data.saldo);
        $("#modalbayar #tempo").val(data.tgltempo);
        $("#modalbayar #ket_byr").val(data.ket);
        $("#modalbayar #bayar_rp").focus();
      } catch(e){
        showMsg("Peringatan",data);
        $("#modalbayar #id_bank").val("");
        $("#modalbayar #bank").val("");
        $("#modalbayar #plhbank").val("");
        $("#modalbayar #bayar_rp").val("");
        $("#modalbayar #tempo").val("");
        $("#modalbayar #ket_byr").val("");
      }
      hitung_totbyr();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
}

function set_ref(a) {
  a = $("#modalbayar #tipe option:selected").text();
  if (a.trim()=="VOC") {
    $("#refgiro").removeAttr("disabled");
    $("#refgiro").focus();
  } else if(a.trim()=="GIR") {
    $("#refgiro").removeAttr("disabled");
    $("#refgiro").focus();
  } else if(a.trim()=="TRF") {
    $("#refgiro").removeAttr("disabled");
    $("#refgiro").focus();
  } else if(a.trim()=="RET") {
    $("#refgiro").removeAttr("disabled");
    $("#refgiro").focus();
  }else {
    $("#refgiro").attr("disabled",true);
  }
  $("#refgiro").val("");
}

function hitung_bayar(){
  hitung_totbyr();
  tr = $("#table_bayarso tr");
  total = parseFloat($("#SOValue").val().replace(/[^0-9-.]/g,''));
  totbayar = 0;
  kbl = 0;
  for(i=0; i<tr.length; i++){
    td_bayar = $($(tr[i]).find('td')[5]);
    td_bayar = parseFloat($(td_bayar).text().replace(/[^0-9-.]/g,''));
    totbayar += isNaN(td_bayar)?0:td_bayar;

    td_kbl = $($(tr[i]).find('td')[6]);
    td_kbl = parseFloat($(td_kbl).text().replace(/[^0-9-.]/g,''));
    kbl += isNaN(td_kbl)?0:td_kbl;
  }

  $("#terbayar").val(parseFloat(totbayar).toLocaleString(locale, {minimumFractionDigits: 2}));
  $("#totkembali").val(parseFloat(kbl).toLocaleString(locale, {minimumFractionDigits: 2}));

  if (kbl < 0.00 || kbl == 0.00) {
    sisa = (total-(totbayar-kbl));
    sisa = isNaN(sisa)?0:sisa;
    $("#sisa").val(parseFloat(sisa).toLocaleString(locale, {minimumFractionDigits: 2}));
  }else{
    $("#sisa").val('0.00');
  }
}
function hitung_totbyr(){
  byr = parseFloat($("#bayar_rp").val().replace(/[^0-9-.]/g,''));
  byr = isNaN(byr)?0:byr;
  b = $("#bayar_rp").val();
  if (b.substr(b.length - 1)!=".") {
    if ((byr % 1)<0) {
      $("#bayar_rp").val(byr.toLocaleString(locale, {minimumFractionDigits: 2}));
    } else {
      $("#bayar_rp").val(byr.toLocaleString(locale, {minimumFractionDigits: 0}));
    }
  }
  total = parseFloat($("#SOValue").val().replace(/[^0-9-.]/g,''));
  terbayar = parseFloat($("#terbayar").val().replace(/[^0-9-.]/g,''));
  tot = parseFloat($("#sisa").val().replace(/[^0-9-.]/g,''));
  byr = parseFloat($("#bayar_rp").val().replace(/[^0-9-.]/g,''));
  tot   = isNaN(tot)?0:tot;
  byr   = isNaN(byr)?0:byr;
  t = byr-tot;
  if (t>0) {
    sis = t % 50;
    if (sis>0) {
      t = t + (50-sis);
    }
  }else{
    t = '0';
  }
  $('#kembali').val(parseFloat(Math.round(t)).toLocaleString(locale, {minimumFractionDigits: 2}));
}
function simpanall() {
  var lim = parseFloat($('#limit').val());
  var tot = parseFloat($('#SOValue').val().replace(/[^0-9-.]/g,''));
  var byr = parseFloat($('#terbayar').val().replace(/[^0-9-.]/g,''));
  var dp = parseFloat((tot*30)/100);
  if($('#tbl_pos tbody>tr').length<1){
    acctdp = false;
    swal('Tambahkan miniman 1 produk');
  }else if(byr < dp){
    acctdp = false;
    $('#msgbyr').text("Pembayaran Belum Dilakukan");
  }else if (byr<tot) {
    acctdp = false;
    $('#msgbyr').text("Pembayaran Harus Lunas");
  } else {
    acctdp = true;
  }

  if(acctdp){
    form = $('form');
    inp = $(form).find('input,textarea,select');
    var dtpost = {};
    for (var i = 0; i < inp.length; i++) {
      dtpost[$(inp[i]).attr('name')] = $(inp[i]).val();
    }
    dtpost['id_'] = id_;
    if (sq_scaned!=undefined) {
      for (var i = 0; i < sq_scaned.length; i++) {
        dtpost['sq_['+i+']'] = sq_scaned[i];
      }
      console.log(dtpost);
    }
    if($('#SOTipe').val()=="K" && <?php echo cek_akses('sok')?"1":"0"; ?>==0){
      showMsg("Peringatan","Anda Tidak Punya Akses SO K");
    }else if($('#SOTipe').val()=="D" && <?php echo cek_akses('sod')?"1":"0"; ?>==0){
      showMsg("Peringatan","Anda Tidak Punya Akses SO D");
    }else if($('#SOTipe').val()=="C" && <?php echo cek_akses('soc')?"1":"0"; ?>==0){
      showMsg("Peringatan","Anda Tidak Punya Akses SO C");
    }else{
      $.ajax({
        url: site+"pos/create_action",
        type: "POST",
        data : dtpost,
        beforeSend : function() {
          $("#loading").show();
        }
      })
      .done(function (data){
        $("#loading").hide();
        dt = data.split("|");
        if (dt[0].trim()=="simpan") {
          $("#SOANo").val(dt[1].trim());
          cetak_struk_kecil();
        } else {
          showMsg("Peringatan",data);
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        $("#loading").hide();
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
        showMsg("Peringatan",jqXHR.responseText);
      });
    }
  }
}
function cetak_struk_kecil() {
  soano = $("input#SOANo").val();
  if (soano.trim()!="") {
    soano = soano.replace('/','_');
    cetak(site+"so/cetak_struk/"+soano+"");
    swal({
      title: "Informasi",
      text: "POS Berhasil disimpan dengan nomor: "+soano,
      buttons: {
        btl: {
          text: "Keluar",
          value: "btl",
        },
        new: {
          text: "Buat POS Baru",
          value: "new",
        },
        ya: {
          text: "Cetak Ulang",
          value: "ya",
        }
      },
    })
    .then((value) => {
      switch (value) {
        case "ya":
        cetak(site+"so/cetak_struk/"+soano+"");
        $("#SOANo").val("");
        $('#modalbayar').modal('hide');
        $("#tbl_pos tbody>tr").remove();
        $("#table_bayarso tbody>tr").remove();
        $("#SOValue").val("0");
        break;
        case "btl":
        window.location.href=site+"so";
        break;
        case "new":
        $("#SOANo").val("");
        $('#modalbayar').modal('hide');
        $("#tbl_pos tbody>tr").remove();
        $("#table_bayarso tbody>tr").remove();
        $("#SOValue").val("0");
        break;
      }
    });
  } else {
    showMsg("Peringatan","Silahkan pilih data dahulu");
  }
}

var sq_scaned = [];

$('#refsq').autocomplete({
  serviceUrl: site+'so/cari_sq',
  autoSelectFirst:true,
  onSelect: function (data){
      $('#refsq').val(''+data.id);
      $('#mbno').val(''+data.csno);
      $('#mbnm').val(''+data.csnm);
      $('#so_alamat').val(''+data.CsAlmt);
      $('#SOKet').val(''+data.SOKet);
      $('#sano').val(''+data.SaANo);
      $('#sanm').val(''+data.SaNm);
      $('#SOValue').val(''+data.SOValue);
      if (data.SOFP=='Y') {
        $('#sofpY').prop('checked',true);
      } else {
        $('#sofpN').prop('checked',true);
      }
      tampil_produk_sq();
  }
});

function tampil_produk_sq() {
  SOANo = $('#refsq').val();
  so = $('#SOANo').val();
  maxseq = get_maxseq()+1;
  $.ajax({
    url: site+"pos/get_produk_sq",
    type: "post",
    data: {'SOANo':SOANo, 'so':so,'seq':maxseq}
  })
  .done(function (data){
    if (!sq_scaned.includes(SOANo)) {
      $("#tbl_pos tbody").append(data);
      sq_scaned.push(SOANo);
      hitung();
      hitung_total();
      hitung_bayar();
      urut_seq();
      $(".edt").hide();
      $(".sp").show();
    } else {
      showMsg("Peringatan","Nomor SQ "+SOANo+" sudah di inputkan");
      $("#refsq").val("");
    }
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus +"\n" + jqXHR.responseText, errorThrown);
  });
}
</script>
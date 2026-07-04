    <form action="<?php echo $action; ?>" method="post">
      <input type="hidden" name="btn" value="<?php echo $button ?>">
      <div class="box box-primary">
        <div class="box-header with-border">
        </div>
        <div class="box-body">

          <div class="col-sm-8">
            <legend>Kembali Uang</legend>
            <div class="row" style="margin-right: 2px;">
              <div class="form-group col-md-5">
                <label for="" class="control-label">Ref SO#</label>
                <div class="input-group">
                 <div class="input-group-btn">
                  <button type="button" onclick="javascript:$('#tdetail #modal_cari_so').modal('show')" class="btn btn-danger btn-sm" title="Link sales"><i class="fa fa-search"></i></button>
                </div>
                <input placeholder="Ketik Min. 2 huruf" type="text" class="form-control input-sm col-md-10" name="noso" id="noso" value="<?php echo $noso; ?>" /> 
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("so") ?>?q='+$('#noso').val().replace('/','_'),'_blank');" class="btn btn-default btn-sm" title="Link sales"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
            <div class="form-group col-md-4">
              <label for="">#RETUR <?php echo form_error('RJANo') ?></label>
              <input readonly type="text" class="form-control input-sm" name="RJANo" id="RJANo" placeholder="AUTO" value="<?php echo $RJANo; ?>" />
            </div>
            <div class="form-group col-md-3">
              <label>Tanggal RJ</label>
              <input readonly type="text" class="form-control input-sm" name="tglrj" id="tglrj" value="<?php echo $RJTgl ?>" />
            </div>
          </div>
          <div class="row" style="margin-right: 2px;">
            <div class="col-md-3">
              <label><span>Kode Gudang</span></label>
              <select required name="GdANo" id="GdANo" class="form-control input-sm required" onclick="$('#gudang').val($(this).find('option:selected').attr('nama'))">
                <option value="<?php echo $GdANo; ?>"><?php echo $GdKd; ?></option>
                <?php foreach ($gudang as $row) {
                  echo "<option nama='$row->GdNm' value='$row->GdANo'><b>".$row->GdKd." - ".$row->GdNm."</option>";
                } ?>
              </select>
            </div>
            <div class="col-md-9">
              <label><span>Gudang</span></label>
              <input required readonly type="text" name="gudang" onchange="" id="gudang" class="form-control input-sm required" value="<?php echo $GdNm; ?>">
            </div>
          </div>
        </div>

        <div class="col-sm-4">
          <div class="panel panel-default" style="border: 2px #212020 dotted;">
            <div class="panel-heading">
              <h3 class="panel-title text-center">Kembali Uang</h3>
            </div>
            <div class="panel-body">
              <div class="form-horizontal">
                <div class="form-group">
                  <label class="control-label col-sm-5 text-left" >Tanggal BM</label>
                  <div class="col-sm-7">
                    <input type="text" readonly class="form-control input-sm input-sm date" name="RJTglBM" id="RJTglBM" value="<?php echo $RJTglBM; ?>" />
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-5 text-left">Pembayaran Ke Konsumen</label>
                  <div class="col-sm-7">
                    <div class="input-group">
                      <input readonly type="text" class="form-control input-sm input-sm" name="RJRefBSO" id="RJRefBSO" placeholder="potongan pembayaran" value="<?php echo $RJRefBSO; ?>" />    
                      <div class="input-group-btn">
                        <button type="button" onclick="javascript:window.open('<?php echo site_url("so") ?>?q='+$('#RJRefBSO').val().substr(0,15).replace('/','_'),'_blank');" class="btn btn-default btn-sm" title="Link idcustomer"><i class="fa fa-link"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-5 text-left">TOTAL Rp </label>
                  <div class="col-sm-7">
                    <input style="background: #337ab7;color: #fff;border-color: #337ab7;" type="text" class="text-right bold form-control input" name="total" id="total"/>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>


        <div class="nav-tabs-custom col-md-12">
          <ul class="nav nav-tabs" id="tabrj">
            <li><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
            <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
            <li><a href="#tab4" data-toggle="tab" aria-expanded="false">Pembayaran</a></li>

          </ul>
          <div class="tab-content bg">
            <div class="tab-pane" id="tab4">
              <label class="text-red" id="pesan"></label>
              <div class="col-sm-12 bg-gray text-left" style="padding: 5px;margin-bottom: 5px;">
                <div class="col-sm-6">
                 <button type="button" id="btn_baru_byr" class="btn btn-sm btn-default" onclick="bayar_baru()" title="Tambah Baru"><i class="fa fa-plus-circle "></i></button>
                 <button type="button" id="btn_edit_byr" class="btn btn-sm btn-default" onclick="bayar_edit()" title="Edit Pembayaran"><i class="fa fa-pencil "></i></button>
                 <button type="button" id="btn_hapus_byr" class="btn btn-sm btn-danger" onclick="bayar_hapus()" title="Hapus Pembayaran"><i class="fa fa-trash-o "></i></button>
                 <button type="button" id="btn_simpan_byr" class="btn btn-sm btn-info" disabled onclick="simpan_bayarso()" title="Simpan Bayar"><i class="fa fa-check "></i></button>
                 <button type="button" id="btn_close_byr" class="btn btn-sm btn-danger" disabled onclick="bayar_close()" title="Batal"><i class="fa fa-close "></i></button>
               </div>
             </div> 
             <div class="col-sm-4 form-horizontal">
              <div class="form-group">
                <label class="col-sm-3 control-label text-left">No</label>
                <div class="col-sm-9">
                  <input disabled type="text" class="form-control input-sm required" name="no_pem" id="no_pem" />
                </div>
              </div>
              <div class="form-group">
                <label class="col-sm-3 control-label text-left">Tipe</label>
                <div class="col-sm-9">
                  <input disabled type="hidden" name="id_tipe" id="id_tipe">
                  <!-- <div class="input-group"> -->
                    <span class="input-group-addon" style="display: none;">
                      <label style="margin: 0;">
                        <input type="checkbox" name="ckdp" id="ckdp" value="Y" aria-label="DP"> DP
                      </label>
                    </span>
                    <select class="form-control input-sm required" disabled name="tipe" id="tipe" onchange="set_ref($(this).val())" onclick="$('#id_tipe').val(this.value)">
                      <option value=""></option>
                      <?php foreach ($data_tipebyr as $dtp): ?>
                        <option value="<?php echo $dtp->TBANo ?>" data-jns="<?php echo $dtp->TBJenis ?>"><?php echo $dtp->TBKd ?></option>
                      <?php endforeach ?>
                    </select>
                    <!-- </div> -->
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
                  <input disabled type="hidden" name="id_bank" id="id_bank">
                  <div class="select-editable">
                    <select disabled class="form-control input-sm" onchange="$('#bank').val($(this).val())" name="plhbank" id="plhbank">
                      <?php foreach ($data_bank as $dtb): ?>
                        <option value="<?php echo $dtb->BSOBank ?>"><?php echo $dtb->BSOBank ?></option>
                      <?php endforeach ?>
                    </select>
                    <input disabled type="text" class="form-control input-sm" name="bank" id="bank" value="" />
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label class="col-sm-3 control-label text-left">Ket.</label>
                <div class="col-sm-9">
                  <input disabled type="text" class="form-control input-sm" name="ket_byr" id="ket_byr" style="position: absolute; width: 233%" />
                </div>
              </div>
            </div>
            <div class="col-sm-4 form-horizontal">
              <div class="form-group">
                <label class="control-label col-sm-5 text-left">Tanggal</label>
                <div class="col-sm-7">
                  <input disabled type="text" class="form-control date input-sm" name="tanggal_byr" id="tanggal_byr" value="<?php echo date("d/m/Y") ?>" />
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-sm-5 text-left">Ref. No. (Tekan Enter)</label>
                <div class="col-sm-7">
                  <div class="input-group">
                    <input disabled type="text" class="form-control input-sm required" onkeydown="cari_ref(event)" name="refgiro" id="refgiro" autocomplete="off" />
                    <div class="input-group-btn">
                      <button type="button" onclick="gotoref()" class="btn btn-sm btn-default" title="Link"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-4 form-horizontal">
     
            </div>
            <div class="col-sm-4 form-horizontal">
              <div class="form-group">
                <label class="col-sm-3 control-label text-left">Bayar</label>
                <div class="col-sm-9">
                  <input disabled type="text" onkeyup="hitung_totbyr()" onchange="hitung_totbyr()" class="form-control text-right input-lg currency bayarok" name="bayar_rp" id="bayar_rp" value="0" />
                  <input type="hidden" name="bayar_rp_old" id="bayar_rp_old" value="0">
                  <input type="hidden" name="kembali_old" id="kembali_old" value="0">
                </div>
              </div>
              <div class="form-group">
                <label class="col-sm-3 control-label text-left">Biaya</label>
                <div class="col-sm-9">
                  <div class="input-group">
                    <input disabled onclick="hitung_biaya()" onkeyup="hitung_biaya()" type="text" class="form-control input-sm" name="biaya" id="biaya" style="max-width: 80px;" value="0" />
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
                    <th class="text-center">No. Pembayaran</th>
                    <th class="text-center">No. FP</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center" style="display:none">DP</th>
                    <th class="text-center">Tipe</th>
                    <th class="text-center">Ref.No</th>
                    <th class="text-center">Bank</th>
                    <th class="text-center">Keterangan</th>
                    <th class="text-center">Bayar</th>
                    <th class="text-center">Kembali</th>
                    <th class="text-center">Biaya (Rp)</th>
                    <th class="text-center">TOTAL</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="tab1">
            <div class="col-md-12">
              <div class="form-group">
                <label>Keterangan <?php echo form_error('ket') ?></label>
                <textarea required class="form-control input-sm" name="RJKet" id="RJKet"><?php echo $RJKet; ?></textarea> 
              </div>
            </div>
            <legend>Info Referensi</legend>
            <div class="col-md-6">
              <div class="form-group">
                <label>Tanggal So</label>
                <input readonly type="text" name="tglso" id="tglso" class="form-control input-sm" value="<?php echo $SOTgl; ?>"> 
              </div>
              <div class="form-group">
                <div class="col-md-6">
                  <label>Id Customer</label>
                  <input readonly  type="text" class="form-control input-sm" name="idcustomer" id="idcustomer" value="<?php echo $CsANo; ?>">
                </div>
                <div class="col-md-6">
                  <label>Customer</label>
                  <div class="input-group">
                    <input readonly  class="form-control input-sm" readonly type="text" name="customer" id="customer" value="<?php echo $SOCsNm; ?>">
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo site_url("konsumen") ?>?q='+$('#idcustomer').val(),'_blank');" class="btn btn-default btn-sm" title="Link idcustomer"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <div class="col-md-6">
                  <label>Id Sales</label>
                  <input readonly type="text" name="idsales" id="idsales" class="form-control input-sm" value="<?php echo $SOSales; ?>"> 
                </div>
                <div class="col-md-6">
                  <label>Sales</label>
                </div>
                <div class="input-group">
                  <input readonly type="text" name="sales" id="sales" class="form-control input-sm" value="<?php echo $SaNm; ?>"> 
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("sales") ?>?q='+$('#idsales').val(),'_blank');" class="btn btn-default btn-sm" title="Link sales"><i class="fa fa-link"></i></button>
                  </div>
                </div>

              </div>
              <div class="form-group">
                <label>Alamat</label>
                <textarea readonly class="form-control input-sm" name="alamat" id="alamat"><?php echo $SOAlmt; ?></textarea> 
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Keterangan So</label>
                  <textarea readonly class="form-control input-sm" name="ketso" id="ketso"><?php echo $SOKet; ?></textarea> 
                </div>
              </div>
            </div>
            <!-- end tab -->
          </div>
          <!-- tab info produk -->
          <b id="msg_pd"></b>
          <div class="tab-pane active" id="tab2">
            <div class="row">
              <div class="col-md-12">
                <table class="table table-bordered table-responsive" id="tbl_produk">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th class="text-center">Kode</th>
                      <th class="text-center">Produk</th>
                      <th class="text-center">Merk</th>
                      <th class="text-center">Satuan</th>
                      <th class="text-center">Seri</th>
                      <th class="text-center">Harga SO</th>
                      <th class="text-center">Qty SO</th>
                      <th class="text-center">Retur</th>
                      <th class="text-center">Kirim</th>
                      <th class="text-center">Qty RJ</th>
                      <th class="text-center">Harga Satuan</th>
                      <th class="text-center">Total</th>
                      <th class="text-center">BL .</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                    <tr class="info">
                      <td colspan="14"><i class="fa fa-info-circle fa-fw"></i> Tips : klick pada nama produk untuk membuka data produk.</td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
          <!-- end tab -->
        </div>
      </div>
      <div class="box-footer">
       <p>Akses Terakhir : <?php echo $user ?></p>
     </div>
   </div>
 </form>


 <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

 <script type="text/javascript">
  $("#tdetail input.date").datepicker({
   format: 'dd/mm/yyyy',
   autoclose: true,
   forceParse: true,
   Default: true,
   pickDate: true,
   todayHighlight: true,
 });
  var site = "<?php echo site_url();?>";
  var locale = "en-US";
  var local = "en-US";

  $(document).ready(function() {
    uppercase();
    <?php if ($button=='Simpan' && $noso!=""): ?>
      get_returid($('#noso').val());
    <?php elseif ($button=='Simpan'): ?>
      $('#modal_cari_so').on('shown.bs.modal', function (e) {
        $("#modal_cari_so #keyword_so").focus();
      });
      $('#modal_cari_so').modal('show');
    <?php endif ?>

    <?php if ($button=='Simpan'): ?>
      $('#tdetail #modal_cari_so').modal('show');
    <?php endif ?>

    $(window).keydown(function(e){
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName !="button" ){
          e.preventDefault();
          return false;
        }
      }
    });
  });

  var formHasChanged = false;
  var submitted = false;
  $(document).on('change', 'form input, form select, form textarea', function (e) {
    formHasChanged = true;
  });
  $(document).ready(function () {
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
  });

  <?php if ($button=="Update") { ?>
   tampil_pd();
 <?php } ?>

 function get_returid(so){
  $.ajax({
    url: site+"rj/get_rj_id",
    type: "post",
    data: {
      'so':so
    }
  })
  .done(function (data){
    if (data=="") {
      reset_tr();
    } else {
      data = JSON.parse(data);
        // $("#RJANo").val(data.id_rj);
        $("#tglso").val(data.SOTgl);
        $("#idsales").val(data.SaANo);
        $("#tab1 #sales").val(data.SaNm);
        $("#idcustomer").val(data.CsANo);
        $("#customer").val(data.SOCsNm);
        $("#ketso").text(data.SOKet);
        $("#alamat").text(data.SOAlmt);
        get_detail();
      }
    })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+textStatus, errorThrown);
    console.log(jqXHR.responseText);
  });
}

function pilih(tr) {
  td = $(tr).find('td');
  $("#noso").val($(td[6]).text());
  $("#tglso").val($(td[5]).text());
  $("#customer").val($(td[12]).text());
  $("#idcustomer").val($(td[12]).text());
  $("#idsales").val($(td[7]).text());
  $("#sales").val($(td[7]).text());
  $("#alamat").val($(td[13]).text());
  $("#ketso").val($(td[9]).text());
  so = $(td[6]).text();

  $.ajax({
    url: site+"rj/get_do_id",
    type: "post",
    data: {
      'so':so
    }
  })
  .done(function (data){
      // $("#RJANo").val(data.trim());
      get_detail();
    })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+textStatus, errorThrown);
    console.log(jqXHR);
  });

};

function get_detail() {
  SoANo = $('#noso').val();
  $.ajax({
    url: site+"rj/get_detail",
    type: "post",
    data: {'SoANo':SoANo}
  })
  .done(function(data){
    $("#tbl_produk tbody").html(data);
    hitung_total();
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
    console.log(jqXHR.responseText);
  });
}

function get_referensi() {
  RJANo = $('#RJANo').val();
  $.ajax({
    url: site+"rj/get_produk",
    type: "post",
    data: {'RJANo':RJANo}
  })
  .done(function(data){
    $("#tbl_produk tbody").html(data);
    hitung_total();
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
    console.log(jqXHR.responseText);
  });
}

function tampil_pd() {
  RJANo = $('#RJANo').val();
  $.ajax({
    url: site+"rj/get_produk/<?php echo $button ?>",
    type: "post",
    data: {'RJANo':RJANo}
  })
  .done(function(data){
    $("#tbl_produk tbody").html(data);
    hitung_total();
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
    console.log(jqXHR.responseText);
  });
}


function cari(){
  $('#modalcari').modal('show');
  $.ajax({
    url: site+"rj/get_so",
    type: "post",
    data: {}
  })
  .done(function(data){
    $("#modalcari #tbl_so tbody").html(data);
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
    console.log(jqXHR.responseText);
  });
}

function hitung_qty(e,a) {
  keys = [37,38,39,40,8,16,17,18,35,36,109,110,9];
  hrg = parseFloat($($(a).closest("tr").find("td>input.hjk")).val().replace(/[^0-9-.]/g,''));
  hrg = isNaN(hrg)?0:hrg;
  qty = parseFloat($($(a).closest("tr").find("td>input.DRJQty")).val());
  qty = isNaN(qty)?0:qty;

  tot = (hrg*qty).toLocaleString(local, {minimumFractionDigits: 2});
  $($($(a).closest("tr").find("td")[12]).text(tot));

  hitung_total();
}


function hitung_total() {
  tr = $("#tbl_produk tr");
  total = 0;
  for(i=0; i<tr.length; i++){
    hrg = $($(tr[i]).find('td')[12]);
    hrg = parseFloat($(hrg).text().replace(/[^0-9-.]/g,''));
    total += isNaN(hrg)?0:hrg;
  }
  $("#total").val(parseFloat(total).toLocaleString(locale, {minimumFractionDigits: 2}));
}

function bayar_baru() {
      ket_byr = "i";
      seq_byr = $("#tab4 #table_bayarso tr").length;
      $("#tab4 #no_pem").val("");
      $("#tab4 #tanggal_byr").val("<?php echo date("d/m/Y"); ?>");
      $("#tab4 #id_tipe").removeAttr("disabled").val("");
      $("#tab4 #tipe").removeAttr("disabled").val("");
      $("#tab4 #id_bank").removeAttr("disabled").val("");
      $("#tab4 #bank").removeAttr("disabled").val("");
      $("#tab4 #plhbank").removeAttr("disabled").val("");
      $("#tab4 #ket_byr").removeAttr("disabled").val("");
      $("#tab4 #bayar_rp").removeAttr("disabled").val("");
      $("#tab4 #nofp").removeAttr("disabled").val("");
      $("#tab4 #bayar_rp").removeAttr("readonly").val("");
      $("#tab4 #bayar_rp_old").val("");
      $("#tab4 #biaya").removeAttr("disabled").val("");
      $("#tab4 #tanggal_byr").removeAttr("disabled");
      $("#tab4 #refgiro").val("");
      $("#tab4 #kembali").val("");
      $("#tab4 #kembali_old").val("");
      $("#tab4 #tempo").val("");
      $("#tab4 #btn_baru_byr").attr("disabled",true);
      $("#tab4 #btn_edit_byr").attr("disabled",true);
      $("#tab4 #btn_hapus_byr").attr("disabled",true);
      $("#tab4 #btn_simpan_byr").removeAttr("disabled");
      $("#tab4 #btn_close_byr").removeAttr("disabled");
      $("#tab4 #ckdp").removeAttr("disabled");
      $("#tab4 #tipe").val("0002"); //cash
  }
</script>
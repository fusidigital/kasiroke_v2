<div class="box box-primary">
  <div class="box-body">
    <section class="col-sm-6">
      <div class="form-group col-sm-7">
        <label for="char">KB#</label>
          <input type="hidden" name="kbprint" id="kbprint" value="<?php echo $KBPrint==""?"0":$KBPrint; ?>">
        <input type="text" class="form-control input-sm" readonly name="KBANo" id="KBANo" placeholder="Nomor KB" value="<?php echo $KBANo ?>" />
      </div>
      <div class="form-group col-sm-offset-2 col-sm-3">
        <label for="char">Tanggal <?php echo form_error('KBTgl') ?></label>
        <input type="text" name="KBTgl" class="form-control input-sm" readonly id="KBTgl" placeholder="Tanggal" value="<?php echo tgl($KBTgl); ?>" />
      </div>
      <div class="form-group">
        <div class="col-sm-3">
          <label for="varchar">ID Supplier</label>
          <input type="text" class="form-control input-sm"  readonly name="SpANo" id="SpANo" placeholder="ID Supplier" value="<?php echo $SpANo ?>" />
        </div>
        <div class="col-sm-9">
          <label for="varchar">Supplier</label>
          <div class="input-group">
            <input type="text" class="form-control input-sm" readonly name="nama_sup" id="nama_sup" placeholder="Nama Supplier" value="<?php echo $SpNm ?>" />
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier") ?>?q='+$('#SpANo').val(),'_blank');" class="btn btn-sm btn-default" title="Link Supplier"><i class="fa fa-link"></i></button>
            </div>
          </div>

        </div>
      </div>
    </section>
    <section class="col-sm-6">
      <div class="form-group col-sm-offset-4 col-sm-8">
        <label>TOTAL</label>
        <div class="input-group">
          <span class="input-group-addon bg-blue text-bold">Rp</span>
          <input type="text" name="total_kb" id="total_kb" readonly class="form-control input-lg currency text-right bg-blue text-bold">
        </div>
      </div>
    </section>

    <div class="nav-tabs-custom col-sm-12">
      <ul class="nav nav-tabs">
        <li><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
        <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Pembelian & Retur</a></li>
        <li><a href="#tab3" data-toggle="tab" aria-expanded="false">Pembayaran</a></li>
      </ul>
      <div class="tab-content bg">
        <!-- tab info produk -->
        <div class="tab-pane" id="tab1">
          <div class="form-group">
            <label for="varchar">Keterangan <?php echo form_error('KBKet') ?></label>
            <textarea class="form-control input-sm" readonly name="KBKet" id="KBKet"><?php echo $KBKet; ?></textarea>
          </div>
        </div>
        <!-- tabs 2 -->
        <div class="tab-pane active" id="tab2">
          <div class="col-sm-11">
            <div class="col-sm-2 form-group">
              <label>Referensi</label>
              <input class="form-control input-sm " name="ref" id="ref"> 
            </div>
            <div class="col-sm-6 form-group">
              <label>Kode Referensi <span class="msg"></span></label>
              <div class="input-group">
                <input type="text" class="form-control input-sm " name="id_ref" id="id_ref"  readonly />
                <div class="input-group-btn">
                  <button type="button" onclick="goto_ref()" class="btn btn-sm btn-default" title="Link Supplier"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
            <div class="col-sm-2 form-group">
              <label>Tanggal</label>
              <input type="text" class="form-control input-sm" name="tanggal_ref" id="tanggal_ref"  readonly />
            </div>
            <div class="col-sm-2 form-group">
              <label>Semula Rp.</label>
              <input type="text" class="form-control input-sm currency text-right" name="semula" id="semula" readonly />
            </div>
            <div class="col-sm-offset-8 col-sm-2 form-group">
              <label>Penyesuaian Rp <span class="msg"></span></label>
              <input type="text" class="form-control input-sm currency text-right" name="penyesuaian" id="penyesuaian"  value="" />
            </div>
            <div class="col-sm-2 form-group">
              <label>Total Rp</label>
              <input type="text" class="form-control input-sm currency text-right"  name="total" id="total"  value="0" readonly />
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-bordered " id="tbl_produk">
              <thead>
                <tr>
                  <th>No.</th>
                  <th class="text-center">Ref</th>
                  <th class="text-center">No Referensi</th>
                  <th class="text-center">Tanggal</th>
                  <th class="text-center">Semula</th>
                  <th class="text-center">Penyesuaian</th>
                  <th class="text-center">Total</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
        <!-- tabs 3 -->
        <!-- tabs 3 -->
        <div class="tab-pane" id="tab3">
          <label class="text-red" id="pesan"></label>
          <div class="col-sm-12 bg-gray text-left" style="padding: 5px;margin-bottom: 5px;">
            <div class="col-sm-6">
             <button type="button" id="btn_baru_byr" class="btn btn-sm btn-default" onclick="bayar_baru()" title="Tambah Baru"><i class="fa fa-plus-circle "></i></button>
             <button type="button" id="btn_edit_byr" class="btn btn-sm btn-default" onclick="bayar_edit()" title="Edit Pembayaran"><i class="fa fa-pencil "></i></button>
             <button type="button" id="btn_hapus_byr" class="btn btn-sm btn-danger" onclick="bayar_hapus()" title="Hapus Pembayaran"><i class="fa fa-trash-o "></i></button>
             <button type="button" id="btn_simpan_byr" class="btn btn-sm btn-info" disabled onclick="simpan_bayarkb()" title="Simpan Bayar"><i class="fa fa-check "></i></button>
             <button type="button" id="btn_close_byr" class="btn btn-sm btn-danger" disabled onclick="bayar_close()" title="Batal"><i class="fa fa-close "></i></button>
           </div>
         </div> 
         <div class="col-sm-4 form-horizontal">
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">No</label>
            <div class="col-sm-9">
              <input disabled  type="text" class="form-control input-sm" name="no_pem" id="no_pem" />
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Tipe</label>
            <div class="col-sm-9">
              <input type="hidden" id="tombol">
              <input disabled type="hidden" name="id_tipe" id="id_tipe">
              <input type="hidden" id="id_tipe_lama">
              <input disabled type="hidden" name="jns_tipe" id="jns_tipe">
              <select class="form-control input-sm" disabled name="tipe" id="tipe" onchange="pilih_tipe($(this).val())" >
                <option value=""></option>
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
        <label class="control-label col-sm-5 text-left">Ref. No</label>
        <div class="col-sm-7">
          <div class="input-group">
            <div class="input-group-btn">
              <button disabled type="button" id="btnref" onclick="ref_bayar()" class="btn btn-sm btn-default"><i class="fa fa-search"></i></button>
            </div>
            <input type="hidden" id="stts_cair_giro"/>
            <input type="hidden" id="refgiro_lama"/>
            <input disabled readonly type="search" class="form-control input-sm" name="refgiro" id="refgiro" placeholder="" />
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo base_url() ?>transfer_keluar?q='+$('#refgiro').val(),'_blank');" class="btn btn-sm btn-default" title="Link"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-sm-5 text-left">Jatuh Tempo</label>
        <div class="col-sm-7">
          <input disabled type="text" class="form-control input-sm date" name="tempo" id="tempo" />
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
        <label class="control-label col-sm-6">Kembali Rp :</label>
        <div class="col-sm-6">
          <input readonly type="text" class="form-control text-right currency input-sm bg-blue" name="totkembali" id="totkembali" value="0" />
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-sm-6">Sisa Rp :</label>
        <div class="col-sm-6">
          <input readonly type="text" class="form-control text-right currency input-sm bg-blue" name="sisa" id="sisa" value="0" />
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
          <input type="hidden" id="bayar_rp_lama">
          <input disabled type="text" onkeyup="hitung_totbyr()" onchange="hitung_totbyr()" class="form-control text-right input-lg currency" name="bayar_rp" id="bayar_rp" value="0" />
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
  <!-- tab3 -->
</div>
</div>
</div>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type='text/javascript'>
  var site = "<?php echo site_url();?>";
  var locale = "en-US";

  $(document).ready(function() {
    tampil_det();
    tampil_byr();
    $("input.date").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
    $("input.date").datepicker({
     format: 'dd/mm/yyyy',
     autoclose: true,
     forceParse: true,
     Default: true,
     pickDate: true,
     todayHighlight: true,
   });
  });

  function hitung_biaya(){
    p = parseFloat($("#biaya").val().replace(/[^0-9-.]/g,''));
    p = isNaN(p)?0:p;
    bayar = parseFloat($("#bayar_rp").val().replace(/[^0-9-.]/g,''));
    bayar = isNaN(bayar)?0:bayar;
    by = (p/100)*bayar;
    $("#biayarp").val(parseFloat(by).toLocaleString(locale, {minimumFractionDigits: 2}));
  }


  function hitung_bayar(){
    tr = $("#table_bayarso tr");
    total = parseFloat($("#total_kb").val().replace(/[^0-9-.]/g,''));
    totbayar = 0;
    kbl = 0;
    for(i=0; i<tr.length; i++){
      td_bayar = $($(tr[i]).find('td')[6]);
      td_bayar = parseFloat($(td_bayar).text().replace(/[^0-9-.]/g,''));
      totbayar += isNaN(td_bayar)?0:td_bayar;

      td_kbl = $($(tr[i]).find('td')[7]);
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

    tot = parseFloat($("#total_kb").val().replace(/[^0-9-.]/g,''));
    terbayar = parseFloat($("#terbayar").val().replace(/[^0-9-.]/g,''));
    sis = parseFloat($("#sisa").val().replace(/[^0-9-.]/g,''));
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

  function hitung_total() {
    tr = $("#tbl_produk tr");
    total = 0;
    for(i=0; i<tr.length; i++){
      td = $($(tr[i]).find('td')[6]);
      td = parseFloat($(td).text().replace(/[^0-9-.]/g,''));
      total += isNaN(td)?0:td;
    }
    $("#total_kb").val(parseFloat(total).toLocaleString(locale, {minimumFractionDigits: 2}));
  }

  function tampil_det() {
    KBANo = $('#KBANo').val();
    if (KBANo!='') {
      $.ajax({
        url: site+"kontrabon/tampil_det_update/read",
        type: "post",
        data: {'KBANo':KBANo}
      })
      .done(function (data){
        $("#tbl_produk tbody").html(data);
        $("#tbl_produk .edt").hide();
        $("#tbl_produk .sp").show();
        hitung_total();
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR);
      });
    }
  }

  function tampil_byr() {
    KBANo = $('#KBANo').val();
    if (KBANo!='') {
      $.ajax({
        url: site+"kontrabon/get_detbayar/read",
        type: "post",
        data: {'KBANo':KBANo}
      })
      .done(function (data){
        $("#table_bayarso tbody").html(data);
        hitung_bayar();
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }

  function simpan_bayarkb() {
    KBANo      = $('#KBANo').val();
    BKBANo      = $('#no_pem').val();
    BKBTgl      = $('#tanggal_byr').val();
    tempo      = $('#tempo').val();
    TBANo       = $('#id_tipe').val();
    TBANo_lama  = $('#id_tipe_lama').val();
    tipe        = $('#tipe').val();
    BKBRefNo    = $('#refgiro').val();
    BKBRefNo_lama= $('#refgiro_lama').val();
    BKBBank     = $('#id_bank').val();
    BKBKet      = $('#ket_byr').val();
    BKBRp       = $('#bayar_rp').val();
    BKBRp_lama  = $('#bayar_rp_lama').val();
    BKBKbl      = $('#kembali').val();
    BKBBiaya    = $('#biayarp').val();
    tombol      = $('#tombol').val();
    if ($('#tipe option:selected').attr('data-jns') == "T") {
      if ($('#detail #refgiro').val() == '') {
        showMsg('Peringatan', 'Ref. No harus diisi');
        return;
      }
    }

    if ($('#total_kb').val()=="0") {
      showMsg('Peringatan','Total Masih Kosong');
    } else if($('#tab3 #tipe').val()=="" || $('#tab3 #tipe').val()==null){
      showMsg('Peringatan','Tipe Pembayaran masih Kosong');
      $('#tipe').closest(".form-group").addClass("has-error");
      $('#tipe').focus();
    } else if($('#tab3 #bayar_rp').val()=="" || $('#tab3 #bayar_rp').val()=="0"){
      showMsg('Peringatan','Pembayaran masih Kosong');
    } else if($('#bayar_rp').val().trim()==""){
      showMsg('Peringatan','Jumlah Bayar Masih Kosong');
      $('#bayar_rp').closest(".form-group").addClass("has-error");
      $('#bayar_rp').focus();
    } else{
      $.ajax({
        url: site+"kontrabon/tambah_byr",
        type: "post",
        data: {
          'KBANo':KBANo, 'BKBANo':BKBANo,  'BKBTgl':BKBTgl, 'TBANo':TBANo, 'TBANo_lama':TBANo_lama, 'BKBRefNo':BKBRefNo, 'BKBRefNo_lama':BKBRefNo_lama, 'BKBBank':BKBBank, 
          'BKBKet':BKBKet,  'BKBRp':BKBRp, 'BKBRp_lama':BKBRp_lama, 'BKBKbl':BKBKbl,  'BKBBiaya':BKBBiaya, 'tombol':tombol,'tempo':tempo
        }
      })
      .done(function (data){
        $("#table_bayarso tbody").html(data);
        tampil_byr();
        dt = data.split("|");
        if (dt[0].trim()=="simpan") {
          showMsg('Informasi','Pembayaran KB <strong>'+dt[1].trim()+'</strong> berhasil disimpan');
        }else if(dt[0].trim()=="edit"){
          showMsg('Informasi','Pembayaran KB <strong>'+dt[1].trim()+'</strong> berhasil edit');
        }
        bayar_close();
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }

  function bayar_baru() {
    ket_byr = "i";
    $('#tab3 #tombol').val("baru");
    seq_byr = $("#tab3 #table_bayarso tr").length;
    $("#tab3 #no_pem").val("");
    $("#tab3 #tanggal_byr").val("<?php echo date("d/m/Y"); ?>");
    $("#tab3 #id_tipe").removeAttr("disabled").val("");
    $("#tab3 #tipe").removeAttr("disabled").val("");
    $("#tab3 #id_bank").removeAttr("disabled").val("");
    $("#tab3 #bank").removeAttr("disabled").val("");
    $("#tab3 #plhbank").removeAttr("disabled").val("");
    $("#tab3 #ket_byr").removeAttr("disabled").val("");
    $("#tab3 #bayar_rp").removeAttr("disabled").val("");
    $("#tab3 #biaya").removeAttr("disabled").val("");
    $("#tab3 #tanggal_byr").removeAttr("disabled");
    $("#tab3 #refgiro").val("");
    $("#tab3 #kembali").val("");
    $("#tab3 #tempo").val("");
    $("#tab3 #tempo").attr("disabled",false).val("");
    $("#tab3 #btn_baru_byr").attr("disabled",true);
    $("#tab3 #btn_edit_byr").attr("disabled",true);
    $("#tab3 #btn_hapus_byr").attr("disabled",true);
    $("#tab3 #btn_simpan_byr").removeAttr("disabled");
    $("#tab3 #btn_close_byr").removeAttr("disabled");
      $("#tab3 #tipe").val("0002"); //cash
    }

    function bayar_edit() {
      if ($("#tab3 #no_pem").val()=="") {
        showMsg("Peringatan","Silahkan pilih data pembayaran terlebih dahulu");
      } else {
        if ($('#tab3 #refgiro').val()!="") {
          $("#tab3 #refgiro").removeAttr("disabled");
        }
        cek_bayar_giro();
        $('#tab3 #tombol').val("edit");
        $("#tab3 #id_tipe").removeAttr("disabled");
        $("#tab3 #tipe").removeAttr("disabled");
        $("#tab3 #id_bank").removeAttr("disabled");
        $("#tab3 #bank").removeAttr("disabled");
        $("#tab3 #plhbank").removeAttr("disabled");
        $("#tab3 #ket_byr").removeAttr("disabled");
        $("#tab3 #bayar_rp").removeAttr("disabled");
        $("#tab3 #biaya").removeAttr("disabled");
  $("#tab3 #tempo").attr("disabled",false).val("");
        $("#tab3 #tanggal_byr").removeAttr("disabled");
        $("#tab3 #btn_baru_byr").attr("disabled",true);
        $("#tab3 #btn_edit_byr").attr("disabled",true);
        $("#tab3 #btn_hapus_byr").attr("disabled",true);
        $("#tab3 #btn_simpan_byr").removeAttr("disabled");
        $("#tab3 #btn_close_byr").removeAttr("disabled");
        $("#tab3 #tempo").removeAttr("disabled");
      }
    }

    function read_byr(a){
      ket_byr = "r";
      seq_byr = a[0].rowIndex;
      tr = $(a).closest('tr');
      $('tbody>tr').removeClass("info");
      $(tr).addClass("info");
      no_pem        = $($(tr).find("td")[0]).text();
      tgl           = $($(tr).find("td")[1]).text();
      tipe          = $($(tr).find("td .tipe")).text();
      id_tipe       = $($(tr).find("td .id_tipe")).text();
      refgiro       = $($(tr).find("td")[3]).text();
      bank          = $($(tr).find("td")[4]).text();
      keterangan_byr= $($(tr).find("td")[5]).text();
      bayar_rp      = $($(tr).find("td")[6]).text();
      kembali       = $($(tr).find("td")[7]).text();
      biayaper      = $($(tr).find("td")[8]).text();
      biayarp       = $($(tr).find("td")[9]).text();

      $('#tab3 #no_pem').val(no_pem);
      $('#tab3 #tanggal_byr').val(tgl);
      $('#tab3 #id_tipe').val(id_tipe);
      $('#tab3 #id_tipe_lama').val(id_tipe);
      $('#tab3 #tipe').val(id_tipe);
      $('#tab3 #refgiro').val(refgiro);
      $('#tab3 #refgiro_lama').val(refgiro);
      $('#tab3 #id_bank').val(bank);
      $('#tab3 #bank').val(bank);
      $('#tab3 #plhbank').val(bank);
      $('#tab3 #ket_byr').val(keterangan_byr);
      $('#tab3 #bayar_rp').val(bayar_rp);
      $('#tab3 #bayar_rp_lama').val(bayar_rp);
      $('#tab3 #kembali').val(kembali);
      $('#tab3 #biaya').val(biayaper);
      $('#tab3 #biayarp').val(biayarp);
      $("#tab3 #btn_baru_byr").attr("disabled",false);
      $("#tab3 #btn_edit_byr").attr("disabled",false);
      $("#tab3 #btn_hapus_byr").attr("disabled",false);
      $("#tab3 #btn_simpan_byr").attr("disabled",true);
      $("#tab3 #btn_close_byr").attr("disabled",true);
    }

    function bayar_close() {
      ket_byr = "r";
      $('#tab3 #tombol').val("close");
      $(".form-group").removeClass("has-error");
      $("#tab3 #no_pem").val("");
      $("#tab3 #refgiro").attr("disabled",true).val("");
      $("#tab3 #kembali").val("");
      $("#tab3 #biayarp").val("");
      $("#tab3 #id_tipe").attr("disabled",true).val("");
      $("#tab3 #tipe").attr("disabled",true).val("");
      $("#tab3 #id_bank").attr("disabled",true).val("");
      $("#tab3 #bank").attr("disabled",true).val("");
      $("#tab3 #plhbank").attr("disabled",true).val("");
      $("#tab3 #ket_byr").attr("disabled",true).val("");
      $("#tab3 #bayar_rp").attr("disabled",true).val("");
      $("#tab3 #biaya").attr("disabled",true).val("");
      $("#tab3 #tanggal_byr").attr("disabled",true);
      $("#tab3 #tempo").attr("disabled",true).val("");
      $("#tab3 #btn_baru_byr").removeAttr("disabled");
      $("#tab3 #btn_edit_byr").removeAttr("disabled");
      $("#tab3 #btn_hapus_byr").removeAttr("disabled");
      $("#tab3 #btn_simpan_byr").attr("disabled",true);
      $("#tab3 #btn_close_byr").attr("disabled",true);
      $('#tab3 #table_bayarso tr').removeClass("info").removeClass("success");
    }

    function hapus_byrok() {
      kbano = $("#tab3 #no_pem").val();
      tipe = $("#tab3 #id_tipe").val();
      giro = $("#tab3 #refgiro").val();
      rp = $("#tab3 #bayar_rp").val();
      $.ajax({
        url: site+"kontrabon/hapus_byr",
        type: "post",
        data: {'BKBANo':kbano, 'tipe':tipe, 'giro':giro, 'rp':rp}
      })
      .done(function (data){
        $('#modalHapus').modal('hide');
        if (data.trim()=="OK") {
          showMsg('Informasi','Data KB <strong>'+kbano+'</strong> berhasil dihapus');
          show_detail();
        } else if(data.trim()=="notfound"){
          showMsg("Peringatan","Data tidak ditemukan");
          show_detail();
        } 
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }


    function bayar_hapus() {
      if (<?php echo cek_akses('hbkb')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        if ($("#tab3 #bayar_rp").val()=="" || $("#tab3 #bayar_rp").val()=="0") {
          showMsg("Peringatan","Silahkan pilih data pembayaran terlebih dahulu");
        } else {
          swal({
            title: "Konfirmasi Hapus Pembayaran",
            text: "Yakin hapus pembayaran "+$("#tab3 #tipe option:selected").text()+" Rp. "+$("#tab3 #bayar_rp").val()+"?",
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
              // hapus
              hapus_byrok();
              tampil_byr();
              bayar_close();
              break;
            }
          });
        }
      }
    }

    function pilih_giro(tr) {
      td = $(tr).find('td');
      nom = parseFloat($(td[3]).text());
      used = parseFloat($(td[4]).text());
      sis = (nom - used);

      $("#refgiro").val($(td[2]).text());
      $("#plhbank").val($(td[9]).text());
      $("#bank").val($(td[9]).text());
      $("#bayar_rp").val(sis);
    }

    function pilih_tk(tr) {
      td = $(tr).find('td');
      nom = parseFloat($(td[3]).text());
      used = parseFloat($(td[4]).text());
      sis = (nom - used);

      $("#refgiro").val($(td[2]).text());
      $("#plhbank").val($(td[7]).text());
      $("#bank").val($(td[7]).text());
      $("#bayar_rp").val(sis);
    }

    function ref_bayar(){
      if (a.trim()=="G") {
        $('#modal_cari_refgiro').modal('show');
      } else if (a.trim()=="T") {
        $('#modal_cari_reftk').modal('show');
      }
    }
    function set_ref() {
      a = $("#tab3 #jns_tipe").val();
      if (a.trim()=="G" || a.trim()=="T") {
        $("#refgiro").removeAttr("disabled");
        $("#btnref").removeAttr("disabled");
        $("#refgiro").focus();
      }else {
        $("#refgiro").attr("disabled",true);
        $("#btnref").attr("disabled",true);
      }
      $("#refgiro").val("");
    }
    function pilih_tipe(a){
      $("#tab3 #id_tipe").val(a);
      $("#tab3 #jns_tipe").val($('#tipe option:selected').attr('data-jns'));
      set_ref();
    }
    function cek_bayar_giro() {
      GiNo = $('#refgiro').val();
      $.ajax({
        url: site+"kontrabon/cek_bayar_giro",
        type: "post",
        data: {'GiNo':GiNo}
      })
      .done(function (data){
        if (data.trim()=="1") {
          $('#stts_cair_giro').val("cair");
        }else{
          $('#stts_cair_giro').val("belum cair");
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
      });
    }
    function edit_det(a,s){
      ket = "u";
      seq = s;
      tr = $(a).closest('tr');
      $('tbody>tr').removeClass("info");
      $(tr).addClass("info");
      jns     = $($(tr).find("td")[1]).text();
      ref   = $($(tr).find("td")[2]).text();
      tgl     = $($(tr).find("td")[3]).text();
      semula  = $($(tr).find("td")[4]).text();
      peny    = $($(tr).find("td>.penyesuaian")).text();
      tot     = $($(tr).find("td")[6]).text();

      $("#ref").val(jns);
      $("#id_ref").val(ref);
      $("#tanggal_ref").val(tgl);
      $("#semula").val(semula);
      $("#penyesuaian").val(peny);
      $("#total").val(tot);
    }

    function goto_ref() {
      tipe = $("#ref").val();
      refno = encodeURI($('#id_ref').val());
      url = "";
      if (tipe.trim()=="B") {
        url = "blrefbm?q="+refno;
      } else if(tipe.trim()=="R") {
        url = "bkrefrb?q="+refno.replace('/','_');
      } else if(tipe.trim()=="P") {
        url = "porefso?q="+refno;
      }
      if (url!="" && refno.trim()!="") {
        javascript:window.open('<?php echo base_url() ?>'+url,'_blank');
      }
    }

  </script>

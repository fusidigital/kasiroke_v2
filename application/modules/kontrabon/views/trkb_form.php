<form action="<?php echo $action; ?>" method="post">
  <div class="box box-primary">
    <div class="box-body">
      <section class="col-sm-6">
        <div class="form-group col-sm-7">
          <label for="char">KB#</label>
          <input type="hidden" name="kbprint" id="kbprint" value="<?php echo $KBPrint==""?"0":$KBPrint; ?>">
          <input type="text" class="form-control input-sm" readonly name="KBANo" id="KBANo" placeholder="Auto" value="<?php echo $KBANo ?>" />
        </div>
        <div class="form-group col-sm-offset-2 col-sm-3">
          <label for="char">Tanggal <?php echo form_error('KBTgl') ?></label>
          <input type="text" name="KBTgl" class="form-control input-sm date" id="KBTgl" placeholder="Tanggal" value="<?php echo tgl($KBTgl); ?>" />
        </div>
        <div class="form-group">
          <div class="col-sm-12">
            <label for="varchar">ID Supplier</label>
            <div class="input-group">
              <div class="input-group-btn">
                <button type="button" class="btn btn-sm btn-default" onclick="cari_supp()"><i class="fa fa-search"></i></button>
              </div>
              <input type="text" class="form-control input-sm"  readonly required name="SpANo" id="SpANo" placeholder="ID Supplier" value="<?php echo $SpANo ?>" />
              <span class="input-group-addon" style="padding: 0; border:none; width: 0;"></span>
              <input type="text" class="form-control input-sm" readonly name="nama_sup" id="nama_sup" placeholder="Nama Supplier" value="<?php echo $SpNm ?>" />
              <input type="hidden" name="top_supp" id="top_supp" value="0">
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
            <input value="0" type="text" name="total_kb" id="total_kb" class="form-control input-lg currency text-right bg-blue text-bold">
          </div>
        </div>
      </section>

      <div class="nav-tabs-custom col-sm-12" id="po_tab">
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
              <textarea class="form-control input-sm" name="KBKet" id="KBKet"><?php echo $KBKet; ?></textarea>
            </div>
          </div>
          <!-- tabs 2 -->
          <div class="tab-pane active" id="tab2">
            <div class="row" style="margin:0">
              <div class="col-sm-1 bg-gray text-center">
                <label>Actions </label><br>
                <p>
                  <button type="button" id="btn_tambah_pd" class="btn btn-xs btn-success" onclick="tambah_det()" title="Tambah Referensi"><i class="fa fa-check"></i></button>
                  <button type="button" class="btn btn-xs btn-primary" onclick="reset_det()" title="Reset"><i class="fa fa-refresh"></i></button>
                </p>
              </div> 
              <div class="col-sm-11">
                <div class="col-sm-2 form-group">
                  <label>Referensi <span class="msg"></span></label>
                  <select class="form-control input-sm " name="ref" id="ref" onclick="reset_ref()" disabled onchange="$('#select1').val($(this).val())"> 
                    <option value="B"> BL ref. BM</option>
                    <option value="P"> BL ref. PO</option>
                    <option value="K"> BL .</option>
                    <option value="R"> RB/Retur Beli</option>
                  </select>
                </div>
                <div class="col-sm-6 form-group">
                  <label>Kode Referensi <span class="msg"></span></label>
                  <div class="input-group">
                    <div class="input-group-btn">
                      <button type="button" class="btn btn-default btn-sm" onclick="cari_ref()"><i class="fa fa-search"></i></button>
                    </div>
                    <input type="text" class="form-control input-sm " name="id_ref" id="id_ref"  readonly />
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
                  <input type="text" class="form-control input-sm currency text-right" onkeyup="hitung_tot()" onchange="hitung_tot()" name="penyesuaian" id="penyesuaian"  value="" />
                </div>
                <div class="col-sm-2 form-group">
                  <label>Total Rp</label>
                  <input type="text" class="form-control input-sm currency text-right"  name="total" id="total"  value="0" readonly />
                </div>
              </div>
              <div class="col-sm-12" style="margin-top:15px;">
                <div class="table-responsive">
                  <table class="table table-bordered " id="tbl_produk">
                    <thead>
                      <tr>
                        <th>No.</th>
                        <th class="text-center">Action</th>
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
            </div>
          </div>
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
                <input disabled type="hidden" name="id_tipe" id="id_tipe">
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
              <input disabled readonly type="search" class="form-control input-sm" name="refgiro" id="refgiro" placeholder="" />
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo base_url() ?>giro_keluar/'+$('#refgiro').val(),'_blank');" class="btn btn-sm btn-default" title="Link"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-sm-5 text-left">Jatuh Tempo</label>
          <div class="col-sm-7">
            <input type="text" disabled class="form-control input-sm date" name="tempo" id="tempo" />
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
</form>

<div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Referensi</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus nomor referensi <strong><span id="hps_pd"></span></strong> dalam Kontra Bon ini?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="button" id="btnhapus" value="" onclick="hapus_det_y($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>

<div class="modal fade bs-example-modal-sm" id="modalHapus_byr" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Pembayaran</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus pembayaran dengan nomor <strong><span id="hps_pd"></span></strong> dalam Kontra Bon ini?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="button" id="btnhapus" value="" onclick="hapus_byr_y($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>
<div class="modal fade bs-example-modal-sm" id="mdl_alert" tabindex="-1" role="dialog" aria-labelledby="alert">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Peringatan</h4>
      </div>
      <div class="modal-body">
        <p class="isi_pesan"></p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">OK</button>
        </p>
      </div>
    </div>
  </div>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type='text/javascript'>
  var site = "<?php echo site_url();?>";
  var locale = "en-US";

  $(document).ready(function() {
    $("input.date").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
    $("input.date").datepicker({
     format: 'dd/mm/yyyy',
     autoclose: true,
     forceParse: true,
     Default: true,
     pickDate: true,
     todayHighlight: true,
   });
    $(window).keydown(function(event){
      if(event.keyCode == 13) {
        event.preventDefault();
        return false;
      }
    });
    $('input.currency').change(function(event) {
      if(event.which >= 37 && event.which <= 40) return;
      $(this).val(function(index, value) {
        if (value=='') {return '0';}
        else {
          d = parseFloat(value.replace(/[^0-9-.]/g,''));
          d = isNaN(d)?0:d;
          return d.toLocaleString(locale, {minimumFractionDigits: 2});
        }
      });
    });

    $('input.currency').focus(function(){
      $(this).select();
    });

    <?php if ($button=="Update") {  ?>
      tampil_det_update();
    <?php } ?>
    
    // tampil_byr();
  });

  function show_alert(pesan) {
    $('#mdl_alert .isi_pesan').html(pesan);
    $('#mdl_alert').modal('show');
  }

  var formHasChanged = false;
  var submitted = false;
  $(document).on('change', 'form input, form select, form textarea', function (e) {
    formHasChanged = true;
  });
  $(document).ready(function() {
    window.onbeforeunload = function(e) {
      if (formHasChanged && !submitted) {
        var message = "You have not saved your changes.", e = e || window.event;
        if (e) {
          e.returnValue = message;
        }
        return message;
      }
    }
    if ($('#SpANo').val().trim()!="") {
      $('#ref').removeAttr('disabled');
      $('#id_ref').removeAttr('disabled');
    }
    $("form").submit(function() {
     submitted = true;
   });
    reset_det();
  });


  $('#btn_simpan').click(function() {
    inp = $('#tab1').find("input[required]");
    txt = $('#tab1').find("textarea[required]");
    vld = true;
    if($("#tbl_produk tbody>tr").length==0){
      vld = false;
      $("#msg_pd").html("<i class='fa fa-warning'></i> Tambahkan minimal 1 produk");
      $('#po_tab li>a[href="#tab2"]').tab('show');
    }
    if (vld) {
      for (var i = 0; i < inp.length; i++) {
        if($(inp[i]).val()=="")
          vld = false;
      }
      for (var i = 0; i < txt.length; i++) {
        if($(txt[i]).text()=="")
          vld = false;
      }
      if (!vld)
        $('#po_tab li>a[href="#tab1"]').tab('show');
    }
    return vld;
  });

  function hitung_biaya(){
    p = parseFloat($("#biaya").val().replace(/[^0-9-.]/g,''));
    p = isNaN(p)?0:p;
    bayar = parseFloat($("#bayar_rp").val().replace(/[^0-9-.]/g,''));
    bayar = isNaN(bayar)?0:bayar;
    by = (p/100)*bayar;
    $("#biayarp").val(parseFloat(by).toLocaleString(locale, {minimumFractionDigits: 2}));
  }


  function hitung_peny(){
    s = parseFloat($("#semula").val().replace(/[^0-9-.]/g,''));
    t = parseFloat($("#total").val().replace(/[^0-9-.]/g,''));
    t   = isNaN(t)?0:t;
    s   = isNaN(s)?0:s;
    p = t-s;
    $('#penyesuaian').val(parseFloat(p).toLocaleString(locale, {minimumFractionDigits: 2}));
  }

  function hitung_total() {
    tr = $("#tbl_produk tr");
    total = 0;
    for(i=0; i<tr.length; i++){
      td = $($(tr[i]).find('td')[7]);
      td = parseFloat($(td).text().replace(/[^0-9-.]/g,''));
      total += isNaN(td)?0:td;
    }
    $("#total_kb").val(parseFloat(total).toLocaleString(locale, {minimumFractionDigits: 2}));

    tr = $("#tbl_bayar tr");
    bayar = 0;
    kbl = 0;
    tot = 0;
    for(i=0; i<tr.length; i++){
      td_bayar = $($(tr[i]).find('td')[3]);
      td_bayar = parseFloat($(td_bayar).text().replace(/[^0-9-.]/g,''));
      bayar += isNaN(td_bayar)?0:td_bayar;

      td_kbl = $($(tr[i]).find('td')[4]);
      td_kbl = parseFloat($(td_kbl).text().replace(/[^0-9-.]/g,''));
      kbl += isNaN(td_kbl)?0:td_kbl;

      td_tot = $($(tr[i]).find('td')[7]);
      td_tot = parseFloat($(td_tot).text().replace(/[^0-9-.]/g,''));
      tot += isNaN(td_tot)?0:td_tot;
    }
    sisa = (tot-total)<0?0:(tot-total);
    $("#terbayar").val(parseFloat(bayar).toLocaleString(locale, {minimumFractionDigits: 2}));
    $("#kembali").val(parseFloat(kbl).toLocaleString(locale, {minimumFractionDigits: 2}));
    $("#sisa").val(parseFloat(sisa).toLocaleString(locale, {minimumFractionDigits: 2}));
  }


  function tampil_det_update() {
    KBANo = $('#KBANo').val();
    if (KBANo!='') {
      $.ajax({
        url: site+"kontrabon/tampil_det_update",
        type: "post",
        data: {'KBANo':KBANo}
      })
      .done(function (data){
        if (data!='') {
          $("#tbl_produk tbody").html(data);
          $("#tbl_produk .edt").hide();
          $("#tbl_produk .sp").show();
        }
        hitung_total();
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR);
      });
    }
  }

  var seq = 0;
  var ket = "i";
  var seq_byr = 0;
  var ket_byr = "i";

  function tambah_produk_cek() {
    if (cek_ref_sama()) {

    }else{
      $('.has-error').removeClass("has-error");
      jnsref      = $('#ref').val();
      noref       = $('#id_ref').val();
      tgl         = $('#tanggal_ref').val();
      semula       = $('#semula').val();
      adj          = $('#penyesuaian').val();
      tot          = $('#total').val();

      seq++;
      td =  '<tr><td class="text-center">'+seq+'</td>'+
      '<td class="text-center">'+
      '<a href="javascript:void(0);" title="Hapus Detail" '+
      'onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a></td>'+
      '<td class="text-center">'+jnsref+'</td>'+
      '<td class="text-center">'+noref+'</td>'+
      '<td>'+tgl+'</td>'+
      '<td>'+semula+'</td>'+
      '<td class="text-right">'+
      '<span class="penyesuaian">'+adj+'</span>'+
      '<span class="seq" style="display:none">'+seq+'</span>'+
      '<input type="hidden" class="jnsref" name="jnsref['+seq+']" value="'+jnsref+'">'+
      '<input type="hidden" class="noref" name="noref['+seq+']" value="'+noref+'">'+
      '<input type="hidden" class="tgl" name="tgl['+seq+']" value="'+tgl+'">'+
      '<input type="hidden" class="semula" name="semula['+seq+']" value="'+semula+'">'+
      '<input type="hidden" class="adj" name="adj['+seq+']" value="'+adj+'">'+
      '<input type="hidden" class="tot" name="tot['+seq+']" value="'+tot+'">'+
      '</td>'+
      '<td class="text-right text-bold">'+tot+'</td></tr>';
      if (ket=="i") {
        $("#tbl_produk tbody").append(td);
      } else if (ket=="u") {
        tr = $("#tbl_produk tbody tr.info");
        $(tr).html(td);
        ket ="i";
        $("#produk").removeAttr("disabled");
      }
      reset_det();
      hitung_total();
      urut_seq();
    }
  }

  function urut_seq() {
    tr = $("#tbl_produk tbody tr");
    for (var i = 0; i < tr.length; i++) {
      nmr = i+1;
      td = $(tr[i]).find("td");
      $(tr[i]).attr("onclick","edit_det($(this),"+nmr+")");
      $(td[0]).html(nmr);
      $(tr[i]).find("input.jnsref").attr("name","jnsref["+nmr+"]");
      $(tr[i]).find("input.noref").attr("name","noref["+nmr+"]");
      $(tr[i]).find("input.tgl").attr("name","tgl["+nmr+"]");
      $(tr[i]).find("input.semula").attr("name","semula["+nmr+"]");
      $(tr[i]).find("input.adj").attr("name","adj["+nmr+"]");
      $(tr[i]).find("input.tot").attr("name","tot["+nmr+"]");
    }
  }

  function edit_det(a,s){
    ket = "u";
    seq = s;
    tr = $(a).closest('tr');
    $('tbody>tr').removeClass("info");
    $(tr).addClass("info");
    jns     = $($(tr).find("td")[2]).text();
    ref   = $($(tr).find("td")[3]).text();
    tgl     = $($(tr).find("td")[4]).text();
    semula  = $($(tr).find("td")[5]).text();
    peny    = $($(tr).find("td>.penyesuaian")).text();
    tot     = $($(tr).find("td")[7]).text();

    $("#ref").val(jns);
    $("#id_ref").val(ref);
    $("#tanggal_ref").val(tgl);
    $("#semula").val(semula);
    $("#penyesuaian").val(peny);
    $("#total").val(tot);
  }

  function hapus_produk(a){
    refno = $($(a).closest('tr').find("td")[3]).text();
    seqhps  = $($(a).closest('tr').find("td>.seq")).text();

    swal({
      title: "Konfirmasi Hapus Detail",
      text: "Yakin hapus Detail "+refno+" dalam KB ini?",
      icon: "warning",
      buttons: true,
      dangerMode: true,
    })
    .then((willDelete) => {
      if (willDelete) {
        $(a).closest('tr').remove();
        reset_det();
        hitung_total();
        urut_seq();
        swal("Detail "+refno+" berhasil dihapus.", {
          icon: "success",
        });
      } 
    });
  }

  function hitung_tot(){
    p = parseFloat($("#penyesuaian").val().replace(/[^0-9-.]/g,''));
    s = parseFloat($("#semula").val().replace(/[^0-9-.]/g,''));
    p   = isNaN(p)?0:p;
    s   = isNaN(s)?0:s;
    t = s+p;
    $('#total').val(parseFloat(t).toLocaleString(locale, {minimumFractionDigits: 2}));
  }

  function hitung_total_kb(){
    row = $('#tbl_produk tbody>tr');
    total = 0;
    for (var i = 0; i < row.length; i++) {
      hrg = $($(row[i]).find("td")[7]).text();
      hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
      total += isNaN(hrg)?0:hrg;
    }
    $("#total_kb").val(total);
  }

  function cek_ref_sama(){
    row = $('#tbl_produk tbody>tr');
    id  = $('#id_ref').val();
    vld = false;
    for (var i = 0; i < row.length; i++) {
      ref = $($(row[i]).find("td")[3]).text();
      if (ref==id) {
        vld = true;
        showMsg("Peringatan","Referensi Sudah Dipilih");
        break;
      }
    }
    return vld;
  }

  function tambah_det() {
    sp = $('#SpANo').val();
    id_ref      = $('#id_ref').val();
    if (sp=="") {
      showMsg("Peringatan","Harap Pilih Supplier Terlebih Dahulu");
    }else if(id_ref==""){
      showMsg("Peringatan","Harap Pilih Referensi");
    } else {
     tambah_produk_cek();
   }
 }

 function reset_det() {
  $('#id_ref').val('');
  $('#tanggal_ref').val('');
  $('#penyesuaian').val('');
  $('#total').val('');
  $('#semula').val('');
}  

function hapus_det(a){
  idref = $($(a).closest('tr').find("td")[2]).text();
  $('#modalHapus #hps_pd').text(idref);
  $('#modalHapus').modal('show');
  $('#modalHapus #btnhapus').val(idref);
}

function hapus_det_y(idref){
  KBANo = $('#KBANo').val();
  $.ajax({
    url: site+"kontrabon/hapus_det",
    type: "post",
    data: {'KBANo':KBANo, 'idref':idref}
  })
  .done(function (data){
    $("#tbl_produk tbody").html(data);
    $("#tbl_produk .edt").hide();
    $("#tbl_produk .sp").show();
    $("#modalHapus").modal("hide");
    hitung_total();
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
    console.log(jqXHR.responseText);
  });
}

function pilih(tr) {
  td = $(tr).find('td');
  $('#SpANo').val($(td[2]).text()); 
  $("#nama_sup").val($(td[3]).text());  
  if ($('#SpANo').val().trim()!="") {
    $('#ref').removeAttr('disabled');
  }
    //modal cari refkb
    $("#input1").val($(td[2]).text());
    $("#ref_spano").val($(td[2]).text());
    $("#ref_spnm").val($(td[3]).text());
  }

  function pilih_ref(tr) {
    td = $(tr).find('td');
    $('#ref').val($('#select1').val());
    $('#id_ref').val($(td[1]).find('.pilih').val());
    $("#tanggal_ref").val($(td[3]).text());  
    $("#penyesuaian").val(0);
    if ($('#ref').val()=="R") {
      $("#semula").val($(td[1]).find('.tot_retur').val());
      $("#total").val($(td[1]).find('.tot_retur').val());
    }else{
      $("#semula").val($(td[4]).text());
      $("#total").val($(td[4]).text());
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


  var shw_refmdl = true;
  function cari_supp() {
    shw_refmdl = false;
    if ($('#table_bayarso tbody>tr').length>=1) {
      showMsg("Peringatan","Untuk Mengganti Supplier, Silahkan Hapus Pembayaran");
    }else if ($('#tbl_produk tbody>tr').length>=1) {
      showMsg("Peringatan","Silahkan Hapus Daftar Referensi Dahulu");
    }else{
      $("#modal_cari_supp").modal("show");
    }
    
  }

  function reset_ref(){
   reset_det();
 }

 function cari_ref() {
  if ($("#detail #SpANo").val().trim()=="") {
    showMsg("Peringatan","Silahkan tentukan supplier");
    $("#mdl_alert").on("hidden.bs.modal", function() {
      $("#modal_cari_supp").modal('show');
      shw_refmdl = true;
      $("#modal_cari_supp").on("hidden.bs.modal", function() {
        if (shw_refmdl) {
          $("#detail #modal_cari_refkb").modal('show');
          $("#detail #modal_cari_refkb #ref_spano").val($("#detail #SpANo").val().trim());
          $("#detail #modal_cari_refkb #input1").val($("#detail #SpANo").val().trim());
          $("#detail #modal_cari_refkb #ref_spnm").val($("#detail #nama_sup").val());
        }
      });
    });
  } else {
    $("#detail #modal_cari_refkb").modal('show');
    $("#detail #modal_cari_refkb #ref_spano").val($("#detail #SpANo").val().trim());
    $("#detail #modal_cari_refkb #input1").val($("#detail #SpANo").val().trim());
    $("#detail #modal_cari_refkb #ref_spnm").val($("#detail #nama_sup").val());
  }
}
// bayar
function hitung_bayar(){
  hitung_totbyr();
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


function bayar_baru() {
  ket_byr = "i";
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
  }
}

function simpan_bayarkb() {
  $(".form-group").removeClass("has-error");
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
    BKBANo      = $('#detail #no_pem').val();
    BKBTgl      = $('#detail #tanggal_byr').val();
    TBANo       = $('#detail #tipe').val();
    tipe        = $("#detail #tipe option:selected").text();
    ref    = $('#detail #refgiro').val();
    bank     = $('#detail #bank').val();
    byr_rp       = parseFloat($('#detail #bayar_rp').val().replace(/[^0-9-.]/g,''));
    kembali      = parseFloat($('#detail #kembali').val().replace(/[^0-9-.]/g,''));
    biaya_prs    = parseFloat($('#detail #biaya').val().replace(/[^0-9-.]/g,''));
    biaya    = parseFloat($('#detail #biayarp').val().replace(/[^0-9-.]/g,''));
    byr_rp = isNaN(byr_rp)?0:byr_rp;
    kembali = isNaN(kembali)?0:kembali;
    biaya = isNaN(biaya)?0:biaya;
    biaya_prs = isNaN(biaya_prs)?0:biaya_prs;
    keterangan_byr = $('#detail #ket_byr').val();
    terbyr = $("#detail #terbayar").val();
    totkbl = $("#detail #totkembali").val();
    totbyr = parseFloat(terbyr.replace(/[^0-9-.]/g,'')) - parseFloat(totkbl.replace(/[^0-9-.]/g,''));

    if (ket_byr=="i") {
      seq_byr++;
    } 

    td_awl = '<tr onclick="read_byr($(this))">';
    td_isi = '<td class="text-center"></td>'+
    '<td class="text-center">'+BKBTgl+'</td>'+
    '<td class="text-center">'+
    '<span class="tipe"> '+tipe+' </span>'+
    '<span class="id_tipe" style="display:none;">'+TBANo+'</span>'+
    '<span class="user" style="display:none;"></span>'+
    '<span class="tgl" style="display:none;">'+BKBTgl+'</span>'+
    '<input type="hidden" class="inBKBANo" name="BKBANo[]" value="'+BKBANo+'">'+
    '<input type="hidden" class="inBKBTgl" name="BKBTgl[]" value="'+BKBTgl+'">'+
    '<input type="hidden" class="inTBANo" name="TBANo[]" value="'+TBANo+'">'+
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
      $("#tab3 #table_bayarso tr.success").html(td_isi);
      ket_byr = "r";
      seq_byr = $("#tab3 #table_bayarso tr").length;
      $("#tab3 #table_bayarso tr.success").removeClass("success");
    }
    urut_seqbyr();
    bayar_close();
    hitung_bayar();
    $("#tab3 #btn_simpan_byr").attr("disabled",true);
    $("#tab3 #btn_close_byr").attr("disabled",true);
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
    $(tr[i]).find("input.inBKBANo").attr("name","BKBANo["+i+"]");
    $(tr[i]).find("input.inBKBTgl").attr("name","BKBTgl["+i+"]");
    $(tr[i]).find("input.inTBANo").attr("name","TBANo["+i+"]");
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
  $('#detail #tipe').val('0009');
  $('#detail #id_tipe').val('0009');
  $('#detail #bayar_rp').val($("#sisa").val());
  hitung_totbyr();
  simpan_bayarkb();
}

function read_byr(a){
  ket_byr = "r";
  seq_byr = a[0].rowIndex;
  tr = $(a).closest('tr');
  $('tbody>tr').removeClass("info");
  $(tr).addClass("info");
  no_pem        = $($(tr).find("td")[0]).text();
  tgl           = $($(tr).find("td")[1]).text();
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
  $('#tab3 #tipe').val(id_tipe);
  $('#tab3 #refgiro').val(refgiro);
  $('#tab3 #id_bank').val(bank);
  $('#tab3 #bank').val(bank);
  $('#tab3 #plhbank').val(bank);
  $('#tab3 #ket_byr').val(keterangan_byr);
  $('#tab3 #bayar_rp').val(bayar_rp);
  $('#tab3 #kembali').val(kembali);
  $('#tab3 #biaya').val(biayaper);
  $('#tab3 #biayarp').val(biayarp);
  $("#tab3 #btn_baru_byr").attr("disabled",false);
  $("#tab3 #btn_edit_byr").attr("disabled",false);
  $("#tab3 #btn_hapus_byr").attr("disabled",false);
  $("#tab3 #btn_simpan_byr").attr("disabled",true);
  $("#tab3 #btn_close_byr").attr("disabled",true);
}

function bayar_edit() {
  if ($("#tab3 #bayar_rp").val()=="" || $("#tab3 #bayar_rp").val()=="0") {
    showMsg("Peringatan","Silahkan pilih data pembayaran terlebih dahulu");
  } else {
    ket_byr = "u";
    $("#tab3 #table_bayarso tr.info").removeClass("info").addClass("success");
    if ($('#tab3 #refgiro').val()!="") {
      $("#tab3 #refgiro").removeAttr("disabled");
    }
    $("#tab3 #id_tipe").removeAttr("disabled");
    $("#tab3 #tipe").removeAttr("disabled");
    $("#tab3 #id_bank").removeAttr("disabled");
    $("#tab3 #bank").removeAttr("disabled");
    $("#tab3 #plhbank").removeAttr("disabled");
    $("#tab3 #ket_byr").removeAttr("disabled");
    $("#tab3 #bayar_rp").removeAttr("disabled");
    $("#tab3 #biaya").removeAttr("disabled");
    $("#tab3 #tanggal_byr").removeAttr("disabled");
    $("#tab3 #btn_baru_byr").attr("disabled",true);
    $("#tab3 #btn_edit_byr").attr("disabled",true);
    $("#tab3 #btn_hapus_byr").attr("disabled",true);
    $("#tab3 #btn_simpan_byr").removeAttr("disabled");
    $("#tab3 #btn_close_byr").removeAttr("disabled");
  }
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
          $("#tab3 #table_bayarso tr.info").remove();
          urut_seqbyr();
          bayar_close();
          hitung_bayar();
          break;
        }
      });
    }
  }
}

function bayar_close() {
  ket_byr = "r";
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

function reset_byr() {
  $('#tab3 #terbayar').val('0');
  $('#tab3 #totkembali').val('0');
  $('#tab3 #sisa').val('0');
  $('#tab3 #tempo').val('');
  $('#tab3 #id_tipe').val('');
  $('#tab3 #tipe').val('');
  $('#tab3 #refgiro').val('');
  $('#tab3 #id_bank').val('');
  $('#tab3 #bank').val('');
  $('#tab3 #plhbank').val('');
  $('#tab3 #ket_byr').val('');
  $('#tab3 #bayar_rp').val('');
  $('#tab3 #kembali').val('');
  $('#tab3 #biayarp').val('');
  $('#tab3 #pesan').text('');
  $('#tab3 #biaya').text('');
}

function ref_bayar(){
  a = $("#tab3 #jns_tipe").val();
  if (a.trim()=="G") {
    $('#modal_cari_refgiro').modal('show');
  } else if (a.trim()=="T") {
    $('#modal_cari_tk').modal('show');
  }
}

function set_ref() {
  a = $("#tab3 #jns_tipe").val();
  if (a.trim()=="G") {
    $("#refgiro").removeAttr("disabled");
    $("#btnref").removeAttr("disabled");
    $("#refgiro").focus();
  } else if (a.trim()=="T") {
    $("#refgiro").removeAttr("disabled");
    $("#btnref").removeAttr("disabled");
    $("#refgiro").focus();
  } else {
    $("#refgiro").attr("disabled",true);
    $("#btnref").attr("disabled",true);
  }
  $("#refgiro").val("");
}

    // function cari_refgiro(e) {
    //   if(e.keyCode === 13){
    //     id = $("#tab3 #refgiro").val();
    //     tipe = $("#tab3 #jns_tipe option:selected").text();
    //     url = "";
    //     if (tipe.trim()=="V") {
    //       url = "so/cari_voc";
    //     } else if(tipe.trim()=="G") {
    //       url = "so/cari_gir";
    //     } else if(tipe.trim()=="T") {
    //       url = "so/cari_trf";
    //     } else if(tipe.trim()=="R") {
    //       url = "so/cari_ret";
    //     }

    //     $.ajax({
    //       url: site+url,
    //       type: "post",
    //       data: {
    //         'REFID':id
    //       }
    //     })
    //     .done(function (data){
    //       try{
    //         data = JSON.parse(data);
    //         $("#tab3 #id_bank").val(data.idbank);
    //         $("#tab3 #bank").val(data.bank);
    //         $("#tab3 #plhbank").val(data.bank);
    //         $("#tab3 #bayar_rp").val(data.saldo);
    //         $("#tab3 #tempo").val(data.tgltempo);
    //         $("#tab3 #ket_byr").val(data.ket);
    //         $("#tab3 #bayar_rp").focus();
    //       } catch(e){
    //         showMsg("Peringatan",data);
    //         $("#tab3 #id_bank").val("");
    //         $("#tab3 #bank").val("");
    //         $("#tab3 #plhbank").val("");
    //         $("#tab3 #bayar_rp").val("");
    //         $("#tab3 #tempo").val("");
    //         $("#tab3 #ket_byr").val("");
    //       }
    //       hitung_totbyr();
    //     })
    //     .fail(function (jqXHR, textStatus, errorThrown){
    //       console.error("The following error occurred: "+ textStatus, errorThrown);
    //       console.log(jqXHR.responseText);
    //     });
    //   }
    // }

    function pilih_tipe(a){
      $("#tab3 #id_tipe").val(a);
      $("#tab3 #jns_tipe").val($('#tipe option:selected').attr('data-jns'));
      set_ref();
    }
  </script>

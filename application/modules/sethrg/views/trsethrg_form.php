<form action="<?php echo $action; ?>" method="post">
  <div class="box box-primary">
    <div class="box-header with-border">
    </div>
    <div class="box-body form-horizontal">
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label class="col-md-4 control-label text-left">Setting Harga</label>
            <div class="col-md-8">
              <input type="text" autocomplete="off" readonly class="form-control input-sm sts" name="SHANo" id="SHANo" value="<?php echo $SHANo ?>">
            </div>
          </div>
          <div class="form-group">
            <label class="col-md-4 control-label text-left">Keterangan</label>
            <div class="col-md-8">
              <textarea class="form-control input-sm" name="ket" id="ket"><?php echo $SHKet; ?></textarea>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label class="col-md-4 control-label text-left">Tanggal Buat</label>
            <div class="col-md-8">
              <input required type="text" class="required form-control input-sm date" name="SHTgl" id="SHTgl" value="<?php echo $SHTgl==""?date('d/m/Y'):$SHTgl ?>">
            </div>
          </div>
          <div class="form-group">
            <label class="required col-md-4 control-label text-left">Tanggal Rencana</label>
            <div class="col-md-8">
              <input type="text" class="form-control input-sm date" name="SHTglRnc" id="SHTglRnc" value="<?php echo $SHTglRnc==""?date('d/m/Y'):$SHTglRnc; ?>">
            </div>
          </div>
        </div>
      </div>

      <div class="nav-tabs-custom" id="po_tab">
        <ul class="nav nav-tabs">
          <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Daftar Produk</a></li>
          <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Detail Harga Produk</a></li>
          <?php if ($button=="Update"): ?>
            <li class=""><a href="#tab3" onclick="his_realisasi()" data-toggle="tab" aria-expanded="false">Realisasi</a></li>
          <?php endif ?>
        </ul>
        <div class="tab-content bg">
          <!-- tab info produk -->
          <div class="tab-pane" id="tab1">
            <div class="table-responsive" style="height: 500px;overflow-y: auto;">
              <br>
              <table class="table table-bordered " id="tbl_produk">
                <thead>
                  <tr>
                    <th>No</th>
                    <th></th>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Merk</th>
                    <th>Satuan</th>
                    <th style="color: red">Pricelist</th>
                    <th class="text-center">%1</th>
                    <th class="text-center">%2</th>
                    <th class="text-center">%3</th>
                    <th style="color: red">Harga JK</th>
                    <th class="text-center">%1</th>
                    <th class="text-center">%2</th>
                    <th class="text-center">%3</th>
                    <th style="color: red">Harga JK MIN</th>
                    <th class="text-center">%1</th>
                    <th class="text-center">%2</th>
                    <th class="text-center">%3</th>
                    <th style="color: red">Harga JD</th>
                    <th class="text-center">%1</th>
                    <th class="text-center">%2</th>
                    <th class="text-center">%3</th>
                    <th style="color: red">Harga JD Min</th>
                    <th class="text-center">%1</th>
                    <th class="text-center">%2</th>
                    <th class="text-center">%3</th>
                    <th style="color: red">Harga Beli</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
          </div>
          <!-- tab produk -->
          <div class="tab-pane active" id="tab2">
           <div class="form-group">
            <div class="input-group">
              <span class="input-group-addon"><strong>Produk : </strong></span>
              <input style="width: 30%" type="text" class="form-control input-sm input-sm required" name="produk" id="produk"/>
              <input style="width: 30%" type="search" readonly class="form-control input-sm input-sm required" name="namaproduk" id="namaproduk" />
              <input style="width: 20%" type="search" readonly class="form-control input-sm input-sm" name="merk" id="merk" />
              <input style="width: 20%" type="search" readonly class="form-control input-sm input-sm" name="satuan" id="satuan" />
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("produk") ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
          <div class="row">
           <div class="panel-action" style="width: 37px;
           display: block;
           height: 392px;
           background: #e7c3a4;
           padding: 2px;
           float: left;">
           <button style="height: 32px;" type="button" id="btn_dnew" onclick="new_detail()" class="btn btn-default btn-block btn-xs" title="Tambah Baru">Rp</button>
           <button style="height: 32px;" type="button" disabled id="btn_dedit" onclick="edit_detail()" class="btn btn-info btn-block btn-xs" title="Edit"><i class="fa fa-pencil"></i></button>
           <button style="height: 32px;" type="button" disabled id="btn_dsave" onclick="simpan_detail()" class="btn btn-success btn-block btn-xs" title="Simpan"><i class="fa fa-check"></i></button>
           <button style="height: 32px;" type="button" disabled id="btn_dclose" onclick="batal_detail()" class="btn btn-warning btn-block btn-xs" title="Hapus"><i class="fa fa-close"></i></button>
         </div>
         <div class="col-md-5">
          <div class="panel panel-default">
            <div class="panel-heading"><U><b>Harga Saat Ini</b></U></div>
            <div class="panel-body">
              <div class="form-group">
                <label class="control-label text-left col-md-3">price List</label>
                <div class="col-md-9">
                  <input readonly type="text" class="form-control input-sm" name="pricelist1" id="pricelist1"  value="0" />
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly type="text" name="hjk_dis11" onkeyup="" id="hjk_dis11" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly type="text" name="hjk_dis22" onkeyup="" id="hjk_dis22" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly type="text" name="hjk_dis33" onkeyup="" id="hjk_dis33" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">% =</span>
                </div>
              </div>
              <div class="col-md-3">
                <label><span>Harga JK</span></label>
                <div class="input-group">
                  <input readonly type="text" name="hjk1" id="hjk1" class="form-control input-sm text-right required" value="0">
                </div>
              </div>
              <!-- harga jual min -->
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hjkmin_d11" id="hjkmin_d11" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hjkmin_d22" id="hjkmin_d22" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hjkmin_d33" id="hjkmin_d33" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">% =</span>
                </div>
              </div>
              <div class="col-md-3">
                <label><span>Harga JK Min</span></label>
                <div class="input-group">
                  <input readonly type="text" name="hjk_min1" id="hjk_min1" class="form-control input-sm text-right required" value="0">
                </div>
              </div>

              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hd11" id="hd11" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hd22" id="hd22" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hd33" id="hd33" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">% =</span>
                </div>
              </div>
              <div class="col-md-3">
                <label><span>Harga JD</span></label>
                <div class="input-group">
                  <input readonly type="text" name="hdd1" id="hdd1" class="form-control input-sm text-right required" value="0">
                </div>
              </div>
              <!-- harga jual min -->
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly type="text" name="hdmin11" id="hdmin11" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly type="text" name="hdmin22" id="hdmin22" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly type="text" name="hdmin33" id="hdmin33" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">% =</span>
                </div>
              </div>
              <div class="col-md-3">
                <label><span>Harga JD Min</span></label>
                <div class="input-group">
                  <input readonly type="text" name="hddmin1" id="hddmin1" class="form-control input-sm text-right required" value="0">
                </div>
              </div> 
              <!-- hpp -->

              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hpp11" id="hpp11" class="form-control input-sm text-right" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hpp22" id="hpp22" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input readonly onkeyup="" type="text" name="hpp33" id="hpp33" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">% =</span>
                </div>
              </div>
              <!-- stop harga saat ini-->
              <div class="col-md-3">
                <label>Harga Beli</label>
                <div class="input-group">
                  <input readonly type="text" name="hppp1
                  " id="hppp1" class="form-control input-sm text-right required" value="0"/>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- harga setting -->
        <div class="col-md-6">
          <div class="panel panel-default pnlhrg">
            <div class="panel-heading"><u><b>Rencana Setting Harga</b></u></div>
            <div class="panel-body">
              <div class="form-group">            
                <label class="control-label text-left col-md-3">Price List</label>
                <div class="col-md-9">
                  <input autocomplete="off" type="text" class="form-control input-sm currency angka" onchange="hitung_diskonpl()" name="rpricelist" id="rpricelist"  value="0" />
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input  type="text" autocomplete="off" name="rhjk_dis1" onchange="hitung_diskonHJK()" id="rhjk_dis1" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input  type="text" autocomplete="off" name="rhjk_dis2" onchange="hitung_diskonHJK()" id="rhjk_dis2" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input  type="text" autocomplete="off" name="rhjk_dis3" onchange="hitung_diskonHJK()" id="rhjk_dis3" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">% =</span>
                </div>
              </div>
              <div class="col-md-3">
                <b>Harga JK</b>
                <div class="input-group">
                  <input onchange="hitung_diskon_prsnHJK()" type="text" autocomplete="off" name="rhjk" id="rhjk" class="currency form-control input-sm text-right required" value="0">
                  <div class="input-group-btn">
                    <button type="button" onclick="copy_hjk()" class="btn btn-default btn-sm" title="copy"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
              <input type="hidden" name="rhjk_lama" id="rhjk_lama" value="0">
              <input type="hidden" name="rhjk_min_lama" id="rhjk_min_lama" value="0">
              <input type="hidden" name="rhd_lama" id="rhd_lama" value="0">
              <input type="hidden" name="rhdmin_lama" id="rhdmin_lama" value="0">
              <input type="hidden" name="rhpp_lama" id="rhpp_lama" value="0">
              <!-- harga jual min -->
              <div class="col-md-3">
                <div class="input-group">
                  <input  autocomplete="off" onchange="hitung_diskonHJKmin()" type="text" name="rhjkmin_d1" id="rhjkmin_d1" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input  autocomplete="off" onchange="hitung_diskonHJKmin()" type="text" name="rhjkmin_d2" id="rhjkmin_d2" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input  autocomplete="off" onchange="hitung_diskonHJKmin()" type="text" name="rhjkmin_d3" id="rhjkmin_d3" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">% =</span>
                </div>
              </div>
              <div class="col-md-3">
                <b>Harga JK Min</b>
                <div class="input-group">
                  <input onchange="hitung_diskon_prsnHJKmin()" type="text" autocomplete="off" name="rhjk_min" id="rhjk_min" class="currency form-control input-sm text-right required" value="0">
                  <div class="input-group-btn">
                    <button type="button" onclick="copy_hjmin()" class="btn btn-default btn-sm" title="copy"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>

              <div class="col-md-3">
                <div class="input-group">
                  <input  autocomplete="off" onchange="hitung_diskonHJD()" type="text" name="rhd1" id="rhd1" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input  autocomplete="off" onchange="hitung_diskonHJD()" type="text" name="rhd2" id="rhd2" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input  autocomplete="off" onchange="hitung_diskonHJD()" type="text" name="rhd3" id="rhd3" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">% =</span>
                </div>
              </div>
              <div class="col-md-3">
                <label><span>Harga JD</span></label>
                <div class="input-group">
                  <input onchange="hitung_diskon_prsnHJD()" type="text" autocomplete="off" name="rhd" id="rhd" class="currency form-control input-sm text-right required" value="0">
                  <div class="input-group-btn">
                    <button type="button" onclick="copy_hd()" class="btn btn-default btn-sm" title="copy"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div>
              <!-- harga jual min -->
              <div class="col-md-3">
                <div class="input-group">
                  <input  autocomplete="off" onchange="hitung_diskonHJDmin()" type="text" name="rhdmin1"  id="rhdmin1" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input  autocomplete="off" onchange="hitung_diskonHJDmin()" type="text" name="rhdmin2" id="rhdmin2" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input  autocomplete="off" onchange="hitung_diskonHJDmin()" type="text" name="rhdmin3" id="rhdmin3" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">% =</span>
                </div>
              </div>
              <div class="col-md-3">
                <label><span>Harga JD Min</span></label>
                <div class="input-group">
                  <input onchange="hitung_diskon_prsnHJDmin()" type="text" autocomplete="off" name="rhdmin" id="rhdmin" class="currency form-control input-sm text-right required" value="0">
                  <div class="input-group-btn">
                    <button type="button" onclick="copy_hdmin()" class="btn btn-default btn-sm" title="copy"><i class="fa fa-link"></i></button>
                  </div>
                </div>
              </div> 
              <!-- hpp -->
              <div class="col-md-3">
                <div class="input-group">
                  <input autocomplete="off" onchange="hitung_diskonHPP()" type="text" name="rhpp1" id="rhpp1" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">

                <div class="input-group">
                  <input autocomplete="off" onchange="hitung_diskonHPP()" type="text" name="rhpp2" id="rhpp2" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <input autocomplete="off" onchange="hitung_diskonHPP()" type="text" name="rhpp3" id="rhpp3" class="form-control input-sm text-right required" value="0">
                  <span class="input-group-addon">% =</span>
                </div>
              </div>
              <div class="col-md-3">
                <label><span>Harga Beli</span></label>
                <div class="input-group">
                  <input onchange="hitung_diskon_prsnHPP()" type="text" autocomplete="off" name="rhpp" id="rhpp" class="currency form-control input-sm text-right required" value="0">
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>

    </div>
    <!-- tab promo -->
    <div class="tab-pane" id="tab3">
      <table class="table table-bordered " id="tbl_realisasi">
        <thead>
          <tr>
            <th>Waktu Realisasi</th>
            <th>Oleh User</th>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>
    </div>
  </div>
</div>
</div>
</div>
</form>
<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type='text/javascript'>
  var site = "<?php echo site_url();?>";
  $(document).ready(function() {
    $(window).keydown(function(e){
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName!="button"){
          e.preventDefault();
          return false;
        }
      }
    });
    $('input.currency').bind("keyup change",function (){
      rpp = parseFloat($(this).val().replace(/[^0-9-.]/g,''));
      rpp = isNaN(rpp)?0:rpp;
      b = $(this).val();
      if (b.substr(b.length - 1)!=".") {
        if ((rpp % 1)<0) {
          $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 0}));
        } else {
          if (b.substr(b.length - 2)!=".0") {
            $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 0}));
          }
        }
      }
    });
    $("input.date").datepicker({
     format: 'dd/mm/yyyy',
     autoclose: true,
     forceParse: true,
     Default: true,
     pickDate: true,
     todayHighlight: true,
   });
    $('input.currency').change(function(event) {
      if(event.which >= 37 && event.which <= 40) return;
      $(this).val(function(index, value) {
        if (value=='') {return '0';}
        else {
          tmp_rp = parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDigits: 2});
          tmp_rp = tmp_rp.split(".");
          tmp = parseFloat("0."+tmp_rp[1]);
          if (tmp==0) {
            return tmp_rp[0];
          } else {
            tmp = (tmp+"").split(".");
            return tmp_rp[0]+"."+tmp[1];
          }
        }
      });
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
  var locale = "en-US";
  var seq = 0;
  var ket = "i";

  detail_produk();
  function new_detail(){
    ket = "i";
    reset_pd();
    $("#btn_dnew").attr("disabled", true);
    $("#btn_dedit").attr("disabled", true);
    $("#btn_ddelete").attr("disabled", true);
    $("#btn_dsave").attr("disabled", false);
    $("#btn_dclose").attr("disabled", false);
    $('#tab2 .pnlhrg input[type=number]').removeAttr("readonly");
    $('#tab2 .pnlhrg input[type=text]').removeAttr("readonly");
    $('input[name="q"]').removeAttr("readonly");
    $('input[name="input1"]').removeAttr("readonly");
    $('#tab2 input[name="produk"]').removeAttr("readonly");
    cari_produk();
  }
  function edit_detail(){
    PdANo = $('#produk').val();
    if (PdANo.trim()=="") {
      showMsg("Peringatan","Silahkan pilih data dahulu");
    } else {
      ket = "u";
      $("#btn_dnew").attr("disabled", true);
      $("#btn_dedit").attr("disabled", true);
      $("#btn_ddelete").attr("disabled", true);
      $("#btn_dsave").attr("disabled", false);
      $("#btn_dclose").attr("disabled", false);
      $('#tab2 .pnlhrg input[type=text]').removeAttr("readonly");
      $('#tab2 .pnlhrg input[type=number]').removeAttr("readonly");
    }
  }
  function delete_detail(){
    PdANo = $('#produk').val();
    if (PdANo.trim()=="") {
      showMsg("Peringatan","Silahkan pilih data dahulu");
    } else {
      ket = "i";
    }
  }
  function simpan_detail(){
    if ($('#namaproduk').val()=="") {
      showMsg("Peringatan","Produk Belum Dipilih");
    }else{
      $("#btn_dnew").attr("disabled", false);
      $("#btn_dedit").attr("disabled", true);
      $("#btn_ddelete").attr("disabled", true);
      $("#btn_dsave").attr("disabled", true);
      $("#btn_dclose").attr("disabled", true);
      tambah();
    }
  }
  function batal_detail(){
    ket = "i";
    valid_pd = true;
    reset_pd();
    $("#btn_dnew").attr("disabled", false);
    $("#btn_dedit").attr("disabled", false);
    $("#btn_ddelete").attr("disabled", false);
    $("#btn_dsave").attr("disabled", true);
    $("#btn_dclose").attr("disabled", true);
    $('#tab2 input[type=number],input[type=text]').attr("readonly",true);
  }
  function get_harga(PdANo){
    $.ajax({
      url: site+"sethrg/get_hargaproduk",
      type: "post",
      data: {'PdANo':PdANo}
    })
    .done(function (data){
      var obj = JSON.parse(data);
      $('#pricelist1').val(obj[0].pl);
      $('#hjk_dis11').val(obj[0].PdHrgJKPs1);
      $('#hjk_dis22').val(obj[0].PdHrgJKPs2);
      $('#hjk_dis33').val(obj[0].PdHrgJKPs3);
      $('#hjk1').val(obj[0].hjkmin);

      $('#hjkmin_d11' ).val(obj[0].PdHrgJKMinPs1);
      $('#hjkmin_d22' ).val(obj[0].PdHrgJKMinPs2);
      $('#hjkmin_d33' ).val(obj[0].PdHrgJKMinPs3);
      $('#hjk_min1').val(obj[0].hjk);

      $('#hd11' ).val(obj[0].PdHrgJDPs1);
      $('#hd22' ).val(obj[0].PdHrgJDPs2);
      $('#hd33' ).val(obj[0].PdHrgJDPs3);
      $('#hdd1').val(obj[0].jd);

      $('#hdmin11').val(obj[0].PdHrgJDMinPs1);
      $('#hdmin22').val(obj[0].PdHrgJDMinPs2);
      $('#hdmin33').val(obj[0].PdHrgJDMinPs3);
      $('#hddmin1').val(obj[0].jdmin);

      $('#hpp11' ).val(obj[0].PdHrgBeliPs1);
      $('#hpp22').val(obj[0].PdHrgBeliPs2);
      $('#hpp33').val(obj[0].PdHrgBeliPs3);
      $('#hppp1').val(obj[0].hpp);

    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }

  function read_detail(a,s){
    ket = "u";
    tr = $(a).closest('tr');
    $('tbody>tr').removeClass("info");
    $(tr).addClass("info");
    batal_detail();
    $('#po_tab a[href="#tab2"]').tab('show');
    $('#produk').val($($(tr).find("td")[2]).text());
    $('#namaproduk').val($($(tr).find("td")[3]).text());
    $('#merk').val($($(tr).find("td")[4]).text());
    $('#satuan').val($($(tr).find("td")[5]).text());
    get_harga($($(tr).find("td")[2]).text());
    // rencana
    $('#rpricelist').val($($(tr).find("td")[6]).text());
    $('#rhjk_dis1').val($($(tr).find("td")[7]).text());
    $('#rhjk_dis2').val($($(tr).find("td")[8]).text());
    $('#rhjk_dis3').val($($(tr).find("td")[9]).text());
    $('#rhjk').val($($(tr).find("td")[10]).text());
    $('#rhjk_lama').val($($(tr).find("td")[10]).text());
    $('#rhjkmin_d1' ).val($($(tr).find("td")[11]).text());
    $('#rhjkmin_d2' ).val($($(tr).find("td")[12]).text());
    $('#rhjkmin_d3' ).val($($(tr).find("td")[13]).text());
    $('#rhjk_min').val($($(tr).find("td")[14]).text());
    $('#rhjk_min_lama').val($($(tr).find("td")[14]).text());
    $('#rhd1' ).val($($(tr).find("td")[15]).text());
    $('#rhd2' ).val($($(tr).find("td")[16]).text());
    $('#rhd3' ).val($($(tr).find("td")[17]).text());
    $('#rhd').val($($(tr).find("td")[18]).text());
    $('#rhd_lama').val($($(tr).find("td")[18]).text());
    $('#rhdmin1').val($($(tr).find("td")[19]).text());
    $('#rhdmin2').val($($(tr).find("td")[20]).text());
    $('#rhdmin3').val($($(tr).find("td")[21]).text());
    $('#rhdmin').val($($(tr).find("td")[22]).text());
    $('#rhdmin_lama').val($($(tr).find("td")[22]).text());
    $('#rhpp1' ).val($($(tr).find("td")[23]).text());
    $('#rhpp2').val($($(tr).find("td")[24]).text());
    $('#rhpp3').val($($(tr).find("td")[25]).text());
    $('#rhpp').val($($(tr).find("td")[26]).text().trim());
    $('#rhpp_lama').val($($(tr).find("td")[26]).text().trim());
  }

  valid_pd = true;
  function tambah() {
    tbl = $("#tbl_produk tbody tr");
    for (var i = 0; i < tbl.length; i++) {
      id = $($(tbl[i]).find("td")[2]).text();
      if ($('#produk').val().trim()==id.trim() && ket=="i") {
        valid_pd = false;
        showMsg("Peringatan","Produk Sudah Ada Di Daftar");
        break;
      }
    }

    seq++;
    PdANo = $('#produk').val();
    PdNm = $('#namaproduk').val();
    MrNm = $('#merk').val();
    PdSat = $('#satuan').val();
    rpricelist = $('#rpricelist').val();
    rhjk_dis1 = $('#rhjk_dis1').val();
    rhjk_dis2 = $('#rhjk_dis2').val();
    rhjk_dis3 = $('#rhjk_dis3').val();
    rhjk = $('#rhjk').val();
    rhjk_min = $('#rhjk_min').val();
    rhjkmin_d1 = $('#rhjkmin_d1' ).val();
    rhjkmin_d2 = $('#rhjkmin_d2' ).val();
    rhjkmin_d3 = $('#rhjkmin_d3' ).val();
    rhdd = $('#rhd').val();
    rhd1 = $('#rhd1' ).val();
    rhd2 = $('#rhd2' ).val();
    rhd3 = $('#rhd3' ).val();
    rhddmin = $('#rhdmin').val();
    rhdmin1 = $('#rhdmin1').val();
    rhdmin2 = $('#rhdmin2').val();
    rhdmin3 = $('#rhdmin3').val();
    rhpp = $('#rhpp').val();
    rhpp1 = $('#rhpp1' ).val();
    rhpp2 = $('#rhpp2').val();
    rhpp3 = $('#rhpp3').val();

    if (valid_pd) {
      tdo = '<tr ondblclick="read_detail($(this),'+seq+')">';
      td = 
      '<td class="text-center">'+seq+'</td>'+
      '<td class="text-center">'+
      '<a href="javascript:void(0);" title="Hapus Produk" '+
      'onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a></td>'+
      '<td>'+PdANo+'</td>'+
      '<td>'+PdNm+'</td>'+
      '<td>'+MrNm+'</td>'+
      '<td>'+PdSat+'</td>'+
      '<td style="color:red"><b>'+rpricelist+'</b></td>'+
      '<td>'+rhjk_dis1+'</td>'+
      '<td>'+rhjk_dis2+'</td>'+
      '<td>'+rhjk_dis3+'</td>'+
      '<td style="color:red"><b>'+rhjk+'</b></td>'+
      '<td>'+rhjkmin_d1+'</td>'+
      '<td>'+rhjkmin_d2+'</td>'+
      '<td>'+rhjkmin_d3+'</td>'+
      '<td style="color:red"><b>'+rhjk_min+'</b></td>'+
      '<td>'+rhd1+'</td>'+
      '<td>'+rhd2+'</td>'+
      '<td>'+rhd3+'</td>'+
      '<td style="color:red"><b>'+rhdd+'</b></td>'+
      '<td>'+rhdmin1+'</td>'+
      '<td>'+rhdmin2+'</td>'+
      '<td>'+rhdmin3+'</td>'+
      '<td style="color:red"><b>'+rhddmin+'</b></td>'+
      '<td>'+rhpp1+'</td>'+
      '<td>'+rhpp2+'</td>'+
      '<td>'+rhpp3+'</td>'+
      '<td class="text-right">'+
      '<span style="color:red" class="DSHBeliNet">'+rhpp+'</span>'+
      '<input type="hidden" class="inPdANo" name="inPdANo['+seq+']" value="'+PdANo+'">'+
      '<input type="hidden" class="inrpricelist" name="inrpricelist['+seq+']" value="'+rpricelist+'">'+
      '<input type="hidden" class="inrhjk_dis1" name="inrhjk_dis1['+seq+']" value="'+rhjk_dis1+'">'+
      '<input type="hidden" class="inrhjk_dis2" name="inrhjk_dis2['+seq+']" value="'+rhjk_dis2+'">'+
      '<input type="hidden" class="inrhjk_dis3" name="inrhjk_dis3['+seq+']" value="'+rhjk_dis3+'">'+
      '<input type="hidden" class="inrhjk" name="inrhjk['+seq+']" value="'+rhjk+'">'+
      '<input type="hidden" class="inrhjkmin_d1" name="inrhjkmin_d1['+seq+']" value="'+rhjkmin_d1+'">'+
      '<input type="hidden" class="inrhjkmin_d2" name="inrhjkmin_d2['+seq+']" value="'+rhjkmin_d2+'">'+
      '<input type="hidden" class="inrhjkmin_d3" name="inrhjkmin_d3['+seq+']" value="'+rhjkmin_d3+'">'+
      '<input type="hidden" class="inrhjk_min" name="inrhjk_min['+seq+']" value="'+rhjk_min+'">'+
      '<input type="hidden" class="inrhd1" name="inrhd1['+seq+']" value="'+rhd1+'">'+
      '<input type="hidden" class="inrhd2" name="inrhd2['+seq+']" value="'+rhd2+'">'+
      '<input type="hidden" class="inrhd3" name="inrhd3['+seq+']" value="'+rhd3+'">'+
      '<input type="hidden" class="inrhdd" name="inrhdd['+seq+']" value="'+rhdd+'">'+
      '<input type="hidden" class="inrhdmin1" name="inrhdmin1['+seq+']" value="'+rhdmin1+'">'+
      '<input type="hidden" class="inrhdmin2" name="inrhdmin2['+seq+']" value="'+rhdmin2+'">'+
      '<input type="hidden" class="inrhdmin3" name="inrhdmin3['+seq+']" value="'+rhdmin3+'">'+
      '<input type="hidden" class="inrhddmin" name="inrhddmin['+seq+']" value="'+rhddmin+'">'+
      '<input type="hidden" class="inrhpp1" name="inrhpp1['+seq+']" value="'+rhpp1+'">'+
      '<input type="hidden" class="inrhpp2" name="inrhpp2['+seq+']" value="'+rhpp2+'">'+
      '<input type="hidden" class="inrhpp3" name="inrhpp3['+seq+']" value="'+rhpp3+'">'+
      '<input type="hidden" class="inrhpp" name="inrhpp['+seq+']" value="'+rhpp+'">'+
      '</td>';
      tdc = '</tr>';
      if (ket=="i") {
        $("#tab1 #tbl_produk tbody").append(tdo+td+tdc);
      } else if (ket=="u") {
        tr = $("#tab1 #tbl_produk tbody tr.info");
        $(tr).html(td);
        ket ="i";
      }
      reset_pd();
      batal_detail();
      urut_seq();
    }
  }

  function valid_pdano() {
    vld = true;
    inqty = $("#detail #tbl_produk input[type='number']");
    for (var i = 0; i < inqty.length; i++) {
      $(inqty[i]).removeClass("has-error");
      if(parseFloat($(inqty[i]).val()) > parseFloat($(inqty[i]).attr("max"))){
        call = function() {
          $(inqty[i]).addClass("has-error");
          $(inqty[i]).focus();
        };
        showMsg("Peringatan","QTY BM melebihi QTY PO",call);
        vld = false;
        break;
      }
    }
    return vld;
  }

  function urut_seq() {
    tr = $("#tbl_produk tbody tr");
    for (var i = 0; i < tr.length; i++) {
      nmr = i+1;
      td = $(tr[i]).find("td");
      $(tr[i]).attr("onclick","read_detail($(this),"+nmr+")");
      $(td[0]).html(nmr);
      $(tr[i]).find("input.inPdANo").attr("name","PdANo["+nmr+"]");
      $(tr[i]).find("input.inPdANo").attr("name","inPdANo["+nmr+"]");
      $(tr[i]).find("input.inrpricelist").attr("name","inrpricelist["+nmr+"]");
      $(tr[i]).find("input.inrhjk_dis1").attr("name","inrhjk_dis1["+nmr+"]");
      $(tr[i]).find("input.inrhjk_dis2").attr("name","inrhjk_dis2["+nmr+"]");
      $(tr[i]).find("input.inrhjk_dis3").attr("name","inrhjk_dis3["+nmr+"]" );
      $(tr[i]).find("input.inrhjk").attr("name","inrhjk["+nmr+"]");
      $(tr[i]).find("input.inrhjkmin_d1").attr("name","inrhjkmin_d1["+nmr+"]");
      $(tr[i]).find("input.inrhjkmin_d2").attr("name","inrhjkmin_d2["+nmr+"]");
      $(tr[i]).find("input.inrhjkmin_d3").attr("name","inrhjkmin_d3["+nmr+"]" );
      $(tr[i]).find("input.inrhjk_min").attr("name","inrhjk_min["+nmr+"]" );
      $(tr[i]).find("input.inrhd1").attr("name","inrhd1["+nmr+"]" );
      $(tr[i]).find("input.inrhd2").attr("name","inrhd2["+nmr+"]" );
      $(tr[i]).find("input.inrhd3").attr("name","inrhd3["+nmr+"]" );
      $(tr[i]).find("input.inrhdd").attr("name","inrhdd["+nmr+"]" );
      $(tr[i]).find("input.inrhdmin1").attr("name","inrhdmin1["+nmr+"]" );
      $(tr[i]).find("input.inrhdmin2").attr("name","inrhdmin2["+nmr+"]" );
      $(tr[i]).find("input.inrhdmin3").attr("name","inrhdmin3["+nmr+"]" );
      $(tr[i]).find("input.inrhddmin").attr("name","inrhddmin["+nmr+"]");
      $(tr[i]).find("input.inrhpp1").attr("name","inrhpp1["+nmr+"]");
      $(tr[i]).find("input.inrhpp2").attr("name","inrhpp2["+nmr+"]");
      $(tr[i]).find("input.inrhpp3").attr("name","inrhpp3["+nmr+"]");
      $(tr[i]).find("input.inrhpp").attr("name","inrhpp["+nmr+"]");
    }
  }

  function hapus_produk(a){
    qtybm  = $($(a).closest('tr').find("td>.inqtybm")).val();
    pdno = $($(a).closest('tr').find("td")[3]).text();
    pdnm = $($(a).closest('tr').find("td")[4]).text();
    swal({
      title: "Konfirmasi Hapus Produk",
      text: "Yakin hapus Produk "+pdnm+" ini?",
      icon: "warning",
      buttons: true,
      dangerMode: true,
    })
    .then((willDelete) => {
      if (willDelete) {
        $(a).closest('tr').remove();
        reset_pd();
        urut_seq();
        ket ="i";
        swal("Produk "+pdno+" - "+pdnm+" berhasil dihapus.", {
          icon: "success",
        });
      } 
    });
  }
// hitung diskon
function hitung_diskonpl() {
  hitung_diskonHJK();
  hitung_diskonHJKmin();
  hitung_diskonHJD();
  hitung_diskonHJDmin();
  hitung_diskonHPP();
}
// hitung diskon
function hitung_diskonHJK() {
  setTimeout(function() {
    hrg  = parseFloat($("#rpricelist").val().replace(/[^0-9-.]/g,''));
    hjk1 = $("#rhjk_dis1").val();
    hjk2 = $("#rhjk_dis2").val();
    hjk3 = $("#rhjk_dis3").val();
    hhjk1 = hrg - (hjk1*hrg/100);
    hhjk2 = hhjk1 - (hjk2*hhjk1/100);
    hhjk3 = hhjk2 - (hjk3*hhjk2/100);
    hjk = hhjk3.toFixed(2);
    hjk = (hjk+"").split(".");
    if (hjk[1]=="00") {
      tot = hhjk3;
    }else{
      tot =hhjk3.toFixed(2);
    }
    $("#rhjk").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
    $("#rhjk_lama").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
  }, 10)
}
function hitung_diskonHJKmin() {
  setTimeout(function() {
    hrg  = parseFloat($("#rpricelist").val().replace(/[^0-9-.]/g,''));
    dis1 = $("#rhjkmin_d1").val();
    dis2 = $("#rhjkmin_d2").val();
    dis3 = $("#rhjkmin_d3").val();
    hdis1 = hrg - (dis1*hrg/100);
    hdis2 = hdis1 - (dis2*hdis1/100);
    hhjk3 = hdis2 - (dis3*hdis2/100);
    hjk = hhjk3.toFixed(2);
    hjk = (hjk+"").split(".");
    if (hjk[1]=="00") {
      tot = hhjk3;
    }else{
      tot =hhjk3.toFixed(2);
    }
    $("#rhjk_min").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
    $("#rhjk_min_lama").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
  }, 10)
}
function hitung_diskonHJD() {
  setTimeout(function() {
    hrg  = parseFloat($("#rpricelist").val().replace(/[^0-9-.]/g,''));
    // hjk distribusi
    hd1 = $("#rhd1").val();
    hd2 = $("#rhd2").val();
    hd3 = $("#rhd3").val();
    hd1 = hrg - (hd1*hrg/100);
    hd2 = hd1 - (hd2*hd1/100);
    hdd3 = hd2 - (hd3*hd2/100);
    hjk = hdd3.toFixed(2);
    hjk = (hjk+"").split(".");
    if (hjk[1]=="00") {
      tot = hdd3;
    }else{
      tot =hdd3.toFixed(2);
    }
    $("#rhd").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
    $("#rhd_lama").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
  }, 10)
}
function hitung_diskonHJDmin() {
  setTimeout(function() {
    hrg  = parseFloat($("#rpricelist").val().replace(/[^0-9-.]/g,''));
    // hjk distribusi min
    hdmin1 = $("#rhdmin1").val();
    hdmin2 = $("#rhdmin2").val();
    hdmin3 = $("#rhdmin3").val();
    hdmin1 = hrg - (hdmin1*hrg/100);
    hdmin2 = hdmin1 - (hdmin2*hdmin1/100);
    hdmin3 = hdmin2 - (hdmin3*hdmin2/100);
    hjk = hdmin3.toFixed(2);
    hjk = (hjk+"").split(".");
    if (hjk[1]=="00") {
      tot = hdmin3;
    }else{
      tot =hdmin3.toFixed(2);
    }
    $("#rhdmin").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
    $("#rhdmin_lama").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
  }, 10)
}
function hitung_diskonHPP() {
  setTimeout(function() {
    hrg  = parseFloat($("#rpricelist").val().replace(/[^0-9-.]/g,''));
    hpp1 = $("#rhpp1").val();
    hpp2 = $("#rhpp2").val();
    hpp3 = $("#rhpp3").val();
    hpp1 = hrg - (hpp1*hrg/100);
    hpp2 = hpp1 - (hpp2*hpp1/100);
    hpp3 = hpp2 - (hpp3*hpp2/100);
    hjk = hpp3.toFixed(2);
    hjk = (hjk+"").split(".");
    if (hjk[1]=="00") {
      tot = hpp3;
    }else{
      tot =hpp3.toFixed(2);
    }
    $("#rhpp").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
    $("#rhpp_lama").val(tot.toLocaleString(locale, {minimumFractionDigits: 0}));
  }, 10)
}

function detail_produk() {
  SHANo = $('#SHANo').val();
  PdANo = $('#PdANo').val();
  $.ajax({
    url: site+"sethrg/get_produk",
    type: "post",
    data: {
      'SHANo':SHANo
    }
  })
  .done(function (data){
    $("#tbl_produk tbody").html(data);
    $(".edt").hide();
    $(".sp").show();
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
    console.log(jqXHR);
  });
}


function reset_pd() {
  $('#produk').val("");
  $('#namaproduk').val("");
  $('#satuan').val("");
  $('#merk').val("");
    // sukses
    $('#pricelist1').val("");
    $('#hjk_dis11').val("");
    $('#hjk_dis22').val("");
    $('#hjk_dis33').val("");
    $('#hjk1').val("");
    $('#hjk_min1').val("");
    $('#hjkmin_d11' ).val("");
    $('#hjkmin_d22' ).val("");
    $('#hjkmin_d33' ).val("");
    $('#hdd1').val("");
    $('#hd11' ).val("");
    $('#hd22' ).val("");
    $('#hd33' ).val("");
    $('#hddmin1').val("");
    $('#hdmin11').val("");
    $('#hdmin22').val("");
    $('#hdmin33').val("");
    $('#hppp1').val("");
    $('#hpp11' ).val("");
    $('#hpp22').val("");
    $('#hpp33').val("");
    // rencana
    $('#rpricelist').val("");
    $('#rhjk_dis1').val("");
    $('#rhjk_dis2').val("");
    $('#rhjk_dis3').val("");
    $('#rhjk').val("");
    $('#rhjk_min').val("");
    $('#rhjkmin_d1' ).val("");
    $('#rhjkmin_d2' ).val("");
    $('#rhjkmin_d3' ).val("");
    $('#rhd').val("");
    $('#rhd1' ).val("");
    $('#rhd2' ).val("");
    $('#rhd3' ).val("");
    $('#rhdmin').val("");
    $('#rhdmin1').val("");
    $('#rhdmin2').val("");
    $('#rhdmin3').val("");
    $('#rhpp').val("");
    $('#rhpp1' ).val("");
    $('#rhpp2').val("");
    $('#rhpp3').val("");
  }
  function copy_hjk(){
    $('#rhjk_min').val($('#rhjk').val());
    $('#rhd').val($('#rhjk').val());
    $('#rhdmin').val($('#rhjk').val());
    $('#rhjkmin_d1').val($('#rhjk_dis1').val());
    $('#rhjkmin_d2').val($('#rhjk_dis2').val());
    $('#rhjkmin_d3').val($('#rhjk_dis3').val());
    $('#rhd1').val($('#rhjk_dis1').val());
    $('#rhd2').val($('#rhjk_dis2').val());
    $('#rhd3').val($('#rhjk_dis3').val());
    $('#rhdmin1').val($('#rhjk_dis1').val());
    $('#rhdmin2').val($('#rhjk_dis2').val());
    $('#rhdmin3').val($('#rhjk_dis3').val());

  }
  function copy_hjmin(){
    $('#rhjk').val($('#rhjk_min').val());
    $('#rhd').val($('#rhjk_min').val());
    $('#rhdmin').val($('#rhjk_min').val());
    $('#rhjk_dis1').val($('#rhjkmin_d1').val());
    $('#rhjk_dis2').val($('#rhjkmin_d2').val());
    $('#rhjk_dis3').val($('#rhjkmin_d3').val());
    $('#rhd1').val($('#rhjkmin_d1').val());
    $('#rhd2').val($('#rhjkmin_d2').val());
    $('#rhd3').val($('#rhjkmin_d3').val());
    $('#rhdmin1').val($('#rhjkmin_d1').val());
    $('#rhdmin2').val($('#rhjkmin_d2').val());
    $('#rhdmin3').val($('#rhjkmin_d3').val());

  }
  function copy_hd(){
    $('#rhjk').val($('#rhd').val());
    $('#rhjk_min').val($('#rhd').val());
    $('#rhdmin').val($('#rhd').val());
    $('#rhjkmin_d1').val($('#rhd1').val());
    $('#rhjkmin_d2').val($('#rhd2').val());
    $('#rhjkmin_d3').val($('#rhd3').val());
    $('#rhjk_dis1').val($('#rhd1').val());
    $('#rhjk_dis2').val($('#rhd2').val());
    $('#rhjk_dis3').val($('#rhd3').val());
    $('#rhdmin1').val($('#rhd1').val());
    $('#rhdmin2').val($('#rhd2').val());
    $('#rhdmin3').val($('#rhd3').val());

  }
  function copy_hdmin(){
    $('#rhjk').val($('#rhdmin').val());
    $('#rhd').val($('#rhdmin').val());
    $('#rhjk_min').val($('#rhdmin').val());
    $('#rhjkmin_d1').val($('#rhdmin1').val());
    $('#rhjkmin_d2').val($('#rhdmin2').val());
    $('#rhjkmin_d3').val($('#rhdmin3').val());
    $('#rhd1').val($('#rhdmin1').val());
    $('#rhd2').val($('#rhdmin2').val());
    $('#rhd3').val($('#rhdmin3').val());
    $('#rhjk_dis1').val($('#rhdmin1').val());
    $('#rhjk_dis2').val($('#rhdmin2').val());
    $('#rhjk_dis3').val($('#rhdmin3').val());

  }
  function pilih_produk(tr) {
    td = $(tr).find('td');
    $('#produk').val($(td[3]).text());  
    $('#namaproduk').val($(td[4]).text());  
    $('#satuan').val($(td[9]).text());  
    $('#merk').val($(td[7]).text());  
    $.ajax({
      url: site+"sethrg/cari",
      type: "get",
      data: {
        'query':$(td[3]).text(),
      }
    })
    .done(function (data){
      dt = JSON.parse(data);
      data = dt.suggestions[0];
      if (data.id=="") {
        showMsg("Peringatan","Barang sudah ada");
      } else {
      // sukses
      $('#pricelist1').val(data.pricelist);
      $('#hjk_dis11').val(data.PdHrgJKPs1);
      $('#hjk_dis22').val(data.PdHrgJKPs2);
      $('#hjk_dis33').val(data.PdHrgJKPs3);
      $('#hjk1').val(data.hjk);
      $('#hjk_min1').val(data.hjkmin);
      $('#hjkmin_d11' ).val(data.PdHrgJKMinPs1);
      $('#hjkmin_d22' ).val(data.PdHrgJKMinPs2);
      $('#hjkmin_d33' ).val(data.PdHrgJKMinPs3);
      $('#hdd1').val(data.jd);
      $('#hd11' ).val(data.PdHrgJDPs1);
      $('#hd22' ).val(data.PdHrgJDPs2);
      $('#hd33' ).val(data.PdHrgJDPs3);
      $('#hddmin1').val(data.jdmin);
      $('#hdmin11').val(data.PdHrgJDMinPs1);
      $('#hdmin22').val(data.PdHrgJDMinPs2);
      $('#hdmin33').val(data.PdHrgJDMinPs3);
      $('#hppp1').val(data.hpp);
      $('#hpp11' ).val(data.PdHrgBeliPs1);
      $('#hpp22').val(data.PdHrgBeliPs2);
      $('#hpp33').val(data.PdHrgBeliPs3);
      // rencana
      $('#rpricelist').val(data.pricelist);
      $('#rhjk_dis1').val(data.PdHrgJKPs1);
      $('#rhjk_dis2').val(data.PdHrgJKPs2);
      $('#rhjk_dis3').val(data.PdHrgJKPs3);
      $('#rhjk').val(data.hjk);
      $('#rhjk_lama').val(data.hjk);
      $('#rhjk_min').val(data.hjkmin);
      $('#rhjk_min_lama').val(data.hjkmin);
      $('#rhjkmin_d1' ).val(data.PdHrgJKMinPs1);
      $('#rhjkmin_d2' ).val(data.PdHrgJKMinPs2);
      $('#rhjkmin_d3' ).val(data.PdHrgJKMinPs3);
      $('#rhd').val(data.jd);
      $('#rhd_lama').val(data.jd);
      $('#rhd1' ).val(data.PdHrgJDPs1);
      $('#rhd2' ).val(data.PdHrgJDPs2);
      $('#rhd3' ).val(data.PdHrgJDPs3);
      $('#rhdmin').val(data.jdmin);
      $('#rhdmin_lama').val(data.jdmin);
      $('#rhdmin1').val(data.PdHrgJDMinPs1);
      $('#rhdmin2').val(data.PdHrgJDMinPs2);
      $('#rhdmin3').val(data.PdHrgJDMinPs3);
      $('#rhpp').val(data.hpp);
      $('#rhpp_lama').val(data.hpp);
      $('#rhpp1' ).val(data.PdHrgBeliPs1);
      $('#rhpp2').val(data.PdHrgBeliPs2);
      $('#rhpp3').val(data.PdHrgBeliPs3);
    }
  })
  }
  // $('input.angka').change(function(event) {
  //   var nomor_hp= $(this).val();
  //   var number=/^[0-9,]+$/;

  //   if (nomor_hp==null || nomor_hp==""){
  //     alert("tidak boleh kosong !");
  //     return false;
  //   };
  //   if (!nomor_hp.match(number)){
  //     alert("harus angka !");
  //     return false;
  //   };
  // });
</script>
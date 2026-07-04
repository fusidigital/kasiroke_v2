<link rel="stylesheet" type="text/css" href='<?=base_url()?>assets/plugins/croppie/croppie.css' />
<style>
  .hjk {
    border: 1px #1b1919 dotted;
    padding: 22px;
    margin-bottom: 5px;
  }
  .hjk {
    border: 1px #1b1919 dotted;
    padding: 22px;
    margin-bottom: 5px;
  }
  img.img-thumbnail{
    cursor: pointer;
    border-color: transparent;
    border-radius: 8px;
  }
  img.img-thumbnail:hover{
    opacity: 50%;
  }
  button.btn_clrimg{
    position: absolute;
    color: #dd4b39;
    right: 0;
    z-index: 1000;
  }
  button.btn_clrimg:hover{
    color: #d60c0e;
  }
  button.btn_addimg{
    position: absolute;
    color: #337ab7;
    right: calc(50% - 24px);
    top: calc(50% - 21px);
  }
  #tabfoto .img-container{
    border: 1px solid #3c8dbc;
    border-radius: 8px;
    padding: 4px;
  }
  a.close{
    text-decoration: none;
  }
  .box-header{
    padding-bottom: 0;
  }
  a[href="#tabfoto"], a[href="#tabdeskripsi"]{
    background-color: #00c0ef !important; 
    color: #fff !important;
  }
  .nav-tabs > li.active > a[href*="#tabfoto"], .nav-tabs > li.active > a[href*="#tabdeskripsi"]{
    background-color: #d60c0e !important;
    color: #fff !important;
  }
  .modal-dialog {
    margin-top: 0;
    margin-bottom: 0;
    height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .modal.fade .modal-dialog {
    transform: translate(0, -100%);
  }

  .modal.in .modal-dialog {
    transform: translate(0, 0);
  }
  .modal-content {
    border: none;
  }
</style>
<form action="<?php echo $action; ?>" method="post">
  <div class="box box-danger">
    <div class="box-header with-border">
      <input type="hidden" name="action" id="action" value="<?php echo $action; ?>"/>
      <input type="hidden" id="btn" value="<?php echo $button; ?>"/>
      <input type="hidden" id="get_foto_supp" name="get_foto_supp"/>
      <input type="hidden" id="link_download_foto_supp" name="link_download_foto_supp"/>
      <div class="col-sm-12" style="display:none">
        <label class="checkbox-inline"><input type="checkbox" <?php if ($PdFormula == 'Y') {echo 'checked';}?> name="PdFormula" id="PdFormula" value="Y">Formula</label>
        <label class="checkbox-inline"><input type="checkbox" <?php if ($PdKonsy == 'Y') {echo 'checked';}?> name="PdKonsy" id="PdKonsy" value="Y">Konsy </label>
        <label class="checkbox-inline"><input type="checkbox" <?php if ($PdJasa == 'Y') {echo 'checked';}?> name="PdJasa" id="PdJasa" value="Y">Produk ini jasa?</label>
      </div>
    </div>
    <div class="box-body ">
      <div class="form-horizontal">
        <div class="form-group">
          <label class="col-sm-2 control-label text-left">Kode Produk</label>
          <div class="col-sm-10">
            <input value="<?= $PdANo; ?>" type="text" class="form-control" name="PdANo" id="PdANo" value="" placeholder="AUTO" autocomplete="off" style="text-transform: uppercase;"/>
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-2 control-label text-left">Nama Produk</label>
          <div class="col-sm-10">
            <input required type="text" class="form-control required" name="PdNm" id="PdNm" placeholder="Nama Produk" autocomplete="off"  />
          </div>
        </div>
        <div class="form-group">
          <label class="col-sm-2 control-label text-left">Keterangan Produk</label>
          <div class="col-sm-10">
            <input required type="text" class="form-control required" name="PdNmAlias" id="PdNmAlias" placeholder="Nama Produk Alias" autocomplete="off"  />
          </div>
        </div>
      </div>
      <div class="nav-tabs-custom">
        <ul class="nav nav-tabs">
          <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
          <li class=""><a href="#tab2" data-toggle="tab" aria-expanded="false">Harga</a></li>
          <li class=""><a href="#tabfoto" data-toggle="tab" aria-expanded="false">Foto</a></li>
        </ul>
        <div class="tab-content bg">
          <!-- tab info produk -->
          <div class="tab-pane active" id="tab1">
            <div class="form-horizontal">
              <div class="form-group">
                <label class="control-label col-sm-2 text-left">Merk</label>
                <div class="col-sm-8">
                  <div class="input-group">
                    <input readonly required type="text" class="form-control input-sm" name="MrANo" id="MrANo" style="width: 100px" />
                    <div class="input-group-btn" style="width: 100%">
                      <input required type="text" class="form-control input-sm" name="merk" id="merk" placeholder="Ketik Kode / Nama Merk disini" />
                    </div>
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo site_url("merek") ?>?q='+$('#MrANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Merk"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                </div>
              </div>

              <script type="text/javascript">
                function show_ktg() {
                  $('#ktg_old').show();
                  $('#btnshowktg').hide();
                }
                function hide_ktg() {
                  $('#ktg_old').hide();
                  $('#btnshowktg').show();
                }
              </script>
              <button type="button" style="display: none;" id="btnshowktg" class="btn btn-sm btn-success pull-right" onclick="show_ktg()"><i class="fa fa-eye"></i></button>
              <div class="bg-warning" id="ktg_old" style="padding: 10px 15px; margin: 0 -15px 10px;">
                <button type="button" class="btn btn-sm btn-danger pull-right" onclick="hide_ktg()"><i class="fa fa-times"></i></button>
                <div class="form-group">
                  <label class="control-label col-sm-2 text-left">Jenis</label>
                  <div class="col-sm-8">
                    <div class="input-group">
                      <input required readonly type="text" class="form-control input-sm" name="JnsANo" id="JnsANo" style="width: 100px" />
                      <div class="input-group-btn" style="width: 100%">
                        <input required type="text" class="form-control input-sm" name="jenis" id="jenis" placeholder="Ketik Kode / Nama Jenis disini" />
                      </div>
                    </div>  
                  </div>
                </div>

                <div class="form-group">
                  <label class="control-label col-sm-2 text-left">Kategori</label>
                  <div class="col-sm-8">
                    <div class="input-group">
                      <input required readonly type="text" class="form-control input-sm" name="KtgANo" id="KtgANo" style="width: 100px" />
                      <div class="input-group-btn" style="width: 100%">
                        <input required readonly type="text" class="form-control input-sm" name="kat" id="kat"/>
                      </div>
                      <div class="input-group-btn">
                        <button type="button" onclick="javascript:window.open('<?php echo site_url("kategori") ?>?q='+$('#KtgANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>
                      </div>
                    </div>  
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label class="control-label col-sm-2 text-left">Supplier</label>
                <div class="col-sm-8">
                  <div class="input-group">
                    <div class="input-group-btn">
                     <button type="button" onclick="javascript:$('#modal_cari_supp').modal('show')" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-search"></i></button>
                   </div>
                   <input required readonly type="text" class="form-control input-sm" name="SpANo" id="SpANo" style="width: 200px"  />
                   <div class="input-group-btn" style="width: 100%">
                    <input required readonly type="text" class="form-control input-sm" name="suplier" id="suplier" />
                  </div>
                  <div class="input-group-btn">
                    <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier") ?>?q='+$('#SpANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>
                  </div>
                </div>  
              </div>
            </div>

            <div class="row" style="padding-left: 15px;padding-right: 15px;">
              <div class="col-sm-4">
                <div class="form-group">
                  <label class="col-sm-6 control-label text-left">Expired</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control input-sm date2" name="expired" id="expired" />
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-6 control-label text-left">Min Stok </label>
                  <div class="col-sm-6">
                    <input required type="number" class="form-control input-sm" name="PdMinStk" id="PdMinStk" />
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-6 control-label text-left">Satuan</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control input-sm" name="PdSat" id="PdSat" style="text-transform: uppercase;"/>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-6 control-label text-left">Ukuran</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control input-sm" name="PdUkrn" id="PdUkrn" style="text-transform: uppercase;"/>
                  </div>
                </div>
              </div>

              <div class="col-sm-4">
                <div class="form-group">
                  <label class="col-sm-6 control-label text-left">Warna</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control input-sm" name="PdWarna" id="PdWarna" style="text-transform: uppercase;"/>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-6 control-label text-left">Isi</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control input-sm" name="PdIsi" id="PdIsi" style="text-transform: uppercase;"/>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-6 control-label text-left">Kw </label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control input-sm" name="PdKw" id="PdKw" />
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-6 control-label text-left">No.Alter </label>
                  <div class="col-sm-6">
                    <input type="number" class="form-control input-sm" name="PdNoAlter" id="PdNoAlter"/>
                  </div>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label class="control-label col-sm-2 text-left">Keterangan</label>
              <div class="col-sm-8">
                <textarea name="PdKet" id="PdKet" class="form-control" rows="3"></textarea>
              </div>
            </div>
          </div>
        </div>
        <!-- tab produk -->
        <div class="tab-pane" id="tab2">
          <div class="row" style="background: #ddd;padding: 9px;margin-bottom: 5px;">
            <div class="col-sm-6">
              <button type="button" id="btn_baru_hrg" class="btn btn-sm btn-default" onclick="sethrg_baru()" title="Set Harga"><strong>Buat Baru</strong></button>
              <button type="button" id="btn_simpan_hrg" class="btn btn-sm btn-success" onclick="simpan_harga()" title="Simpan Set Harga" disabled><i class="fa fa-check"></i></button>
              <button type="button" id="btn_close_hrg" class="btn btn-sm btn-danger" onclick="sethrg_close()" title="Batal Set Harga" disabled><i class="fa fa-close"></i></button>
            </div>
          </div>
          <div class="form-horizontal">
            <div class="form-group">
              <label class="col-sm-2 control-label text-left">Price List</label>
              <div class="col-sm-3">
                <input onkeydown="hitung_diskon()" type="text"  class="form-control currency text-right clear-0" name="pricelist" id="pricelist"  value="0" />
              </div>
            </div>
          </div>
 
          <div class="hjk form-horizontal">
            <div class="row">
              <div class="col-sm-2 form-group">
                <div class="input-group">
                  <input type="text"  name="hjk_dis1" maxlength="6" onkeydown="hitung_diskonHJK()" id="hjk_dis1" class="form-control input-sm currency text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-sm-2 form-group">
                <div class="input-group">
                  <input type="text"  name="hjk_dis2" maxlength="6" onkeydown="hitung_diskonHJK()" id="hjk_dis2" class="form-control input-sm currency text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-sm-2 form-group">
                <div class="input-group">
                  <input type="text"  name="hjk_dis3" maxlength="6" onkeydown="hitung_diskonHJK()" id="hjk_dis3" class="form-control input-sm currency text-right required" value="0">
                  <span class="input-group-addon">% </span>
                </div>
              </div>
              <div class="col-sm-6 form-group">
                <label class="col-sm-6 control-label">Harga Jual:</label>
                <div class="col-sm-6">
                  <div class="input-group">
                    <input type="text"  name="hjk" onchange="hitung_diskon_prsnHJK()" id="hjk" class="form-control input-sm currency text-right required" value="0">
                    <div class="input-group-btn">
                      <a onclick="copy_hjk()" class="btn btn-danger btn-sm"><i class="fa fa-link"></i></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <input type="hidden"  name="hjk_lama" id="hjk_lama" value="0">
            <input type="hidden"  name="hjk_min_lama" id="hjk_min_lama" value="0">
            <input type="hidden"  name="hd_lama" id="hd_lama" value="0">
            <input type="hidden"  name="hdmin_lama" id="hdmin_lama" value="0">
            <input type="hidden"  name="hpp_lama" id="hpp_lama" value="0">
            <input type="hidden"  name="PdANo_Supp" id="PdANo_Supp" value="">
            <!-- harga jual min -->
            <div class="row">
              <div class="col-sm-2 form-group">
                <div class="input-group">
                  <input maxlength="6" onkeydown="hitung_diskonHJKmin()" type="text"  name="hjkmin_d1" onkeydown="" id="hjkmin_d1" class="form-control input-sm currency text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-sm-2 form-group">
                <div class="input-group">
                  <input maxlength="6" onkeydown="hitung_diskonHJKmin()" type="text"  name="hjkmin_d2" onkeydown="" id="hjkmin_d2" class="form-control input-sm currency text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-sm-2 form-group">
                <div class="input-group">
                  <input maxlength="6" onkeydown="hitung_diskonHJKmin()" type="text"  name="hjkmin_d3" onkeydown="" id="hjkmin_d3" class="form-control input-sm currency text-right required" value="0">
                  <span class="input-group-addon">%</span>
                </div>
              </div>
              <div class="col-sm-6 form-group">
                <label class="col-sm-6 control-label">Harga Jual Minimal :</label>
                <div class="col-sm-6">
                  <div class="input-group">
                    <input type="text"  name="hjk_min" onchange="hitung_diskon_prsnHJKmin()" id="hjk_min" class="form-control input-sm currency text-right required" value="0">
                    <div class="input-group-btn">
                      <a onclick="copy_hjmin()" class="btn btn-danger btn-sm"><i class="fa fa-link"></i></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>


          <!-- hpp -->
          <?php if (cek_akses('hpp')): ?>
            <h4 class="text-red">Harga Beli</h4>
            <div class="form-horizontal">
              <div class="row" style="margin: 0">
                <div class="col-sm-2 form-group">
                  <div class="input-group">
                    <input maxlength="6" onkeydown="hitung_diskonHPP()" type="text"  name="hpp1" onkeydown="" id="hpp1" class="form-control input-sm currency text-right required" value="0">
                    <span class="input-group-addon">%</span>
                  </div>
                </div>
                <div class="col-sm-2 form-group">
                  <div class="input-group">
                    <input maxlength="6" onkeydown="hitung_diskonHPP()" type="text"  name="hpp2" onkeydown="" id="hpp2" class="form-control input-sm currency text-right required" value="0">
                    <span class="input-group-addon">%</span>
                  </div>
                </div>
                <div class="col-sm-2 form-group">
                  <div class="input-group">
                    <input maxlength="6" onkeydown="hitung_diskonHPP()" type="text"  name="hpp3" onkeydown="" id="hpp3" class="form-control input-sm currency text-right required" value="0">
                    <span class="input-group-addon">%</span>
                  </div>
                </div>
                <div class="col-sm-6 form-group">
                  <label class="col-sm-6 control-label">Harga Beli :</label>
                  <div class="col-sm-6">
                    <input type="text" name="hpp"  onchange="hitung_diskon_prsnHPP()" id="hpp" class="form-control input-sm currency text-right required" value="0">
                  </div>
                </div>
              </div>
            </div>
          <?php endif ?>
        </div>
        <div class="tab-pane" id="tabfoto">
          <div class="row" style="padding: 0 20px;">
            <div class="col-sm-6 text-center">
              <div class="btn-group" style="margin-bottom: 10px">
                <button type="button" class="btn btn-primary btn-xs" onclick="pilihfoto(0)">Pilih Foto</button>
                <button type="button" class="btn btn-default btn-xs" onclick="pilihfoto(1)">Pilih Foto (dengan crop)</button>
                <button type="button" class="btn btn-danger btn-xs" id="btn_clrimg">Hapus Foto</button>
              </div>
              <div style="margin-bottom: 10px;">*klik Hapus Foto apabila foto tidak bisa ganti</div>
              <img width="100%" src="<?php echo $foto==null?site_url('assets/images/no_photo_produk.png'):$foto ?>" alt="Foto Produk" id="img" class="img-thumbnail">
              <input type="file" accept="image/*" name="foto" id="inp" style="display: none;">
              <textarea id="foto" name="foto" style="display: none;"><?php echo $foto ?></textarea>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="box-footer">

    </div>
    <!-- box end -->
  </div>
</form>

<div class="modal" id="modalGambar" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" style="padding: 10px">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Crop Gambar</h4>
      </div>
      <div class="modal-body">
        <div class="text-center" style="margin-bottom: 10px">
          <b>1:1</b>
          <label class="switch">
            <input type="checkbox" id="cbsquare" checked>
            <span class="slider round"></span>
          </label>
        </div>
        <div class="croppingField-wrap" style="width: 800px; height: 450px;">
          <div id="croppingField"></div>
        </div>
        <p class="text-right" style="margin-top: 20px;">
          <!-- <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button> -->
          <button type="button" id="gbrfinish" value="" class="btn btn-success">Selesai</button>
        </p>
      </div>
    </div>
  </div>
</div>
<input type="hidden" id="pfstat" value="0">

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type='text/javascript' src='<?=base_url()?>assets/plugins/croppie/croppie.js'></script>
<script type='text/javascript'>
  $(".select2").select2();
  var site = "<?php echo site_url();?>";
  $(document).ready(function() {
    $(window).keydown(function(e) {
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName != "button"){
          console.log($(e.target).context.localName);
          e.preventDefault();
          return false;
        }
      }
    })
    $("input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
    $("input.date").datepicker({
      format: 'dd/mm/yyyy',
      autoclose: true,
      forceParse: true,
      Default: true,
      pickDate: true,
      todayHighlight: true,
    })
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
    })
    window.onbeforeunload = function(e) {
      if(formHasChanged && !submitted) {
        var message = "You have not saved your changes.", e = e || window.event;
        if(e) {
          e.returnValue = message;
        }
        return message;
      }
    }
    $("form").submit(function() {
      submitted = true;
    });
    $('#tab2 input[type=text]').attr("readonly",true);
  });

  var formHasChanged = false;
  var submitted = false;
  $(document).on('change', 'form input, form select, form textarea', function (e) {
    formHasChanged = true;
  });

  var locale = "en-US";
    // cari jenis
    $('#jenis').autocomplete({
      serviceUrl: site+'produk/cari_jenis',
      autoSelectFirst:true,
      onSelect: function (data){
        $('#JnsANo').val(''+data.id);
        $('#jenis').val(''+data.nama);
        $('#kat').val(''+data.ktg);
        $('#KtgANo').val(''+data.idktg);

      }
    });
    
    $('#merk').autocomplete({
      serviceUrl: site+'produk/cari_merk',
      autoSelectFirst:true,
      onSelect: function (data){
        $('#MrANo').val(''+data.id);
        $('#merk').val(''+data.nama);
      }
    });

    $('#sktgnm').autocomplete({
      serviceUrl: site+'autocomplete/cari_kategori_baru',
      autoSelectFirst:true,
      onSelect: function (data){
        $('#sktgid').val(data.id);
        $('#sktgnm').val(data.value);
      }
    });

    $('#PdANo').autocomplete({
      serviceUrl : site+'autocomplete/get_produk_supplier_bj',
      autoSelectFirst:true,
      onSelect: function (data){
        $('#PdANo').val("");
        $('#PdANo_Supp').val(data.PdANo_Supp);
        $('#PdNm').val(data.PdNm);
        $('#PdNmAlias').val(data.PdNmAlias);
        $('#MrANo').val(data.MrANo);
        $('#PdNoAlter').val(data.PdNoAlter);
        $('#MrANo').val(data.MrANo);
        $('#merk').val(data.MrNm);
        $('#SpANo').val(data.SpANo);
        $('#expired').val(data.PdExpired);
        $('#PdMinStk').val(data.PdMinStk);
        $('#PdSat').val(data.PdSat);
        $('#PdUkrn').val(data.PdUkrn);
        // $('#PdKet').val(data.PdDeskripsi);
        $('#PdKet').val(data.PdKet);
        $('#PdWarna').val(data.PdWarna);
        $('#PdIsi').val(data.PdIsi);
        $('#PdKw').val(data.PdKw);
        $('#PdNoAlter').val(data.PdNoAlter);
        $('#pricelist').val(data.PdHrgPL);
        $('#hjk_dis1').val(data.PdHrgJKPs1);
        $('#hjk_dis2').val(data.PdHrgJKPs2);
        $('#hjk_dis3').val(data.PdHrgJKPs3);
        $('#hjk').val(data.PdHrgJKNet);
        $('#hjkmin_d1').val(data.PdHrgJKMinPs1);
        $('#hjkmin_d2').val(data.PdHrgJKMinPs2);
        $('#hjkmin_d3').val(data.PdHrgJKMinPs3);
        $('#hjk_min').val(data.PdHrgJKMinNet);
        $('#hd1').val(data.PdHrgJDPs1);
        $('#hd2').val(data.PdHrgJDPs2);
        $('#hd3').val(data.PdHrgJDPs3);
        $('#hd').val(data.PdHrgJDNet);
        $('#hdmin1').val(data.PdHrgJDPs1);
        $('#hdmin2').val(data.PdHrgJDPs2);
        $('#hdmin3').val(data.PdHrgJDPs3);
        $('#hdmin').val(data.PdHrgJDNet);
        $('#hpp1').val(data.PdHrgBeliPs1);
        $('#hpp2').val(data.PdHrgBeliPs2);
        $('#hpp3').val(data.PdHrgBeliPs3);
        $('#hpp').val(data.PdHrgBeliNet);
        $('#img').attr('src',data.PdFoto1);
        $('#get_foto_supp').val('kunci_foto_supp');
        $('#link_download_foto_supp').val(data.PdFoto1);

        if($('#SpANo') != "" || $('#SpANo') == ""){
          $.ajax({
            url: site+'autocomplete/get_all_supp_bj',
            data : {'SpANo' : $('#SpANo').val()},
            type : 'post',
            dataType : 'json',  
            success: function(data){    
                  $('#suplier').val(data.SpNm)
                  if(data.SpKonsy == "Y"){
                    $('#PdKonsy').attr('checked',true);
                  }else{
                    $('#PdKonsy').attr('checked',false);
                  }
              }
          });
        }
      }
    });

    function barcode() {
      $.ajax({
        url: site+'produk/barcode',   
        success: function(PdANo){    
          $('#PdANo').val(PdANo.trim());    
        }    
      });    
    }
    
    $('#btn_clrimg').click(function() {
      $('#img').attr('src',site+'assets/images/no_photo_produk.png');
      $('#foto').html('');
      $('#inp').val('');
    });

    function pilihfoto(n) {
      $('#pfstat').val(n)
      $('#inp').click()
    }

    var inp
    var crop_system = $('#croppingField').croppie({
      viewport: {
        width: 450, height: 450
      },
      enableExif: true,
      format: 'jpeg'
    })
    function readFileNew(img) {
      if (img.files && img.files[0]) {
        inp = img.files[0]
        var reader = new FileReader()
        reader.onload = function(e) {
          $('.croppingField').addClass('ready')
          crop_system.croppie('bind', {
            url: e.target.result
          }).then(function() {
            // console.log('jQuery bind complete')
          })
        }
        reader.readAsDataURL(img.files[0])
      }
      $('#modalGambar').modal('show')
    }
    $('#gbrfinish').on('click', function(ev) {
      crop_system.croppie('result', {
        type: 'base64',
        size: 'viewport'
      }).then(function(resp) {
        $('#img').attr('src', resp)
        $('#foto').html(resp)
        $('#modalGambar').modal('hide')
      })
    })

    function readFile() {
      if($('#pfstat').val()==0) {
        if (this.files && this.files[0]) {
          var FR= new FileReader();
          FR.addEventListener("load", function(e) {
            document.getElementById("img").src       = e.target.result
            document.getElementById("foto").innerHTML = e.target.result
          }); 
          FR.readAsDataURL( this.files[0] );
        }
      } else { readFileNew(this) }
    }
    document.getElementById("inp").addEventListener("change", readFile)

    $('#cbsquare').change(function () {
      crop_system.croppie('destroy')
      if ($('#cbsquare').is(":checked")) {
        crop_system = $('#croppingField').croppie({
          viewport: {
            width: 450, height: 450
          },
          enableExif: true,
          format: 'jpeg'
        })
      } else {
        crop_system = $('#croppingField').croppie({
          viewport: {
            width: 550, height: 400
          },
          enableResize: true,
          enableExif: true,
          format: 'jpeg'
        })
      }

      var reader = new FileReader()
      reader.onload = function(e) {
        crop_system.croppie('bind', {
          url: e.target.result
        }).then(function() {
            // console.log('jQuery bind complete')
          })
      }
      reader.readAsDataURL(inp)
    })
  </script>
<style type="text/css">

  .input-group-addon {

    padding: 5px 5px;

    font-size: 12px;

  }

  #label-np:hover {

    cursor: pointer;

  }

  .class-np {

    display: none;

  }

  .pointer:hover {

    cursor: pointer;

  }

</style>

<form method="POST" action="<?php echo site_url('rptitik/create_action') ?>">

  <div class="box box-danger">

    <div class="box-header <?= $button!="Update"?"no-padding":"" ?>">

      <input type="hidden" name="btn" value="<?php echo $button ?>">

    </div>

    <div class="box-body form-horizontal">

      <div class="row no-margin">

        <div class="form-group col-sm-6">

          <label class="col-sm-2 control-label text-left">RP #</label>

          <div class="col-sm-10">

            <input type="text" class="form-control input-sm" readonly name="RPANo" id="RPANo" placeholder="AUTO" value="<?php echo $RPANo ?>" />

          </div>

        </div>

        <div class="form-group col-sm-6">

          <label class="col-sm-3 control-label text-left text-red">Tgl Approve</label>

          <div class="col-sm-9">

            <div class="input-group" style="width: 100%">

              <div class="input-group-btn" style="width: 93px">

                <input type="text" name="rpapptime" readonly class="form-control input-sm text-red" value="<?=$RPAppTime?>">

              </div>

              <input type="text" name="rpappusr" readonly class="form-control input-sm text-red" value="<?= $RPAppUsrNm!=""?"Di Approve Oleh: ".$RPAppUsrNm:"" ?>">

            </div>

          </div>

        </div>

      </div>



      <div class="row no-margin">

        <div class="form-group col-sm-6">

          <label class="col-sm-2 control-label text-left">Supplier</label>

          <div class="input-group">

            <div class="input-group-btn" style="width: 100px">

              <input type="text" readonly class="form-control input-sm required" required name="id_sup" id="id_sup" value="<?php echo $SpANo ?>" autocomplete="off">

            </div>

            <input required type="text" class="form-control input-sm required" name="nama_sup" id="nama_sup" placeholder="Ketik nama Supplier" value="<?php echo $SpNm ?>">

            <div class="input-group-btn">

              <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier?q=") ?>'+$('#id_sup').val(),'_blank');" class="btn btn-default btn-sm" title="Link Supplier"><i class="fa fa-link"></i></button>

            </div>

          </div>

        </div>

        <div class="form-group col-sm-6">

          <label class="col-sm-2 control-label text-left">Tanggal</label>

          <div class="col-sm-10">

            <input type="text" class="form-control input-sm date date2" required name="rp_tgl" id="rp_tgl" placeholder="Tanggal" value="<?php echo $RPTgl ?>" />

          </div>

        </div>

      </div>



      <div class="nav-tabs-custom" id="rp_tab">

        <ul class="nav nav-tabs">

          <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>

          <li><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>

          <?php if ($button!="Simpan"): ?>

            <!-- <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li> -->

          <?php endif ?>

        </ul>

        <div class="tab-content">

          <div class="tab-pane active row" style="margin: 0" id="tab1">

            <div class="col-sm-6">

              <div class="form-group">

              </div>

              <div class="form-group">

                <label class="col-sm-3 control-label text-left">Sales</label>

                <div class="col-sm-9">

                  <div class="input-group">

                    <div class="input-group-btn" style="min-width:200px">

                      <input type="text" class="form-control input-sm " required name="SaANo" value="<?php echo $SaANo!=NULL?$SaANo:'' ?>" placeholder="ID/Nama Sales" id="SaANo">

                    </div>

                    <input type="text" class="form-control input-sm" name="SaNm" value="<?php echo $SaANo!=NULL?$SaNm:'' ?>" id="SaNm" readonly>

                    <div class="input-group-btn">

                      <button type="button" onclick="javascript:window.open('<?php echo site_url("sales/read") ?>/'+$('#SaANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Sales"><i class="fa fa-link"></i></button>

                    </div>

                  </div>

                </div>

              </div>

              <div class="form-group">

                <label class="col-sm-3 control-label text-left">Gudang</label>

                <div class="col-sm-9">

                  <div class="input-group">

                    <div class="input-group-btn" style="min-width:200px">

                      <input type="text" class="form-control input-sm " required name="GdKd" value="<?php echo $GdKd!=NULL?$GdKd:'' ?>" placeholder="ID/Nama Gudang" id="GdKd">

                    </div>

                    <input type="text" class="form-control input-sm" name="gdnama" value="<?php echo $GdKd!=NULL?$GdNm:'' ?>" id="GdNama" readonly>

                    <div class="input-group-btn">

                      <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang") ?>?q='+$('#GdANo').val(),'_blank');" class="btn btn-default btn-sm" title="Link Gudang"><i class="fa fa-link"></i></button>

                    </div>

                  </div>

                  <input type="hidden" name="GdANo" id="GdANo" value="<?php echo $GdANo ?>">

                </div>

              </div>

              <div class="form-group">

                <label class="col-sm-3 control-label text-left">Alamat</label>

                <div class="col-sm-9">

                  <textarea class="form-control input-sm" name="rp_alamat" required id="gdalamat" rows="3"><?php echo $RPAlmt ?></textarea>

                </div>

              </div>

              <div class="form-group">

                <label class="col-sm-3 control-label text-left">Keterangan</label>

                <div class="col-sm-9">

                  <textarea class="form-control input-sm" name="rp_ket" required rows="3"><?php echo $RPKet ?></textarea>

                </div>

              </div>

            </div>

            <div class="col-sm-6">

              <div class="form-group">

                <div class="col-sm-3 control-label text-left"><label class="pointer" for="rp_manualso">Tipe Input SO</label></div>

                <div class="col-sm-9">

                  <label class="radio-inline"><input type="radio" name="rp_manualso" <?=$RPManualSO=='N' ? 'checked' : ''?> value="N" />Otomatis</label>

                  <label class="radio-inline"><input type="radio" name="rp_manualso" <?=$RPManualSO=='Y' ? 'checked' : ''?> value="Y" />Manual</label>

                </div>

              </div>

              <!-- <div class="form-group so-man"> -->

                <!-- <label class="col-sm-3 control-label text-left">Nomor SO</label> -->

                <!-- <div class="col-sm-9 input-group"> -->

                  <!-- <span class="input-group-addon" style="background-color: #eee; border: 1px solid #ccc; border-radius: 4px;">yk.SO</span> -->

                  <!-- <input class="form-control input-sm" maxlength="10" name="rp_ketso" value="<?= $RPKetRefSO ?>" placeholder="202011/123" /> -->

                <!-- </div> -->

              <!-- </div> -->

              <div class="form-group so-aut">

                <label class="col-sm-3 control-label text-left">Nomor SO 1</label>

                <div class="col-sm-9">

                  <div class="input-group">

                    <div class="input-group-btn" style="min-width:200px">

                      <input type="text" class="form-control input-sm inp-autoso" id="rp_ketso1" />

                    </div>

                    <input type="text" class="form-control input-sm" name="rp_ketso1" value="<?= $RPKetRefSO1 ?>" readonly>

                  </div>

                </div>

              </div>

              <div class="form-group so-aut">

                <label class="col-sm-3 control-label text-left">Nomor SO 2</label>

                <div class="col-sm-9">

                  <div class="input-group">

                    <div class="input-group-btn" style="min-width:200px">

                      <input type="text" class="form-control input-sm inp-autoso" id="rp_ketso2" />

                    </div>

                    <input type="text" class="form-control input-sm" name="rp_ketso2" value="<?= $RPKetRefSO2 ?>" readonly>

                  </div>

                </div>

              </div>

              <div class="form-group so-aut">

                <label class="col-sm-3 control-label text-left">Nomor SO 3</label>

                <div class="col-sm-9">

                  <div class="input-group">

                    <div class="input-group-btn" style="min-width:200px">

                      <input type="text" class="form-control input-sm inp-autoso" id="rp_ketso3" />

                    </div>

                    <input type="text" class="form-control input-sm" name="rp_ketso3" value="<?= $RPKetRefSO3 ?>" readonly>

                  </div>

                </div>

              </div>

              <div class="form-group">

                <label class="col-sm-3 control-label text-left">Tag</label>

                <div class="col-sm-9">

                  <input type="text" class="form-control input-sm" name="rp_tag" id="rp_tag" placeholder="Tag" value="<?php echo $RPTag ?>" />

                </div>

              </div>

            </div>

          </div>

          <!-- /.tab-pane -->

          <div class="tab-pane row" style="margin: 0" id="tab2">

            <legend>Detail Produk </legend>

            <div class="panel-action" style="width: 50px; display: block; height: 110px; background: #eee; padding: 2px; float: left;">

              <button type="button" onclick="reset_pd()" class="btn btn-default btn-block btn-sm" title="Refresh"><i class="fa fa-plus-circle "></i></button>

              <button type="button" onclick="tambah()" class="btn btn-default btn-block btn-sm" title="Simpan Detail" style="color: #219c64;"><i class="fa fa-check "></i></button>

            </div>

            <div class="row" style="padding: 0; float: left; margin: 0; width: calc(100% - 50px)">

              <div class="form-group">

                <div class="input-group">

                  <span style="padding-left: 7px;">

                    <label id="label-np"><input type="checkbox" name="produk_baru" id="cb_np" /> Produk Baru</label>

                  </span>

                </div>

              </div>

              <div class="form-group class-op">

                <div class="input-group">

                  <span class="input-group-addon"><strong>Produk : </strong></span>

                  <div class="input-group-btn">

                    <button type="button" onclick="cari_produk()" class="btn btn-default btn-sm" title="Link Produk" style="border-radius: 7px 0 0 7px;"><i class="fa fa-search"></i></button>

                  </div>

                  <input style="width: 30%" type="search" readonly class="form-control input-sm" name="produk" id="produk" autocomplete="off">

                  <input style="width: 30%" type="search" readonly="" class="form-control input-sm" name="namaproduk" id="namaproduk">

                  <input style="width: 20%" type="search" readonly="" class="form-control input-sm" name="merk" id="merk">

                  <input style="width: 20%" type="search" readonly="" class="form-control input-sm" name="satuan" id="satuan">

                  <div class="input-group-btn">

                    <button type="button" onclick="javascript:window.open('<?php echo base_url('produk') ?>?q='+$('#produk').val(),'_blank');" class="btn btn-default btn-sm" title="Link Produk"><i class="fa fa-link"></i></button>

                  </div>

                </div>

              </div>

              <div class="form-group class-np">

                <div class="input-group">

                  <span class="input-group-addon"><strong>Produk : </strong></span>

                  <input style="width: 30%" type="text" class="form-control input-sm" name="nproduk" id="nproduk" readonly>

                  <input style="width: 30%" type="text" class="form-control input-sm" name="nnamaproduk" id="nnamaproduk" placeholder="Nama produk">

                  <input style="width: 20%" type="text" class="form-control input-sm" name="nmerk" id="nmerk" placeholder="Merk">

                  <input style="width: 20%" type="text" class="form-control input-sm" name="nsatuan" id="nsatuan" placeholder="Satuan">

                </div>

              </div>

              <div class="form-group">

                <div class="input-group">

                  <span class="input-group-addon"><strong>QTY : </strong></span>

                  <input placeholder="Qty" onKeydown="Javascript: if (event.keyCode==13) tambah();" onchange="hitung()" onkeyup="hitung()" type="text" class="form-control input-sm enter" name="qty" id="qty"/>



                  <span class="input-group-addon"><strong>Seri : </strong></span>

                  <input type="text" class="form-control input-sm" name="seri" id="seri" style="width: 130px">



                  <span class="input-group-addon ndelik"><strong>Harga Rp : </strong></span>

                  <input type="text" name="hrg_beli" onchange="hitung()" onkeyup="hitung()" id="hrg_beli" style="width: 130px" class="form-control input-sm currency text-right ndelik" value="0">

                  <input type="hidden" name="qtybm" id="qtybm" value="0">

                  <input type="hidden" name="hjknet" id="hjknet" value="0">

                  <input type="hidden" name="pdfml" id="pdfml" value="N">

                  <input type="hidden" name="inseq" id="inseq" value="0">

                  <input type="hidden" name="stok" id="stok" value=0>



                  <span class="input-group-addon ndelik"><strong>Disc:</strong></span>

                  <input type="number" max="100" name="dis1" onchange="hitung()" onkeyup="hitung()" id="dis1" class="form-control input-sm ndelik" value="0">

                  <span class="input-group-addon ndelik" style="background: #eeeeee;border: none;">%</span>

                  <input type="number" max="100" name="dis2" onchange="hitung()" onkeyup="hitung()" id="dis2" class="form-control input-sm ndelik" value="0">

                  <span class="input-group-addon ndelik" style="background: #eeeeee;border: none;">%</span>

                  <input type="number" max="100" name="dis3" onchange="hitung()" onkeyup="hitung()" id="dis3" class="form-control input-sm ndelik" value="0">

                  <span class="input-group-addon ndelik" style="background: #eeeeee;border: none;">% Rp</span>

                  <input type="text" name="disrp" onchange="hitung()" onkeyup="hitung()" id="disrp" class="form-control input-sm currency ndelik" value="0">

                </div>

              </div>

            </div>

            <div class="form-group ndelik">

              <div class="input-group">

                <span class="input-group-addon"><strong>DPP : </strong></span>

                <input type="text" name="dpp" id="dpp" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">

                <span class="input-group-addon"><strong>Total Harga Rp : </strong></span>

                <input type="text" name="total" id="total" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">

                <span class="input-group-addon"><strong>Pricelist Rp : </strong></span>

                <input type="text" name="pricelist" readonly id="pricelist" class="form-control input-sm currency text-right" value="0">

                <span class="input-group-addon"><strong>Nett Rp : </strong></span>

                <input type="text" name="nett" id="nett" readonly class="form-control input-sm currency bold text-right" value="0" tabindex="-1">

              </div>

            </div>

            <div style="margin-top:15px;">

              <div class="table-responsive">

                <table class="table table-bordered " id="tbl_produk">

                  <thead>

                    <tr>

                      <th class="text-center" width="30">No.</th>

                      <th class="text-center">Aksi</th>

                      <th class="text-center ndelik">Formula</th>

                      <th class="text-center">Kode Produk</th>

                      <th class="text-center">Nama Produk</th>

                      <th class="text-center">Merk</th>

                      <th class="text-center">Satuan</th>

                      <th class="text-center">Seri</th>

                      <th class="text-center ndelik">%1</th>

                      <th class="text-center ndelik">%2</th>

                      <th class="text-center ndelik">%3</th>

                      <th class="text-center ndelik">Disc Rp</th>

                      <th class="text-center ndelik">Nett</th>

                      <th class="text-center">Stok</th>

                      <th class="text-center">Qty</th>

                      <th class="text-center">BM</th>

                      <th class="text-center ndelik">Total</th>

                      <th class="text-center">SJ</th>

                    </tr>

                  </thead>

                  <tbody>

                  </tbody>

                </table>

              </div>

            </div>

          </div>



          <!-- tab 3 -->

          <div class="tab-pane row" style="margin: 0" id="tab3">

            <legend>Shortcut</legend>

            <div class="form-group">

              <!-- <button type="button" class="btn btn-danger" onclick="javascript:window.open('<?php echo site_url("bmrefpo?q=") ?>'+encodeURIComponent($('#RPANo').val()),'_blank');">BM / Barang Masuk</button> -->

              <!-- <button type="button" class="btn btn-danger" onclick="javascript:window.open('<?php echo site_url("bmrefpo/create") ?>/'+$('#RPANo').val().replace('/','_'),'_blank');">Buat Baru : BM / Barang Masuk</button> -->

            </div>

          </div>

        </div>

      </div>



    </div>



    <div class="box-footer">

      <i>Terakhir diakses oleh : <strong><?= $RPLsUsrNm ?></strong> Pada <strong><?= last_tgl($RPLsUpd) ?></strong></i>

    </div>

  </div>

</form>



<div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">

  <div class="modal-dialog modal-sm" role="document">

    <div class="modal-content">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

        <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Produk</h4>

      </div>

      <div class="modal-body">

        <p>Yakin hapus produk <strong><span id="hps_pd"></span></strong> dalam RP ini?</p>

        <p class="text-right">

          <input type="hidden" name="hpspdseri" id="hpspdseri" value="">

          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>

          <button type="button" id="btnhapus" value="" onclick="hapus_pdrp_y($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>

        </p>

      </div>

    </div>

  </div>

</div>



<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type='text/javascript' src='<?php echo base_url();?>assets/plugins/datepicker/bootstrap-datepicker.js'></script>



<script type='text/javascript'>

  var site = "<?php echo site_url();?>"

  $(function() {

    window.onbeforeunload = function (e) {

      if (formHasChanged && !submitted) {

        var message = "You have not saved your changes.", e = e || window.event

        if (e) {

          e.returnValue = message

        }

        return message

      }

    }

    $("form").submit(function() {

      submitted = true

    })



    uppercase()

    $("input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});

    $("input.date").datepicker({

      format: 'dd/mm/yyyy',

      autoclose: true,

      forceParse: true,

      Default: true,

      pickDate: true,

      todayHighlight: true,

    })

    $(window).keydown(function(e) {

      var keyCode = e.keyCode || e.which

      if (keyCode === 13) { 

        if($(e.target).context.localName != "textarea" && $(e.target).context.localName!="button") {

          e.preventDefault()

          return false

        }

      }

    })

    // setTimeout(function() { $('[href="#tab2"]').trigger('click') }, 400)



    $('#cb_np').change(function() {

      if(this.checked) {

        $('.class-np').show()

        $('.class-op').hide()

        $('#nproduk').val('00000000')

        $('#nnamaproduk').val('')

        $('#nmerk').val('')

        $('#nsatuan').val('')

        $('#nnamaproduk').focus()

      } else {

        $('.class-op').show()

        $('.class-np').hide()

      }

    })



    $('[name="rp_manualso"]').on('change', function() {

      inp_so_vis()

    })

    inp_so_vis()

  })



  function inp_so_vis(val='Y') {

    if($('[name="rp_manualso"]:checked').val()=='Y') {

      $('.so-aut').hide()

      $('.so-man').show()

      $('[name="rp_ketso"]').focus()

    } else {

      $('.so-aut').show()

      $('.so-man').hide()

    }

  }



  var formHasChanged = false

  var submitted      = false

  $(document).on('change', 'form input, form select, form textarea', function (e) {

    formHasChanged   = true

  })



  var locale = "en-US";

  function init() {

    $('input.currency').change(function(event) {

      if(event.which >= 37 && event.which <= 40) return;

      $(this).val(function(index, value) {

        if (value=='') { return '0' }

          else

            return parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDigits: 0})

        })

    })

  }



  $("#booking").change(function(a) {

    $("#book_tgl").prop("disabled",!$(this).is(":checked"))

    if (!$(this).is(":checked")) {

      $("#book_tgl").val("")

    }

  })



  tampil_pd()

  init()

  $('input').focus(function(){

    $(this).select()

  })



  $('#SaANo').autocomplete({

    serviceUrl: site+'sales/cari',

    autoSelectFirst:true,

    width:'250px',

    onSelect: function (data){

      $('#SaANo').val(''+data.id)

      $('#SaNm').val(''+data.nama)

    }

  })



  $('#GdKd').autocomplete({

    serviceUrl: site+'gudang/cari',

    autoSelectFirst:true,

    width:'250px',

    onSelect: function (data){

      $('#GdANo').val(''+data.id)

      $('#GdKd').val(''+data.kode)

      $('#GdNama').val(''+data.nama)

      $('#gdalamat').text(''+data.alamat)

    }

  })



  $('#nama_sup').autocomplete({

    serviceUrl: site+'suplier/cari/konsinyasi',

    autoSelectFirst:true,

    width: '300px',

    onSelect: function(data) {

      $('#id_sup').val(''+data.id)

      sup = data.id

      pkp = data.SpPKP

      $('#nama_sup').val(''+data.nama)

      $('#sp_konsy').val(''+data.konsy)

    }

  })



  $('.inp-autoso').autocomplete({

    serviceUrl: site+'rp/cari_so',

    autoSelectFirst:true,

    width: '300px',

    onSelect: function(data) {

      let nm = $(this).attr('id')

      $('[name="'+nm+'"]').val(''+data.id)

      $(this).val('')

    }

  })



  var seq     = 0

  var ket     = "i"

  var ket_byr = "i"



  function pilih_produk(tr) {

    reset_pd();

    td = $(tr).find('td')

    $('#produk').val($(td[3]).text())

    $('#namaproduk').val($(td[4]).text())  

    $('#satuan').val($(td[9]).text())

    $('#merk').val($(td[7]).text())

    $('#pdfml').val($(td[2]).text())

    $('#pricelist').val(0)

    $('#dis1').val(0)

    $('#dis2').val(0)

    $('#dis3').val(0)

    $('#hrg_beli').val(0)

    setTimeout(function() { $("#qty").select() }, 500)

  }



  function get_maxseq() {

    tr = $("#tbl_produk tbody tr");

    max = 0;

    for (var i = 0; i < tr.length; i++) {

      seq = parseFloat($(tr[i]).find(".seq").text());

      if (seq>max) {

        max = seq;

      }

    }

    return max;

  }



  function urut_seq() {

    tr = $("#tbl_produk tbody tr")

    for (var i = 0; i < tr.length; i++) {

      nmr = i+1;

      td  = $(tr[i]).find("td")

      $(tr[i]).attr("onclick","edit_pdpo($(this),"+nmr+")")

      $(td[0]).html(nmr)

      $(tr[i]).find("input.inPdANo").attr("name","PdANo["+nmr+"]")

      $(tr[i]).find("input.inPdSeri").attr("name","PdSeri["+nmr+"]")

      $(tr[i]).find("input.indis1").attr("name","dis1["+nmr+"]")

      $(tr[i]).find("input.indis2").attr("name","dis2["+nmr+"]")

      $(tr[i]).find("input.indis3").attr("name","dis3["+nmr+"]")

      $(tr[i]).find("input.indisrp").attr("name","disrp["+nmr+"]")

      $(tr[i]).find("input.innett").attr("name","nett["+nmr+"]")

      $(tr[i]).find("input.indpp").attr("name","dpp["+nmr+"]")

      $(tr[i]).find("input.inDRPQty").attr("name","DRPQty["+nmr+"]")

      $(tr[i]).find("input.inhpp").attr("name","hpp["+nmr+"]")

      $(tr[i]).find("input.inqtybm").attr("name","qtybm["+nmr+"]")

      $(tr[i]).find("input.inseq").attr("name","inseq["+nmr+"]")

      $(tr[i]).find("input.inPdNm").attr("name","PdNm["+nmr+"]")

      $(tr[i]).find("input.inMrNm").attr("name","MrNm["+nmr+"]")

      $(tr[i]).find("input.inPdSat").attr("name","PdSat["+nmr+"]")

      $(tr[i]).find("input.instok").attr("name","stok["+nmr+"]")

    }

  }



  function tambah() {

    if($('#cb_np').is(':checked')) {

      tambah_produk_cek_baru()

    } else {

      tambah_produk_cek()

    }

  }



  function tambah_produk_cek() {

    $('.has-error').removeClass("has-error")

    PdANo  = $('#produk').val()

    pdnama = $('#namaproduk').val()

    DRPQty = $('#qty').val()

    qtybm  = $('#qtybm').val()

    akses  = "<?php echo $button ?>"

    DRPQty = isNaN(parseFloat(DRPQty))?0:parseFloat(DRPQty)

    if (pdnama.trim()=="" || PdANo.trim()=="") {

      act = function() {

        $('#produk').closest(".form-group").addClass("has-error")

        $('#produk').focus()

      }

      showMsg('Peringatan','Produk belum diisi', act);

    } else if(DRPQty<=0){

      act = function() {

        $('#qty').addClass("has-error");

        $('#qty').focus();

      }

      showMsg('Peringatan','QTY Produk belum diisi', act)

    } else if(parseFloat(DRPQty)<parseFloat(qtybm) && qtybm!="0"){

      showMsg('Peringatan','QTY RP Kurang Dari Qty BM');

    } else if(parseFloat(DRPQty)>parseFloat(qtybm) && qtybm!="0"){

      showMsg('Peringatan','QTY RP Melebihi Qty BM');



    } else{

      seq = $("#tbl_produk tbody>tr").length

      seq++;

      PdFml  = $("#pdfml").val()

      merk   = $('#merk').val()

      PdSeri = $('#seri').val()

      dis1   = $('#dis1').val()

      dis2   = $('#dis2').val()

      dis3   = $('#dis3').val()

      disrp  = $('#disrp').val()

      nett   = $('#nett').val()

      hpl    = $('#pricelist').val()

      qtybm  = $('#qtybm').val()

      hpp    = $('#hrg_beli').val()

      satuan = $("#satuan").val()

      total  = $("#total").val()

      inseq  = $("#inseq").val()

      dpp    = $('#dpp').val()

      pdnm   = $('#dpp').val()

      dpp    = $('#dpp').val()



      if (PdFml=="Y") {

        ket = "i";

        $.ajax({

          url: site+"rptitik/get_formula",

          type: "post",

          data: {'id':PdANo,'harga':nett,'seq':seq, 'inseq':inseq, 'qty':DRPQty, 'akses':akses}

        }).done(function(data) {

          $("#tbl_produk tbody").append(data)

          reset_pd()

          

          urut_seq()

          seq = $("#tbl_produk tbody>tr").length

        }).fail(function(jqXHR, textStatus, errorThrown) {

          console.error("The following error occurred: "+ textStatus, errorThrown)

          console.log(jqXHR.responseText)

        })

      } else {

        $.ajax({

          url: site+"rptitik/get_stok",

          type: "post",

          data: {'pdano':PdANo}

        }).done(function(stok) {

          stok = ket=='u' ? $('#stok').val() : stok

          tdo  = '<tr onclick="edit_pdpo($(this),'+seq+')">'

          td   = '<td class="text-center">'+seq+'</td>'+

          '<td class="text-center">'+

          '<a href="javascript:void(0);" title="Hapus Produk RP" '+

          'onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a></td>'+

          '<td class="text-center ndelik">'+PdFml+'</td>'+

          '<td class="text-center">'+PdANo+'</td>'+

          '<td>'+pdnama+'</td>'+

          '<td>'+merk+'</td>'+

          '<td class="text-center">'+satuan+'</td>'+

          '<td>'+PdSeri+'</td>'+

          '<td class="text-center ndelik">'+dis1+'</td>'+

          '<td class="text-center ndelik">'+dis2+'</td>'+

          '<td class="text-center ndelik">'+dis3+'</td>'+

          '<td class="text-center ndelik">'+disrp+'</td>'+

          '<td class="text-right ndelik">'+

          '<span class="nett">'+nett+'</span>'+

          '<span class="pl" style="display:none">'+hpl+'</span>'+

          '<span class="hdpp" style="display:none">'+dpp+'</span>'+

          '<span class="seq" style="display:none">'+seq+'</span>'+

          '<input type="hidden" class="inPdANo" name="PdANo['+seq+']" value="'+PdANo+'">'+

          '<input type="hidden" class="inPdNm" name="PdNm['+seq+']" value="">'+

          '<input type="hidden" class="inMrNm" name="MrNm['+seq+']" value="">'+

          '<input type="hidden" class="inPdSat" name="PdSat['+seq+']" value="">'+

          '<input type="hidden" class="inPdSeri" name="PdSeri['+seq+']" value="'+PdSeri+'">'+

          '<input type="hidden" class="indis1" name="dis1['+seq+']" value="'+dis1+'">'+

          '<input type="hidden" class="indis2" name="dis2['+seq+']" value="'+dis2+'">'+

          '<input type="hidden" class="indis3" name="dis3['+seq+']" value="'+dis3+'">'+

          '<input type="hidden" class="indisrp" name="disrp['+seq+']" value="'+disrp+'">'+

          '<input type="hidden" class="indpp" name="dpp['+seq+']" value="'+dpp+'">'+

          '<input type="hidden" class="innett" name="nett['+seq+']" value="'+nett+'">'+

          '<input type="hidden" class="inDRPQty" name="DRPQty['+seq+']" value="'+DRPQty+'">'+

          '<input type="hidden" class="inqtybm" name="qtybm['+seq+']" value="'+qtybm+'">'+

          '<input type="hidden" class="inhpp" name="hpp['+seq+']" value="'+hpp+'">'+

          '<input type="hidden" class="instok" name="stok['+seq+']" value="'+stok+'">'+

          '<input type="hidden" class="inseq" name="inseq['+seq+']" value="'+inseq+'">'+

          '</td>'+

          '<td class="text-right">'+stok+'</span></td>'+

          '<td class="text-right">'+DRPQty+'</span></td>'+

          '<td class="text-right">'+qtybm+'</span></td>'+

          '<td class="text-right text-bold ndelik">'+total+'</td>'+

          '<td class="text-center">N</td>'

          tdc = '</tr>'

          if (ket=="i") {

            $("#tbl_produk tbody").append(tdo+td+tdc)

            reset_pd()

          } else if (ket=="u") {

            tr = $("#tbl_produk tbody tr.info")

            $(tr).html(td)

            ket ="i"

            $("#produk").removeAttr("disabled")

          }

          reset_pd()

          urut_seq()

        }).fail(function(jqXHR, textStatus, errorThrown) {

          console.error("The following error occurred: "+ textStatus, errorThrown)

          console.log(jqXHR.responseText)

        })

      }

    }

  }



  function tambah_produk_cek_baru() {

    $('.has-error').removeClass("has-error")

    PdANo  = $('#nproduk').val()

    pdnama = $('#nnamaproduk').val()

    DRPQty = $('#qty').val()

    qtybm  = $('#qtybm').val()

    akses  = "<?php echo $button ?>"

    DRPQty = isNaN(parseFloat(DRPQty))?0:parseFloat(DRPQty)

    if(pdnama.trim()=="" || PdANo.trim()=="") {

      act = function() {

        $('#produk').closest(".form-group").addClass("has-error")

        $('#produk').focus()

      }

      showMsg('Peringatan','Produk belum diisi', act)

    } else if(DRPQty<=0) {

      act = function() {

        $('#qty').addClass("has-error")

        $('#qty').focus()

      }

      showMsg('Peringatan','QTY Produk belum diisi', act)

    } else{

      seq = $("#tbl_produk tbody>tr").length

      seq++

      merk   = $('#nmerk').val()

      PdSeri = $('#seri').val()

      dis1   = 0

      dis2   = 0

      dis3   = 0

      disrp  = 0

      nett   = 0

      hpl    = 0

      qtybm  = $('#qtybm').val()

      hpp    = 0

      satuan = $("#nsatuan").val()

      total  = 0

      inseq  = $("#inseq").val()

      dpp    = $('#dpp').val()

      pdnm   = $('#nnamaproduk').val()

      mrnm   = $('#nmerk').val()

      pdsat  = $('#nsatuan').val()



      stok = ket=='u' ? $('#stok').val() : 0

      tdo  = '<tr onclick="edit_pdpo($(this),'+seq+')">'

      td   = '<td class="text-center">'+seq+'</td>'+

      '<td class="text-center">'+

      '<a href="javascript:void(0);" title="Hapus Produk RP" '+

      'onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a></td>'+

      '<td class="text-center ndelik">N</td>'+

      '<td class="text-center">'+PdANo+'</td>'+

      '<td>'+pdnama+'</td>'+

      '<td>'+merk+'</td>'+

      '<td class="text-center">'+satuan+'</td>'+

      '<td>'+PdSeri+'</td>'+

      '<td class="text-center ndelik">'+dis1+'</td>'+

      '<td class="text-center ndelik">'+dis2+'</td>'+

      '<td class="text-center ndelik">'+dis3+'</td>'+

      '<td class="text-center ndelik">'+disrp+'</td>'+

      '<td class="text-right ndelik">'+

      '<span class="nett">'+nett+'</span>'+

      '<span class="pl" style="display:none">'+hpl+'</span>'+

      '<span class="hdpp" style="display:none">'+dpp+'</span>'+

      '<span class="seq" style="display:none">'+seq+'</span>'+

      '<input type="hidden" class="inPdANo" name="PdANo['+seq+']" value="'+PdANo+'">'+

      '<input type="hidden" class="inPdNm" name="PdNm['+seq+']" value="'+pdnm+'">'+

      '<input type="hidden" class="inMrNm" name="MrNm['+seq+']" value="'+mrnm+'">'+

      '<input type="hidden" class="inPdSat" name="PdSat['+seq+']" value="'+pdsat+'">'+

      '<input type="hidden" class="inPdSeri" name="PdSeri['+seq+']" value="'+PdSeri+'">'+

      '<input type="hidden" class="indis1" name="dis1['+seq+']" value="'+dis1+'">'+

      '<input type="hidden" class="indis2" name="dis2['+seq+']" value="'+dis2+'">'+

      '<input type="hidden" class="indis3" name="dis3['+seq+']" value="'+dis3+'">'+

      '<input type="hidden" class="indisrp" name="disrp['+seq+']" value="'+disrp+'">'+

      '<input type="hidden" class="indpp" name="dpp['+seq+']" value="'+dpp+'">'+

      '<input type="hidden" class="innett" name="nett['+seq+']" value="'+nett+'">'+

      '<input type="hidden" class="inDRPQty" name="DRPQty['+seq+']" value="'+DRPQty+'">'+

      '<input type="hidden" class="inqtybm" name="qtybm['+seq+']" value="'+qtybm+'">'+

      '<input type="hidden" class="inhpp" name="hpp['+seq+']" value="'+hpp+'">'+

      '<input type="hidden" class="instok" name="stok['+seq+']" value="'+stok+'">'+

      '<input type="hidden" class="inseq" name="inseq['+seq+']" value="'+inseq+'">'+

      '</td>'+

      '<td class="text-right">'+stok+'</span></td>'+

      '<td class="text-right">'+DRPQty+'</span></td>'+

      '<td class="text-right">'+qtybm+'</span></td>'+

      '<td class="text-right text-bold ndelik">'+total+'</td>'+

      '<td class="text-center">N</td>'

      tdc = '</tr>'

      if (ket=="i") {

        $("#tbl_produk tbody").append(tdo+td+tdc)

        reset_pd()

      } else if (ket=="u") {

        tr = $("#tbl_produk tbody tr.info")

        $(tr).html(td)

        ket ="i"

        $("#produk").removeAttr("disabled")

      }

      reset_pd()

      urut_seq()

    }

  }



  function tampil_pd() {

    RPANo = $('#RPANo').val()

    $.ajax({

      url: site+"rptitik/get_produk_rp",

      type: "post",

      data: {'RPANo':RPANo}

    }).done(function(data) {

      $("#tbl_produk tbody").html(data)

      

    }).fail(function(jqXHR, textStatus, errorThrown) {

      console.error("The following error occurred: "+ textStatus, errorThrown)

      console.log(jqXHR)

    })

  }



  function hapus_produk(a) {

    qtybm  = $($(a).closest('tr').find("td>.inqtybm")).val();

    pdno   = $($(a).closest('tr').find("td")[3]).text();

    pdnm   = $($(a).closest('tr').find("td")[4]).text();

    seqhps = $($(a).closest('tr').find("td>.seq")).text();

    swal({

      title: "Konfirmasi Hapus Produk",

      text: "Yakin hapus Produk "+pdno+" - "+pdnm+" dalam RP ini?",

      icon: "warning",

      buttons: true,

      dangerMode: true,

    }).then((willDelete) => {

      if (willDelete) {

        $(a).closest('tr').remove()

        reset_pd()

        urut_seq()

        ket ="i"

        // swal("Produk "+pdno+" - "+pdnm+" berhasil dihapus.", { icon: "success", })

      } 

      reset_pd()

    })

  }



  function hitung() {

    hrg   = parseFloat($("#hrg_beli").val().replace(/[^0-9-.]/g,''));

    qty   = parseFloat($("#qty").val());

    hrg   = isNaN(hrg)?0:hrg;

    qty   = isNaN(qty)?0:qty;

    total = hrg*qty;

    dpp   = 0;

    $('#dpp').val(rp(dpp.toFixed(2)));

    $('#nett').val(hrg.toLocaleString(locale, {minimumFractionDigits: 0}));

    $('#total').val(total.toLocaleString(locale, {minimumFractionDigits: 0}));

  }



  function edit_pdpo(a,s) {

    ket = "u";

    seq = s;

    tr = $(a).closest('tr');

    $('tbody>tr').removeClass("info");

    $(tr).addClass("info");

    pdano = $($(tr).find("td")[3]).text();

    pdnm  = $($(tr).find("td")[4]).text();

    pdmr  = $($(tr).find("td")[5]).text();

    pdst  = $($(tr).find("td")[6]).text();

    pdsr  = $($(tr).find("td")[7]).text();

    dis1  = $($(tr).find("td")[8]).text();

    dis2  = $($(tr).find("td")[9]).text();

    dis3  = $($(tr).find("td")[10]).text();

    disrp = $($(tr).find("td")[11]).text();

    nett  = $($(tr).find("td>.nett")).text();

    dpp   = $($(tr).find("td>.hdpp")).text();

    pl    = $($(tr).find("td>.pl")).text();

    stok  = $($(tr).find("td")[13]).text();

    qty   = $($(tr).find("td")[14]).text();

    qtybm = $($(tr).find("td")[15]).text();

    total = $($(tr).find("td")[16]).text();

    inseq = $($(tr).find("td>.inseq")).val();



    hbeli = parseFloat(nett.replace(/[^0-9-.]/g,'')) + parseFloat(disrp.replace(/[^0-9-.]/g,''));

    hbeli = hbeli*100 / (100-parseFloat(dis3.replace(/[^0-9-.]/g,'')));

    hbeli = hbeli*100 / (100-parseFloat(dis2.replace(/[^0-9-.]/g,'')));

    hbeli = hbeli*100 / (100-parseFloat(dis1.replace(/[^0-9-.]/g,'')));



    if(pdano=='00000000') {

      $('#cb_np').prop('checked', true)

      $('.class-np').show()

      $('.class-op').hide()

      $("#nproduk").val(pdano)

      $("#nnamaproduk").val(pdnm)

      $("#nmerk").val(pdmr)

      $("#nsatuan").val(pdst)

      $("#nnamaproduk").focus()

    } else {

      $('.class-np').hide()

      $('.class-op').show()

      $('#cb_np').prop('checked', false)

      $("#produk").val(pdano)

      $("#namaproduk").val(pdnm)

      $("#merk").val(pdmr)

      $("#satuan").val(pdst)

    }

    $("#seri").val(pdsr)

    $("#inseri").val(pdsr)

    $("#stok").val(stok)

    $("#qty").val(qty)

    $("#qtybm").val(qtybm)

    $("#dis1").val(dis1)

    $("#dis2").val(dis2)

    $("#dis3").val(dis3)

    $("#disrp").val(disrp)

    $('#total').val(total)

    $('#nett').val(nett)

    $('#pricelist').val(pl)

    $('#dpp').val(dpp)

    $('#hrg_beli').val(parseFloat(hbeli.toFixed(2)).toLocaleString(locale, {minimumFractionDigits: 0}))

    $('#inseq').val(inseq)

    hitung()

  }



  function reset_pd() {

    ket = "i"

    $('#produk').val('')

    $('#stok').val(0)

    $('#qty').val('0')

    $('#qtybm').val('0')

    $('#seri').val('')

    $('#inseri').val('')

    $('#namaproduk').val('')

    $('#merk').val('')

    $('#satuan').val('')

    $('#disrp').val('0')

    $('#dis1').val('0')

    $('#dis2').val('0')

    $('#dis3').val('0')

    $('#total').val('0')

    $('#nett').val('0')

    $('#dpp').val('0')

    $('#pricelist').val('0')

    $('#hrg_beli').val('0')

  }

</script>
<style type="text/css">
  .panel.panel-default {
    border: 2px #020202 dotted;
    margin-top: 5px;
  }
  .row {
    padding: 6px;
  }
  .top10{
    margin-top: 4px;
  }
  th {
    text-align: center;
  }
</style>
<div class="box box-primary">
  <div class="box-header with-border">
   <?php 
   $locked = ($DcLock=="Y"?"":"display:none;");
   if ($DcLock=="Y") {
    echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";
  } else {
    echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";
  }
  ?>
  <button type="button" id="btnstslock" value="<?php echo $DcLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>
</div>
<div class="box-body form-horizontal">
  <div class="col-sm-6">
    <div class="form-group">
      <label class="col-sm-3 control-label text-left">#Diskon</label>
      <div class="col-sm-9 top10">
        <input readonly type="text" class="form-control input-sm" name="DcANo" id="DcANo" value="<?php echo $DcANo; ?>"/>
      </div>
    </div>
    <div class="form-group">
      <label class="col-sm-3 control-label text-left">Periode Tgl</label>
      <div class="col-sm-9 top10">
        <div class="input-group">
          <input required type="text" readonly class="form-control input-sm date" name="DcTgl1" id="DcTgl1" value="<?php echo $DcTgl1; ?>"/>
          <span class="input-group-addon" style="font-size: 12px;"><b>Sampai Tgl. :</b></span>
          <input required type="text" readonly class="form-control input-sm date" name="DcTgl2" id="DcTgl2" value="<?php echo $DcTgl2; ?>"/>
        </div>
      </div>
    </div>
    <div class="form-group">
      <label class="col-sm-3 control-label text-left checkbox" style="padding-left: 20px;"><input type="checkbox" name="DcIncJam" id="DcIncJam" <?php echo $DcIncJam=="Y"?"checked":""; ?> value="Y">Berlaku di jam</label>
      <div class="col-sm-9 top10">
        <div class="input-group">
          <input required type="text" class="form-control input-sm time" name="DcJam1" id="DcJam1" value="<?php echo $DcJam1; ?>" readonly/>
          <span class="input-group-addon" style="font-size: 12px;"><b>Sampai Jam :</b></span>
          <input required type="text" class="form-control input-sm time" name="DcJam2" id="DcJam2" value="<?php echo $DcJam2; ?>" readonly/>
        </div>
      </div>
    </div>
    <div class="form-group">
      <label class="col-sm-3 control-label text-left">Keterangan</label>
      <div class="col-sm-9 top10">
        <textarea class="form-control" readonly name="DcKet" id="DcKet"><?php echo $DcKet; ?></textarea>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <legend>Tipe Promo Diskon</legend>
    <label class="checkbox-inline">
      <input disabled checked  type="radio" name="DcAkum" value="U" <?php if ($umum == 'U') {echo ' checked ';} ?> /> U-Promo Umum</label>
      <label class="checkbox-inline">
        <input disabled  type="radio" name="DcAkum" value="A" <?php if ($umum == 'A') {echo ' checked ';} ?> /> A-Member Akumulatif</label>
        <label class="checkbox-inline">
          <input disabled  type="radio" name="DcAkum" value="B" <?php if ($umum == 'B') {echo ' checked ';} ?> />B-Utamakan Promo Member</label>
          <label class="checkbox-inline">
            <input disabled  type="radio" name="DcAkum" value="C" <?php if ($umum == 'C') {echo ' checked ';} ?> />C-Utamakan Promo Umum</label>
          </div>

          <div class="nav-tabs-custom col-md-12">
            <ul class="nav nav-tabs">
              <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Rumus Diskon</a></li>
              <li class=""><a href="#tab2" data-toggle="tab" aria-expanded="false">Item Diskon</a></li>
            </ul>
            <div class="tab-content bg">
              <!-- tab info produk -->
              <div class="tab-pane active" id="tab1">
                <div class="row">
                  <div class="col-md-6">
                    <div class="panel panel-default">
                      <div class="panel-heading"><b>Diskon</b> </div>
                      <div class="panel-body">
                        <div class="form-group col-md-2">
                          <label>%+</label>
                          <input readonly type="text" class="form-control" name="dis1" id="dis1" value="<?php echo $DcPrs1; ?>" />
                        </div>
                        <div class="form-group col-md-2">
                          <label>%+</label>
                          <input readonly type="text" class="form-control" name="dis2" id="dis2" value="<?php echo $DcPrs2; ?>"  />
                        </div>
                        <div class="form-group col-md-2">
                          <label>%+</label>
                          <input readonly type="text" class="form-control" name="dis3" id="dis3" value="<?php echo $DcPrs3; ?>"  />
                        </div>
                        <div class="form-group col-md-3">
                          <label>Rp</label>
                          <input readonly type="text" class="form-control" name="disrp" id="disrp" value="<?php echo rp($DcRp); ?>"  />
                        </div>
                      </div>
                    </div>
                    <?php if (cek_akses('hpp')): ?>
                      <div class="panel panel-default">
                        <div class="panel-heading"><b>Diskon HPP</b></div>
                        <div class="panel-body">
                          <div class="col-md-12">
                            <label><input disabled type="checkbox" name="inchpp" id="inchpp" value="Y" <?php if ($inchpp == 'Y') {echo ' checked ';} ?>> Termasuk Hpp</label>
                          </div>
                          <div class="col-md-2">
                            <label>%+</label>
                            <input readonly type="text" class="form-control" name="dis_hpp1" id="dis_hpp1"  value="<?php echo $DcHPP1; ?>" />
                          </div>
                          <div class="col-md-2">
                            <label>%+ </label>
                            <input readonly type="text" class="form-control" name="dis_hpp2" id="dis_hpp2"  value="<?php echo $DcHPP2; ?>" />
                          </div>
                          <div class="col-md-2">
                            <label>%+ <span class="msg"></span></label>
                            <input readonly type="text" class="form-control" name="dis_hpp3" id="dis_hpp3"  value="<?php echo $DcHPP3==""?"0":$DcHPP3; ?>" />
                          </div>
                          <div class="col-md-3">
                            <label>RP <span class="msg"></span></label>
                            <input readonly type="text" class="form-control" name="dis_hpp3rp" id="dis_hpp3rp"  value="<?php echo $DcHPPRp==""?"0":rp($DcHPPRp); ?>" />
                          </div>
                        </div>
                      </div>
                    <?php endif ?>
                  </div>

                  <div class="col-md-6">
                    <div class="box box-solid">
                      <div class="box-header with-border">
                        <i class="fa fa-text-width"></i>
                        <h3 class="box-title">Contoh</h3>
                      </div>
                      <div class="box-body">
                        <dl>
                          <dt>Perhitungan diskon adalah dari pricelist</dt>
                          <dd>Contoh harga procelist = 10.000</dd>
                          <dd>Diskon = 10% + 10% + Rp 1.000</dd>
                          <dt>Harga Setelah Diskon 1</dt>
                          <dd>10.000 - (10.000 x 10%) = 9.000 </dd>
                          <dt>Harga Setelah Diskon 1</dt>
                          <dd>9.000 - (9.000 x 10%) = 8.100 </dd>
                          <dt>Harga Setelah Diskon 1</dt>
                          <dd>8.100 - 1.000 = 7.100 </dd>
                        </dl>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- tabs 2 -->
              <div class="tab-pane" id="tab2">
                <div style="padding: 8px; background: #eee; float: left;">
                  <button type="button" disabled id="btn_tambah_pd" class="btn btn-success"  title="Simpan Produk"><i class="fa fa-check"></i></button>
                </div> 
                <div class="col-sm-4" style="padding: 8px" >
                  <div class="input-group">
                    <span class="input-group-addon" style="font-size: 12px; color: #333;"><strong>Jenis Diskon : </strong></span>
                    <select class="form-control" id="jenis" name="jenis" disabled>
                      <option <?php echo $DcJns=="P"?"selected":""; ?> value="P">Diskon Per Produk</option>
                      <option <?php echo $DcJns=="M"?"selected":""; ?> value="M">Diskon Per Merk</option>
                    </select>
                  </div>
                </div>    
                <div class="col-sm-5" style="padding: 8px">
                  <div class="form-group">
                    <div class="checkbox">
                      <label><input type="checkbox" readonly name="cknofml" value="Y" <?php echo $cknofml=='Y'?'checked':''; ?>>Tidak Termasuk Produk Formula</label>
                    </div>
                  </div>
                </div>         
                <div class="table-responsive">
                  <br>
                  <table class="table table-bordered " id="tbl_produk">
                    <thead>
                      <tr>
                        <th width="20px">No</th>
                        <th>Kode</th>
                        <th>Deskripsi</th>
                        <th class="prod-only">HPP</th>
                        <th class="prod-only">Harga Jual</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
              </div>
              <!-- tabs 3 -->
            </div>
          </div>
        </div>
          <div class="box-footer">
            <i>Terakhir diakses oleh : <strong><?= $DcLsUsrNm ?></strong> Pada <strong><?= last_tgl($DcLsUpd) ?></strong></i>
          </div>
      </div>

      <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

      <script type='text/javascript'>
        var site = "<?php echo site_url();?>";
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
          jenis_ganti()
        });
        tampil_pd();

        function tampil_pd() {
          DcANo = $('#DcANo').val();
          jenis = $('#jenis').val();
          $.ajax({
            url: site+"promo/get_produk/read",
            type: "post",
            data: {'DcANo':DcANo,'jenis':jenis}
          })
          .done(function(data){
            $("#tbl_produk tbody").html(data);
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+ textStatus, errorThrown);
            console.log(jqXHR.responseText)
          });
        }

        function edit_pdpo(a,s){
          $(".edt").hide();
          $(".sp").show();
          $(a).closest('tr').find(".edt").show();
          $(a).closest('tr').find(".sp").hide();

          tr = $(a).closest('tr');
          $('tbody>tr').removeClass("info");
          $(tr).addClass("info");
          $("#btn_tambah_pd").attr("disabled",'disabled');
          pdano = $($(tr).find("td")[1]).text();
          pdnm  = $($(tr).find("td")[2]).text();

          $("#PdANo").val(pdano);
          $("#produk").val(pdnm);
        }

        function hapus_pdpo(a){
          pdno = $($(a).closest('tr').find("td")[1]).text();
          pdnm = $($(a).closest('tr').find("td")[2]).text();

          $('#modalHapus #hps_pd').text(pdno+' - '+pdnm);
          $('#modalHapus').modal('show');
          $('#modalHapus #btnhapus').val(pdno);
        }

        function hapus_pdpo_y(pdno){
          DcANo = $('#DcANo').val();
          $.ajax({
            url: site+"promo/hapus_pdpo",
            type: "post",
            data: {'DcANo':DcANo, 'PdANo':pdno}
          }).done(function (data){
            $("#tbl_produk tbody").html(data);
            $(".edt").hide();
            $(".sp").show();
            $("#modalHapus").modal("hide");
            $("#msg_pd").html("Berhasil Menghapus Data");
          }).fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+ textStatus, errorThrown);
            console.log(jqXHR);
          });
        }
        function reset_pd() {
          $('#produk').val('');
          $('#PdANo').val('');
          $("#btn_tambah_pd").removeAttr("disabled");
          tampil_pd();
        }

  // merek
  function tambah_merk() {
    if ($("#merk").val()=="") {
     $("#msg_pd").html("Produk Masih Kosong"); 
   }else{
    DcANo = $('#DcANo').val();
    MrANo = $('#kode_merk').val();
    $.ajax({
      url : site+"promo/tambah_merk",
      type:"post",
      data: {
        'DcANo':DcANo, 'MrANo':MrANo
      }                     
    })
    .done(function (data){  
     $("#tbl_merk tbody").html(data);
     $(".edt").hide();
     $(".sp").show();
     reset_pd();
     $("#msg_mr").html("Berhasil Menambah data");        
   })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);

    });      
  }
}

function tampil_merk() {
  DcANo = $('#DcANo').val();
  $.ajax({
    url: site+"promo/get_merk",
    type: "post",
    data: {'DcANo':DcANo}
  }).done(function(data){
    $("#tbl_merk tbody").html(data);
    $(".edt").hide();
  }).fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
  });
}

function edit_merk(a,s){
  $(".edt").hide();
  $(".sp").show();
  $(a).closest('tr').find(".edt").show();
  $(a).closest('tr').find(".sp").hide();

  tr = $(a).closest('tr');
  $('tbody>tr').removeClass("info");
  $(tr).addClass("info");
  $("#btn_tambah_merk").attr("disabled",'disabled');
  kode = $($(tr).find("td")[1]).text();
  merk  = $($(tr).find("td")[2]).text();

  $("#kode_merk").val(kode);
  $("#merk").val(merk);
}

function hapus_merk(a){
  kode = $($(a).closest('tr').find("td")[1]).text();
  merk = $($(a).closest('tr').find("td")[2]).text();

  $('#modalHapusm #hps_mr').text(kode+' - '+merk);
  $('#modalHapusm').modal('show');
  $('#modalHapusm #btnhapusm').val(kode);
}

function hapus_merk_ok(MrANo){
  DcANo = $('#DcANo').val();
  $.ajax({
    url: site+"promo/hapus_merk",
    type: "post",
    data: {'DcANo':DcANo, 'MrANo':MrANo}
  }).done(function (data){
    $("#tbl_merk tbody").html(data);
    $(".edt").hide();
    $(".sp").show();
    $("#modalHapusm").modal("hide");
    $("#msg_mr").html("Berhasil Menghapus Data");
  }).fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+ textStatus, errorThrown);
    console.log(jqXHR);
  });
}

function reset_merek() {
  $('#merk').val('');
  $('#kode_merk').val('');
  $("#btn_tambah_merk").removeAttr("disabled");
  tampil_merk();
}
</script>
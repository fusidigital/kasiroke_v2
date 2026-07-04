 <div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>Tambah Produk</h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="Produk"> Produk</a></li>
  </ol>
</section>

<section class="content">
   <?php if ($this->session->userdata('message')!=NULL): ?>
    <div class="alert alert-danger alert-dismissible">
      <button type="button" class="close" data-dismiss="alert" aria-hidden="true"><i class="fa fa-times"></i></button>
      <h4><i class="icon fa fa-info-circle"></i> Informasi!</h4>
      <?php echo $this->session->userdata('message') ?>
  </div>
<?php endif ?>

<form action="<?php echo $action; ?>" method="post">
  <div class="box box-primary">
    <div class="box-header with-border">
        <a href="<?php echo site_url('produk') ?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Back</a>
        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button> 
    </div>
    <div class="box-body">
        <div class="col-md-6">
           <div class="form-group">
            <label>
                <input type="checkbox" <?php if ($PdFormula == 'Y') {echo ' checked ';}?> name="PdFormula" id="PdFormula" value="Y">
                Formula <?php echo form_error('PdFormula') ?></label>
                |

                <label>
                    <input type="checkbox" <?php if ($PdKonsy == 'Y') {echo ' checked ';}?> name="PdKonsy" id="PdKonsy" value="Y">
                    . <?php echo form_error('PdKonsy') ?>
                </label>
                |

                <label>
                    <input type="checkbox" <?php if ($PdJasa == 'Y') {echo ' checked ';}?> name="PdJasa" id="PdJasa" value="Y">
                    Jasa <?php echo form_error('PdJasa') ?></label>
                    |

                    <label>
                        <input type="checkbox" <?php if ($PdPajak == 'Y') {echo ' checked ';}?> name="PdPajak" id="PdPajak" value="Y">
                        Pajangan <?php echo form_error('PdPajak') ?>
                    </label>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="col-md-6">
                    <label for="inputEmail3" class="col-md-2 control-label">Kode produk</label>
                    <div class="input-group">
                        <input required type="text" class="form-control col-md-10" name="PdANo" id="PdANo" value="<?php echo $PdANo; ?>" />
                        <div class="input-group-btn">
                            <a onclick="barcode()" class="btn btn-danger"> Genetare Barcode</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <label for="varchar">Nama Produk <?php echo form_error('PdNm') ?></label>
                    <input required type="text" class="form-control" name="PdNm" id="PdNm" placeholder="Nama Produk" value="" />
                </div>
            </div>
<hr>
<hr>
            <div class="nav-tabs-custom" style="margin-top: 109px">
                <ul class="nav nav-tabs">
                  <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Info Produk</a></li>
                  <li class=""><a href="#tab2" data-toggle="tab" aria-expanded="false">Harga</a></li>
                  <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="false">Informasi Promo</a></li>
              </ul>
              <div class="tab-content bg">
                <!-- tab info produk -->
                <div class="tab-pane active" id="tab1">
                    <div class="col-md-6">
                        <div class="col-md-5">
                            <label for="char">Kode Merk <?php echo form_error('MrANo') ?></label>
                            <input required type="text" class="form-control" name="MrANo" id="MrANo" placeholder="Ketik Min 2 Huruf" value="<?php echo $MrANo; ?>" />
                        </div>
                        <div class="col-md-7">
                            <label for="char">Merk <?php echo form_error('merk') ?></label>
                            <input required type="text" class="form-control" name="merk" id="merk" placeholder="Merk" value="<?php echo $merk; ?>" />
                        </div>
                        <div class="col-md-5">
                            <label >Kode Jenis <?php echo form_error('JnsANo') ?></label>
                            <input required type="text" class="form-control" name="JnsANo" id="JnsANo" placeholder="Ketik Min 2 Huruf" value="<?php echo $JnsANo; ?>" />
                        </div>
                        <div class="col-md-7">
                            <label >Jenis <?php echo form_error('jenis') ?></label>
                            <input required type="text" class="form-control" name="jenis" id="jenis" placeholder="Jenis" value="<?php echo $jenis; ?>" />
                        </div>
                        <div class="col-md-5">
                            <label >Kode Kategori <?php echo form_error('KtgANo') ?></label>
                            <input required readonly type="text" class="form-control" name="KtgANo" id="KtgANo" placeholder="" value="<?php echo $KtgANo; ?>" />
                        </div>
                        <div class="col-md-7">
                            <label >Kategori <?php echo form_error('kat') ?></label>
                            <input required readonly type="text" class="form-control" name="kat" id="kat" placeholder="" value="<?php echo $kat; ?>" />
                        </div>
                        <div class="col-md-5">
                            <label for="char">Kode Supplier <?php echo form_error('SpANo') ?></label>
                            <input required type="text" class="form-control" name="SpANo" id="SpANo" placeholder="Ketik Min 2 Huruf" value="<?php echo $SpANo; ?>" />
                        </div>
                        <div class="col-md-7">
                            <label for="char">Supplier Utama<?php echo form_error('suplier') ?></label>
                            <input required type="text" class="form-control" name="suplier" id="suplier" placeholder="Supplier" value="<?php echo $suplier; ?>" />
                        </div>
                        
                    </div>
                    <div class="col-md-3 bg">
                        <div class="form-group">
                            <label for="double">Expired</label>
                            <input type="text" class="form-control date" name="expired" id="expired" placeholder="expired" value="<?php echo $expired; ?>" />
                        </div>
                        <div class="form-group">
                            <label for="double">Min Stok <?php echo form_error('PdMinStk') ?></label>
                            <input required type="text" class="form-control" name="PdMinStk" id="PdMinStk" placeholder="min stok" value="<?php echo $PdMinStk; ?>" />
                        </div>
                        <div class="form-group">
                            <label for="varchar">Satuan <?php echo form_error('PdSat') ?></label>
                            <input type="text" class="form-control" name="PdSat" id="PdSat" placeholder="Satuan" value="<?php echo $PdSat; ?>" />
                        </div>
                        <div class="form-group">
                            <label for="varchar">Ukuran <?php echo form_error('PdUkrn') ?></label>
                            <input type="text" class="form-control" name="PdUkrn" id="PdUkrn" placeholder="Ukuran" value="<?php echo $PdUkrn; ?>" />
                        </div>

                    </div>
                    <div class="col-md-3 bg">
                        <div class="form-group">
                            <label for="varchar">Warna <?php echo form_error('PdWarna') ?></label>
                            <input type="text" class="form-control" name="PdWarna" id="PdWarna" placeholder="Warna" value="<?php echo $PdWarna; ?>" />
                        </div>
                        <div class="form-group">
                            <label for="varchar">Isi <?php echo form_error('PdIsi') ?></label>
                            <input type="text" class="form-control" name="PdIsi" id="PdIsi" placeholder="isi" value="<?php echo $PdIsi; ?>" />
                        </div>
                        <div class="form-group">
                            <label for="varchar">Kw <?php echo form_error('PdKw') ?></label>
                            <input type="text" class="form-control" name="PdKw" id="PdKw" placeholder="kw" value="<?php echo $PdKw; ?>" />
                        </div>
                        <div class="form-group">
                            <label for="varchar">No.Alternative <?php echo form_error('PdNoAlter') ?></label>
                            <input type="text" class="form-control" name="PdNoAlter" id="PdNoAlter" placeholder="no alternatif" value="<?php echo $PdNoAlter; ?>" />
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="varchar">Keterangan <?php echo form_error('PdKet') ?></label>
                        <textarea class="form-control" name="PdKet" id="PdKet"><?php echo $PdKet; ?></textarea> 
                    </div>

                </div>
                <!-- tab produk -->
                <div class="tab-pane" id="tab2">
                    <div class="form-group">
                        <label class="control-label">price List</label>
                        <input onkeyup="hitung_diskon()" onkeypress="hitung_diskon()" type="text" class="form-control clear-0" name="pricelist" id="pricelist"  value="0" />
                    </div>
                    <legend class="text-red">Harga Jual Konsumen</legend>
                    <p class="text-red"> tips : Gunankan titik (.) untuk bilangan pecahan 0.5 dan koma (,) untuk ribuan 1,000</p>
                    <div class="col-md-3">
                        <label></label>
                        <div class="input-group">
                            <input type="text" name="hjk_dis1" onchange="hitung_diskon()" onkeyup="hitung_diskon()" id="hjk_dis1" class="form-control currency text-right required" value="0">
                            <span class="input-group-addon">% +</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label><span></span></label>
                        <div class="input-group">
                            <input type="text" name="hjk_dis2" onchange="hitung_diskon()" onkeyup="hitung_diskon()" id="hjk_dis2" class="form-control currency text-right required" value="0">
                            <span class="input-group-addon">% +</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label><span></span></label>
                        <div class="input-group">
                            <input type="text" name="hjk_dis3" onchange="hitung_diskon()" onkeyup="hitung_diskon()" id="hjk_dis3" class="form-control currency text-right required" value="0">
                            <span class="input-group-addon">% = Rp.</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label><span>Harga Jual Konsumen Normal</span></label>
                        <div class="input-group">
                            <input type="text" name="hjk" id="hjk" class="form-control currency text-right required" value="0">
                        </div>
                    </div>
                    <!-- harga jual min -->
                    <div class="col-md-3">
                        <label></label>
                        <div class="input-group">
                            <input onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="hjkmin_d1" onchange="" id="hjkmin_d1" class="form-control currency text-right required" value="0">
                            <span class="input-group-addon">% +</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label><span></span></label>
                        <div class="input-group">
                            <input onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="hjkmin_d2" onchange="" id="hjkmin_d2" class="form-control currency text-right required" value="0">
                            <span class="input-group-addon">% +</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label><span></span></label>
                        <div class="input-group">
                            <input onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="hjkmin_d3" onchange="" id="hjkmin_d3" class="form-control currency text-right required" value="0">
                            <span class="input-group-addon">% = Rp.</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label><span>Harga Jual Min</span></label>
                        <div class="input-group">
                            <input type="text" name="hjk_min" onchange="" id="hjk_min" class="form-control currency text-right required" value="0">
                        </div>
                    </div>


                    <legend class="text-red">Harga Jual Distribusi</legend>
                    <div class="col-md-3">
                        <label></label>
                        <div class="input-group">
                            <input onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="hd1" onchange="" id="hd1" class="form-control currency text-right required" value="0">
                            <span class="input-group-addon">% +</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label><span></span></label>
                        <div class="input-group">
                            <input onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="hd2" onchange="" id="hd2" class="form-control currency text-right required" value="0">
                            <span class="input-group-addon">% +</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label><span></span></label>
                        <div class="input-group">
                            <input onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="hd3" onchange="" id="hd3" class="form-control currency text-right required" value="0">
                            <span class="input-group-addon">% = Rp.</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label><span>Harga Jual Normal</span></label>
                        <div class="input-group">
                            <input type="text" name="hd" onchange="" id="hd" class="form-control currency text-right required" value="0">
                        </div>
                    </div>
                    <!-- harga jual min -->
                    <div class="col-md-3">
                        <label></label>
                        <div class="input-group">
                            <input onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="hdmin1" onchange="" id="hdmin1" class="form-control currency text-right required" value="0">
                            <span class="input-group-addon">% +</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label><span></span></label>
                        <div class="input-group">
                            <input onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="hdmin2" onchange="" id="hdmin2" class="form-control currency text-right required" value="0">
                            <span class="input-group-addon">% +</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label><span></span></label>
                        <div class="input-group">
                            <input onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="hdmin3" onchange="" id="hdmin3" class="form-control currency text-right required" value="0">
                            <span class="input-group-addon">% = Rp.</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label><span>Harga Jual Min</span></label>
                        <div class="input-group">
                            <input type="text" name="hdmin" onchange="" id="hdmin" class="form-control currency text-right required" value="0">
                        </div>
                    </div> 
                    <!-- hpp -->
                    <legend class="text-red">Harga Beli Default</legend>
                    <div class="col-md-3">
                        <label></label>
                        <div class="input-group">
                            <input onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="hpp1" onchange="" id="hpp1" class="form-control currency text-right required" value="0">
                            <span class="input-group-addon">% +</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label><span></span></label>
                        <div class="input-group">
                            <input onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="hpp2" onchange="" id="hpp2" class="form-control currency text-right required" value="0">
                            <span class="input-group-addon">% +</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label><span></span></label>
                        <div class="input-group">
                            <input onchange="hitung_diskon()" onkeyup="hitung_diskon()" type="text" name="hpp3" onchange="" id="hpp3" class="form-control currency text-right required" value="0">
                            <span class="input-group-addon">% = Rp.</span>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <label><span>Harga Beli Default</span></label>
                        <div class="input-group">
                            <input type="text" name="hpp" onchange="" id="hpp" class="form-control currency text-right required" value="0">
                        </div>
                    </div>


                </div>
                <!-- tab promo -->
                <div class="tab-pane" id="tab3">
                    <p>Informasi Promo</p>
                    <textarea class="form-control"></textarea>
                </div>
            </div>
        </div>
        <div class="box-footer">
           
        </div>
        <!-- box end -->
    </div>
</form>
</section>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>


<script type='text/javascript'>
  var site = "<?php echo site_url();?>";

  $(document).ready(function() {
    $(window).keydown(function(event){
      if(event.keyCode == 13) {
        event.preventDefault();
        return false;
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
  var locale = "en-US";

  $('#PdANo').autocomplete({
    serviceUrl: site+'produk/cari_produk',
    autoSelectFirst:false,
    width: '300px',
    onSelect: function (data){
      $('#PdANo').val(''+data.id);

  }
  
});


  $('#SpANo').autocomplete({
    serviceUrl: site+'produk/cari_sup',
    autoSelectFirst:true,
    width: '300px',
    onSelect: function (data){
      $('#SpANo').val(''+data.id);
      $('#suplier').val(''+data.nama);

  }
});
// cari jenis
$('#JnsANo').autocomplete({
    serviceUrl: site+'produk/cari_jenis',
    autoSelectFirst:true,
    width: '300px',
    onSelect: function (data){
      $('#JnsANo').val(''+data.id);
      $('#jenis').val(''+data.nama);
      $('#kat').val(''+data.ktg);
      $('#KtgANo').val(''+data.idktg);

  }
});
// cari Merk
$('#MrANo').autocomplete({
    serviceUrl: site+'produk/cari_merk',
    autoSelectFirst:true,
    width: '300px',
    onSelect: function (data){
      $('#MrANo').val(''+data.id);
      $('#merk').val(''+data.nama);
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


function tambah() {
    if (valid("#tab1")) {
      BoANo = $('#BoANo').val();
      PdANo = $('#produk').val();
      DBoQty = $('#qty').val();
      PdSeri = $('#seri').val();
      $.ajax({
          url : site+"Booking/tambah_produk",
          type:"post",
          data: {
            'BoANo':BoANo, 'PdANo':PdANo, 'DBoQty':DBoQty,
            'PdSeri':PdSeri
        }                     
    })
      .done(function (data){  
         $("#tbl_produk tbody").html(data);
         $(".edt").hide();
         $(".sp").show();
         reset_pd();
         $("#msg_pd").html("Berhasil");
         seq = 0;
         $("#btn_tambah_pd").html('<i class="fa fa-plus"></i>');
         $("#btn_tambah_pd").attr("title",'Tambah Produk');
         
     })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);

    });      
  }
}

// hitung diskon
function hitung_diskon() {
    hrg  = parseFloat($("#pricelist").val().replace(/[^0-9-.]/g,''));
    hjk1 = $("#hjk_dis1").val();
    hjk2 = $("#hjk_dis2").val();
    hjk3 = $("#hjk_dis3").val();
    hhjk1 = hrg - (hjk1*hrg/100);
    hhjk2 = hhjk1 - (hjk2*hhjk1/100);
    hhjk3 = hhjk2 - (hjk3*hhjk2/100);
    hjk = Math.round(hhjk3);
    $("#hjk").val(hjk.toLocaleString(locale));

    dis1 = $("#hjkmin_d1").val();
    dis2 = $("#hjkmin_d2").val();
    dis3 = $("#hjkmin_d3").val();
    hdis1 = hrg - (dis1*hrg/100);
    hdis2 = hdis1 - (dis2*hdis1/100);
    hdis3 = hdis2 - (dis3*hdis2/100);
    tot =  Math.round(hdis3);
    $("#hjk_min").val(tot.toLocaleString(locale));
// hpp
hpp1 = $("#hpp1").val();
hpp2 = $("#hpp2").val();
hpp3 = $("#hpp3").val();
hpp1 = hrg - (hpp1*hrg/100);
hpp2 = hpp1 - (hpp2*hpp1/100);
hpp3 = hpp2 - (hpp3*hpp2/100);
hpp = Math.round(hpp3);
$("#hpp").val(hpp.toLocaleString(locale));
// hjk distribusi
hd1 = $("#hd1").val();
hd2 = $("#hd2").val();
hd3 = $("#hd3").val();
hd1 = hrg - (hd1*hrg/100);
hd2 = hd1 - (hd2*hd1/100);
hd3 = hd2 - (hd3*hd2/100);
hd = Math.round(hd3);
$("#hd").val(hd.toLocaleString(locale));
    // hjk distribusi min
    hdmin1 = $("#hdmin1").val();
    hdmin2 = $("#hdmin2").val();
    hdmin3 = $("#hdmin3").val();
    hdmin1 = hrg - (hdmin1*hrg/100);
    hdmin2 = hdmin1 - (hdmin2*hdmin1/100);
    hdmin3 = hdmin2 - (hdmin3*hdmin2/100);
    tot1 = Math.round(hdmin3);

    $("#hdmin").val(tot1.toLocaleString(locale));
}
  // menghilangkan nol di depan
  $('.clear-0').focusout(function() {
    $(this).val(parseFloat($(this).val().replace(',','')).toLocaleString(locale,{minimumFractionDigits:2}));
});

</script>
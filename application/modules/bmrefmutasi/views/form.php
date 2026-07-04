<style type="text/css">
  .form-horizontal .control-label.text-left{
    text-align: left !important;
  }
  .form-horizontal .control-label.text-left:after{
    content: ":";
    position: absolute;
    right: 5px;
  }
  .form-horizontal .form-group{
    margin-left: 0;
    margin-right: 0;
  }
</style>
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Transaksi BM / Barang Masuk Ref. BK Mutasi
    </h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php echo site_url('bmrefmutasi') ?>">Data BM Ref. BK Mutasi</a></li>
      <li class="active"><a><?php echo $button=="Simpan"?"Create":"Update" ?> BM Ref. BK Mutasi</a></li>
    </ol>
  </section>
  <section class="content">
    <form method="POST" action="<?php echo site_url('bmrefmutasi/create_action') ?>">
      <div class="box box-primary">
        <div class="box-header">
          <?php echo anchor(site_url('bmrefmutasi'),'<i class="fa fa-arrow-left"></i> Back', 'class="btn btn-danger"'); ?>
          <button class="btn btn-success" id="btn_simpan" type="submit" name="btn" value="<?php echo $button ?>"><i class="fa fa-save"></i> <?php echo $button ?></button>
          <?php if ($button=="Update"): ?>
            <a href="<?php echo site_url('bmrefmutasi/pdf/'.str_replace("/","-",$MMANo)) ?>" class="btn btn-default" target="blank"><i class="fa fa-print"></i> Cetak</a>
          <?php endif ?>
        </div>
        <div class="box-body">
          <?php if ($this->session->userdata('message')!=NULL): ?>
            <div class="alert alert-success alert-dismissible">
              <button type="button" class="close" data-dismiss="alert" aria-hidden="true"><i class="fa fa-times"></i></button>
              <h4><i class="icon fa fa-info-circle"></i> Informasi!</h4>
              <?php echo $this->session->userdata('message') ?>
            </div>
          <?php endif ?>
          <section class="col-md-5">
            <div class="form-group col-md-12">
              <label class="control-label">Gudang Tujuan</label>
              <div class="input-group">
                <div class="input-group-btn" style="min-width:120px">
                  <input type="text" class="form-control " <?php echo $button=='Simpan'?"required":"readonly" ?> name="GdKd" value="<?php echo $GdKd ?>" placeholder="Kode Gudang" id="GdKd">
                </div>
                <input type="text" class="form-control" name="gdnama" value="<?php echo $GdNm ?>" id="GdNama" readonly>
                <input type="hidden" class="form-control" name="GdANo" value="<?php echo $GdANo ?>" id="GdANo">
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang/read") ?>/'+$('#GdANo').val(),'_blank');" class="btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
            <div class="form-group col-md-12">
              <label for="char">Ref. BK Mutasi #</label>
              <div class="input-group">
                <input type="hidden" class="form-control" name="MuANo" value="<?php echo $MuANo ?>" id="MuANo">
                <input type="text" class="form-control" name="MKANo" <?php echo $button=="Update"?"readonly":"" ?> <?php echo $button=='Simpan'?"required":"readonly" ?> id="MKANo" placeholder="Nomor Mutasi Referensi" value="<?php echo $MKANo ?>" />
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url() ?>'+($('#MKANo').val().substr(3,2)=='RK'?'rbtitik':'rb')+'/read/'+$('#MKANo').val().replace('/','-'),'_blank');" class="btn btn-default" title="Link RB / Retur Beli"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
            <div class="form-group col-md-12">
              <label for="char">BM Ref. BK Mutasi#</label>
              <input type="text" class="form-control" readonly name="MMANo" id="MMANo" placeholder="Nomor BK Ref. Mutasi" value="<?php echo $MMANo ?>" />
            </div>
          </section>
          <section class="col-md-offset-3 col-md-4">
            <div class="form-group">
              <label for="char">Tanggal BM</label>
              <input type="text" class="form-control date" required name="tgl" id="tgl" placeholder="Tanggal" value="<?php echo $MMTgl ?>" />
            </div>
          </section>

          <div class="nav-tabs-custom col-md-12" id="mk_tab">
            <ul class="nav nav-tabs">
              <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
              <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
            </ul>
            <div class="tab-content">
              <!-- /.tab-pane -->
              <div class="tab-pane" id="tab1">
                <div class="form-horizontal">
                  <div class="form-group">
                    <label class="control-label col-sm-2 text-left">Keterangan</label>
                    <div class="col-sm-5">
                      <textarea class="form-control" name="mmket" id="mmket" rows="3"><?php echo $MMKet ?></textarea>
                    </div>
                  </div>
                </div>
                <legend>Informasi Referensi BK Mutasi</legend>
                <div class="form-horizontal">
                  <div class="form-group">
                    <label class="control-label col-sm-2 text-left">Tanggal BK Mutasi</label>
                    <div class="col-sm-3">
                      <input readonly type="text" name="tglmk" id="tglmk" class="form-control" value="<?php echo $MKTgl;?>">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label col-sm-2 text-left">Ket. BK Mutasi</label>
                    <div class="col-sm-5">
                      <textarea readonly class="form-control" name="mkket" id="mkket" rows="3"><?php echo $MKKet ?></textarea>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label text-left col-sm-2">Gudang Sumber</label>
                    <div class="col-sm-5">
                      <div class="input-group">
                        <div class="input-group-btn" style="min-width:150px">
                          <input type="text" class="form-control " name="GdKd1" readonly value="<?php echo $GdKd1!=NULL?$GdKd1:'' ?>" placeholder="ID/Nama Gudang" id="GdKd1" >
                        </div>
                        <input type="text" class="form-control" name="GdNama1" value="<?php echo $GdKd1!=NULL?$GdNm1:'' ?>" id="GdNama1" readonly>
                        <div class="input-group-btn">
                          <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang/read") ?>/'+$('#GdANo1').val(),'_blank');" class="btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label text-left col-sm-2">Gudang Tujuan</label>
                    <div class="col-sm-5">
                      <div class="input-group">
                        <div class="input-group-btn" style="min-width:150px">
                          <input type="text" class="form-control" name="GdKd2" readonly value="<?php echo $GdKd2!=NULL?$GdKd2:'' ?>" placeholder="ID/Nama Gudang" id="GdKd2" >
                        </div>
                        <input type="text" class="form-control" name="GdNama2" value="<?php echo $GdKd2!=NULL?$GdNm2:'' ?>" id="GdNama2" readonly>
                        <div class="input-group-btn">
                          <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang/read") ?>/'+$('#GdANo2').val(),'_blank');" class="btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- /.tab-pane -->
              <div class="tab-pane active" id="tab2">
                <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>
                <div class="col-md-12" style="margin-top:15px;">
                  <div class="table-responsive">
                    <table class="table table-bordered " id="tbl_produk">
                      <thead>
                        <tr>
                          <th class="text-center">Nomor Produk</th>
                          <th class="text-center">Nama Produk</th>
                          <th class="text-center">Merk</th>
                          <th class="text-center">Satuan</th>
                          <th class="text-center">Seri</th>
                          <th class="text-center">Qty Mutasi</th>
                          <th class="text-center">Qty Kirim</th>
                          <th class="text-center">Sudah diterima</th>
                          <th class="text-center">Qty Terima</th>
                        </tr>
                      </thead>
                      <tbody>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <!-- end tab -->
            </div> <!-- konten -->
          </div>

        </div>
        <div class="box-footer">
        </div>
      </div>
    </form>
  </section>
</div>

<div class="modal fade bs-example-modal-sm" id="dlg" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-warning text-warning"></i> Peringatan!</h4>
      </div>
      <div class="modal-body">
        <p>Harap isi jumlah barang yang diterima (Qty Terima) minimal 1</p>
        <p class="text-right">
          <button type="button" class="btn btn-warning" data-dismiss="modal">OK</button>
        </p>
      </div>
    </div>
  </div>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type='text/javascript' src='<?php echo base_url();?>assets/plugins/datepicker/bootstrap-datepicker.js'></script>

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
      tbl = $("input[name='qtymm[]']");
      valid = false;
      for (var i = 0; i < tbl.length; i++) {
        if (!($(tbl[i]).val()=='' || parseFloat($(tbl[i]).val())==0)) {
          valid = true;
        }
      }
      if (!valid) {
        $("#dlg").modal('show');
      } else {
        submitted = true;
      }
      return valid;
    });
  });


  $('#btn_simpan').click(function() {
    inp = $('#tab1').find("input[required]");
    txt = $('#tab1').find("textarea[required]");
    vld = true;
    if (vld) {
      for (var i = 0; i < inp.length; i++) {
        if($(inp[i]).val()==""){
          vld = false;
        }
      }
      for (var i = 0; i < txt.length; i++) {
        if($(txt[i]).val()==""){
          vld = false;
        }
      }
      if (!vld){
        $('#mk_tab li>a[href="#tab1"]').tab('show');
      }
    }
    return true;
  });

  tampil_pd();
  $('input').focus(function(){
    $(this).select();
  });

  <?php if ($button=="Simpan"): ?>
  
  $('#GdKd').keyup(function (e) {
    if ($(this).val()=='') {
      $('#GdANo').val("");
      $('#GdNama').val("");
    }
  });

  $('#MKANo').keyup(function (e) {
    if ($(this).val()=='') {
      $('#MMANo').val("");
    }
  });

  $('#GdKd').autocomplete({
    serviceUrl: site+'gudang/cari',
    autoSelectFirst:true,
    width:'250px',
    onSelect: function (data){
      $('#GdANo').val(''+data.id);
      $('#GdKd').val(''+data.kode);
      $('#GdNama').val(''+data.nama);

      $('#MKANo').autocomplete({
        serviceUrl: site+'bmrefmutasi/cari_ref/'+data.id,
        autoSelectFirst:true,
        onSearchStart: function (query) {
          $("#MMANo").val("");
        },
        onSelect: function (data){
          $('#MKANo').val(data.id);
          $('#tglmk').val(data.tglmk);
          $('#mkket').text(data.mkket);
          $('#GdKd1').val(data.GdKd1);
          $('#GdNama1').val(data.GdNm1);
          $('#GdKd2').val(data.GdKd2);
          $('#GdNama2').val(data.GdNm2);
          $('#MuANo').val(data.MuANo);
          $.ajax({
            url: site+"bmrefmutasi/get_bmrefmutasi_id",
            type: "post",
            data: {
              'mkano':data.id,
              'muano':data.MuANo
            }
          })
          .done(function (data){
            $("#MMANo").val(data.trim());
            tampil_pd();
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+textStatus, errorThrown);
            console.log(jqXHR);
          });
        }
      });
    }
  });

  <?php if ($MKANo!=NULL && $button=="Simpan"): ?>
  $.ajax({
    url: site+"bmrefmutasi/cari_refrb",
    type: "get",
    data: {
      'query':"<?php echo urlencode($MKANo) ?>"
    }
  })
  .done(function (data){
    dt = JSON.parse(data);
    data = dt.suggestions[0];
    $('#MKANo').val(data.id);
    $('#tglmk').val(data.tglmk);
    $('#mkket').text(data.mkket);
    $('#GdKd1').val(data.GdKd1);
    $('#GdNama1').val(data.GdNm1);
    $('#GdKd2').val(data.GdKd2);
    $('#GdNama2').val(data.GdNm2);
    $('#MuANo').val(data.MuANo);
    $.ajax({
      url: site+"bmrefmutasi/get_bmrefmutasi_id",
      type: "post",
      data: {
        'mkano':data.id,
        'muano':data.MuANo
      }
    })
    .done(function (data){
      $("#MMANo").val(data.trim());
      tampil_pd();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR);
    });
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+textStatus, errorThrown);
    console.log(jqXHR);
  });
<?php endif ?>
<?php endif //if ($button=="Simpan") ?>

function valid(paren) {
  input = $(paren).find("input.required");
  $(input).closest("div").find(".msg").removeClass("text-danger");
  $(input).closest("div").find(".msg").text("");
  is_valid = true;
  for (var i = 0; i < input.length; i++) {
    if ($(input[i]).val()=='') {
      $(input[i]).closest("div").find(".msg").text("wajib diisi");
      $(input[i]).closest("div").find(".msg").addClass("text-danger");
      is_valid = false;
    }
    if ($(input[i]).attr('type')=="number" && $(input[i]).val()!='') {
      if (parseFloat($(input[i]).val())<=0) {
        $(input[i]).closest("div").find(".msg").text("Harus lebih besar dari 0");
        $(input[i]).closest("div").find(".msg").addClass("text-danger");
        is_valid = false;
      }
      if ($(input[i]).attr("max")!=undefined) {
        max = $(input[i]).attr("max");
        if (parseFloat($(input[i]).val())>parseFloat(max)) {
          $(input[i]).closest("div").find(".msg").text("Maksimal "+max);
          $(input[i]).closest("div").find(".msg").addClass("text-danger");
          is_valid = false;
        }
      }
    }
  } 
  return is_valid;
}

function tampil_pd() {
  MMANo = $('#MMANo').val();
  if (MMANo!='') {
    $.ajax({
      url: site+"bmrefmutasi/get_produk",
      type: "post",
      data: {'MMANo':MMANo}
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
  } else {
    $("#tbl_produk tbody").html("");
  }
}


</script>

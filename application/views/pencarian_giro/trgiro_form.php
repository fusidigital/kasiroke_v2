 <div class="content-wrapper" style="background: #dde2e2;">
      <section class="content-header">
        <h1>Transaksi Pencairan Giro</h1>
        <ol class="breadcrumb">
          <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="Pencarian_giro"> Pencairan Giro</a></li>
        </ol>
      </section>

<section class="content">
<form action="<?php echo $action; ?>" method="post">
<div class="box box-primary">
    <div class="box-header with-border">
    <a href="<?php echo site_url('Pencarian_giro') ?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Back</a>
    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?php echo $button ?></button>
    </div>
<div class="box-body">
<div class="col-md-12">
    <div class="col-md-3">
    <label for="char">Jenis Pencairan</label>
        <select class="form-control" name="jenis" id="jenis">
            <option value="M"> Giro Masuk</option>
            <option value="K"> Giro Keluar</option>
        </select>
    </div>
</div>
                <div class="col-md-3">
                  <label>Bank</label>
                  <input type="search" class="form-control required" name="bank" id="bank" placeholder="Ketik nama akun min 2 digit"/>
                </div>
                <div class="col-md-9">
                  <label>Nama Bank</label>
                  <div class="input-group">
                    <input type="search" readonly class="form-control required" name="namabank" id="namabank" />
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo site_url("rekening/read") ?>/'+$('#bank').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                </div>
    <div class="col-md-3">
        <label for="char">Tanggal Cair</label>
        <input required type="text" class="form-control date" name="JmTgl" id="JmTgl" placeholder="Tanggal" value="" />
    </div>

    
    <!-- tabs -->
<div class="nav-tabs-custom col-md-12">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Pencairan Giro</a></li>
        </ul>
    <div class="tab-content bg">
    <!-- tab info produk -->
        <div class="tab-pane active" id="tab1">

        <div class="table-responsive col-md-12" style="margin-top: 5px">
              <br>
                <table class="table table-bordered " id="tbl_produk">
                  <thead>
                    <tr>
                      <th>Action</th>
                      <th>No. Giro</th>
                      <th>Nama Bank</th>
                      <th>Jatuh Tempo</th>
                      <th>Nilai Rp.</th>
                      
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
        </div>
    </div>
        <!-- tab 2 end -->
   
    <div class="box-footer">
    </div>
            </div>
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


  function init() {
    $('input.currency').change(function(event) {
      if(event.which >= 37 && event.which <= 40) return;
      $(this).val(function(index, value) {
        if (value=='') {return '0';}
        else
          return parseFloat(value.replace(/[^0-9-.]/g,'')).toLocaleString(locale, {minimumFractionDigits: 2});
      });
    });
  }

init();

  var seq = 0;
  
        $('#bank').autocomplete({
        serviceUrl: site+'pencarian_giro/cari_bank',
        autoSelectFirst:true,
        width: 'auto',
        onSelect: function (data){
          $('#bank').val(''+data.id);
          $('#namabank').val(''+data.nama);
        }
      });

  function tambah_det() {
      JmANo = $('#JmANo').val();
      AcPKd = $('#kodeakun').val();
      DpKd = $('#dep').val();
      d = $('#DJmSaldoD').val();
      k = $('#DJmSaldoK').val();
      DJmKet = $('#DJmKet').val();
      if (AcPKd!="" && DpKd!="") {
   $.ajax({
          url : site+"pencarian_giro/tambah_detail",
          type:"post",
          data: {
            'JmANo':JmANo, 'd':d, 'k':k, 'DpKd':DpKd, 'AcPKd':AcPKd, 'DJmKet':DJmKet
            }                     
        })
   .done(function (data){  
   $("#tbl_produk tbody").html(data);
        $(".sp").show();
        reset_pd();
        $("#msg_pd").html("Berhasil Menyimpan Data");
        toast("Akun <strong>"+AcPKd+" - "+$('#akun').val()+"</strong> berhasil Disimpan");
         seq = 0;
        
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);

      });   

      }else{
       $("#msg_pd").html("Data Masih Kosong");
      }  
   }


  function hapus_pdpo(a){
    acc = $($(a).closest('tr').find("td")[1]).text();
    accname = $($(a).closest('tr').find("td")[2]).text();

    $('#modalHapus #hps_pd').text(acc+' - '+accname);
    $('#modalHapus').modal('show');
    $('#modalHapus #btnhapus').val(acc);
  }

  function hapus_pdpo_y(AcPKd){
    JmANo = $('#JmANo').val();
    akun = $('#kodeakun').val();
    $.ajax({
      url: site+"pencarian_giro/hapus_detail",
      type: "post",
      data: {'JmANo':JmANo, 'AcPKd':AcPKd}
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
      $(".edt").hide();
      $(".sp").show();
      $("#modalHapus").modal("hide");
      toast("Produk <strong>"+akun+" - "+$('#akun').val()+"</strong> berhasil dihapus");
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }

  function tampil_pd() {
    JmANo = $('#JmANo').val();
    $.ajax({
      url: site+"pencarian_giro/get_produk",
      type: "post",
      data: {'JmANo':JmANo}
    })
    .done(function(data){
      $("#tbl_produk tbody").html(data);
      $(".edt").hide();
      hitung_total_d();
      ambil_giro();
     
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
    });
  }

  function ambil_giro() {
    giro = $('#giro').val();
    $.ajax({
      url: site+"pencarian_giro/get_giro",
      type: "post",
      data: {'giro':giro}
    })
    .done(function(data){
      var obj = JSON.parse(data);
      $('#ketgiro').val(obj.ket);
      $('#sisa').val(parseFloat(obj.nominal).toLocaleString(locale, {minimumFractionDigits: 2}));

    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
    });
  }

function hitung_total_d(){
    row = $('#tbl_produk tbody>tr');
    total = 0;
    for (var i = 0; i < row.length; i++) {
      hrg = $($(row[i]).find("td")[5]).text();
      k = $($(row[i]).find("td")[6]).text();
      k = parseFloat(k.replace(/[^0-9-.]/g,''));
      hrg = parseFloat(hrg.replace(/[^0-9-.]/g,''));
      total += isNaN(hrg)?0:hrg;
    }
    $("#totkredit").val(parseFloat(k).toLocaleString(locale, {minimumFractionDigits: 2}));
    $("#totdebet").val(parseFloat(total).toLocaleString(locale, {minimumFractionDigits: 2}));
  }


function edit_pdpo(a,s){
    $(".edt").hide();
    $(".sp").show();
    $(a).closest('tr').find(".edt").show();
    $(a).closest('tr').find(".sp").hide();
    seq = s;
    tr = $(a).closest('tr');
    $('tbody>tr').removeClass("info");
    $(tr).addClass("info");
    $("#tambah").html('<i class="fa fa-check"></i>');
    $("#tambah").attr("title",'Simpan Perubahan');
    kodeakun = $($(tr).find("td")[1]).text();
    akun  = $($(tr).find("td")[2]).text();
    dep  = $($(tr).find("td")[3]).text();
    namadep  = $($(tr).find("td")[4]).text();
    DJmKet  = $($(tr).find("td")[7]).text();
    DJmSaldoK  = $($(tr).find("td")[6]).text();
    DJmSaldoD  = $($(tr).find("td")[5]).text();

    $("#kodeakun").val(kodeakun);
    $("#akun").val(akun);
    $("#dep").val(dep);
    $("#namadep").val(namadep);
    $("#DJmKet").val(DJmKet);
    $('#DJmSaldoK').val(DJmSaldoK);
    $('#DJmSaldoD').val(DJmSaldoD);
   
  }

  function reset_pd() {
    $('#kodeakun').val('');
    $('#akun').val('');
    $('#dep').val('');
    $('#namadep').val('');
    $('#DJmSaldoK').val('');
    $('#DJmSaldoD').val('');
     $("#msg_pd").html("");
    tampil_pd();
  }


  
</script>
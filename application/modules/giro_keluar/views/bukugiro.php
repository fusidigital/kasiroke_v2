 <style type="text/css">
 tbody {
  height: 200px;
  display: inline-block;
  width: 100%;
  overflow: auto;
}
</style>
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>Tambah Buku Giro</h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php echo site_url('giro_keluar') ?>"> Tambah Buku Giro</a></li>
    </ol>
  </section>

  <section class="content">

    <form action="<?php echo $action; ?>" method="post">
      <div class="box box-primary">
        <div class="box-header with-border">
          <a href="<?php echo site_url('giro_keluar') ?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Back</a>
          <a onclick="simpan();" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</a>
        </div>
        <div class="box-body">
          <div class="col-md-6">
            <div class="col-md-6">
              <label>Rekening Bank Setor</label>
              <input value="" type="search" class="form-control required" name="bank" id="bank" placeholder="Ketik nama akun min 2 digit"/>
            </div>
            <div class="col-md-6">
              <label>Nama Bank</label>
              <div class="input-group">
                <input value="" type="search" readonly class="form-control required" name="namabank" id="namabank" />
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("rekening/read") ?>/'+$('#bank').val(),'_blank');" class="btn btn-default" title="Link Produk"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
            <div class="col-md-12 form-group">
              <label for="varchar">Rumusan #</label>
              <input type="text" class="form-control" name="rumus" id="rumus" value="" />
            </div>
            <div class="col-md-6 form-group">
              <label for="varchar">Nomor Seri Giro</label>
              <input type="number" class="form-control" name="seri1" id="seri1" value="" />
            </div>
            <div class="col-md-6 form-group">
              <label for="varchar">S/D</label>
              <input type="number" class="form-control" name="seri2" id="seri2" value="" />
            </div>
            <div class="col-md-6 form-group">
              <a onclick="create_giro();" class="btn btn-info"><i class="fa fa-refresh"></i> Hasilkan Nomor Seri Giro</a>
            </div>
            <div class="col-md-12 form-group">
              <table class="table table-bordered " id="tbl_produk">
                <thead>
                  <tr>
                    <th>Giro Yang Dihasilkan</th>
                  </tr>
                </thead>
                <tbody>

                </tbody>
              </table>
              <a onclick="hapus();" class="btn btn-info"><i class="fa fa-refresh"></i> Reset Hasil</a>
            </div>

          </div>
          <div class="col-md-6">
            <label for="varchar">Keterangan</label>
            <textarea readonly class="form-control" name="rumus" id="rumus" style="min-height: 250px">
              Contoh :
              Rumusan  : ABC123
              nb : ditulis tanpa tagar atau simbol.

              Serial No   : 1 s.d. 10
              Hasil          : 10 giro, yaitu : ABC12301 s.d. ABC12310

              Rumusan  : ABC
              Serial No   : 12301 s.d. 12310
              Hasil          : 10 giro, yaitu : ABC12301 s.d. ABC12310.

            </textarea>

          </div>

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

  var seq = 0;


  $('#bank').autocomplete({
    serviceUrl: site+'giro_masuk/cari_bank',
    autoSelectFirst:true,
    width: 'auto',
    onSelect: function (data){
      $('#bank').val(''+data.id);
      $('#namabank').val(''+data.nama);

    }
  });

  ambil_giro();

  function hapus(){
    $.ajax({
      url: site+"giro_keluar/hapus_bukugiro",
      type: "post",
      data: {}
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
    });
  }

  function create_giro(){
    kode = $('#bank').val();
    bank = $('#namabank').val();

    var str = $('#rumus').val();
    var res = str.replace("/#/gi", '');
    var i;
    var seri1 = $('#seri1').val();
    var seri2 = $('#seri2').val();
//hapus();
if (str=="") {
  alert('Rumus Masih Kosong');
} else if (seri1=="") {
  alert('Seri Giro Masih Kosong');
} else if (seri2=="") {
  alert('Seri Giro Masih Kosong');
} else if (seri2.length < seri1.length) {
  alert('Digit kurang');
}else{

  for (i=parseFloat(seri1);i<=parseFloat(seri2); i=i+1) {

    $.ajax({
      url: site+"giro_keluar/simpan_bukugiro",
      type: "post",
      data: {'GiNo':i, 'nomor': str}
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }

}

}

function ambil_giro() {
  $.ajax({
    url: site+"giro_keluar/ambil_bukugiro",
    type: "post",
    data: {},
    beforeSend: function(){
      $("#loading").show();
    },
    success: function(data) {
     $("#tbl_produk tbody").html(data);
     $("#loading").hide();
   },
   error: function(jqXHR, exception)
   {
    if (exception!="abort") {
      console.log(jqXHR.responseText);
    }
  }

});
}

function simpan() {
  kode = $('#bank').val();
  bank = $('#namabank').val();

  if (bank=="") {
    alert("Data Masih Kosong");
  }else{
    $.ajax({
      url: site+"giro_keluar/create_bukugiro",
      type: "post",
      data: {'GiNmBank': bank, 'BnANo': kode},
      beforeSend: function(){
        $("#loading").show();
      },
      success: function(data) {
       $("#tbl_produk tbody").html(data);
       $("#loading").hide();
       hapus();
     },
     error: function(jqXHR, exception)
     {
      if (exception!="abort") {
        console.log(jqXHR.responseText);
      }
    }

  });

  }
}


</script>
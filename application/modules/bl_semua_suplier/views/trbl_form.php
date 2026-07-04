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
      Transaksi Pengakuan Pembelian . / BL .
    </h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"><a><?php echo $button=="Simpan"?"Create":"Update" ?> BL .</a></li>
    </ol>
  </section>
  <section class="content">
  <form method="POST" action="<?php echo site_url('bl_konsi/create_action') ?>">
      <div class="box box-primary">
        <div class="box-header">
          <?php echo anchor(site_url('bl_konsi'),'<i class="fa fa-arrow-left"></i> Back', 'class="btn btn-danger"'); ?>
          <a onclick="cari_sup()"  href="#" class="btn btn-primary"><i class="fa fa-ticket"></i> Tambah Baru</a>
          <button class="btn btn-success" id="btn_simpan" type="submit" name="btn" value="<?php echo $button ?>"><i class="fa fa-save"></i> <?php echo $button ?></button>
          <?php if ($button=="Update"): ?>
            <a href="<?php echo site_url('bl_konsi/pdf/'.str_replace("/","-",$BiANo)) ?>" class="btn btn-default" target="blank"><i class="fa fa-print"></i> Cetak</a>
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
          <div class="col-md-3">
          <div class="col-md-3">
          <label>Tanggal BL</label>
          </div>
          <div class="col-md-9">
             <input class="form-control date" type="text" value="<?php echo date('d/m/Y ') ?>">
          </div>
          </div>


          <div class="col-md-9">
          <div class="form-group col-md-6">
          <div class="col-md-3">
          <label>Total Semua</label>
          </div>
          <div class="col-md-9">
             <input class="form-control bg-blue text-bold" type="text" name="totalsemua" id="totalsemua">
          </div>
          </div>
          <div class="form-group col-md-6">
          <div class="col-md-3">
              <label>Per Supplier</label>
          </div>
            <div class="col-md-9">
              <input class="form-control bg-blue text-bold" type="text" name="total" id="total">
            </div>
          </div>
          </div>
            
          <p>NB : Jika komputer tidak merespon tekan F5, data akan refresh</p>
          <div class="nav-tabs-custom col-md-12" id="po_tab">
            <ul class="nav nav-tabs">
              <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
            </ul>
            <div class="tab-content">
              <!-- /.tab-pane -->
            <div class="tab-pane active" id="tab2">
              <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>
              <div class="col-md-12" style="margin-top:15px;">
                <div class="table-responsive">
                  <table class="table table-bordered" id="tbl_produk">
                    <thead>
                      <tr>
                      <th class="text-center">Ref</th>
                      <th class="text-center">#Referensi</th>
                        <th class="text-center">Nomor Produk</th>
                        <th class="text-center">Nama Produk</th>
                        <th class="text-center">Qty</th>
                        <th class="text-center">Harga</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Penyesuaian</th>
                        <th class="text-center text-red" >TOTAL</th>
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

<!-- modal sup -->
<div class="modal fade bs-example-modal-md" id="modalsup" tabindex="-1" role="dialog" aria-labelledby="konfirm Supplier">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Pencarian Penjualan Dan Retur .</h4>
        <div class="col-md-6">
        <label>Periode</label>
        <input type="text" class="form-control date" id="tgl1" />
        </div>
        <div class="col-md-6">
        <label>Periode</label>
        <input type="text" class="form-control date" id="tgl2" />
        </div>
        <div class="col-md-6">
        <input type="radio" name="Periode" value="DO" checked> Berdasarkan Periode DO dan Retur<br>
        <input type="radio" name="Periode" value="BM"> Berdasarkan Periode BM dan Retur<br>
        <input type="radio" name="Periode" value="R"> Berdasarkan Periode Finalize dan Retur<br>
        </div>
        <div class="col-md-6">
        <label>
            <input type="checkbox" checked="true" id="pos" value="pos"> Transaksi POS</label><br>
             <label>
            <input type="checkbox" checked="true" id="do" value="do"> Transaksi DO</label><br>
             <label>
            <input type="checkbox" checked="true" id="ret" value="ret"> Transaksi Retur Penjualan</label><br>
             <label>
            <input type="checkbox" checked="true"  id="tref" value="tref"> Transaksi Retur Tanpa Referensi</label><br>
        </div>
      </div>
      <div class="modal-body">
        <p class="text-left">
          <button type="button" onclick="get_konsi()" class="btn btn-danger" data-dismiss="modal"> Proses</button>
        </p>
      </div>
    </div>
  </div>
</div>


<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type='text/javascript' src='<?php echo base_url();?>assets/plugins/datepicker/bootstrap-datepicker.js'></script>

<script type='text/javascript'>
  var site = "<?php echo site_url();?>";
  var local = "en-US";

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

function cari_sup(){
    $('#modalsup').modal('show');
}

function get_konsi(){
  tampil_do();
  tampil_retur();
  tampil_so(); 
  // hitung_total_semua();
}

  function tampil_retur() {
    tgl1 = $('#tgl1').val();
    tgl2 = $('#tgl2').val();

    $.ajax({
        url: site+"bl_semua_suplier/get_retur",
        type: "post",
        data: {'tgl1':tgl1,'tgl2':tgl2},
    beforeSend: function(){
     $('#loading').show();
       },
    success: function(data) {
        $("#tbl_produk tbody").html(data);
    },
    error: function(jqXHR, exception)
    {
    if (exception!="abort") {
       toast("Error: Terjadi Kesalahan<br> Code: "+exception+" "+jqXHR.status,"<i class=\'fa fa-warning fa-2x\'></i>","fadeout","center");
        console.log(jqXHR.responseText);
        }
  }
  });
}

  function tampil_do() {
    tgl1 = $('#tgl1').val();
    tgl2 = $('#tgl2').val();

      $.ajax({
        url: site+"bl_semua_suplier/get_do",
        type: "post",
        data: {'tgl1':tgl1,'tgl2':tgl2},
    beforeSend: function(){
     
       },
    success: function(data) {
        $("#tbl_produk tbody").html(data);
    },
    error: function(jqXHR, exception)
    {
    if (exception!="abort") {
       toast("Error: Terjadi Kesalahan<br> Code: "+exception+" "+jqXHR.status,"<i class=\'fa fa-warning fa-2x\'></i>","fadeout","center");
        console.log(jqXHR.responseText);
        }
  }
  });
}


  function tampil_so() {
    tgl1 = $('#tgl1').val();
    tgl2 = $('#tgl2').val();

      $.ajax({
        url: site+"bl_semua_suplier/get_so",
        type: "post",
        data: {'tgl1':tgl1,'tgl2':tgl2},
    beforeSend: function(){
      
       },
    success: function(data) {
        $("#tbl_produk tbody").html(data);
     $('#loading').hide();
    },
    error: function(jqXHR, exception)
    {
    if (exception!="abort") {
       toast("Error: Terjadi Kesalahan<br> Code: "+exception+" "+jqXHR.status,"<i class=\'fa fa-warning fa-2x\'></i>","fadeout","center");
        console.log(jqXHR.responseText);
        }
  }
  });
}

  function sesuaikan(e,a) {
    keys = [37,38,39,40,8,16,17,18,35,36,109,110,9];
    peny = parseFloat($(a).val().replace(/[^0-9-.]/g,''));
    peny = isNaN(peny)?0:peny;
    tot_awal = parseFloat($($(a).closest("tr").find("td")[6]).text().replace(/[^0-9-.]/g,''));
    tot_awal = isNaN(tot_awal)?0:tot_awal;
    tot_final = (tot_awal+peny).toLocaleString(local, {minimumFractionDigits: 2});
    $($($(a).closest("tr").find("td")[8]).find("strong")[0]).text(tot_final);

     if (keys.includes(e.keyCode)==false) {
       $(a).val(peny.toLocaleString(local, {minimumFractionDigits: 0}));
    } 
    hitung_total();
  }

  function hitung_total(){
    data = $("#tbl_produk tr td.tot");
    jml = 0;
    for (var i = 0; i < data.length; i++) {
      jml += parseFloat($(data[i]).text().replace(/[^0-9-.]/g,''));
    }
    $("#total").val(jml.toLocaleString(local, {minimumFractionDigits:2}));
    }

function hitung_total_semua(){
    row = $('#tbl_produk tbody>tr');
    total = 0;
    for (var i = 0; i < row.length; i++) {
      tot = $($(row[i]).find("td")[8]).text();
      tot = parseFloat(tot.replace(/[^0-9-.]/g,''));

      total += isNaN(tot)?0:tot;
    }
    $("#totalsemua").val(parseFloat(total).toLocaleString(local, {minimumFractionDigits: 2}));
  }

</script>
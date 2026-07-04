<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Finalize Otomatis
    </h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"> Finalize Otomatis</li>
    </ol>
  </section>
  <form>
    <section class="content">
      <div class="nav-tabs-custom isi-container">
        <ul class="nav nav-tabs" role="tablist">
          <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab"> Finalize Otomatis</a></li>
        </ul>
        <div class="tab-content" style="padding: 0">
          <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">
          </div>
          <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
            <div class="box box-primary">
              <div class="box-header form-horizontal" style="padding-bottom: 0;">
                <div class="col-sm-6">
                  <div class="form-group">
                    <label class="control-label col-sm-2 text-left">Jenis SO :</label>
                    <div class="col-sm-4">
                      <select class="form-control input-sm" name="select1" id="select1" onchange="getData(0)">
                        <option value="">Pilih Data</option>
                        <option value="K">Konsumen</option>
                        <option value="D">Distribusi</option>
                        <option value="C">Cabang</option>
                      </select>
                    </div>
                    <div class="col-sm-4">
                      <button class="btn btn-info" type="button" onclick="getData(0)"><i class="fa fa-check"><b> 1</b></i><?php echo $total_rows ?> Persiapan Data</button>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="control-label col-sm-2 text-left">Tanggal</label>
                    <div class="col-sm-4">
                      <input type="text" class="form-control date date2" name="input1" id="input1" value="<?php echo date('d/m/Y') ?>"> 
                    </div>
                    <div class="col-sm-4">
                      <input type="text" class="form-control date date2" name="input2" id="input2" value="<?php echo date('d/m/Y') ?>"> 
                    </div>
                  </div>
                  <i class="red">Filter Data: SO Sudah Lunas, Pengiriman Sudah Lengkap dan Sudah BK & Belum Final</i>
                </div>
                <div class="col-sm-6">
                  <div class="form-group">
                    <label class="control-label col-sm-3 text-left">Surat Jalan</label>
                    <div class="col-sm-4">
                      <select class="form-control" id="select2" name="select2"  onchange="getData(0)">
                        <option value="">Semua</option>
                        <option value="YA">Ya</option>
                        <option value="TIDAK">Tidak</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <?php echo $this->ajax_pagination->create_script() ?>
              <div class="box-body" id="tbl_data">
                <div class="table-responsive">
                  <table class="table table-bordered table-responsive" id="tbl_produk">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>SO Tipe</th>
                        <th>No SO</th>
                        <th>Tanggal SO</th>
                        <th>Total</th>
                        <th>Bayar</th>
                        <th>Kode Customer</th>
                        <th>Customer</th>
                        <th>Tanggal BK</th>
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
      </div>
    </section>
  </div>
  <script type="text/javascript">
    var site = "<?php echo site_url();?>";
    function final(){
      if (<?php echo cek_akses('fnl')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        $('#modalfinal').modal('show');
      }
    }
    function isemty() {
      inp = $('#tbl_produk tbody>tr');
      vld = false;
      if (inp.length>0) {vld = true;}
      if (!vld) {
        showMsg("Peringatan","Data SO Untuk Finalize Kosong");
      }
      return vld;
    }
    function ambildata() {
      if (isemty()) {
        jns = $('#select1').val();
        tgl = $('#input1').val();
        tgl1 = $('#input2').val();
        sj = $('#select2').val();
        $.ajax({
          url: site+"finalize/insert_tempo",
          type: "post",
          data : {'input1':tgl, 'input2':tgl1, 'select1':jns, 'select2':sj},
          beforeSend : function() {
            $("#loading").show();
          }
        })
        .done(function (data){
          console.log(data);
          if (data.trim()=="ok") {
            showMsg('Informasi','Data berhasil disimpan');
            window.location.replace("<?php echo base_url() ?>finalize/ready_final");
          } else {
            showMsg("Peringatan",data);
          }
          $("#loading").hide();
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
    }
  </script>

<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Cetak Barcode
    </h1>

    <ol class="breadcrumb">
      <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="Produk">Data Produk</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="box box-primary">
      <div class="box-header">

        <div class="box-header form-horizontal">
          <div class="col-sm-6">
            <div class="form-group">
              <?php echo cek_akses('mp-1')?anchor(site_url('barcode/create'),'<i class="fa fa-user-plus"></i> Tambah Baru', 'class="btn btn-primary"'):''; ?>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label class="control-label col-sm-6" id="kolom"> Kode Produk</label>
              <div class="input-group input-group-sm " >
                <input type="text" placeholder="Search" class="form-control" name="q" id="keyword"> 
                <input value="a.SOANo" type="hidden" class="form-control" name="row" id="row">
                <div class="input-group-btn">
                  <button class="btn btn-danger" type="button" onclick="getData(0)">Search</button>
                </div>
              </div>
            </div>
          </div>

          <div class="col-sm-offset-6 col-sm-6">
            <div class="form-group">
              <label class="control-label col-sm-6 ">.</label>
              <div class="col-sm-6">
               <select class="form-control input-sm" name="tipe" id="tipe" onchange="getData(0)">
                <option value=""></option>
                <option value="Y">Ya</option>
                <option value="N">Tidak</option>
              </select>
            </div> 
          </div>
          <div class="form-group">
            <label class="control-label col-sm-6 ">Jasa</label>
            <div class="col-sm-6">
              <select class="form-control input-sm" name="f" id="f" onchange="getData(0)">
                <option value=""></option>
                <option value="Y">Ya</option>
                <option value="N">Tidak</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-sm-6 ">Loked</label>
            <div class="col-sm-6">
              <select class="form-control input-sm" name="kirim" id="kirim" onchange="getData(0)">
                <option value=""></option>
                <option value="Y">Ya</option>
                <option value="N">Tidak</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-sm-6 ">Formula</label>
            <div class="col-sm-6">
              <select class="form-control input-sm" name="lunas" id="lunas" onchange="getData(0)">
                <option value=""></option>
                <option value="Y">Formula</option>
                <option value="N">Produk Biasa</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-sm-6 ">Kode Supplier</label>
            <div class="col-sm-6">
              <input value="" type="text" placeholder="ketik ..." class="form-control input-sm" name="kode" id="kode" onkeyup="getData(0)"> 
            </div>
          </div>

        </div>
      </div>
    </div>

    <div class="box-body">
      <?php if ($this->session->userdata('message')!=NULL): ?>
        <div class="alert alert-success alert-dismissible">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true"><i class="fa fa-times"></i></button>
          <h4><i class="icon fa fa-info-circle"></i> Informasi!</h4>
          <?php echo $this->session->userdata('message') ?>
        </div>
      <?php endif ?>
      <?php echo $this->ajax_pagination->create_script() ?>
      <div class="box-body" id="tbl_data">
        <div class="table-responsive" >
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Action</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Supplier</th>
                <th>Jenis</th>
                <th>Merk</th>
                <th>Satuan</th>
                <th>KW</th>
                <th>Isi</th>
                <th>Ukuran</th>	
                <th>.</th> 
                <th>Pajangan</th> 
                <th>Jasa</th>  
                <th>Lock</th> 
                <th>Formula</th> 
              </tr>
            </thead>
            <tbody>

            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
</div>

<script type="text/javascript">
  <?php if (count($produk_data)<5): ?>
  $('.table-responsive').on('show.bs.dropdown', function () {
    $('.table-responsive').css( "overflow", "inherit" );
  });

  $('.table-responsive').on('hide.bs.dropdown', function () {
    $('.table-responsive').css( "overflow", "auto" );
  })
<?php endif; ?>
</script>
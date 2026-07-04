<form action="<?php echo $action; ?>" method="post">
  <div class="box box-danger">
    <div class="box-header">
      <input type="hidden" id="sesi" value="<?php echo "$sesi"; ?>">  
      <input type="hidden" id="barcode">
    </div>
    <div class="box-body form-horizontal">
      <div class="col-md-6">
        <div class="form-group">
          <label class="col-md-3 control-label text-left">Produk</label>
          <div class="col-md-9">
            <div class="input-group">
              <div class="input-group-btn" style="min-width:320px">
                <input type="text" readonly class="form-control" name="pdano" id="pdano">
              </div>
              <input type="text" readonly class="form-control" name="pdnm" id="pdnm" readonly>
              <div class="input-group-btn">
                <button type="button" class="btn btn-success" title="proses"><i class="fa fa-refresh"></i></button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="form-group">
          <label class="col-md-3 control-label text-left">No Transaksi</label>
          <div class="col-md-9">
            <input readonly type="text" readonly class="form-control" name="autoid" id="autoid" value="<?php echo "$IdUmur"; ?>">
          </div>
        </div>
      </div>
      <!-- /.box-body -->
      <div class="box-footer">
        <div style="width: auto;height: 140px;overflow: scroll;" id="hasil">
        </div>
      </div>
      <div class="panel panel-danger">
        <div class="panel-header">
          <!-- <a href="#" onclick="simpan_detail()" class="btn btn-success"> <i class="fa fa-check"></i> Simpan Detail</a> -->
        </div>
        <div class="panel-body">
          <table id="tabel_excel" class="table table-responsive table-bordered table-stripped">
            <thead>
              <tr>
                <th width="20px"></th>
                <th rowspan="2">Barcode</th>
                <th rowspan="2">Produk</th>
                <th rowspan="2">Sisa Stok</th>
                <th width="110px" rowspan="2">Tanggal SO</th>
                <th colspan="3">Tanggal Pembelian</th>
                <th colspan="2">Barang Masuk Terakhir</th>
                <th colspan="2">Prediksi Barang Masuk</th>
                <th rowspan="2">Rata2 Jual /Bulan</th>
                <th rowspan="2">Turn Over</th>
                <th width="100px" rowspan="2">Kategori</th>
              </tr>
              <tr>
                <th width="20px">No</th>
                <th >PR</th>
                <th >PO</th>
                <th width="70px" >QTY</th>
                <th >Tanggal</th>
                <th width="70px" >QTY</th>
                <th >Tanggal</th>
                <th width="70px" >QTY</th>
              </tr>
            </thead>
            <tbody>
            </div>
          </div>
        </div>
        <div class="box-footer">
          <b>IP : <?php echo $this->input->ip_address() ?> | User : <?php echo $this->session->userdata("nama"); ?></b>
        </div>
      </div>
    </form>

    <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
    <script type='text/javascript'>
      var site = "<?php echo site_url();?>";
      tampil_detail();
      $("input.date").datepicker({
       format: 'yyyy/mm/dd',
       autoclose: true,
       forceParse: true,
       Default: true,
       pickDate: true,
       todayHighlight: true,
     });
      function tampil_detail() {
        $.ajax({
          url: site+"analisis/tampil_detail/read",
          type: "post",
          data: {}
        })
        .done(function(data){
          $("#tabel_excel tbody").html(data);
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ textStatus, errorThrown);
        });
      }
      function hapus_ok(kode,seq) {
        $.ajax({
          url: site+"analisis/hapus_detail",
          type: "post",
          data: {'kode':kode, 'seq':seq}
        })
        .done(function (data){
          if (data.trim()=="OK") {
            tampil_detail();
          }else{
            showMsg("Peringatan", data);
          }

        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
        });
      }
      function hapus_produk(a,seq){
        kode = $($(a).closest('tr').find("td")[1]).text();
        nama = $($(a).closest('tr').find("td")[2]).text();
        swal({
          title: "Konfirmasi Hapus Detail",
          text: "Yakin hapus Produk "+kode+" - "+nama+" ini?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
        })
        .then((willDelete) => {
          if (willDelete) {
            hapus_ok(kode,seq);
          } 
        });
      }
    </script>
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
                <input type="text" class="form-control" name="pdano" id="pdano">
              </div>
              <input type="text" class="form-control" name="pdnm" id="pdnm" readonly>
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
            <input readonly type="text" class="form-control" name="autoid" id="autoid" value="<?php echo "$autoid"; ?>">
          </div>
        </div>
      </div>
      <table id="tabel" border="1" cellspacing="0" class="tengah table table-responsive table-bordered table-stripped">
        <thead>
          <tr style="background: #3c8dbc; color: white;">
            <th width="20px"> 
              <input value="" type="hidden" id="barcode">
            </th>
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
          <tr style="background:#ddd"> 
           <td> 1
             <input style="width:60px" type="hidden" value="" id="kode"> 
             <input type="hidden" value="1213856" id="id"> 
             <input type="hidden" value="" id="namabrg"> </td>
             <td> 
              <input type="text" class="form-control input-sm" id="sisa" autocomplete="off">
            </td>
            <td> 
              <input type="text" value="" class="form-control input-sm date" id="tglso" autocomplete="off"> 
            </td>
            <td> 
              <input type="text" class="form-control input-sm tglpr date" id="tglpr" autocomplete="off" value="<?php echo date('d/m/Y') ?>">  
            </td>
            <td> 
              <input type="text" class="form-control input-sm tglpo date" id="tglpo" autocomplete="off" value="<?php echo date('d/m/Y') ?>">  
            </td>
            <td> 
              <input type="text" id="poqty" class="form-control input-sm qtypo" autocomplete="off"> 
            </td>
            <td> 
              <input id="tglbm" class="form-control input-sm tglpoterakhir date" type="text" autocomplete="off">  
            </td>
            <td> 
              <input id="qtybm" class="form-control input-sm" type="text"> 
            </td>
            <td> 
              <input id="prediksi" type="text" class="form-control input-sm date" autocomplete="off"> 
            </td>
            <td> 
              <input id="prediksiqty" type="text" class="form-control input-sm" autocomplete="off"> 
            </td>
            <td> 
              <input id="rata" type="text" class="form-control input-sm" value="0"> 
            </td>
            <td> 
              <input id="umur" type="text" class="form-control input-sm" value=""> 
            </td>
            <td>
             <select class="form-control input-sm" id="kategori">
               <option value="Fast">Fast</option>
               <option value="Slow">Slow</option>
               <option value="Middle">Middle</option>
             </select>
           </td> 
         </tr>   
       </tbody>
     </table>
     <!-- /.box-body -->
     <div class="box-footer">
      <div style="width: auto;height: 140px;overflow: scroll;" id="hasil">
      </div>
    </div>
    <div class="panel panel-danger">
      <div class="panel-header">
        <a href="#" onclick="simpan_detail()" class="btn btn-success"> <i class="fa fa-check"></i> Simpan Detail</a>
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
                <th rowspan="2"></th>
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
    $('#pdano').autocomplete({
      serviceUrl: site+'autocomplete/cari_produk',
      autoSelectFirst:true,
      onSelect: function (data){
        $('#pdano').val(''+data.id);
        $('#pdnm').val(''+data.nama);
        get_produk(''+data.id);
      }
    });

    $('.qtypo').keyup(function() { 
      var po = $('.qtypo').val();
      $('#prediksiqty').val(po);
    });
    function get_produk(pdano){
      $.ajax({
        url: site+"analisis/get_produk",
        type: "post",
        data : {'pdano':pdano},
        beforeSend : function() {
          $("#loading").show();
        }
      })
      .done(function (data){
        row = JSON.parse(data);
        $("#sisa").val(row.stok);
        $("#tglso").val(row.SOTgl);
        //$("#tglpr").val(row.tglpr);
       // $("#tglpo").val(row.tglpo);
        $("#poqty").val("0");
        $("#tglbm").val(row.tglbm);
        $("#qtybm").val(row.qtybm);
        $("#prediksi").val(row.prediksi);
        $("#prediksiqty").val("0");
        $("#rata").val(row.rata);
        $("#umur").val(row.umur+' Hari');
        $("#loading").hide();
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
        $("#loading").hide();
      });
    }
    function tampil_detail() {
      $.ajax({
        url: site+"analisis/tampil_detail",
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
    function simpan_detail() {
      pdano = $('#pdano').val();
      pdnm  = $('#pdnm').val();
      tglso = $('#tglso').val();
      tglpr = $('#tglpr').val();
      tglpo = $('#tglpo').val();
      qtypo = $('#poqty').val();
      tglbm = $('#tglbm').val();
      qtybm = $('#qtybm').val();
      pbmtgl = $('#prediksi').val();
      pbmqty = $('#prediksiqty').val();
      stok   = $('#sisa').val();
      umur  = $('#umur').val();
      rata = $('#rata').val();
      kategori = $('#kategori').val();
      if ($('#kategori').val()=="pilih") {
        showMsg('Peringatan','Kategori Belum Dipilih');
      }else if($('#prediksiqty').val()=="0" && $('#poqty').val()=="0"){
        showMsg('Peringatan','Jumlah Prediksi barang masuk masih nol');
      }else{
        $.ajax({
          url: site+"analisis/simpan_detail",
          type: "post",
          data : {'pdano':pdano, 'pdnm':pdnm,'stok':stok,'tglso':tglso,'tglpr':tglpr,
          'tglpo':tglpo,'qtypo':qtypo,'tglbm':tglbm,'qtybm':qtybm,'pbmtgl':pbmtgl,'pbmqty':pbmqty,
          'kategori':kategori, 'umur':umur,'rata':rata, 'turn':umur
        },
      })
        .done(function (data){
          tampil_detail();
          reset_detail();
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
    }
    function hapus_ok(kode) {
      $.ajax({
        url: site+"analisis/hapus_detail",
        type: "post",
        data: {'kode':kode}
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
    function hapus_produk(a){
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
          hapus_ok(kode);
        } 
      });
    }
    function reset_detail() {
      $('#pdano').val("");
      $('#pdnm').val("");
      $('#tglso').val("");
      $('#tglpr').val("");
      $('#tglpo').val("");
      $('#poqty').val("");
      $('#tglbm').val("");
      $('#qtybm').val("");
      $('#prediksi').val("");
      $('#prediksiqty').val("");
      $('#sisa').val("");
      $('#sisa').val("");
      $('#rata').val("");
    }
  </script>

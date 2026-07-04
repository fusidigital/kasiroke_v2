<style type="text/css">
  .slimScrollDiv {
    overflow: auto;
    height: 240px;
    border: 1px solid #ddd;
  }
  .slimScrollDiv2 {
    overflow: auto;
    height: 213px;
    border: 1px solid #ddd;
  }
  .content {
    padding: 0px !important;
    margin-right: auto;
    margin-left: auto;
    padding-left: 15px;
    padding-right: 15px;
    margin-top: -9px;
  }
  .form-group{
    margin-bottom: 0;
  }
  .box-header {
    background-color: #ddd;
  }
  #tabel-opn tr:nth-child(even) {
    background-color: initial!important;
  }

</style>
<div class="content-wrapper" style="padding-top: 40px;">
  <section class="content">
    <div class="box box-primary">
      <div class="box-header form-horizontal">
        <div class="col-sm-2">
          <div class="form-group">
            <label class="control-label col-sm-6 text-left">Locked</label>
            <div class="col-sm-6">
              <select class="form-control input-sm" name="select1" id="select1" onchange="refreshData(0)">
                <option value=""></option>
                <option value="N">Tidak</option>
                <option value="Y">Ya</option>
              </select>
            </div>
          </div>
        </div>
        <div class="col-sm-1">
          <div class="form-group">
            <label class="control-label col-sm-3 text-left">.</label>
            <div class="col-sm-9">
              <select class="form-control input-sm" name="select2" id="select2" onchange="refreshData(0)">
                <option value=""></option>
                <option value="N">Tidak</option>
                <option value="Y">Ya</option>
              </select>
            </div>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="form-group">
            <div class="col-sm-3">
              <select class="form-control input-sm" name="kolom" id="kolom">
                <option value="a.PdANo">Kode Produk</option>
                <option value="a.PdNm">Nama Produk</option>
                <option value="MrNm">Merk</option>
                <option value="a.PdLock">Lock</option> 
                <option value="total_real">Total</option> 
                <option class="def-item" value="booking">Booking</option> 
                <?php 
                $gd = $this->db->query("select * from msgud where GdLock='N'")->result();
                foreach ($gd as $row) { ?>
                  <option class="def-item" value="<?=$row->GdKd?>"> <?=$row->GdKd?> </option>
                <?php } ?>
              </select>
            </div>
            <div class="col-sm-9" >
              <div class="input-group input-group-sm">
                <input type="text" onKeydown="Javascript: if (event.keyCode==13) getData(0);" placeholder="Search" class="form-control" name="q" id="keyword"> 
                <div class="input-group-btn def-item">
                  <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-3">
          <div class="col-md-12 form-inline">
            <div class="form-group">
              <label class="checkbox-inline">
                <input type="checkbox" name="ckdesc" checked>Descending By
              </label>
            </div>
            <div class="form-group">
              <select class="form-control input-sm" name="kolom1" id="kolom1">
                <option value="a.PdANo">Kode Produk</option>
                <option value="a.PdNm">Nama Produk</option>
                <option value="MrNm">Merk</option>
                <option value="a.PdLock">Lock</option> 
                <option value="total_real">Total</option> 
                <option class="def-item" value="booking">Booking</option> 
                <?php foreach ($gd as $row) { ?>
                  <option class="def-item" value="<?=$row->GdKd?>"> <?=$row->GdKd?> </option>
                <?php } ?>
              </select>
            </div>
          </div>
        </div>
        <div class="col-sm-2 form-inline">
          <div class="form-group">
            <label class="checkbox-inline"><input type="checkbox" name="cklimit" checked>Limit 20 Data</label>
            <label class="checkbox-inline"><input type="checkbox" name="ckstok" checked>Stok > 0</label>
          </div>
        </div>
      </div>

      <?php if(cek_akses('stokopn')) { ?>
        <div class="box-header form-horizontal" style="background-color: #fff">
          <div class="form-inline">
            <div class="form-group">
              <label class="checkbox-inline"><input type="checkbox" id="ckstokopn" onchange="opn_view()">Tampilan Stok Opname</label>
            </div>

            <div class="form-group opn-item" style="margin-left: 10px;">
              <select class="form-control input-sm" name="GdKd" id="GdKd" onchange="get_opn()">
                <?php 
                $gd = $this->db->query("select * from msgud where GdLock='N'")->result();
                foreach ($gd as $row) {
                  echo "<option value='$row->GdKd'> ".$row->GdKd." </option>";
                }
                ?>
              </select>
            </div>
            <button type="button" class="btn btn-info btn-sm opn-item" style="margin-left: 20px;" onclick="get_opn()">Refresh</button>
            <button type="button" class="btn btn-success btn-sm opn-item" style="margin-left: 20px;" onclick="tableToExcel_iframe()">Export</button>
          </div>
        </div>
      <?php } ?>

      <div class="def-item">
        <?php echo $this->ajax_pagination->create_script() ?>
        <div class="box-body" id="tbl_data" style="padding-bottom: 0; margin-bottom: 0">
          <div class="table-responsive" style="margin-bottom: 0;height: 100%;">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th> Barcode </th>
                  <th> Produk </th>
                  <th> Merk </th>
                  <th> Total </th>
                  <th style="background: #ffb407;"> Booking </th>
                  <?php 
                  $gd = $this->db->query("select * from msgud where GdLock='N'")->result();
                  foreach ($gd as $row) {
                    echo '<th style="font-size:12px"> '.$row->GdKd.' </th>';
                  }
                  ?>
                </tr>
              </thead>
              <tbody>

              </tbody>
            </table>
          </div>
        </div>
        <div class="slimScrollDiv2" id="table_detail" style="margin: 0 15px;">
          <p class="red">Klik 2x Pada Table Untuk Melihat detail Stok</p>
        </div>
      </div>

      <div class="opn-item">
        <div class="box-body" id="tbl_data" style="padding-bottom: 0; margin-bottom: 0">
          <div class="table-responsive" style="margin-bottom: 0;" id="list-opn">
          </div>
        </div>
      </div>
      
    </div>
  </section>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/js/jquery.table2excel.min.js'></script>
<script type="text/javascript">
  var site = "<?php echo site_url();?>";
  var globalGd = 'G01'
  $(function() {
    $('.opn-item').hide()
    getData(0);
  })


  function ganti_tab(tab) {
    $('.isi-container a[href="#'+tab+'"]').tab('show');
  }

  function show_detail(PdANo = "") {
    $.ajax({
      url: site+"stok/infostok",
      type: "post",
      data: {'PdANo':PdANo}
    }).done(function (data){
      $("#table_detail").html(data);
    }).fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function refreshData(par) {
    if($('#ckstokopn').prop('checked')) {
      get_opn()
    } else {
      getData(0)
    }
  }

  function get_opn() {
    $('#loading').show()
    let data = {
      GdKd  : $('#GdKd').val(),
      lock  : $('#select1').val(),
      konsy : $('#select2').val(),
      src_by: $('#kolom').val(),
      keywor: $('#keyword').val(),
      ord_by: $('#kolom1').val(),
      desc  : $('[name="ckdesc"]').prop("checked"),
    }

    $.ajax({
      url: site+"stok/listopname",
      type: "post",
      data: data
    }).done(function (data){
      $("#list-opn").html(data)
      globalGd = GdKd
      $('#loading').hide()
    }).fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
      $('#loading').hide()
    });
  }

  function opn_view() {
    if($('#ckstokopn').prop('checked')) {
      $('.opn-item').show()
      $('.def-item').hide()
    } else {
      $('.opn-item').hide()
      $('.def-item').show()
    }
  }

  var tableToExcel_iframe = (function() {
    return function() {
      let table = $("#tabel-opn")
      let name = 'Laporan Stok Opname '+globalGd
      if(table && table.length){
        $(table).table2excel({
          name: name,
          filename: name+ ' - TGL ' + formatDate(new Date()) + ".xls",
          fileext: ".xls",
          exclude_img: true,
          exclude_links: true,
          exclude_inputs: true,
          preserveColors: true,
        });
      } else {
        alert('Tabel kosong atau tidak ditemukan');
      }
    }
  })()

  function formatDate(date) {
    var monthNames = [
    "JAN", "FEB", "MAR",
    "APR", "MEI", "JUN", "JUL",
    "AGUST", "SEPT", "OKT",
    "NOV", "DES"
    ];

    var day = date.getDate()
    var monthIndex = date.getMonth()
    var year = date.getFullYear()

    return day + ' ' + monthNames[monthIndex] + ' ' + year;
  }


</script>
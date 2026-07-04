<style type="text/css">
ul.nav.nav-tabs.lap {
  background: #99999a;
}

.skin-blue .wrapper, .skin-blue .main-sidebar, .skin-blue .left-side {
  background-color: #c1c1c1;
}
.content-header{
  margin-left: 5px;
}

section.paging {
  display: none;
}
section.content-header {
  background: #99999a;
}

.tab-content.lap {
  position: fixed;
  width: 330px;
  float: left;
  z-index: 999;
  min-height: -webkit-fill-available;
  margin: 0;
  padding-left: 10px;
  padding-top: 10px;
  border: 1px solid #99999a;
}
.box {
  width: calc(100% - 336px);
  float: right;
  padding: 8px;
  padding-top: 4px;
  padding-bottom:4px;
  margin-top: 85px;
  border-radius: 0;
  background-color: #c1c1c1;
  margin: 0;
}
.box>iframe{
  background-color: #fff;
  border: none;
  box-shadow: 0 0 12px -2px #000;
  border-radius: 10px;
}
section.content-header {
  position: fixed;
  z-index: 999;
  padding: 0;
  display: block;
  margin-top: 0;
}
.margin{
  margin : 5px;
}
.pagination {
  display: inline-block; 
  padding-left: 0;
  margin: 10px 0;
  border-radius: 4px;
}
.page{
  width: 70px;
  text-align: center;
  font-weight: 600;
  border-radius: 10px;
}
#page{
  border: 1px solid #ddd;
  box-shadow: 0px 0px 20px -10px #000;
  min-height: 1400px;
}
.content-wrapper {
 min-height: 0px !important;
}
.radio.lap>label{
  padding-top: 5px;
  padding-bottom: 5px;
}
tr:nth-child(even) {
  background-color: #fff;
}
.nav-tabs-custom {
  width: 330px;
}
.nav-tabs-custom > .nav-tabs.lap > li >a {
  padding: 3px 6px;
}
.nav-tabs-custom > .nav-tabs.lap > li {
  margin-right: 2px;
}
ul.nav.nav-tabs.lap {
  border-radius: 0;
}
.nav-tabs-custom.col-md-12 {
  width: 100%;
}
td.text-right {
  text-align: right;
}

ul.nav.nav-tabs.lap {
    background-color: #c1c1c1;
    padding-top: 3px;
    padding-left: 0px;
}

.tab-content.lap.bg {border: none;border-radius: 0 !important;box-shadow: 0 0 10px -2px #000;}

.nav-tabs-custom > .nav-tabs.lap > li {
    box-shadow: 0px 0px 10px -2px #000;
    margin-right: 0px;
    margin-top: 0px;
    margin-bottom: -74px;
    border-radius: 10px;
}
.nav-tabs-custom > .nav-tabs.lap > li>a {
    height: 100px;
}
hr{
  margin-top: 6px;
  margin-bottom: 6px;
}
</style>
<div class="content-wrapper" style="padding-top: 42px;">
  <section class="content-header">
    <div class="nav-tabs-custom" style="margin-top: 0">
      <ul class="nav nav-tabs lap">
        <?php echo cek_akses('lpj')?'<li class=""><a onclick="reset()" href="#tab1" data-toggle="tab" aria-expanded="false"> Pembayaran</a></li>':"";?>
        <?php echo cek_akses('lpj2')?'<li><a onclick="reset()" href="#tab2" data-toggle="tab" aria-expanded="false">Penjualan</a></li>':"";?>
        <?php echo cek_akses('ls')?'<li><a onclick="reset()" href="#tab3" data-toggle="tab" aria-expanded="false">Stok</a></li>':"";?>
        <?php echo cek_akses('lb')?'<li><a onclick="reset()" href="#tab4" data-toggle="tab" aria-expanded="false">Pembelian</a></li>':"";?>
        <?php echo cek_akses('lpm')?'<li><a onclick="reset()" href="#tab5" data-toggle="tab" aria-expanded="false">Akunting</a></li>':"";?>
        <?php echo cek_akses('lpm2')?'<li><a onclick="reset()" href="#tab6" data-toggle="tab" aria-expanded="false">Pembukuan</a></li>':"";?>
        <?php echo cek_akses('lk')?'<li><a onclick="reset()" href="#tab7" data-toggle="tab" aria-expanded="false">Keuangan</a></li>':"";?>
        <?php echo cek_akses('ll')?'<li><a onclick="reset()" href="#tab8" data-toggle="tab" aria-expanded="false">Lain-lain</a></li>':"";?>

      </ul>
      <div class="tab-content lap bg">
           <div class="tab-pane tab9" id="tab9">            
          <?php $this->load->view('laporan/grade') ?>
        </div>
        <!-- tab info produk -->
        <div class="tab-pane tab1" id="tab1">            
          <?php $this->load->view('laporan/penjualan') ?>
        </div>
        <!-- laporan 2 penjualan -->
        <div class="tab-pane tab2" id="tab2">
          <?php $this->load->view('laporan/penjualan2') ?>
        </div>
        <!-- stok -->
        <div class="tab-pane tab3" id="tab3">
          <?php $this->load->view("laporan/stok"); ?>
        </div>
        <div class="tab-pane tab4" id="tab4">
          <?php $this->load->view("laporan/pembelian"); ?>
        </div>
        <div class="tab-pane form-inline tab5" id="tab5">
          <?php $this->load->view('laporan/pembukuan'); ?>
        </div>
        <div class="tab-pane tab6" id="tab6">
          <?php $this->load->view("laporan/pembukuan2"); ?>
        </div>
        <div class="tab-pane tab7" id="tab7">
          <?php $this->load->view("laporan/keuangan"); ?>
        </div>
        <div class="tab-pane tab8" id="tab8">
          <?php $this->load->view("laporan/lain2"); ?>
        </div>
      </div>
    </div>
  </section>
</div>
<div class="box" style="border:none;">
  <iframe id="ipage" src="" style="width: 100%; height: calc(100vh - 54px);"></iframe>
</div>


<section class="paging">
  <div class="col-md-2 pull-right">
    <label class="text-right">Total Record : </label> <label id="total_page" class="text-right"></label>
  </div>
  <div class="col-md-2 pull-right">
    <label> Sampai
      <input value="100" type="text" id="perpage" class="page"> </label>
    </div>
    <div class="col-md-2 pull-right">
      <label>Dari
        <input value="0" type="text" id="dari" class="page"> </label>
      </div>
    </section>

    <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
    <script type="text/javascript">var site = "<?php echo site_url();?>";</script>

    <?php $this->load->view("laporan/filter_pembukuan2"); ?>
    <?php $this->load->view("laporan/filter_penjualan2"); ?>
    <?php $this->load->view("laporan/filter_pembelian"); ?>
    <?php $this->load->view("laporan/filter_lain2"); ?>
    <?php $this->load->view("laporan/filter_penjualan"); ?>
    <?php $this->load->view("laporan/filter_stok"); ?>
    <?php $this->load->view("laporan/filter_keuangan"); ?>
    <?php $this->load->view("laporan/filter_grade"); ?>

    <script type='text/javascript'>
      $(document).ready(function() {
        $('#ipage').load(function(){
          $("#loading").hide();
        });
        $(window).keydown(function(e){
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName !="button" ){
          e.preventDefault();
          return false;
        }
      }
    });
      });

      function reset() {
        $('#page').show();
        $.ajax({
          url: site+"laporan/reset",
          type: "post",
          data: {},
          beforeSend: function(){
          },
          success: function(data) {
            $("#page").html(data);
          },
          error: function(jqXHR, exception)
          {

          }
        });
      }

      var iframe;
      function print_ipage() {
        $("#ipage").get(0).contentWindow.print();
      }

      var gAutoPrint = true;
      function print(div){
        if (iframe!=undefined) {
          document.body.removeChild(iframe);
        }
        iframe = document.createElement('iframe');
        var html = '<html><head><title></title><style type="text/css">';
        html += 'body,td,th{margin:0;font-family:Arial, Helvetica, sans-serif;font-size:11px;color:#000000;}header{display:none;}footer{display:none;}';
        html += '.span1{margin: 1px 1px 1px 1px;}.span2{margin: 3px 3px 3px 3px}.blue{color:#0606ed;}.red{color:red;}.kiri{width: 40%;float:left;}.divright{width: 60%;float: right;text-align:right;}.font10{font-size:10px;} td.text-right {text-align: right;}.font14{font-size:14px;font-weight:800;}.right{text-align:right;} .garis-atas{border-top:1px #000 solid;} .garis-bawah{border-bottom:1px #000 solid;}';
        html += '.judul{border-top:1px #000 solid;width:100%;display: inline-block;border-bottom: 1px #000 solid;padding: 10px;} .tabel{border-collapse: collapse;border-bottom: 1px solid #ddd; width: 99%;left: 1%;position: relative;}';
        html += '.abs-right{position: absolute;right: 0;}.abs-left{position: absolute;left: 0;}tbody,tr,td {padding: 6px;border-bottom: 1px solid #ddd;}';
        html += '</style></head><body onload="window.print()">';
        html += $(div).html();
        html += '</body></html>';
        iframe.src = 'data:text/html;charset=utf-8,' + encodeURI(html);
        iframe.style.height = "0";
        iframe.style.width = "0";
        document.body.appendChild(iframe);
      }

      function total_page() {
        tipe = $('input[name="pilih"]:checked').val();
        tgl1 = $('#p2_tgl1').val();
        tgl2 = $('#p2_tgl2').val();
      }

      var tableToExcel = (function() {
        var uri = 'data:application/vnd.ms-excel;base64,'
        , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
        , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
        , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
        return function(table, name) {
          if (!table.nodeType) table = document.getElementById(table)
    var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML.replace(/,/gi, "").replace(/\./gi, ",").replace(/wy,/gi, "wy.")} //.replace(/,/gi, "").replace(/\./gi, ",")
  window.location.href = uri + base64(format(template, ctx))
}
})();

var tableToExcel_iframe = (function() {
  var uri = 'data:application/vnd.ms-excel;base64,'
  , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
  , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
  , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
  return function(table, name) {
    table = $('table', $('#ipage').contents());
    var ctx = {worksheet: name || 'Worksheet', table: $(table).html().replace(/,/gi, "").replace(/\./gi, ",").replace(/wy,/gi, "wy.")} //.replace(/,/gi, "").replace(/\./gi, ",")
    window.location.href = uri + base64(format(template, ctx))
  }
})();

</script>
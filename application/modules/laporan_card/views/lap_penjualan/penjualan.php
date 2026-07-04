<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      LAPORAN PENJUALAN
    </h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php echo site_url("laporan_card") ?>">Laporan</a></li>
      <li class="active"><a href="<?php echo site_url("laporan_card#penjualan") ?>">Laporan Penjualan</a></li>
    </ol>
  </section>

  <section class="content" style="margin-top: 15px;">
    <div class="action-container">
     <a href="<?php echo site_url("laporan_card#penjualan") ?>" class="btn btn-danger  btn-block" title="back" onclick=""><i class="fa fa-arrow-left "></i></a>

     <button type="button" id="btn_filter" onclick="show_filter()"  class="btn btn-info btn-block" title="Filter" onclick=""><i class="fa fa-filter "></i></button>
     <button onclick="print_ipage()" type="button" id="btn_print" class="btn btn-primary btn-block" title="Print" onclick=""><i class="fa fa-print "></i></button>
     <button onclick="tableToExcel_iframe('tabel_excel', 'QHomepro');" type="button" id="btn_excel" class="btn btn-danger btn-block" title="Excel" onclick=""><i class="fa fa-file-excel-o "></i></button>
   </div>

   <div class="nav-tabs-custom isi-container">
    <div class="tab-content" style="padding: 0">
      <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
        <div class="box box-primary">
        </div>
        <div class="box-header form-horizontal text-center" style="">

          <div class="box" style="border:none;">
            <iframe id="ipage" src="" style="width: 100%; height: calc(100vh - 54px);"></iframe>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>
</div>
<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<?php $this->load->view("laporan_card/filter_penjualan2"); ?>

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

  $(document).ready(function() {
    // Memuat konten pertama kali saat halaman dimuat
    // var kat = 'pendapatan';
    penjualan();

    // Memuat konten ketika tab berubah
    $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
      var targetTab = $(e.target).attr("href"); // Mendapatkan id tab yang aktif
      // var kat = targetTab.substr(1); // Mengambil nama tab dari id

      if (targetTab === '#pendapatan') {
        // Memanggil fungsi penjualan dengan parameter 'pendapatan' untuk mengisi iframe
        penjualan();
      } else {
        // Mengosongkan iframe jika tab yang dipilih bukan 'Pendapatan'
        $('#ipage').attr('src', '');
      }
    });
  });

  function show_filter() {
    $('#filter_pen2').modal('show');
  }

  function penjualan(start = 0) {
    tgl1          = $('#p2_tgl1').val();

    tgl2          = $('#p2_tgl2').val();

    tgldo1        = $('#p2_dotgl1').val();

    tgldo2        = $('#p2_dotgl2').val();

    tglrj         = $('#p2_dotgl1').val();

    tglrj2        = $('#p2_dotgl2').val();

    tgl_ps        = $('#p2_tgl_ps').val();

    tglbl1        = $('#tglbl1').val();

    tglbl2        = $('#tglbl2').val();

    tgl_ps2       = $('#p2_tgl_ps2').val();

    p2_tgl_retso  = $('#p2_retsotgl1').val();

    p2_tgl_retso2 = $('#p2_retsotgl2').val();

    cek_ret_so    = $('#cek_ret_so').is(":checked")?"YA":"TIDAK";

    tglpos1       = $('#p2_tgl_pos').val();

    tglpos2       = $('#p2_tgl_pos2').val();

    tgl_fnl       = $('#p2_tgl_fin').val();

    tgl_fnl2      = $('#p2_tgl_fin2').val();

    tgl_lunas     = $('#p2_tgl_lunas').val();

    tgl_lunas2    = $('#p2_tgl_lunas2').val();

    tgl_bk1       = $('#tgl_bk1').val();

    tgl_bk2       = $('#tgl_bk2').val();

    tglbm1        = $('#tglbm1').val();

    tglbm2        = $('#tglbm2').val();

    tglhpp_bln    = $('#tglhpp_bln').val();

    tglhpp_thn    = $('#tglhpp_thn').val();

    tgl_retrt     = $('#p2_tglrettr').val();

    tgl_retrt2    = $('#p2_tglrettr2').val();

    

    // filter cek

    refso         = $('#soref').is(":checked")?"YA":"TIDAK";

    ref           = $('input[name="ref"]:checked').val();

    hpp_cek       = $('input[name="p2_hpp_cek"]:checked').val();

    hrg_cek       = $('input[name="p2_hrg_cek"]:checked').val();

    margin_cek    = $('input[name="p2_margin_cek"]:checked').val();

    hanya_total   = $('input[name="p2_total_cek"]:checked').val();

    ref_final     = $('#p2_ref_final').is(":checked")?"YA":"TIDAK";

    ref_lunas     = $('#p2_ref_lunas').is(":checked")?"YA":"TIDAK";

    p2_ref_po     = $('#p2_ref_po').is(":checked")?"YA":"TIDAK";

    ref_tgl_so    = $('#ref_tgl_so').is(":checked")?"YA":"TIDAK";

    ref_tgl_do    = $('#p2_tgl_do').is(":checked")?"YA":"TIDAK";

    reftgl_bk     = $('#p2_cektgl_bk').is(":checked")?"YA":"TIDAK";

    p2_tgl_ret    = $('input[name="p2_tgl_ret"]:checked').val();

    tgl_retpos1   = $('#p2_retpostgl1').val();

    tgl_retpos2   = $('#p2_retpostgl2').val();

    stts_fnl      = $('#stts_fnl').val();

    stts_lns      = $('#stts_lns').val();

    stts_bm       = $('#stts_bm').val();

    

    user          = $('#user').val();

    namauser      = $('#namauser').val();

    omset         = $('#omset').val();

    tipe          = $('input[name="menu_penj2"]:checked').val();

    perpage       = $('#perpage').val();

    dari          = $('#dari').val();

    produk        = $('input[name="p2_pdkd"]:checked').val();

    PdPajak       = $('input[name="p2_stpj_pd"]:checked').val();

    PdKonsy       = $('input[name="p2_stkn_pd"]:checked').val();

    merk          = $('input[name="p2_mrano"]:checked').val();

    namamerk      = $('#p2_mrnm').val();

    sales         = $('input[name="p2_sano"]:checked').val();

    namasales     = $('#p2_sanm').val();

    supplier      = $('input[name="p2_spano"]:checked').val();

    namasupp      = $('input[name="p2_spnm"]').val();

    hpp           = $('input[name="p2_refhpp"]:checked').val();

    tag           = $('input[name="p2_tgano"]:checked').val();

    jnssok        = $('input[name="p2_jnsok"]:checked').val();

    jnssoc        = $('input[name="p2_jnsoc"]:checked').val();

    jnssod        = $('input[name="p2_jnsod"]:checked').val();

    promo         = $('input[name="promo"]:checked').val();

    kat           = $('input[name="p2_kat_cek"]:checked').val();

    jns           = $('input[name="p2_jns_cek"]:checked').val();

    csano         = $('input[name="p2_csano"]:checked').val();

    p2_jnsok      = $('#p2_jnsok').is(":checked")?"true":"false";

    stts_bk       = $('#stts_bk').val();

    stts_bl       = $('#stts_bl').val();

    refretpos     = $('#p2_retpos').is(":checked")?"YA":"TIDAK";

    refrjtr       = $('#p2_rjtr').is(":checked")?"YA":"TIDAK";

    refpos        = $('#refpos').is(":checked")?"YA":"TIDAK";

    margin        = $('input[name="p2_margin"]:checked').val();

    nilai_hpp     = $('input[name="p2_nhpp_cek"]:checked').val();

    order         = $('#order').val();

    cknoso        = $('#cknoso').is(':checked')?'Y':'N';

    noso          = $('#noso').val();

    not_tag       = $('#p22_tgano').val();

    nottag        = $('#p21_tgano').is(":checked")?"yes":"no";
    if (!perpage) {
      perpage = '100'; // Gantilah dengan nilai default yang diinginkan
    }
    // ... (pengaturan parameter yang lain)

    var uri = site + "laporan_card/penjualan_merk/";
    var dat = {'tgl1':tgl1, 'tgl2':tgl2, 'tglrj':tglrj, 'tglrj2':tglrj2,

    'tgl_ps':tgl_ps,'tgl_ps2':tgl_ps2, 'p2_tgl_retso':p2_tgl_retso, 'p2_tgl_retso2':p2_tgl_retso2, 'tgl_bk1':tgl_bk1, 'tgl_bk2':tgl_bk2, 

    'user':user, 'namauser':namauser, 'tipe':tipe ,'perpage':perpage, 'dari':dari, 'tglbm1':tglbm1, 'tglbm2':tglbm2, 'ref_tgl_so':ref_tgl_so,

    'hpp':hpp, 'jnssok':jnssok, 'jnssoc':jnssoc, 'jnssod':jnssod, 'ref':ref,'promo':promo, 'csano':csano,'hpp_cek':hpp_cek,'hrg_cek':hrg_cek,

    'margin_cek':margin_cek, 'refrjtr':refrjtr, 'ref_tgl_do':ref_tgl_do, 'reftgl_bk':reftgl_bk,

    'ref_final':ref_final, 'ref_lunas':ref_lunas, 'p2_ref_po':p2_ref_po, 'p2_tgl_ret':p2_tgl_ret, 'cek_ret_so':cek_ret_so,

    'kat':kat, 'jns':jns, 'PdPajak':PdPajak ,'PdKonsy':PdKonsy, 'tgl_retpos1':tgl_retpos1, 'tgl_retpos2':tgl_retpos2,

    'produk':produk ,'merk':merk,'namamerk':namamerk, 'sales':sales, 'namasales':namasales, 'supplier':supplier, 'namasupp':namasupp,

    'p2_jnsok':p2_jnsok, 'stts_bk':stts_bk, 'tglbl1':tglbl1, 'stts_bl':stts_bl, 'tglbl2':tglbl2, 'tgl_lunas':tgl_lunas, 'tgl_lunas2':tgl_lunas2,

    'tgl_fnl':tgl_fnl, 'tgl_fnl2':tgl_fnl2 , 'stts_lns':stts_lns, 'stts_fnl':stts_fnl, 'stts_bm':stts_bm,

    'tgl_retrt':tgl_retrt,'tgl_retrt2':tgl_retrt2, 'nilai_hpp':nilai_hpp,'order':order,

    'refretpos':refretpos, 'refpos':refpos, 'tag':tag, 'tglhpp_bln':tglhpp_bln, 'tglhpp_thn':tglhpp_thn, 'margin':margin, 'refso':refso, 'cknoso':cknoso, 'noso':noso,

    'hanya_total':hanya_total, 'nottag':nottag, 'not_tag':not_tag
  };

  $("#loading").show();
  link = uri + "?" + jQuery.param(dat);
  $('#page').hide();
  $('#ipage').attr("src", link);
  console.log(link);
  $("#filter_pen").modal('hide');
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
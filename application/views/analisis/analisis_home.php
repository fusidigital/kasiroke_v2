<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Analisis Umur produk
    </h1>
    <ol class="breadcrumb">
      <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="analisis">Analisi</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-file "></i></button>
      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>
      <div class="action-devider"></div>
      <button type="button" id="btn_cetak" class="btn btn-info btn-block" title="Cetak" onclick="cetak_nota()"><i class="fa fa-print "></i></button>
      <div class="action-devider"></div><div class="action-devider"></div>      
      <button type="button" class="btn btn-primary btn-block" onclick="tableToExcel('tabel_excel', 'QHomepro');"><i class="fa fa-file-excel-o "></i></button>
      <div class="action-devider"></div><div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Analisis</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar Analisis</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">

        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <div class="box box-primary">
            <div class="box-header form-horizontal" style="padding-bottom: 0;">
              <div class="col-sm-6">
                <div class="form-group">
                  <div class="col-sm-10">
                    <label class="checkbox-inline"><input type="checkbox" name="ckdesc" checked> Descending</label>
                    <label class="checkbox-inline"><input type="checkbox" name="cklimit" checked> Maks. 20 data</label>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 pull-right">
                <div class="form-group">
                  <div class="col-sm-6"> 
                    <select class="form-control input-sm" name="kolom" id="kolom">
                      <option value=IdUmur>No</option>
                    </select>
                  </div>
                  <div class="col-sm-6">
                    <div class="input-group input-group-sm">
                      <?php 
                      $q = "";
                      if ($this->input->get('q')) {
                        $q = $this->input->get('q');
                        $q = str_replace_first("_","/",$q);
                      }
                      ?>
                      <input type="text" placeholder="Search" class="form-control" name="q" value="<?php echo $q ?>" id="keyword"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

            </div>
            <?php echo $this->ajax_pagination->create_script() ?>
            <div class="box-body" id="tbl_data">
              <div class="table-responsive" >
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Id</th>
                      <th>Tanggal</th>
                      <th>User</th>
                      <th>IP</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
      <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus</h4>
          </div>
          <div class="modal-body">
            <p>Yakin hapus Data dengan nomor <strong><span id="hps_do"></span></strong>?</p>
            <p class="text-right">
              <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
              <button type="submit" name="hapus" id="btnhapus" value="" class="btn btn-danger" onclick="hapus_ya($(this).val())"><i class="fa fa-trash-o"></i> Hapus</button>
            </p>
          </div>
        </div>
      </div>
    </div>

    <script type="text/javascript">
      var site = "<?php echo site_url();?>";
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
$(document).ready(function() {
  <?php if ($act=="create" && $id_sct!=null) : ?>
    baru('<?php echo $id_sct ?>');
    <?php else : ?>
      show_detail("",false);
    <?php endif ?>
    getData(0);
  });
function valid(paren) {
  input = $(paren).find("input.required, input[required], textarea.required, textarea[required]");
  $('.form-group').removeClass("has-error");
  is_valid = true;
  for (var i = 0; i < input.length; i++) {
    label = $(input[i]).closest('.form-group').find('label').text();
    if ($(input[i]).val()=='') {
      showMsg("Peringatan","Kolom "+label+" wajib diisi");
      $(input[i]).closest(".form-group").addClass("has-error");
      $(input[i]).focus();
      if(!$(input[i]).is(":visible")){
        $(".isi-container a[href='#tab1']").tab('show');
      }
      is_valid = false;
      break;
    }
    if ($(input[i]).attr('type')=="number" && $(input[i]).val()!='') {
      if (parseFloat($(input[i]).val())<=0) {
        showMsg("Peringatan","Kolom "+label+" tidak boleh 0");
        $(input[i]).closest(".form-group").addClass("has-error");
        $(input[i]).focus();
        is_valid = false;
        break;
      }
    }
  } 
  return is_valid;
}

function ganti_tab(tab) {
  $('.isi-container a[href="#'+tab+'"]').tab('show');
}

function show_detail(IdUmur = "", tab = true) {
  if (tab) {
    ganti_tab("detail");
  }
  $('#btn_baru').removeAttr("disabled");
  $('#btn_edit').removeAttr("disabled");
  $('#btn_hapus').removeAttr("disabled");
  $('#btn_bk').removeAttr("disabled");
  $('#btn_cetak').removeAttr("disabled");
  $('#btn_simpan').attr("disabled",true);
  $('#btn_batal').attr("disabled",true);
  $.ajax({
    url: site+"analisis/read",
    type: "post",
    data: {'IdUmur':IdUmur}
  })
  .done(function (data){
    $("#detail").html(data);
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+textStatus, errorThrown);
    console.log(jqXHR.responseText);
  });
}

function baru(id = "") {
  ganti_tab('detail');
  $('#btn_baru').attr("disabled",true);
  $('#btn_edit').attr("disabled",true);
  $('#btn_hapus').attr("disabled",true);
  $('#btn_bk').attr("disabled",true);
  $('#btn_cetak').attr("disabled",true);
  $('#btn_simpan').removeAttr("disabled");
  $('#btn_batal').removeAttr("disabled");
  if (id!="") {id = "/"+id}
    $.ajax({
      url: site+"analisis/create"+id,
      type: "post"
    })
  .done(function (data){
    $("#detail").html(data);
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+textStatus, errorThrown);
    console.log(jqXHR.responseText);
  });
}

function edit() {
  IdUmur = $("#detail input#autoid").val();
  if (IdUmur.trim()=="") {
    showMsg("Peringatan","Silahkan pilih data dahulu");
  } else {
    ganti_tab('detail');
    $('#btn_baru').attr("disabled",true);
    $('#btn_edit').attr("disabled",true);
    $('#btn_hapus').attr("disabled",true);
    $('#btn_bk').attr("disabled",true);
    $('#btn_cetak').attr("disabled",true);
    $('#btn_simpan').removeAttr("disabled");
    $('#btn_batal').removeAttr("disabled");
    $.ajax({
      url: site+"analisis/update",
      type: "post",
      data: {'IdUmur':IdUmur}
    })
    .done(function (data){
      if (data.trim()!="notfound") {
        $("#detail").html(data);
      } else {
        showMsg("Peringatan","Data tidak ditemukan");
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
}

function hapus(){
  IdUmur = $("#detail input#IdUmur").val();
  if (IdUmur.trim()==""){
    showMsg("Peringatan","Silahkan pilih data dahulu");
  } else {
    $('#modalHapus #hps_do').text(IdUmur);
    $('#modalHapus #btnhapus').val(IdUmur);
    $('#modalHapus').modal('show');
  }
}

function hapus_ya(IdUmur) {
  $.ajax({
    url: site+"analisis/delete",
    type: "post",
    data: {'IdUmur':IdUmur}
  })
  .done(function (data){
    $('#modalHapus').modal('hide');
    if (data.trim()=="OK") {
      showMsg('Informasi','Data Analisis <strong>'+IdUmur+'</strong> berhasil dihapus');
      show_detail();
    } else if(data.trim()=="notfound"){
      showMsg("Peringatan","Data tidak ditemukan");
      show_detail();
    }
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+textStatus, errorThrown);
    console.log(jqXHR.responseText);
  });
}

function batal() {
  show_detail();
}

function simpan() {
  if(valid('#detail')){
    form = $('#detail form');
    inp = $(form).find('input,textarea,select');
    var post = {};
    for (var i = 0; i < inp.length; i++) {
      post[$(inp[i]).attr('name')] = $(inp[i]).val();
    }
    $.ajax({
      url: site+"analisis/create_action",
      type: "post",
      data : post
    })
    .done(function (data){
      ex = data.split("|");
      if (ex[0].trim()=="simpan") {
        showMsg('Informasi','Data Analisi <strong>'+ex[1]+'</strong> berhasil disimpan',cetak_nota);
        show_detail(ex[1]);
      } else if(ex[0].trim()=='edit') {
        showMsg('Informasi','Data Analisi <strong>'+ex[1]+'</strong> berhasil diubah',cetak_nota);
        show_detail(ex[1]);
      } else {
        showMsg("Peringatan",data);
      }
      history.pushState(null, null, '<?php echo base_url() ?>analisis');
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
}
function cetak_nota() {
  autoid = $("#autoid").val();
  if (autoid.trim()!="") {
    cetak(site+"analisis/cetak/"+autoid);
  } else {
    showMsg("Peringatan","Silahkan pilih data dahulu");
  }
}
</script>
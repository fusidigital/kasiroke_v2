
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Jurnal Neraca
    </h1>
    
    <ol class="breadcrumb">
      <li><a href="<?php  echo base_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php  echo base_url() ?>Gudang">Data Jurnal</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-file "></i></button>
      <div class="action-devider"></div>
      <div class="action-devider"></div><div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Neraca</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">

        </div>
      </div>
    </div>
  </section>
</div>

<script type="text/javascript">
  var site = "<?php echo site_url();?>";

  $(document).ready(function() {
    show_detail("",true);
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

    if (is_valid) {
      tact = parseFloat($('table .total_activa').text().replace(/[^0-9-.]/g,''));
      tpas = parseFloat($('table .total_pasiva').text().replace(/[^0-9-.]/g,''));
      tact = isNaN(tact)?0:tact;
      tpas = isNaN(tpas)?0:tpas;

      if (tact==0 || tpas ==0) {
        showMsg("Peringatan","Total Aset / Total Kewajiban dan Ekuitas tidak boleh 0");
        is_valid = false;
      } else if(tact!=tpas){
        showMsg("Peringatan","Neraca tidak berimbang<br>Total Aset dan Total Kewajiban Ekuitas tidak sama");
        is_valid = false;
      }
    }

    return is_valid;
  }

  function ganti_tab(tab) {
    $('.isi-container a[href="#'+tab+'"]').tab('show');
  }

  function show_detail(jmano = "", tab = true) {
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
      url: site+"neraca/read",
      type: "post",
      data: {'jmano':jmano}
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
        url: site+"neraca/create"+id,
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
        url: site+"neraca/create_action",
        type: "post",
        data : post,
        beforeSend : function () {
          $('#loading').show();
        }
      })
      .done(function (data){
          $('#loading').hide();
        ex = data.trim().split("|");
        if (ex[0].trim()=="simpan") {
          showMsg('Informasi','Data Neraca <strong><a href="jurnalumum?q='+ex[1].trim()+'">'+ex[1].trim()+'</a></strong> berhasil disimpan');
        } else if(ex[0].trim()=='edit') {
          showMsg('Informasi','Data Neraca <strong><a href="jurnalumum?q='+ex[1].trim()+'">'+ex[1].trim()+'</a></strong> berhasil diubah');
        } else {
          showMsg("Peringatan",data);
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown){
          $('#loading').hide();
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }
</script>
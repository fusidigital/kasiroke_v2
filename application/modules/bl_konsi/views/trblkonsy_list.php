<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Faktur PO .
    </h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"><a>Faktur PO.</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-plus-circle fa-2x"></i></button>
   <!--    <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil fa-2x"></i></button>
     -->      <?php if (cek_akses("fpbl")): ?>
     <!--     <button type="button" id="btn_edit_faktur" class="btn btn-default btn-block" title="Ubah Data Faktur" onclick="edit_faktur()"><i class="fa fa-pencil-square-o fa-2x"></i></button> -->
   <?php endif ?>
   <button type="button" disabled id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o fa-2x"></i></button>
   <div class="action-devider"></div>
   <button disabled="true" id="btn_cetak" onclick="javascript:window.open('<?php echo site_url("bl_konsi/pdf") ?>/'+$('#detail #BiANo').val().replace('/','-')+'/cek','_blank');" title="Cetak Struk" class="btn btn-default btn-block">
    <i class="fa fa-print fa-2x"></i>
  </button>
  <div class="action-devider"></div><div class="action-devider"></div>
  <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check fa-2x"></i></button>
  <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times fa-2x"></i></button>
</div>
<div class="nav-tabs-custom isi-container">
  <ul class="nav nav-tabs" role="tablist">
    <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Faktur PO .</a></li>
    <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar Faktur PO .</a></li>
  </ul>

  <div class="tab-content" style="padding: 0">
    <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">

    </div>
    <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
      <div class="box box-primary">
        <div class="box-header form-horizontal" style="padding-bottom: 0;">
          <div class="col-sm-offset-6 col-sm-6">
            <div class="form-group">
              <div class="col-sm-3 col-sm-offset-3"> 
                <select class="form-control input-sm" name="kolom" id="kolom">
                  <option value="a.BiANo">Referensi #</option>
                  <option value="a.BiTgl">Tanggal</option>
                  <option value="c.SpANo">Kode Supplier</option>
                  <option value="c.SpNm">Nama Supplier</option>
                  <option value="a.BiInvoice">No Invoice</option>
                  <option value="a.BiKet">Keterangan</option>
                  <option value="b.DBiFaktur">Faktur</option>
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
                  <input type="text" placeholder="Tekan Enter" class="form-control" name="q" value="<?php echo $q ?>" id="keyword" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
                  <div class="input-group-btn">
                    <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-sm-offset-6 col-sm-6">
            <div class="form-group">
              <div class="col-sm-offset-3 col-sm-3">
               <select class="form-control input-sm text-right" name="kode_field_sup" id="kode_field_sup">
                <option value="c.SpANo">Kode Supplier</option>
                <option value="c.SpNm">Nama Supplier</option>
              </select>
            </div>
            <div class="col-sm-6">
              <input type="text" class="form-control input-sm" name="input1" id="input1" placeholder="Tekan Enter" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
            </div>
          </div>
        </div>

        <div class="col-sm-6">

        </div>
        <div class="col-sm-6">
          <div class="form-group">
            <div class="col-sm-offset-3 col-sm-3">
             <select class="form-control input-sm text-right" name="kode_field" id="kode_field">
              <option value="d.PdANo">Kode Produk</option>
              <option value="d.PdNm">Nama Produk</option>
              <option value="e.MrANo">Kode Merk</option>
              <option value="e.MrNm">Nama Merk</option>
            </select>
          </div>
          <div class="col-sm-6">
            <input type="text" class="form-control input-sm" name="input2" id="input2" placeholder="Tekan Enter" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-sm-6 ">Status KB/Kontra Bon :</label>
          <div class="col-sm-6">
            <select class="form-control input-sm" name="bk" id="bk" onchange="getData(0)">
              <option value=""></option>
              <option value="SUDAH KB">Sudah KB</option>
              <option value="BELUM KB">Belum KB</option>
            </select>
          </div>
        </div>
      </div>

    </div>
    <?php echo $this->ajax_pagination->create_script() ?>
    <div class="box-body" id="tbl_data">
      <div class="table-responsive">
        <table class="table table-bordered table-responsive">
          <thead>
            <tr>
              <th class="text-center">Tanggal</th>
              <th class="text-center">Ref.</th>
              <th class="text-center">Referensi #</th>
              <th class="text-center">Total</th>
              <th class="text-center">Kode Supplier</th>
              <th class="text-center">Nama Supplier</th>
              <th class="text-center">No Invoice</th>
              <th class="text-center">Keterangan</th>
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

<div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus BL</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus BL dengan nomor <strong><span id="hps_do"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="submit" name="hapus" id="btnhapus" value="" class="btn btn-danger" onclick="do_hapus($(this).val())"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript" src="<?php echo site_url();?>assets/more_function.js"></script>
<script type="text/javascript">
  var site = "<?php echo site_url();?>";
  var ket = 'i';
getData(0);
  $(".table thead th").click(function() {
    $('#kolom').val($(this).attr("data"));
    getData(0);
  });

  $(document).ready(function() {
    <?php if ($act=="create" && $id_sct!=null) : ?>
      baru('<?php echo $id_sct ?>');
    <?php else : ?>
      show_detail("",false);
    <?php endif ?>
    <?php if ($q!=""): ?>
      getData(0);
    <?php endif ?>
  });

  function valid(paren) {
    input = $(paren).find("input.required, input[required], textarea.required, textarea[required]");
    $('.form-group').removeClass("has-error");
    is_valid = true;
    for (var i = 0; i < input.length; i++) {
      label = $(input[i]).closest('.form-group').find('label').text();
      if ($(input[i]).val().trim()=='') {
        swal("Peringatan","Kolom "+label+" wajib diisi","error").then((value) => {
          $(input[i]).closest(".form-group").addClass("has-error");
          $(input[i]).focus();
          if(!$(input[i]).is(":visible")){
            $(".isi-container a[href='#tab1']").tab('show');
          }
        });
        is_valid = false;
        break;
      }
      if ($(input[i]).attr('type')=="number" && $(input[i]).val()!='') {
        if (parseFloat($(input[i]).val().trim())<=0) {
          swal("Peringatan","Kolom "+label+" tidak boleh 0","error").then((value) => {
            $(input[i]).closest(".form-group").addClass("has-error");
            $(input[i]).focus();
          });
          is_valid = false;
          break;
        }
      }
      if(!isValidDate($('#bl_tgl').val())) {
        swal("Peringatan", "Format kolom "+label+" salah","error").then((value) => {
          $('#bl_tgl').addClass("has-error");
          $('#bl_tgl').focus();
        });
        is_valid = false;
        break;
      }
      if(!compareToday($('#bl_tgl').val())) {
        swal("Peringatan", ""+label+" tidak boleh lebih dari hari ini","error").then((value) => {
          $('#bl_tgl').addClass("has-error");
          $('#bl_tgl').focus();
        });
        is_valid = false;
        break;
      }
    } 
    return is_valid;
  }

  function ganti_tab(tab) {
    $('.isi-container a[href="#'+tab+'"]').tab('show');
  }

  function edit_faktur() {
    if (<?php echo cek_akses('fpbl')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    } else{
      BiANo = $("#detail input#BiANo").val();
      if (BiANo.trim()=="") {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      // }else if ($('#sts_kb').val()!="") {
      //   showMsg("Peringatan","BL Sudah Ada Kontrabon, Tidak bisa di Edit/Hapus");
    } else {
      ganti_tab('detail');
      $('#btn_baru').attr("disabled",true);
      $('#btn_edit').attr("disabled",true);
      $('#btn_edit_faktur').attr("disabled",true);
      $('#btn_hapus').attr("disabled",true);
      $('#btn_cetak').attr("disabled",true);
      $('#btn_simpan').removeAttr("disabled");
      $('#btn_batal').removeAttr("disabled");
      ket = 'f'

      $.ajax({
        url: site+"bl_konsi/read/faktur",
        type: "post",
        data: {'BiANo':BiANo}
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
}

function show_detail(BiANo = "", tab = true) {
  if (tab) {
    ganti_tab("detail");
    $('#btn_edit').removeAttr("disabled");
    $('#btn_edit_faktur').removeAttr("disabled");
    $('#btn_hapus').removeAttr("disabled");
    $('#btn_cetak').removeAttr("disabled");
  }
  $('#btn_baru').removeAttr("disabled");
  $('#btn_simpan').attr("disabled",true);
  $('#btn_batal').attr("disabled",true);
  $.ajax({
    url: site+"bl_konsi/read",
    type: "post",
    data: {'BiANo':BiANo}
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
  if (<?php echo cek_akses('blk-1')?"1":"0"; ?>==0) {
    showMsg("Peringatan","Anda Tidak Punya Akses");
  }else{
    ganti_tab('detail');
    ket="i";
    $('#btn_baru').attr("disabled",true);
    $('#btn_edit').attr("disabled",true);
    $('#btn_hapus').attr("disabled",true);
    $('#btn_edit_faktur').attr("disabled",true);

    $('#btn_cetak').attr("disabled",true);
    $('#btn_simpan').removeAttr("disabled");
    $('#btn_batal').removeAttr("disabled");
    if (id!="") {id = "/"+id}
      $.ajax({
        url: site+"bl_konsi/create"+id,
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
}

function edit() {
  if (<?php echo cek_akses('blk-2')?"1":"0"; ?>==0) {
    showMsg("Peringatan","Anda Tidak Punya Akses");
  }else{
    if ($('#sts_kb').val()!="") {
      showMsg("Peringatan","BL Sudah Ada Kontrabon, Tidak bisa di Edit/Hapus");
    }else{
      ket="e";
      BiANo = $("#detail input#BiANo").val();
      if (BiANo.trim()=="") {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        ganti_tab('detail');
        $('#btn_baru').attr("disabled",true);
        $('#btn_edit').attr("disabled",true);
        $('#btn_hapus').attr("disabled",true);

        $('#btn_cetak').attr("disabled",true);
        $('#btn_simpan').removeAttr("disabled");
        $('#btn_batal').removeAttr("disabled");
        $.ajax({
          url: site+"bl_konsi/update",
          type: "post",
          data: {'BiANo':BiANo}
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
  }
}

function hapus(){
  if (<?php echo cek_akses('blk-4')?"1":"0"; ?>==0) {
    showMsg("Peringatan","Anda Tidak Punya Akses");
  }else{

    BiANo = $("#detail input#BiANo").val();
    if (BiANo.trim()==""){
      showMsg("Peringatan","Silahkan pilih data dahulu");
    } else {
      $('#modalHapus #hps_do').text(BiANo);
      $('#modalHapus #btnhapus').val(BiANo);
      $('#modalHapus').modal('show');
    }
  }
}

function do_hapus(BiANo) {
  $.ajax({
    url: site+"bl_konsi/delete",
    type: "post",
    data: {'BiANo':BiANo}
  })
  .done(function (data){
    $('#modalHapus').modal('hide');
    if (data.trim()=="OK") {
      showMsg('Informasi','Data BL <strong>'+BiANo+'</strong> berhasil dihapus');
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

function cetak_bl() {
  BiANo = $("#detail input#BiANo").val();
  if (BiANo.trim()!="") {
    swal("Konfirmasi","Cetak "+BiANo+" pada kertas ukuran setengah halaman?",{
      buttons: {
        cancel: "Batal",
        no: {
          text: "No (1 Hlmn)",
          value: "full",
        },
        yes: {
          text: "Yes (1/2 Hlmn)",
          value: "setengah",
        },
      },
    }).then((val) => {
      if (val!=null) {
       window.open('<?php echo site_url("blrefpo/pdf") ?>/'+$('#detail #BiANo').val().replace('/','-')+'/cek','_blank');
     }
   });

  } else {
    showMsg("Peringatan","Silahkan pilih data dahulu");
  }
}

function batal() {
  show_detail();
}

function valid_tblpo() {
  inp = $('#tbl_produk tbody>tr');
  vld = false;
  if (inp.length>0) {vld = true;}
  if (!vld) {
    showMsg("Peringatan","Silahkan tambahkan detail produk");
  }
  return vld;
}

function simpan() {
  if(ket=='f') {
    var data = $('#form_edit').serialize();
    // $.post('url', data);
    $.ajax({
      url: site+"bl_konsi/update_faktur",
      type: "post",
      data: data
    })
    .done(function(ret) {
      // if(ret.trim()=="OK") {
        showMsg('Informasi','No Faktur berhasil diubah');
        show_detail();
      // }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
    // console.log(data)
  } else {
    if(valid('#detail') && valid_tblpo()){
      form = $('#detail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
      $.ajax({
        url: site+"bl_konsi/create_action",
        type: "post",
        data : post
      })
      .done(function (data){
        dt = data.split("|");
        if (dt[0].trim()=="simpan") {
          showMsg('Informasi','Faktur PO. <strong>'+dt[1].trim()+'</strong> berhasil disimpan');
          show_detail(dt[1].trim());
        } else if(dt[0].trim()=='edit') {
          showMsg('Informasi','Faktur PO. <strong>'+dt[1].trim()+'</strong> berhasil diubah');
          show_detail(dt[1].trim());
        } else {
          showMsg("Peringatan", data);
        }
        history.pushState(null, null, '<?php echo base_url() ?>bl_konsi');
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }
}
$(document).on('click', "#btn_update_fktr_copy", function() {
  blanoo = $(this).data("blano");
  seq = $(this).data("seq");
  pdano = $(this).data("pdano");
  reff = $(this).data("ref");


  blano = blanoo.replace('.', '-');
  blano = blano.replace('/', '_');
  ref = reff.replace('.', '-');
  ref = ref.replace('/', '_');
  faktur = $("#faktur"+blano+ref+pdano+seq).val();
  
  $.ajax({
    url: site+"bl_konsi/update_faktur_copy",
    type: "post",
    data: {'ref':reff,'BiANo':blanoo,'faktur':faktur},
    beforeSend: function(){
      $("#loading").show();
    },
    success: function(data) {
      $("#loading").hide();
      showMsg('Informasi','Faktur PO <strong>'+blanoo+'</strong> berhasil dicopy', tampil_detail);
    },
    error: function(jqXHR, exception)
    {
      console.log(jqXHR.responseText);
    }
  });
});

$(document).on('click', "#btn_update_fktr", function() {
  blanoo = $(this).data("blano");
  reff = $(this).data("ref");
  seq = $(this).data("seq");
  pdano = $(this).data("pdano");

  blano = blanoo.replace('.', '-');
  blano = blano.replace('/', '_');

  ref = reff.replace('.', '-');
  ref = ref.replace('/', '_');
  faktur = $("#faktur"+blano+ref+pdano+seq).val();

  $.ajax({
    url: site+"bl_konsi/update_faktur",
    type: "post",
    data: {'ref':reff,'BiANo':blanoo,'seq':seq,'pdano':pdano,'faktur':faktur},
    beforeSend: function(){
      $("#loading").show();
    },
    success: function(data) {
      $("#loading").hide();
      showMsg('Informasi','Faktur PO. <strong>'+blanoo+'</strong> berhasil diupdate');
      tampil_detail();
    },
    error: function(jqXHR, exception)
    {
      console.log(jqXHR.responseText);
    }
  });

});
</script>
<div class="content-wrapper">
  <div class="content-header">
    <h3 class="card-title">Data Rak</h3>
  </div>
  <div class="content">
    <div class="action-container">
     <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-plus-circle fa-2x"></i></button>
     <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check fa-2x"></i></button>
     <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times fa-2x"></i></button>
   </div>
   <div class="nav-tabs-custom isi-container">
    <ul class="nav nav-tabs" role="tablist">
      <li role="presentation"><a href="#tabform" aria-controls="tabform" role="tab" data-toggle="tab">Detail</a></li>
      <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">List</a></li>
    </ul>

    <div class="tab-content" style="padding: 0">
      <div role="tabpanel" class="tab-pane" id="tabform" style="min-height: 450px;">

      </div>
      <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
        <div class="card card-primary">
          <div class="card-body">
            <div class="row">
              <div class="form-horizontal">
                <div class="col-sm-6 pull-right">
                  <div class="form-group">
                    <div class="col-sm-6" style="margin-top:6px"> 
                      <select class="form-control input-sm" name="kolom" id="kolom">
                        <option value=blok>blok</option>
                        <option value=gudang>gudang</option>
                      </select>
                    </div>
                    <div class="col-sm-6">
                      <div class="input-group input-group-sm">
                        <input type="text" placeholder="Tekan Enter" class="form-control" name="q" value="" id="keyword" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
                        <div class="input-group-btn">
                          <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-sm-6">
                </div>
              </div>
                  <div class="table-responsive" id="tbl_data">
                    <table class="table table-striped table-valign-middle">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Kdrak</th>
                          <th>Gdano</th>
                          <th>Gudang</th>
                          <th>Blok</th>
                          <th>Rak</th>

                        </tr>
                      </thead>
                      <tbody></tbody>
                    </table>
                  </div>
                  <?php echo $this->ajax_pagination->create_script() ?>    </div>
                </div>
              </div>
            </div>
            <!-- /.row -->
          </div>
          <div class="card-footer">
          </div>
        </div>
      </div>
    </div>
  </div>
  <script type="text/javascript">
    var site = "<?php echo site_url();?>";; 

    getData(0);
    function valid(paren) {
      input = $(paren).find("input.required, input[required], textarea.required, textarea[required]");
      $('.form-control').removeClass("is-invalid");
      $("p.text-danger").remove();
      is_valid = true;
      for (var i = 0; i < input.length; i++) {
        label = $(input[i]).closest('.form-group').find('label').text();
        if ($(input[i]).val()=='') {
          $(input[i]).after("<p class='text-danger'>!"+label+" wajib diisi</p>" );
          $(input[i]).closest(".form-control").addClass("is-invalid");
        //$(input[0]).focus();
        is_valid = false;
      }
      if ($(input[i]).attr('type')=="number" && $(input[i]).val()!='') {
        if (parseFloat($(input[i]).val())<=0) {
          showMsg("Peringatan","Kolom "+label+" tidak boleh 0");
          $(input[i]).closest(".form-control").addClass("is-invalid");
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

  function show_detail(kdrak = "", tab = true) {
    $('#btn_baru').removeAttr("disabled");
    $('#btn_edit').removeAttr("disabled");
    $('#btn_hapus').removeAttr("disabled");
    $('#btn_bk').removeAttr("disabled");
    $('#btn_cetak').removeAttr("disabled");
    $('#btn_simpan').attr("disabled",true);
    $('#btn_batal').attr("disabled",true);
    $.ajax({
      url: site+"rak/read",
      type: "post",
      data: {'kdrak':kdrak}
    })
    .done(function (data){
      $("#tabform").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function baru(id = "") {
    if (<?php echo cek_akses('rak-1')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      ganti_tab('tabform');
      $('#btn_baru').attr("disabled",true);
      $('#btn_edit').attr("disabled",true);
      $('#btn_hapus').attr("disabled",true);
      $('#btn_bk').attr("disabled",true);
      $('#btn_cetak').attr("disabled",true);
      $('#btn_simpan').removeAttr("disabled");
      $('#btn_batal').removeAttr("disabled");
      if (id!="") {id = "/"+id}
        $.ajax({
          url: site+"rak/create"+id,
          type: "post"
        })
      .done(function (data){
        $("#tabform").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }

  function edit(kdrak) {
    if (<?php echo cek_akses('rak-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      if (kdrak.trim()=="") {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        ganti_tab('tabform');
        $('#btn_baru').attr("disabled",true);
        $('#btn_simpan').removeAttr("disabled");
        $('#btn_batal').removeAttr("disabled");
        $.ajax({
          url: site+"rak/update",
          type: "post",
          data: {'kdrak':kdrak}
        })
        .done(function (data){
          if (data.trim()!="notfound") {
            $("#tabform").html(data);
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

  function hapus(blano){
    if (<?php echo cek_akses('blok-3')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      if (blano.trim()==""){
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        swal("Konfirmasi","Yakin mau hapus data ini ?",{
        buttons: {
          cancel: "Batal",
          no: {
            text: "Ya, delete",
            value: "full",
          },
        },
      }).then((val) => {
        if (val!=null) {
         hapus_ya(blano);
       }
     });

    }
  }
}

function hapus_ya(kdrak) {
  $.ajax({
    url: site+"rak/delete",
    type: "post",
    data: {'kdrak':kdrak}
  })
  .done(function (data){
    $('#modalHapus').modal('hide');
    if (data.trim()=="OK") {
      showMsg('Informasi','Data Rak berhasil dihapus');
      getData(0);
    } else if(data.trim()=="notfound"){
      showMsg("Peringatan","Data tidak ditemukan");
      getData(0);
    }
  })
  .fail(function (jqXHR, textStatus, errorThrown){
    console.error("The following error occurred: "+textStatus, errorThrown);
    console.log(jqXHR.responseText);
  });
}

function batal() {
  getData(0);
  $('#btn_simpan').attr("disabled",true);
  $('#btn_baru').removeAttr("disabled");
  show_detail();
}

function simpan() {
  if(valid('#tabform')){
    form = $('#tabform form');
    inp = $(form).find('input,textarea,select');
    var post = {};
    for (var i = 0; i < inp.length; i++) {
      post[$(inp[i]).attr('name')] = $(inp[i]).val();
    }
    $.ajax({
      url: site+"rak/create_action",
      type: "post",
      data : post
    })
    .done(function (data){
      console.log(data);
      if (data.trim()=="simpan") {
        showMsg('Informasi','Data rak berhasil disimpan');
        show_detail(post.kdrak);
      } else if(data.trim()=='edit') {
        showMsg('Informasi','Data rak berhasil diubah');
        show_detail(post.kdrak);
      } else {
        showMsg("Peringatan",data);
      }
      history.pushState(null, null, '<?php echo base_url() ?>rak');
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }
}
</script>
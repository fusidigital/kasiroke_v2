<div class="content-wrapper">
  <div class="content-header">
  </div>
  <!-- Main content -->
  <div class="content">
    <div class="container">
      <div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title">infostok_digital</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
          <div class="row" id="isi-container">
            <div class="col-md-12">
              <ul class="nav nav-tabs" id="custom-content-above-tab" role="tablist">
                <li class="nav-item" onclick="getData(0)">
                  <a class="nav-link" id="tabform-tab" data-toggle="pill" href="#tabform" role="tab" aria-controls="tabform" aria-selected="true">Form</a>
                </li>
                <li class="nav-item" onclick="batal()">
                  <a class="nav-link active" id="tabdetail-tab" data-toggle="pill" href="#tabdetail" role="tab" aria-controls="tabdetail" aria-selected="false">List</a>
                </li>
              </ul>
              <div class="tab-custom-content">
                <div class="container">
                  <div class="col-md-6">
                    <button type="button" onclick="baru()" id="btn_baru" class="btn btn-md btn-default bg-gradient-blue"><i class="fa fa-plus-circle"></i> Tambah Baru</button>
                    <button disabled type="button" onclick="simpan()" id="btn_simpan" class="btn btn-md btn-success"><i class="fa fa-check"></i> Simpan</button>
                  </div>
                  <div class="col-md-6">

                  </div>
                </div>
              </div>

              <div class="tab-content">
                <div class="tab-pane fade" id="tabform" role="tabpanel" aria-labelledby="tabform-tab">

                </div>
                <div class="tab-pane fade active show" id="tabdetail" role="tabpanel" aria-labelledby="tabdetail-tab">
                  <div class="row">
                    <div class="col-sm-6 pull-right">
                      <div class="form-group">
                        <div class="input-group input-group-sm">
                          <?php  $q = "";
                          if ($this->input->get('q')) {
                            $q = $this->input->get('q');
                            $q = str_replace_first("_","/",$q);
                          } ?>
                          <select class="custom-select" name="kolom">
                            <option value=pdano>pdano</option>
                            <option value=pdseri>pdseri</option>
                            <option value=gdano>gdano</option>
                            <option value=qty>qty</option>
                            <option value=rak>rak</option>
                            <option value=blok>blok</option>
                          </select>
                          <input type="text" onKeydown="Javascript: if (event.keyCode==13) getData(0);" placeholder="Search" class="form-control" name="q" value="<?php echo $q ?>" id="keyword"> 
                          <span class="input-group-btn">
                            <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-search"></i></button>
                          </span>
                        </div>
                      </div>
                    </div>

                    <div class="col-sm-6">
                      <div class="form-group">
                        <label class="checkbox-inline fs-11"><input type="checkbox" name="ckdesc" checked> Descending</label>
                        <label class="checkbox-inline fs-11"><input type="checkbox" name="cklimit" checked> Maks 20 data</label>
                      </div>
                    </div>
                  </div>
                  <div class="table-responsive" id="tbl_data">
                    <table class="table table-striped table-valign-middle">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>PdANo</th>
                          <th>PdSeri</th>
                          <th>GdANo</th>
                          <th>Qty</th>
                          <th>Rak</th>
                          <th>Blok</th>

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
    var site = "<?php echo site_url();?>";

    $(document).ready(function() {
      <?php if ($act=="create" && $id_sct!=null) : ?>
        baru('<?php echo $id_sct ?>');
      <?php else : ?>
        // show_detail("",false);
      <?php endif ?>
      getData(0);
      batal();
    }); 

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
    $('#isi-container a[href="#'+tab+'"]').tab('show');
  }

  function show_detail(PdANo = "", tab = true) {
    $('#btn_baru').removeAttr("disabled");
    $('#btn_edit').removeAttr("disabled");
    $('#btn_hapus').removeAttr("disabled");
    $('#btn_bk').removeAttr("disabled");
    $('#btn_cetak').removeAttr("disabled");
    $('#btn_simpan').attr("disabled",true);
    $('#btn_batal').attr("disabled",true);
    $.ajax({
      url: site+"infostok_digital/read",
      type: "post",
      data: {'PdANo':PdANo}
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
    if (<?php echo cek_akses('mc-1')?"1":"0"; ?>==0) {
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
          url: site+"infostok_digital/create"+id,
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

  function edit(PdANo) {
    if (<?php echo cek_akses('mc-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      if (PdANo.trim()=="") {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        ganti_tab('tabform');
        $('#btn_baru').attr("disabled",true);
        $('#btn_simpan').removeAttr("disabled");
        $('#btn_batal').removeAttr("disabled");
        $.ajax({
          url: site+"infostok_digital/update",
          type: "post",
          data: {'PdANo':PdANo}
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

  function hapus(PdANo){
    if (<?php echo cek_akses('mc-3')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      if (PdANo.trim()==""){
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        Swal.fire({
          title: 'Yakin?',
          text: "mau hapus data?",
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Ya, delete'
        }).then((result) => {
          if (result.value) {
            hapus_ya(PdANo);
          }
        })
      }
    }
  }

  function hapus_ya(PdANo) {
    $.ajax({
      url: site+"infostok_digital/delete",
      type: "post",
      data: {'PdANo':PdANo}
    })
    .done(function (data){
      $('#modalHapus').modal('hide');
      if (data.trim()=="OK") {
        showMsg('Informasi','Data Infostok_digital berhasil dihapus');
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
        url: site+"infostok_digital/create_action",
        type: "post",
        data : post
      })
      .done(function (data){
        console.log(data);
        if (data.trim()=="simpan") {
          showMsg('Informasi','Data infostok_digital berhasil disimpan');
          show_detail(post.PdANo);
        } else if(data.trim()=='edit') {
          showMsg('Informasi','Data infostok_digital berhasil diubah');
          show_detail(post.PdANo);
        } else {
          showMsg("Peringatan",data);
        }
        history.pushState(null, null, '<?php echo base_url() ?>infostok_digital');
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }
</script>
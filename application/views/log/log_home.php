
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Log User Terakhir
    </h1>
    
    <ol class="breadcrumb">
      <li><a href="<?php  echo base_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php  echo base_url() ?>Log">Data Log</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="action-container">
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Log User Terakhir</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar Log User Terakhir</a></li>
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
                  <div class="col-sm-offset-2 col-sm-4"> 
                    <select class="form-control input-sm" name="kolom" id="kolom">
                      <option value=logket>Keterangan</option>
                      <option value=loglsupd>Last</option>
                      <option value=loglsusr>User</option></select>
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
                <div class="form-group">
                  <div class="col-sm-offset-2 col-sm-4"> 
                    <select class="form-control input-sm" name="kolom1" id="kolom1">
                      <option value=logket>Keterangan</option>
                      <option value=loglsupd>Waktu</option>
                      <option value=loglsusr>User</option></select>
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
                        <input type="text" placeholder="Search" class="form-control" name="input1" value="<?php echo $q ?>" id="keyword"> 
                        <div class="input-group-btn">
                          <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>
                <div class="form-group">
                  <div class="col-sm-offset-2 col-sm-4"> 
                    <select class="form-control input-sm" name="kode_field" id="kode_field">
                      <option value=usrkd>User ID</option>
                      <option value=usrnm>Nama User</option>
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
                        <input type="text" placeholder="Search" class="form-control" name="input2" value="<?php echo $q ?>" id="keyword"> 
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
                        <th class="text-center">No</th>
                        <th>Last Update</th>
                        <th>User ID</th>
                        <th>Nama User</th>
                        <th>Keterangan</th>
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

        $(document).ready(function() {
          <?php if ($act=="create" && $id_sct!=null) : ?>
          baru('<?php echo $id_sct ?>');
          <?php else : ?>
          show_detail("",false);
          <?php endif ?>

          <?php if ($q!=""): ?>
          getData(0);
          <?php endif ?>
        });function valid(paren) {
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

        function show_detail(LogSeq = "", tab = true) {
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
            url: site+"log/read",
            type: "post",
            data: {'LogSeq':LogSeq}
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
              url: site+"log/create"+id,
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
          LogSeq = $("#detail input#LogSeq").val();
          if (LogSeq.trim()=="") {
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
              url: site+"log/update",
              type: "post",
              data: {'LogSeq':LogSeq}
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
          LogSeq = $("#detail input#LogSeq").val();
          if (LogSeq.trim()==""){
            showMsg("Peringatan","Silahkan pilih data dahulu");
          } else {
            $('#modalHapus #hps_do').text(LogSeq);
            $('#modalHapus #btnhapus').val(LogSeq);
            $('#modalHapus').modal('show');
          }
        }

        function hapus_ya(LogSeq) {
          $.ajax({
            url: site+"log/delete",
            type: "post",
            data: {'LogSeq':LogSeq}
          })
          .done(function (data){
            $('#modalHapus').modal('hide');
            if (data.trim()=="OK") {
              showMsg('Informasi','Data Log <strong>'+LogSeq+'</strong> berhasil dihapus');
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
              url: site+"log/create_action",
              type: "post",
              data : post
            })
            .done(function (data){
              console.log(data);
              if (data.trim()=="simpan") {
                showMsg('Informasi','Data Log User Terakhir <strong>'+post.LogSeq+'</strong> berhasil disimpan');
                show_detail(post.LogSeq);
              } else if(data.trim()=='edit') {
                showMsg('Informasi','Data Log User Terakhir <strong>'+post.LogSeq+'</strong> berhasil diubah');
                show_detail(post.LogSeq);
              } else {
                showMsg("Peringatan",data);
              }
              history.pushState(null, null, '<?php echo base_url() ?>log');
            })
            .fail(function (jqXHR, textStatus, errorThrown){
              console.error("The following error occurred: "+textStatus, errorThrown);
              console.log(jqXHR.responseText);
            });
          }
        }
      </script>
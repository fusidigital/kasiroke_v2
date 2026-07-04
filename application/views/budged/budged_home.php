<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Budged Control
    </h1>
    
    <ol class="breadcrumb">
      <li><a href="<?php  echo base_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php  echo base_url() ?>budged">Data Budged</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="action-container">
      <button type="button" class="btn btn-default btn-block" title="Cetak" ><i class="fa fa-search "></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Budged</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <div class="box box-primary">
            <div class="box-header form-horizontal" style="padding-bottom: 0;">
              <div class="col-sm-6 pull-right">
                <div class="form-group">
                  <label class="control-label col-sm-4 text-left">Periode</label>
                  <div class="col-sm-8">
                    <select class="form-control input-sm" name="kolom" id="kolom">
                      <option value=hari>Harian</option>
                      <option value=minggu>Minguan</option>
                      <option value=bulan>Bulanan</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-4 text-left">Akun Perkiraan</label>
                  <div class="col-sm-8">
                    <input type="text" class="form-control" name="input2" id="input2" onchange="getData(0)">
                  </div>
                </div>
              </div>
            </div>
            <div class="box-body form-horizontal">
              <div class="table-responsive">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Kode Akun</th>
                      <th>Akun Perkiraan</th>
                      <th>Limit Perbulan</th>
                      <th>Total Realisasi</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
            </div>

          </section>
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

          function show_detail(JmANo = "", tab = true) {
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
              url: site+"budged/read",
              type: "post",
              data: {'JmANo':JmANo}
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
                url: site+"budged/create"+id,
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
            JmANo = $("#detail input#JmANo").val();
            if (JmANo.trim()=="") {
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
                url: site+"budged/update",
                type: "post",
                data: {'JmANo':JmANo}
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
            JmANo = $("#detail input#JmANo").val();
            if (JmANo.trim()==""){
              showMsg("Peringatan","Silahkan pilih data dahulu");
            } else {
              $('#modalHapus #hps_do').text(JmANo);
              $('#modalHapus #btnhapus').val(JmANo);
              $('#modalHapus').modal('show');
            }
          }

          function hapus_ya(JmANo) {
            $.ajax({
              url: site+"budged/delete",
              type: "post",
              data: {'JmANo':JmANo}
            })
            .done(function (data){
              $('#modalHapus').modal('hide');
              if (data.trim()=="OK") {
                showMsg('Informasi','Data Budged <strong>'+JmANo+'</strong> berhasil dihapus');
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
                url: site+"budged/create_action",
                type: "post",
                data : post
              })
              .done(function (data){
                console.log(data);
                if (data.trim()=="simpan") {
                  showMsg('Informasi','Data Budged <strong>'+post.JmANo+'</strong> berhasil disimpan');
                  show_detail(post.JmANo);
                } else if(data.trim()=='edit') {
                  showMsg('Informasi','Data Budged <strong>'+post.JmANo+'</strong> berhasil diubah');
                  show_detail(post.JmANo);
                } else {
                  showMsg("Peringatan",data);
                }
                history.pushState(null, null, '<?php echo base_url() ?>budged');
              })
              .fail(function (jqXHR, textStatus, errorThrown){
                console.error("The following error occurred: "+textStatus, errorThrown);
                console.log(jqXHR.responseText);
              });
            }
          }
        </script>
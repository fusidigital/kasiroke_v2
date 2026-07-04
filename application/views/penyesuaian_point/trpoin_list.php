<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Penyesuaian Point
    </h1>
    <ol class="breadcrumb">
      <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="penyesuaian_point">Penyesuaian Point</a></li>
    </ol>
  </section>

  <section class="content" >
    <div class="action-container">
      <button id="btn_new" onclick="baru()" class="btn btn-block btn-primary" >
        <i class="fa fa-file "></i>
      </button>
      <button disabled id="btn_edit" title="Edit" onclick="edit()" class="btn btn-block btn-success">
        <i class="fa fa-pencil-square-o "></i>
      </button> 

      <button disabled id="btn_cetak" title="Cetak" onclick="cetak_struk()" class="btn btn-block btn-default">
        <i class="fa fa-print "></i>
      </button> 
      <button id="btn_simpan" onclick="simpan()" disabled id="btn_simpan" class="btn btn-block btn-success" title="Simpan Transaksi">
        <i class="fa fa-check "></i>
      </button>
      <button id="btn_close"  onclick="batal()"  disabled title="Close" class="btn btn-block btn-danger">
        <i class="fa fa-close "></i>
      </button>
    </div>
    <div class="nav-tabs-custom isi-container" id="sj_tab">
      <ul class="nav nav-tabs">
        <li><a href="#detail" data-toggle="tab" aria-expanded="false"> Detail Penyesuaian Point</a></li>
        <li class="active"><a href="#daftar" data-toggle="tab" aria-expanded="false"> Daftar Penyesuaian Point</a></li>
      </ul>
      <div class="tab-content" style="padding:0">
        <!-- /.tab-pane -->
        <div class="tab-pane" id="detail">

        </div>
        <div class="tab-pane active" id="daftar">
          <div class="box box-primary">
            <div class="box-header form-horizontal">
              <div class="col-sm-offset-7 col-sm-2"> 
                <select class="form-control input-sm text-right" name="kolom" id="kolom">
                  <option value="a.PnTgl">Tanggal</option>
                  <option value="a.PnANo">No. Transaksi#</option>
                  <option value="b.CsANo">Kode Customer</option>
                  <option value="b.CsNm">Nama Customer</option>
                  <option value="b.CsMbNo">No. Kartu</option>
                  <option value="b.CsMbNm">Nama di Kartu</option>
                  <option value="a.PnKet">Keterangan</option>
                </select>
              </div>
              <?php 
              $q = "";
              if ($this->input->get('q')) {
                $q = $this->input->get('q');
                $q = str_replace_first("_","/",$q);
              }
              ?>
              <div class="col-sm-3">
                <div class="form-group">
                  <div class="input-group input-group-sm">
                    <input type="text" placeholder="Search" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword" value="<?php echo $q ?>"> 
                    <div class="input-group-btn">
                      <button class="btn btn-danger" type="button" onclick="getData(0)">
                        <i class="fa fa-refresh"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Jenis:</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="bm" id="bm" onchange="getData(0)">
                      <option value="P">Penyesuaian Point</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="col-sm-6">
                <label class="checkbox-inline"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                <label class="checkbox-inline"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
              </div>
            </div>
            <?php echo $this->ajax_pagination->create_script() ?>
            <div class="box-body" id="tbl_data">
              <div class="table-responsive">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Tanggal</th>
                      <th>No. Transaksi#</th>
                      <th>Kode Customer</th>
                      <th>Nama Customer</th>
                      <th>No. Kartu</th>
                      <th>Nama di Kartu</th>
                      <th style="width: 300px;">Keterangan</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
              <div class="box-footer clearfix">
                <?php echo $pagination ?>
                <a href="#" class="btn btn-default">Total Record : <?php echo $total_rows ?></a>
              </div>

            </div>
          </div>
        </div>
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

  function show_detail(PnANo = "", tab = true) {
    if (tab) {
      ganti_tab("detail");
    }
    $('#btn_baru').removeAttr("disabled");
    $('#btn_edit').removeAttr("disabled");
    $('#btn_hapus').removeAttr("disabled");
    $('#btn_bk').removeAttr("disabled");
    $('#btn_cetak').removeAttr("disabled");
    $('#btn_simpan').attr("disabled",true);
    $('#btn_close').attr("disabled",true);
    $.ajax({
      url: site+"penyesuaian_point/read",
      type: "post",
      data: {'PnANo':PnANo}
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
    $('#btn_close').removeAttr("disabled");
    if (id!="") {id = "/"+id}
      $.ajax({
        url: site+"penyesuaian_point/create"+id,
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
    PnANo = $("#detail input#PnANo").val();
    if (PnANo.trim()=="") {
      showMsg("Peringatan","Silahkan pilih data dahulu");
    } else {
      ganti_tab('detail');
      $('#btn_baru').attr("disabled",true);
      $('#btn_edit').attr("disabled",true);
      $('#btn_hapus').attr("disabled",true);
      $('#btn_bk').attr("disabled",true);
      $('#btn_cetak').attr("disabled",true);
      $('#btn_simpan').removeAttr("disabled");
      $('#btn_close').removeAttr("disabled");
      $.ajax({
        url: site+"penyesuaian_point/update",
        type: "post",
        data: {'PnANo':PnANo}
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
    PnANo = $("#detail input#PnANo").val();
    if (PnANo.trim()==""){
      showMsg("Peringatan","Silahkan pilih data dahulu");
    } else {
      $('#modalHapus #hps_pd').text(PnANo);
      $('#modalHapus #btnhapus').val(PnANo);
      $('#modalHapus').modal('show');
    }
  }

  function hapus_ya(PnANo) {
    $.ajax({
      url: site+"penyesuaian_point/delete",
      type: "post",
      data: {'PnANo':PnANo}
    })
    .done(function (data){
      $('#modalHapus').modal('hide');
      if (data.trim()=="OK") {
        showMsg('Informasi','Data Jurnalmanual masuk <strong>'+PnANo+'</strong> berhasil dihapus');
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
    no = $('#CsMbNo').val();
    if(valid('#detail')){
      form = $('#detail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }

      if (no=="") {
        showMsg("Peringatan","Kartu Member Tidak Ada");
      }else if ($('#point_akhir').val().substring(0,1)=="-") {
        showMsg("Peringatan","Point Akhir Tidak Boleh Minus");
      }else{
        $.ajax({
          url: site+"penyesuaian_point/create_action",
          type: "post",
          data : post
        })
        .done(function (data){
          no = data.split("|");
          if (no[0].trim()=="simpan") {
            showMsg('Informasi','Data penyesuaian Point <strong>'+no[1]+'</strong> berhasil disimpan');
            show_detail(no[1]);
          } else if(no[0].trim()=='edit') {
            showMsg('Informasi','Data penyesuaian Point <strong>'+no[1]+'</strong> berhasil diubah');
            show_detail(no[1]);
          } else {
            showMsg("Peringatan",data);
          }
          history.pushState(null, null, '<?php echo base_url() ?>penyesuaian_point');
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
    }
  }

  function cetak_struk() {
   PnANo = $("#detail input#PnANo").val();
   if (PnANo.trim()!="") {
    swal("Konfirmasi","Cetak "+PnANo+" pada kertas ukuran setengah halaman?",{
      buttons: {
        yes: {
          text: "Yes (1/2 Hlmn)",
          value: "setengah",
        },
        no: {
          text: "No (1 Hlmn)",
          value: "full",
        },
        cancel: "Batal",
      },
    }).then((val) => {
      if (val!=null) {
        PnANo = PnANo.replace('/','-');
        window.open('penyesuaian_point/pdf/'+PnANo+'/cek/'+val,'_blank');
      }
    });
  } else {
    showMsg("Peringatan","Silahkan pilih data dahulu");
  }

}
</script>
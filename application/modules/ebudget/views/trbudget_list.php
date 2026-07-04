<style type="text/css">
.swal-content {
  text-align: left;
}
</style>
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Setting E-Budget
    </h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo base_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active">E-Budget</li>
    </ol>
  </section>

  <section class="content" >
    <div class="action-container">
      <button id="btn_baru" onclick="baru()" class="btn btn-block btn-primary" >
        <i class="fa fa-plus-circle "></i>
      </button>
      <button disabled id="btn_edit" title="Edit" onclick="edit()" class="btn btn-block btn-success">
        <i class="fa fa-pencil-square-o "></i>
      </button> 
      <button disabled id="btn_hapus" title="Hapus" onclick="hapus()" class="btn btn-block btn-danger">
        <i class="fa fa-trash-o "></i>
      </button> 
      <div class="action-devider"></div>
      <div class="action-devider"></div>
      <button disabled id="btn_cetak" title="Cetak" onclick="cetak_struk()" class="btn btn-block btn-default">
        <i class="fa fa-print "></i>
      </button> 
      <div class="action-devider"></div>
      <div class="action-devider"></div>
      <button id="btn_simpan" onclick="simpan()" disabled id="btn_simpan" class="btn btn-block btn-success" title="Simpan Transaksi">
        <i class="fa fa-check "></i>
      </button>
      <button id="btn_batal"  onclick="batal()"  disabled title="Close" class="btn btn-block btn-danger">
        <i class="fa fa-close "></i>
      </button>
    </div>

    <div class="nav-tabs-custom isi-container" id="sj_tab">
      <ul class="nav nav-tabs">
        <li><a href="#detail" data-toggle="tab" aria-expanded="false"> Detail Budget</a></li>
        <li class="active"><a href="#daftar" data-toggle="tab" aria-expanded="false"> Daftar Budget</a></li>
      </ul>
      <div class="tab-content" style="padding:0">
        <div class="tab-pane" id="detail">
        </div>
        <!-- /.tab-pane -->
        <div class="tab-pane active" id="daftar">
          <div class="box box-primary">
            <div class="box-header form-horizontal">
              <div class="col-sm-offset-7 col-sm-2"> 
                <select class="form-control input-sm text-right" name="kolom" id="kolom">
                  <option value="a.bgtgl">Tanggal</option>
                  <option value="a.bgano">Budget #</option>
                  <option value="a.bgperoide">Periode</option>
                  <option value="a.bgket">Keterangan</option>
                </select>
              </div>
              <div class="col-sm-3">
                <div class="form-group">
                  <div class="input-group input-group-sm " >
                    <input type="text" placeholder="Search" class="form-control" name="q" id="keyword"> 
                    <div class="input-group-btn">
                      <button class="btn btn-danger" type="button" onclick="getData(0)">
                        <i class="fa fa-refresh"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-sm-6">
                <div class="form-group" style="padding-left: 5px;">
                  <label class="checkbox-inline"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                  <label class="checkbox-inline"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
                </div>
              </div>

              <div class="col-sm-offset-1 col-sm-2">
                <select class="form-control input-sm text-right" name="kode_field" id="kode_field">
                  <option value="a.acpkd">Kode Akun Perkiraan</option>
                  <option value="b.acpnm">Nama Akun Perkiraan</option>
                </select>
              </div>
              <div class="col-sm-3">
                <?php
                $p = "";
                if ($this->input->get('p')) {
                  $p = $this->input->get('p');
                }
                ?>
                <input type="text" value="<?php echo $p ?>" class="form-control input-sm" name="input2" id="input2" placeholder="Tekan Enter" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
              </div>
            </div>
          </div>

          <?php echo $this->ajax_pagination->create_script(); ?>
          <div class="box-body" id="tbl_data" style="padding-top: 0">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">Budget #</th>
                    <th class="text-center">Periode</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">Keterangan</th>
                    <th class="text-center">Total Budget</th>
                    <th class="text-center">Total Used</th>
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

<script type="text/javascript">
  $(document).ready(function() {
    <?php if ($act=="create" && $id_sct!=null) : ?>
      baru('<?php echo $id_sct ?>');
      <?php else : ?>
        show_detail("",false);
      <?php endif ?>
      getData(0);
    });

  function show_detail(bgano = "", tab = true) {
    if (tab) {
      ganti_tab("detail");
    }
    $('#btn_baru').removeAttr("disabled");
    $('#btn_edit').removeAttr("disabled");
    $('#btn_hapus').removeAttr("disabled");
    $('#btn_cetak').removeAttr("disabled");
    $('#btn_simpan').attr("disabled",true);
    $('#btn_batal').attr("disabled",true);
    $.ajax({
      url: site+"ebudget/read",
      type: "post",
      data: {'bgano':bgano}
    })
    .done(function (data){
      $("#detail").html(data);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function ganti_tab(tab) {
    $('.isi-container a[href="#'+tab+'"]').tab('show');
  }

  function baru(id = "") {
    if (<?php echo cek_akses('ebg-1')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      ganti_tab('detail');
      $('#btn_baru').attr("disabled",true);
      $('#btn_edit').attr("disabled",true);
      $('#btn_hapus').attr("disabled",true);
      $('#btn_cetak').attr("disabled",true);
      $('#btn_simpan').removeAttr("disabled");
      $('#btn_batal').removeAttr("disabled");
      if (id!="") {id = "/"+id}
        $.ajax({
          url: site+"ebudget/create"+id,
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
    if (<?php echo cek_akses('ebg-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      bgano = $("#detail input#bgano").val();
      if (bgano.trim()=="") {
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
          url: site+"ebudget/update",
          type: "post",
          data: {'bgano':bgano}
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

  function hapus(){
    if (<?php echo cek_akses('ebg-4')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      bgano = $("#detail input#bgano").val();
      if (bgano.trim()==""){
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        $('#modalHapus #hps_po').text(bgano);
        $('#modalHapus #btnhapus').val(bgano);
        $('#modalHapus').modal('show');
      }
    }
  }

  function do_hapus(bgano) {
    $.ajax({
      url: site+"ebudget/delete",
      type: "post",
      data: {'bgano':bgano}
    })
    .done(function (data){
      $('#modalHapus').modal('hide');
      if (data.trim()=="OK") {
        showMsg('Informasi','Data E-Budget <strong>'+bgano+'</strong> berhasil dihapus');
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

  function cetak_struk() {
    if (<?php echo cek_akses('ebg-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    } else {
      bgano = $("#detail input#bgano").val();
      if (bgano.trim()!="") {
        swal("Konfirmasi","Cetak "+bgano+" pada kertas ukuran setengah halaman?",{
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
            bgano = bgano.replace('/','_');
            window.open('ebudget/pdf/'+bgano+'/html/'+val,'_blank');
          }
        });
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }

  function batal() {
    show_detail();
  }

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

  function valid_tbl() {
    inp = $('#tbl_produk tbody>tr');
    vld = false;
    if (inp.length>0) {vld = true;}
    if (!vld) {
      showMsg("Peringatan","Silahkan Tambahkan Minimal 1 Akun Perkiraan");
    }
    return vld;
  }
  function simpan() {
    if(valid('#detail') && valid_tbl()){
      $('#btn_simpan').attr("disabled",true);
      form = $('#detail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
      $.ajax({
        url: site+"ebudget/create_action",
        type: "post",
        data : post,
        beforeSend: function(){
          $("#loading").show();
        },
        success: function(data) {
          batal();
          ex  = data.split("|");
          if (ex[0].trim()=="simpan") {
            showMsg('Informasi','Data Budget <strong>'+ex[1]+'</strong> berhasil disimpan',cetak_struk);
            show_detail(ex[1]);
          } else if(ex[0].trim()=='edit') {
            showMsg('Informasi','Data Budget <strong>'+ex[1]+'</strong> berhasil diubah',cetak_struk);
            show_detail(ex[1]);
          } else {
            showMsg("Peringatan",data);
          }
          history.pushState(null, null, '<?php echo base_url() ?>ebudget');
          $("#loading").hide();
        },
        error: function(jqXHR, exception)
        {
         $("#loading").hide();
         console.log(jqXHR.responseText);
       }
     });
    }
  }

</script>

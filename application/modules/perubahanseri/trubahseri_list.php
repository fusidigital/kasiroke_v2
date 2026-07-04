<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
     Perubahan Seri
   </h1>
   
   <ol class="breadcrumb">
    <li><a href=""><i class="fa fa-dashboard"></i> Home</a></li>
    <li><a href="<?php echo site_url('perubahanseri') ?>"> Perubahan seri</a></li>
  </ol>
</section>

<section class="content">
  <div class="action-container">
    <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-plus-circle "></i></button>
    <div class="action-devider"></div><div class="action-devider"></div>
    <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>
    <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
  </div>

  <div class="nav-tabs-custom isi-container">
    <ul class="nav nav-tabs" role="tablist">
      <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Perubahan Seri</a></li>
      <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar Perubahan Seri</a></li>
    </ul>

    <div class="tab-content" style="padding: 0">
      <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">
      </div>
      <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
        <div class="box box-primary">
          <div class="box-header form-horizontal">
            <div class="col-sm-offset-7 col-sm-2"> 
              <select class="form-control input-sm text-right" name="kolom" id="kolom">
                <option value="s.UsANo" >No. Transaksi</option>
                <option value="s.GdANo1" >Gudang 1</option>
                <option value="s.GdANo2" >Gudang 2</option>
                <option value="s.PdSeri1" >Seri 1</option>
                <option value="s.PdSeri2" >Seri 2</option>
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
                <div class="col-sm-offset-3 col-sm-3">
                 <select class="form-control input-sm text-right" name="kode_field" id="kode_field">
                  <option value="p.PdANo">Kode Produk</option>
                  <option value="p.PdNm">Nama Produk</option>
                  <option value="m.MrANo">Kode Merk</option>
                  <option value="m.MrNm">Nama Merk</option>
                </select>
              </div>
              <div class="col-sm-6">
                <?php
                $p = "";
                if ($this->input->get('p')) {
                  $p = $this->input->get('p');
                }
                ?>
                <input type="text" value="<?php echo $p ?>" class="form-control input-sm" name="kode" id="kode" onKeydown="Javascript: if (event.keyCode==13) getData(0);">
              </div>
            </div>
          </div>
          <div class="col-sm-6">
            <label class="checkbox-inline"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
            <label class="checkbox-inline"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
          </div>
        </div>

        <?php echo $this->ajax_pagination->create_script() ?>
        <div class="box-body" id="tbl_data" style="padding-top: 0">

          <div class="box-body table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Tanggal</th>
                  <th>Perubahan</th>
                  <th>Kode Produk</th>
                  <th>Nama Produk</th>
                  <th>Qty</th>
                  <th>Gudang Semula</th>
                  <th>Gudang Kemudian</th>
                  <th>Seri Semula</th>
                  <th>Seri Kemudian</th>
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
</section>
</div>

<div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus Transaksi</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus transaksi dengan nomor <strong><span id="hps_po"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="button" name="hapus" id="btnhapus" onclick="do_hapus($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  $(document).ready(function() {
    <?php if ($act=="create" && $id_sct!=null) : ?>
      baru('<?php echo $id_sct ?>');
      <?php else : ?>
        show_detail("",false);
      <?php endif ?>

      <?php if ($q!="" || $p!=""): ?>
        getData(0);
      <?php endif ?>
    });

  function show_detail(UsANo = "", tab = true) {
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
      url: site+"perubahanseri/read",
      type: "post",
      data: {'UsANo':UsANo}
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
    if (<?php echo cek_akses('ps-1')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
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
          url: site+"perubahanseri/create"+id,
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
    if (<?php echo cek_akses('ps-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      if ($("#btnstslock").val()=="Y") {
        showMsg("Peringatan","PO yang sudah di LOCK tidak dapat diubah/dihapus");
      } else {
        UsANo = $("#detail input#UsANo").val();
        if (UsANo.trim()=="") {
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
            url: site+"perubahanseri/update",
            type: "post",
            data: {'UsANo':UsANo}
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

  function cek_qtybm() {
    tr = $('#tbl_produk tbody>tr');
    vld = false;
    for (var i = 0; i < tr.length; i++) {
      qty = $($(tr[i]).find("td")[12]).text();
      if (qty>0) {
        vld = true;
        break;
      }
    }
    if (vld) {
      showMsg("Peringatan","PO sudah ada BM");
    }
    return vld;
  }

  function hapus(){
    UsANo = $("#detail input#UsANo").val();
    if (<?php echo cek_akses('ps-4')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      if (UsANo.trim()==""){
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        $('#modalHapus #hps_po').text(UsANo);
        $('#modalHapus #btnhapus').val(UsANo);
        $('#modalHapus').modal('show');
      }
    }
  }

  function do_hapus(UsANo) {
    $.ajax({
      url: site+"perubahanseri/delete",
      type: "post",
      data: {'UsANo':UsANo}
    })
    .done(function (data){
      $('#modalHapus').modal('hide');
      if (data.trim()=="OK") {
        showMsg('Informasi','Data Perubahan seri <strong>'+UsANo+'</strong> berhasil dihapus');
        show_detail();
      } else if(data.trim()=="notfound"){
        showMsg("Peringatan","Data tidak ditemukan");
        show_detail();
      } else if(data.trim()=="lock"){
        showMsg("Peringatan","Silahkan unlock terlebih dahulu karena PO yang sudah di LOCK tidak dapat diubah/dihapus");
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function cetak_po() {
    if (<?php echo cek_akses('ps-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      UsANo = $("#detail input#UsANo").val();
      if (UsANo.trim()!="") {
        swal("Konfirmasi","Cetak "+UsANo+" pada kertas ukuran setengah halaman?",{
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
            UsANo = UsANo.replace('/','-');
            cetak(site+"perubahanseri/pdf/"+UsANo+"/html/"+val);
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


  function simpan() {
    if(valid('#detail')){
      form = $('#detail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
      if ($('#gdkd1').val()==$('#gdkd2').val() && $('#PdSeri1').val()==$('#PdSeri2').val()) {
        showMsg("Peringatan","Gudang dan seri tidak boleh sama");
      }else{
        $.ajax({
          url: site+"perubahanseri/create_action",
          type: "post",
          data : post
        })
        .done(function (data){
          ex = data.split("|");
          if (ex[0].trim()=="simpan") {
            showMsg('Informasi','Data Perubahan seri <strong>'+ex[1]+'</strong> berhasil disimpan');
            show_detail(ex[1]);
          } else if(ex[0].trim()=='edit') {
            showMsg('Informasi','Data Perubahan seri <strong>'+ex[1]+'</strong> berhasil diubah');
            show_detail(ex[1]);
          } else {
            showMsg("Peringatan",data);
          }
          history.pushState(null, null, '<?php echo base_url() ?>perubahanseri');
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
    }
  }

</script>
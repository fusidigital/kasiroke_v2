<div class="content-wrapper">
  <section class="content-header">
    <h1>
      Transaksi Penyesuaian Stok
    </h1>

    <ol class="breadcrumb">
      <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="penyesuaian_stok">Penyesuaian stok</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-file "></i></button>
      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>
      <button type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o "></i></button>
      <div class="action-devider"></div>
      <button type="button" id="btn_cetak" class="btn btn-default btn-block" title="Cetak" onclick="cetak_po()" ><i class="fa fa-print "></i></button>
      <div class="action-devider"></div><div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Penyesuaian Stok</a></li>
        <li role="presentation" class="active"><a onclick="getData(0)" href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar Penyesuaian Stok</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">
        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <div class="box box-primary">
            <div class="box-header form-horizontal">
              <div class="col-sm-offset-7 col-sm-2"> 
                <select class="form-control input-sm text-right" name="kolom" id="kolom">
                  <option value="a.PyANo" >#Penyesuaian</option>
                  <option value="a.PyTgl" >Tanggal</option>
                  <option value="c.GdKd" >Gudang</option>
                  <option value="c.GdNm" >Nama Gudang</option>
                  <option value="a.PyKet" >Keterangan</option>
                </select>
              </div>
              <?php 
              $q = "";
              $p = "";
              if ($this->input->get('q')) {
                $q = $this->input->get('q');
                $q = str_replace_first("_","/",$q);
              }
              if ($this->input->get('p')) {
                $p = $this->input->get('p');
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
                  <label class="control-label col-sm-6 ">.</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="select1" id="select1" onchange="getData(0)">
                      <option></option>
                      <option value="Y">YA</option>
                      <option value="N">Tidak</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-3">
                   <select class="form-control input-sm text-right" name="kode_field" id="kode_field" onchange="getData(0)">
                    <option value="f.PdANo">Kode Produk</option>
                    <option value="f.PdNm">Nama Produk</option>
                    <option value="g.MrANo">Kode Merk</option>
                    <option value="g.MrNm">Nama Merk</option>
                  </select>
                </div>
                <div class="col-sm-6">
                  <input type="text" class="form-control input-sm" name="input2" id="input2" onKeydown="Javascript: if (event.keyCode==13) getData(0);" value="<?php echo $p ?>"> 
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="col-sm-3">
                <select class="form-control input-sm text-right" name="kolom_order" id="kolom_order">
                  <option value="a.PyTgl" selected>Tanggal</option>
                  <option value="c.GdKd" >Gudang</option>
                  <option value="c.GdNm" >Nama Gudang</option>
                </select>
              </div>
              <label class="checkbox-inline"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
              <label class="checkbox-inline"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
            </div>
          </div>

          <?php echo $this->ajax_pagination->create_script() ?>
          <div class="box-body" id="tbl_data" style="padding-top: 0">
            <div class="table-responsive" >
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th width="20px">No</th>
                    <th>Tanggal</th>
                    <th>Penyesuaian</th>
                    <th>Gudang</th>
                    <th>Nama Gudang</th>
                    <th>Keterangan</th>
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

<div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus PO</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus Penyesuaian Stok <strong><span id="hps_po"></span></strong>?</p>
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
        getData(0);
    });

  function show_detail(PyANo = "", tab = true) {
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
      url: site+"penyesuaian_stok/read",
      type: "post",
      data: {'PyANo':PyANo}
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
    if (<?php echo cek_akses('pus-1')?"1":"0"; ?>==0) {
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
          url: site+"penyesuaian_stok/create"+id,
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
    if (<?php echo cek_akses('pus-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      if ($("#btnstslock").val()=="Y") {
        showMsg("Peringatan","PO yang sudah di LOCK tidak dapat diubah/dihapus");
      } else {
        PyANo = $("#detail input#PyANo").val();
        if (PyANo.trim()=="") {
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
            url: site+"penyesuaian_stok/update",
            type: "post",
            data: {'PyANo':PyANo}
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
    PyANo = $("#detail input#PyANo").val();
    if (<?php echo cek_akses('pus-4')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    } else {
      PyANo = $("#detail input#PyANo").val();
      if (PyANo.trim()=="") {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        $('#modalHapus #hps_po').text(PyANo);
        $('#modalHapus #btnhapus').val(PyANo);
        $('#modalHapus').modal('show');
      }
    }
  }

  function do_hapus(PyANo) {
    $.ajax({
      url: site+"penyesuaian_stok/delete",
      type: "post",
      data: {'PyANo':PyANo}
    })
    .done(function (data){
      $('#modalHapus').modal('hide');
      if (data.trim()=="OK") {
        showMsg('Informasi','Data Penyesuaian Stok <strong>'+PyANo+'</strong> berhasil dihapus');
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

  function lock(){
    if (<?php echo cek_akses('pus-3')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      PyANo = $("#detail input#PyANo").val();
      if (PyANo.trim()==""){
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        $('#modalLock #lo_po').text(PyANo);
        $('#modalLock #btnlock').val(PyANo);
        $('#modalLock #btnunlock').val(PyANo);
        if ($("#btnstslock").val()=="Y") {
          $('#modalLock #btnlock').hide();
          $('#modalLock #btnunlock').show();
        } else {
          $('#modalLock #btnlock').show();
          $('#modalLock #btnunlock').hide();
        }
        $('#modalLock').modal('show');
      }
    }
  }

  function do_lock(PyANo) {
    $.ajax({
      url: site+"penyesuaian_stok/lock",
      type: "post",
      data: {'PyANo':PyANo}
    })
    .done(function (data){
      $('#modalLock').modal('hide');
      if (data.trim()=="lock") {
        showMsg('Informasi','Data Penyesuaian Stok <strong>'+PyANo+'</strong> berhasil dilock');
        show_detail(PyANo);
        $('#btn_lock').html('<i class="fa fa-lock "></i>');
      } if (data.trim()=="unlock") {
        showMsg('Informasi','Data Penyesuaian Stok <strong>'+PyANo+'</strong> berhasil diunlock');
        show_detail(PyANo);
        $('#btn_lock').html('<i class="fa fa-unlock-alt "></i>');
      } else if(data.trim()=="notfound"){
        showMsg("Peringatan","Data tidak ditemukan");
        show_detail(PyANo);
      } 
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    }); 
  }

  function cetak_po() {
    if (<?php echo cek_akses('pus-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      PyANo = $("#detail input#PyANo").val();
      if (PyANo.trim()!="") {
        swal("Konfirmasi","Cetak "+PyANo+" pada kertas ukuran setengah halaman?",{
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
            PyANo = PyANo.replace('/','_');
            cetak(site+"penyesuaian_stok/pdf/"+PyANo+"/html/"+val);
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

  function valid_tblpo() {
    inp = $('#tbl_produk tbody>tr');
    vld = false;
    if (inp.length>0) {vld = true;}
    if (!vld) {
      showMsg("Peringatan","Silahkan tambahkan produk");
    }
    return vld;
  }

  function simpan() {
    if(valid('#detail') && valid_tblpo()){
      form = $('#detail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
      console.log(post);
      $.ajax({
        url: site+"penyesuaian_stok/create_action",
        type: "post",
        data : post
      })
      .done(function (data){
        $('#btn_simpan').attr("disabled",true);
        ex = data.split("|");
        if (ex[0].trim()=="simpan") {
          showMsg('Informasi','Data Penyesuaian Stok <strong>'+ex[1]+'</strong> berhasil disimpan');
          show_detail(ex[1]);
        } else if(ex[0].trim()=='edit') {
          showMsg('Informasi','Data Penyesuaian Stok <strong>'+ex[1]+'</strong> berhasil diubah');
          show_detail(ex[1]);
        } else {
          showMsg("Peringatan",data);
        }
        history.pushState(null, null, '<?php echo base_url() ?>penyesuaian_stok');
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }


</script>

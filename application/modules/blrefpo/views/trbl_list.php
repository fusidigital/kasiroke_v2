<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      PURCHASE ORDER Ref Performa PO
    </h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active">Data BL</li>
    </ol>
  </section>

  <section class="content">
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-plus-circle fa-2x"></i></button>
      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil fa-2x"></i></button>
      <?php if (cek_akses("fpbl")): ?>
        <button type="button" id="btn_edit_faktur" class="btn btn-default btn-block" title="Ubah Data Faktur" onclick="edit_faktur()"><i class="fa fa-pencil-square-o fa-2x"></i></button>
      <?php endif ?>
      <button type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o fa-2x"></i></button>
      <div class="action-devider"></div>
      <a disabled="true" onclick="javascript:window.open('<?php echo site_url("blrefpo/pdf") ?>/'+$('#detail #BLANo').val().replace('/','-')+'/cek','_blank');" id="btn_cetak" title="Cetak Struk" class="btn btn-default btn-block">
        <i class="fa fa-print fa-2x"></i>
      </a>
      <div class="action-devider"></div><div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check fa-2x"></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times fa-2x"></i></button>
    </div>
    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail BL ref PO</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar BL ref PO</a></li>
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
                      <option value="a.BLANo">Referensi #</option>
                      <option value="a.BLTgl">Tanggal</option>
                      <option value="d.SpANo">Kode Supplier</option>
                      <option value="d.SpNm">Nama Supplier</option>
                      <option value="a.BLInvoice">No Invoice</option>
                      <option value="a.BLKet">Keterangan</option>
                      <option value="b.DBLFaktur">No Faktur</option>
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
                      $p = "";
                      if ($this->input->get('p')) {
                        $p = $this->input->get('p');
                      }
                      ?>
                      <input type="text" placeholder="Tekan Enter" class="form-control" name="q" value="<?php echo $q ?>" id="keyword" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-6 control-label">Jenis Referensi :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="select1" disabled id="select1" onchange="getData(0)">
                      <option value="P">PO/Purchase Order</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Status KB/Kontra Bon :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="bl" id="bl" onchange="getData(0)">
                      <option value=""></option>
                      <option value="SUDAH KB">Sudah KB</option>
                      <option value="BELUM KB">Belum KB</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-3">
                   <select class="form-control input-sm text-right" name="kode_field_sup" id="kode_field_sup">
                    <option value="d.SpANo">Kode Supplier</option>
                    <option value="e.SpNm">Nama Supplier</option>
                  </select>
                </div>
                <div class="col-sm-6">
                  <input type="text" class="form-control input-sm" name="kode" id="kode" placeholder="Tekan Enter" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
                </div>
              </div>
            </div>

            <div class="col-sm-6">
              <div class="form-group">
                <div class="col-sm-10">
                  <label class="checkbox-inline"><input type="checkbox" name="ckdesc" checked> Descending</label>
                  <label class="checkbox-inline"><input type="checkbox" name="cklimit" checked> Maks. 20 data</label>
                </div>
              </div>
            </div>

            <div class="col-sm-6">
              <div class="form-group">
                <div class="col-sm-offset-3 col-sm-3">
                 <select class="form-control input-sm text-right" name="kode_field" id="kode_field">
                  <option value="d.PdANo">Kode Produk</option>
                  <option value="e.PdNm">Nama Produk</option>
                  <option value="e.MrANo">Kode Merk</option>
                  <option value="f.MrNm">Nama Merk</option>
                </select>
              </div>
              <div class="col-sm-6">
                <input type="text" value="<?php echo $p ?>" class="form-control input-sm" name="input2" id="input2" placeholder="Tekan Enter" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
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
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus PO</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus PO dengan nomor <strong><span id="hps_do"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="submit" name="hapus" id="btnhapus" value="" class="btn btn-danger" onclick="do_hapus($(this).val())"><i class="fa fa-trash-o"></i> Hapus</button>
        </p>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  var site = "<?php echo site_url();?>";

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

  $(document).ready(function(){
        if(window.location.hash=="#per"){
          $('#select2 option[value=P]').attr('selected','selected');
          getData(0);
        }else{
          getData(0);
        }
      })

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
    } 
    return is_valid;
  }

  function ganti_tab(tab) {
    $('.isi-container a[href="#'+tab+'"]').tab('show');
  }

  function show_detail(BLANo = "", tab = true) {
    if (tab) {
      ganti_tab("detail");
    }
    $('#btn_baru').removeAttr("disabled");
    $('#btn_edit').removeAttr("disabled");
    $('#btn_edit_faktur').removeAttr("disabled");
    $('#btn_hapus').removeAttr("disabled");
    $('#btn_cetak').removeAttr("disabled");
    $('#btn_simpan').attr("disabled",true);
    $('#btn_batal').attr("disabled",true);
    $.ajax({
      url: site+"blrefpo/read",
      type: "post",
      data: {'BLANo':BLANo}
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
    if (<?php echo cek_akses('blpo-1')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      ganti_tab('detail');
      $('#btn_baru').attr("disabled",true);
      $('#btn_edit').attr("disabled",true);
      $('#btn_hapus').attr("disabled",true);
      $('#btn_edit_faktur').attr("disabled",true);
      $('#btn_cetak').attr("disabled",true);
      $('#btn_simpan').removeAttr("disabled");
      $('#btn_batal').removeAttr("disabled");
      if (id!="") {id = "/"+id}
        $.ajax({
          url: site+"blrefpo/create"+id,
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

  function edit_faktur() {
    if (<?php echo cek_akses('fpbl')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    } else{
      BLANo = $("#detail input#BLANo").val();
      if (BLANo.trim()=="") {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      } else {
        ganti_tab('detail');
        $('#btn_baru').attr("disabled",true);
        $('#btn_edit').attr("disabled",true);
        $('#btn_edit_faktur').attr("disabled",true);
        $('#btn_hapus').attr("disabled",true);
        $('#btn_cetak').attr("disabled",true);
        $('#btn_simpan').removeAttr("disabled");
        $('#btn_batal').removeAttr("disabled");
        $.ajax({
          url: site+"blrefpo/update_faktur",
          type: "post",
          data: {'BLANo':BLANo}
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

  function edit() {
    if (<?php echo cek_akses('blpo-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      if ($('#sts_kb').val()!="") {
        showMsg("Peringatan","BL Sudah Ada Kontrabon, Tidak bisa di Edit/Hapus");
      }else{

        BLANo = $("#detail input#BLANo").val();
        if (BLANo.trim()=="") {
          showMsg("Peringatan","Silahkan pilih data dahulu");
        } else {
          ganti_tab('detail');
          $('#btn_baru').attr("disabled",true);
          $('#btn_edit').attr("disabled",true);
          $('#btn_hapus').attr("disabled",true);
          $('#btn_edit_faktur').attr("disabled",true);
          $('#btn_cetak').attr("disabled",true);
          $('#btn_simpan').removeAttr("disabled");
          $('#btn_batal').removeAttr("disabled");
          $.ajax({
            url: site+"blrefpo/update",
            type: "post",
            data: {'BLANo':BLANo}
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
    if (<?php echo cek_akses('blpo-4')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      if ($('#sts_kb').val()!="") {
        showMsg("Peringatan","BL Sudah Ada Kontrabon, Tidak bisa di Edit/Hapus");
      }else{
        BLANo = $("#detail input#BLANo").val();
        if (BLANo.trim()==""){
          showMsg("Peringatan","Silahkan pilih data dahulu");
        } else {
          $('#modalHapus #hps_do').text(BLANo);
          $('#modalHapus #btnhapus').val(BLANo);
          $('#modalHapus').modal('show');
        }
      }
    }
  }

  function do_hapus(BLANo) {
    $.ajax({
      url: site+"blrefpo/delete",
      type: "post",
      data: {'BLANo':BLANo}
    })
    .done(function (data){
      $('#modalHapus').modal('hide');
      if (data.trim()=="OK") {
        showMsg('Informasi','Data DO <strong>'+BLANo+'</strong> berhasil dihapus');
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
    BLANo = $("#detail input#BLANo").val();
    if (BLANo.trim()!="") {
      swal("Konfirmasi","Cetak "+BLANo+" pada kertas ukuran setengah halaman?",{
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
         window.open('<?php echo site_url("blrefpo/pdf") ?>/'+$('#detail #BLANo').val().replace('/','-')+'/cek','_blank');
       }
     });

    } else {
      showMsg("Peringatan","Silahkan pilih data dahulu");
    }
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
        url: site+"blrefpo/create_action",
        type: "post",
        data : post
      })
      .done(function (data){
        if (data.trim()=="simpan") {
          showMsg('Informasi','Data BL ref PO <strong>'+post.BLANo+'</strong> berhasil disimpan');
          show_detail(post.BLANo);
        } else if(data.trim()=='sama') {
          showMsg('Peringatan','Data BL ref PO Sudah Pernah Dibuat');
        } else if(data.trim()=='edit') {
          showMsg('Informasi','Data BL ref PO <strong>'+post.BLANo+'</strong> berhasil diubah');
          show_detail(post.BLANo);
        } else {
          showMsg("Peringatan",data);
        }
        history.pushState(null, null, '<?php echo base_url() ?>blrefpo');
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }
</script>
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Transaksi BK / Barang Keluar Ref. RB
    </h1>

    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"><a>Data BK Ref. RB</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-plus-circle fa-2x"></i></button>
      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil fa-2x"></i></button>
      <button type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o fa-2x"></i></button>
      <div class="action-devider"></div>
      <button type="button" id="btn_lock" class="btn btn-info btn-block" title="Cetak" onclick="cetak_nota()"><i class="fa fa-print fa-2x"></i></button>
      <div class="action-devider"></div><div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check fa-2x"></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times fa-2x"></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail BK Ref. RB</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar BK Ref. RB</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">

        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <div class="box box-primary">
            <div class="box-header form-horizontal">
              <div class="col-sm-6">
              </div>
              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <div class="col-sm-4">
                    <select class="form-control input-sm" name="kolom" id="kolom">
                      <option value="a.BKANo">BK #</option>
                      <option value="a.BKTgl">Tanggal</option>
                      <option value="a.GdANo">Gudang</option>
                      <option value="a.BKKet">Keterangan</option>
                      <option value="c.SpANo">Kode Supplier</option>
                      <option value="c.SpNm">Nama Supplier</option>
                    </select>
                  </div>
                  <div class="col-sm-8">
                   <?php 
                   $q = "";
                   if ($this->input->get('q')) {
                    $q = $this->input->get('q');
                    $q = str_replace_first("_","/",$q);
                  }
                  ?>
                  <div class="input-group input-group-sm " >
                    <input type="text" placeholder="Pencarian" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword" value="<?php echo $q; ?>"> 
                    <div class="input-group-btn">
                      <button class="btn btn-danger" type="button" onclick="getData(0)">Search</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-sm-offset-6 col-sm-6">
              <div class="form-group">
                <label class="control-label col-sm-6 ">Status KB/Kontra Bon :</label>
                <div class="col-sm-6">
                  <select class="form-control input-sm" name="kb" id="kb" onchange="getData(0)">
                    <option value=""></option>
                    <option value="SUDAH KB">Sudah KB</option>
                    <option value="BELUM KB">Belum KB</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="col-sm-6">
              <div class="input-group">
                <select class="form-control input-sm" name="kolom_order" id="kolom_order">
                  <option value="" selected="">No</option>
                  <option value="a.BKTgl">Tanggal</option>
                  <option value="a.BKANo">BK #</option>
                  <option value="d.GdKd">Gudang</option>
                  <option value="a.BKKet">Keterangan</option>
                  <option value="c.SpANo">Kode Supplier</option>
                  <option value="c.SpNm">Nama Supplier</option>
                  <option value="total">Total</option>
                </select>
                <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">
                  <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                  <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 10 Data</label>
                </span>
              </div>
            </div>
          </div>

          <?php echo $this->ajax_pagination->create_script(); ?>
          <div class="box-body" id="tbl_data">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">BK #</th>
                    <th class="text-center">Gudang</th>
                    <th class="text-center">Keterangan</th>
                    <th class="text-center">Kode Supplier</th>
                    <th class="text-center">Nama Supplier</th>
                    <th class="text-center">Total</th>
                  </tr>
                </thead>
                <tbody>

                </tbody>
              </table>
            </div>
          </div>
          <div class="box-footer">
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
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus BK</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus BK dengan nomor <strong><span id="hps_do"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="submit" name="hapus" id="btnhapus" value="" class="btn btn-danger" onclick="hapus_ok($(this).val())"><i class="fa fa-trash-o"></i> Hapus</button>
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

  function show_detail(BKANo = "", tab = true) {
    if (tab) {
      ganti_tab("detail");
    }
    $("#btn_new").attr("disabled", false);
    $("#btn_edit").attr("disabled", false);
    $("#btn_hapus").attr("disabled", false);
    $("#btn_cetak").attr("disabled", false);
    $("#btn_simpan").attr("disabled", true);
    $("#btn_close").attr("disabled", true);

    $.ajax({
      url: site+"bkrefrb/read",
      type: "post",
      data: {'BKANo':BKANo}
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
    if (<?php echo cek_akses('bk-1')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      ganti_tab('detail');
      $("#btn_new").attr("disabled", true);
      $("#btn_edit").attr("disabled", true);
      $("#btn_hapus").attr("disabled", true);
      $("#btn_cetak").attr("disabled", true);
      $("#btn_simpan").attr("disabled", false);
      $("#btn_close").attr("disabled", false);
      if (id!="") {id = "/"+id}

        $.ajax({
          url: site+"bkrefrb/create"+id,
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
    var tgl = $("#detail input#tgl").val();
    if (cek_lock(tgl)=="0") {
      showMsg("Peringatan","Periode Sudah Di Kunci");
    }else{

      if (<?php echo cek_akses('bk-2')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{

        BKANo = $("#detail input#BKANo").val();
        if (BKANo.trim()=="") {
          showMsg("Peringatan","Silahkan pilih data dahulu");
        }else{
          $.ajax({
            url: site+"bkrefrb/update",
            type: "post",
            data: {'BKANo':BKANo}
          })
          .done(function (data){
            if (data.trim()!="notfound") {
              $("#detail").html(data);
              ganti_tab('detail');
              $("#btn_new").attr("disabled", true);
              $("#btn_edit").attr("disabled", true);
              $("#btn_hapus").attr("disabled", true);
              $("#btn_cetak").attr("disabled", true);
              $("#btn_simpan").attr("disabled", false);
              $("#btn_close").attr("disabled", false);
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

  function batal() {
    show_detail();
  }

  function hapus(){
    var tgl = $("#detail input#tgl").val();
    if (cek_lock(tgl)=="0") {
      showMsg("Peringatan","Periode Sudah Di Kunci");
    }else{
      if (<?php echo cek_akses('bk-4')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{

        BKANo = $("#detail input#BKANo").val();
        if (BKANo.trim()==""){
          showMsg("Peringatan","Silahkan pilih data dahulu");
        } else {
          $('#modalHapus #hps_id').text(BKANo);
          $('#modalHapus #btnhapus').val(BKANo);
          $('#modalHapus').modal('show');
        }
      }
    }
  }

  function hapus_ok(BKANo) {
    $.ajax({
      url: site+"bkrefrb/delete",
      type: "post",
      data: {'BKANo':BKANo}
    })
    .done(function (data){
      $('#modalHapus').modal('hide');
      if (data.trim()=="ok") {
        showMsg('Informasi','Surat Jalan <strong>'+BKANo+'</strong> berhasil dihapus');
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

  function cetak_nota() {
    if (<?php echo cek_akses('bk-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{

      BKANo = $("#detail input#BKANo").val();
      if (BKANo.trim()!="") {
        BKANo = BKANo.replace('/','_');
        cetak(site+"bkrefrb/pdf/"+BKANo+"/cek");
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }
  }

  function valid_tblbk() {
    inp = $('#tbl_produk tbody>tr input[type=number]');
    vld = false;
    for (var i = 0; i < inp.length; i++) {
      if(parseFloat($(inp[i]).val())>0){
        vld = true;
        break;
      }
    }
    if (!vld) {
      showMsg("Peringatan","Silahkan isi quantity barang yang di BK.");
    }
    return vld;
  }

  function valid_qtybk() {
    vld = true;
    inqty = $("#detail #tbl_produk input[type='number']");
    for (var i = 0; i < inqty.length; i++) {
      $(inqty[i]).removeClass("has-error");
      if(parseFloat($(inqty[i]).val()) > parseFloat($(inqty[i]).attr("max")) || parseFloat($(inqty[i]).val()) == 0){
        call = function() {
          $(inqty[i]).addClass("has-error");
          $(inqty[i]).focus();
        };
        showMsg("Peringatan","QTY BK melebihi QTY Retur",call);
        vld = false;
        break;
      }
    }
    return vld;
  }

  function simpan() {
    if(valid('#detail') && valid_qtybk() && valid_tblbk()){
      form = $('#detail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
      $.ajax({
        url: site+"bkrefrb/create_action",
        type: "post",
        data : post
      })
      .done(function (data){
        dt = data.split("|");
        if (dt[0].trim()=="simpan") {
          showMsg('Informasi','BK <strong>'+dt[1]+'</strong> berhasil disimpan');
          $("#btn_simpan").attr("disabled", true);
          show_detail(dt[1]);
        } else if(dt[0].trim()=='edit') {
          showMsg('Informasi','BK <strong>'+dt[1]+'</strong> berhasil diubah');
          $("#btn_simpan").attr("disabled", true);
          show_detail(dt[1]);
        } else {
          showMsg("Peringatan",data);
        }
        history.pushState(null, null, '<?php echo base_url() ?>bkrefrb');
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }

</script>
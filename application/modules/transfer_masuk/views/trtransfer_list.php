<div class="modal fade bs-example-modal-xs" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-xs" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus Transfer Masuk</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus Transfer Masuk dengan nomor <strong><span id="hps_id"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button id="btnhapus" value="" onclick="hapus_transfer_masuk($(this).val())" class="btn btn-danger">
            <i class="fa fa-trash-o"></i> Hapus</button>
          </p>
        </div>
      </div>
    </div>
  </div>

  <div class="content-wrapper" style="background: #dde2e2;">
    <section class="content-header">
      <h1>Transaksi Transfer Masuk </h1>
      <ol class="breadcrumb">
        <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="Transfer_masuk">Data Transfer masuk</a></li>
      </ol>
    </section>
    <section class="content" style="padding-top: 0; margin-top: -30px;">
      <div class="action-container">
        <button id="btn_new" onclick="baru()" class="btn btn-block btn-primary" >
          <i class="fa fa-plus-circle "></i>
        </button>
        <button disabled id="btn_edit" title="Edit" onclick="edit()" class="btn btn-block btn-success">
          <i class="fa fa-pencil-square-o "></i>
        </button> 
        <button disabled id="btn_hapus" title="Hapus" onclick="hapus()" class="btn btn-block btn-danger">
          <i class="fa fa-trash-o "></i>
        </button> 
        <div class="action-devider"></div>
        <button type="button" id="btn_lock" class="btn btn-info btn-block" title="Lock / Unlock" onclick="lock()"><i class="fa fa-lock "></i></button>
        <div class="action-devider"></div><div class="action-devider"></div>
        <button disabled id="btn_cetak" title="Cetak" onclick="cetak_struk()" class="btn btn-block btn-default">
          <i class="fa fa-print "></i>
        </button> 
        <div class="action-devider"></div><div class="action-devider"></div>
        <button id="btn_simpan" onclick="simpan()" disabled id="btn_simpan" class="btn btn-block btn-success" title="Simpan Transaksi">
          <i class="fa fa-check "></i>
        </button>
        <button id="btn_close"  onclick="batal()"  disabled title="Close" class="btn btn-block btn-danger">
          <i class="fa fa-close "></i>
        </button>
      </div>

      <div class="nav-tabs-custom isi-container" id="tm_tab">
        <ul class="nav nav-tabs">
          <li><a href="#tdetail" data-toggle="tab" aria-expanded="false"> Detail Transfer Masuk</a></li>
          <li class="active"><a href="#tdaftar" data-toggle="tab" aria-expanded="false"> Daftar Transfer Masuk</a></li>
        </ul>
        <div class="tab-content" style="padding:0">
          <!-- /.tab-pane -->
          <div class="tab-pane active" id="tdaftar">
            <div class="box box-primary">
              <div class="box-header form-horizontal">
                <div class="col-sm-6">
                </div>
                <div class="col-sm-offset-6 col-sm-6">
                  <div class="form-group">
                    <div class="col-sm-3">
                      <select class="form-control input-sm" name="kolom" id="kolom">
                        <option value="t.TfANo">No. Transfer</option>
                        <option value="t.TfRp">Nominal Rp</option>
                        <option value="t.TfUsed">Digunakan Rp</option>
                        <option value="t.TfTgl">Tanggal</option>
                        <option value="t.BnANo">Kode Bank</option>
                        <option value="t.TfNmBank">Rekening Bank</option>
                        <option value="b.BnRek">No. Rekening</option>
                        <option value="b.BnKd">Bank Rekanan</option>
                        <option value="t.TfKet">Keterangan</option>
                        <option value="t.TfLock">Locked</option>
                      </select>
                    </div>
                    <div class="col-sm-9">
                      <div class="input-group input-group-sm " >
                        <?php 
                        $q = isset($_GET['q'])?$_GET['q']:'';
                        ?>
                        <input type="text" placeholder="Pencarian" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword" value="<?php echo $q; ?>"> 
                        <div class="input-group-btn">
                          <button class="btn btn-danger" type="button" onclick="getData(0)">Search</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-sm-offset-6">
                  <div class="form-group">
                    <div class="col-sm-3">
                      <label>Sisa Nominal</label>
                    </div>
                    <div class="col-sm-9">
                      <select class="form-control input-sm" name="select1" id="select1" onchange="getData(0)">
                        <option value=""> Pilih</option>
                        <option value="(t.TfRp - t.TfUsed) > 0"> > 0</option>
                        <option value="(t.TfRp - t.TfUsed) = 0"> = 0</option>
                        <option value="(t.TfRp - t.TfUsed) >0 AND (t.TfRp - t.TfUsed)<=5000"> 0.1 - 5000</option>
                      </select>          
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="col-sm-3">
                      <label>Kode/Nama bank</label>
                    </div>
                    <div class="col-sm-9">
                      <input class="form-control input-sm" type="text" name="kode" id="kode" onKeydown="Javascript: if (event.keyCode==13) getData(0);">
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <label class="checkbox-inline"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                  <label class="checkbox-inline"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
                </div>
              </div>

              <?php echo $pagination; ?>
              <div class="box-body" id="tbl_data">
                <div class="table-responsive" >
                  <table class="table table-bordered table-responsive">
                    <thead>
                      <tr>
                        <th data="t.TfANo">No</th>
                        <th data="t.TfANo">Transfer</th>
                        <th data="t.TfRp">Nominal Rp</th>
                        <th data="t.TfUsed">Digunakan Rp</th>
                        <th data="t.TfTgl">Tanggal</th>
                        <th data="b.BnANo">Kode Bank</th>
                        <th data="b.Bnkd">Rekening Bank</th>
                        <th data="b.BnRek">No. Rekening</th>
                        <th data="t.TfNmBank">Bank Rekanan</th>
                        <th data="t.TfKet">Keterangan</th>
                        <th data="t.TfLock">Locked</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
          <!-- tabs detail -->
          <div class="tab-pane" id="tdetail">

          </div>
        </div>
      </div>
    </section>
  </div>

  <div class="modal fade bs-example-modal-sm" id="modalLock" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Konfirmasi Lock</h4>
        </div>
        <div class="modal-body">
          <p>Yakin mengunci(lock) / buka kunci (unlock) Transfer dengan nomor <strong><span id="lo_po"></span></strong>?</p>
          <p class="text-right">
            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
            <button type="button" name="lock" id="btnlock" value="" onclick="lock_ok($(this).val())" class="btn btn-danger"><i class="fa fa-lock"></i> Lock</button>
            <button type="button" name="unlock" style="display: none;" id="btnunlock" value="" onclick="lock_ok($(this).val())" class="btn btn-success"><i class="fa fa-unlock-alt"></i> Unlock</button>
          </p>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade bs-example-modal-lg" id="modaljmtm" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Konfirmasi Create JMTM Otomasis</h4>
        </div>
        <div class="modal-body">
          <div class="col-sm-4">
            <div class="form-group">
              <label class="control-label">No Transfer :</label>
              <input type="text" class="form-control" name="no_trfm" id="no_trfm" value="" readonly>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="form-group">
              <label class="control-label">No Voucher :</label>
              <input type="text" class="form-control required" name="no_vouc" id="no_vouc" value="">
            </div>
          </div>
          <div class="col-sm-4">
            <div class="form-group">
              <label class="control-label">Tanggal :</label>
              <input type="text" class="form-control date date2 required" name="jmtm_tgl" id="jmtm_tgl" value="">
            </div>
          </div>
          <div class="form-group">
            <label class="control-label">Keterangan :</label>
            <textarea class="form-control required" name="jmtmket" id="jmtmket" rows="3"></textarea>
          </div>
          <table class="table table-bordered" id="jmtm_tbl">
            <thead>
              <tr>
                <th>No.</th>
                <th>Kode Akun</th>
                <th>Nama Akun Per.</th>
                <th>Dept.</th>
                <th>Nama Dept.</th>
                <th>Debet</th>
                <th>Kredit</th>
              </tr>
            </thead>
            <tbody>
              
            </tbody>
          </table>
          <p class="text-right">
            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
            <button type="button" name="simpan_jmtm" id="simpan_jmtm" onclick="create_jmtm_ok()" class="btn btn-success"><i class="fa fa-check"></i> Create JMTM</button>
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
        $(window).keydown(function(e){
          var keyCode = e.keyCode || e.which;
          if (keyCode === 13) { 
            if($(e.target).context.localName != "textarea" && $(e.target).context.localName!="button"){
              e.preventDefault();
              return false;
            }
          }
        });
      });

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

    function show_detail(TfANo = "", tab = true) {
      if (tab) {
        ganti_tab("tdetail");
      }
      $("#btn_new").attr("disabled", false);
      $("#btn_edit").attr("disabled", false);
      $("#btn_hapus").attr("disabled", false);
      $("#btn_cetak").attr("disabled", false);
      $("#btn_simpan").attr("disabled", true);
      $("#btn_close").attr("disabled", true);

      $.ajax({
        url: site+"transfer_masuk/read",
        type: "post",
        data: {'TfANo':TfANo}
      })
      .done(function (data){
        $("#tdetail").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }

    function baru(id = "") {
      if (<?php echo cek_akses('tm-1')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        ganti_tab('tdetail');
        $("#btn_new").attr("disabled", true);
        $("#btn_edit").attr("disabled", true);
        $("#btn_hapus").attr("disabled", true);
        $("#btn_cetak").attr("disabled", true);
        $("#btn_simpan").attr("disabled", false);
        $("#btn_close").attr("disabled", false);
        if (id!="") {id = "/"+id}

          $.ajax({
            url: site+"transfer_masuk/create"+id,
            type: "post"
          })
        .done(function (data){
          $("#tdetail").html(data);
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
    }

    function edit() {
      if (<?php echo cek_akses('tm-2')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        used = $("#tdetail input#totkredit").val();
        TfANo = $("#tdetail input#TfANo").val();
        if (TfANo.trim()=="") {
          showMsg("Peringatan","Silahkan pilih data dahulu");
        } else {
          if (used!="0") {
            showMsg("Peringatan", TfANo+" Tidak Dapat Dirubah, Sudah Digunakan Untuk Pembayaran");
          }else{
            ganti_tab('tdetail');
            $("#btn_new").attr("disabled", true);
            $("#btn_edit").attr("disabled", true);
            $("#btn_hapus").attr("disabled", true);
            $("#btn_cetak").attr("disabled", true);
            $("#btn_simpan").attr("disabled", false);
            $("#btn_close").attr("disabled", false);
            $.ajax({
              url: site+"transfer_masuk/update",
              type: "post",
              data: {'TfANo':TfANo}
            })
            .done(function (data){
              if (data.trim()!="notfound") {
                $("#tdetail").html(data);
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
      if (<?php echo cek_akses('tm-4')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        used = $("#tdetail input#totkredit").val();
        TfANo = $("#tdetail input#TfANo").val();
        if (TfANo.trim()==""){
          showMsg("Peringatan","Silahkan pilih data dahulu");
        } else {
          if (used!="0") {
            showMsg("Peringatan", TfANo+" Tidak Dapat Dirubah, Sudah Digunakan Untuk Pembayaran");
          }else{
            $('#modalHapus #hps_id').text(TfANo);
            $('#modalHapus #btnhapus').val(TfANo);
            $('#modalHapus').modal('show');
          }
        }
      }
    }

    function hapus_transfer_masuk(TfANo) {
      $.ajax({
        url: site+"transfer_masuk/delete",
        type: "post",
        data: {'TfANo':TfANo}
      })
      .done(function (data){
        $('#modalHapus').modal('hide');

        if (data.trim()=="OK") {
          showMsg('Informasi','Transfer Masuk <strong>'+TfANo+'</strong> berhasil dihapus');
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

    function lock(){
      if (<?php echo cek_akses('tm-3')?"1":"0"; ?>==0) {
        showMsg("Peringatan","Anda Tidak Punya Akses");
      }else{
        used = $("#tdetail input#totkredit").val();
        TfANo = $("#tdetail input#TfANo").val();
        if (TfANo.trim()==""){
          showMsg("Peringatan","Silahkan pilih data dahulu");
        } else {
          if (used!="0") {
            showMsg("Peringatan", TfANo+" Tidak Dapat Dirubah, Sudah Digunakan Untuk Pembayaran");
          }else{
            $('#modalLock #lo_po').text(TfANo);
            $('#modalLock #btnlock').val(TfANo);
            $('#modalLock #btnunlock').val(TfANo);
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
    }

    function lock_ok(no) {
      $.ajax({
        url: site+"transfer_masuk/lock",
        type: "post",
        data: {'TfANo':no}
      })
      .done(function (data){
        $('#modalLock').modal('hide');
        if (data.trim()=="lock") {
          showMsg('Informasi','Data Transfer <strong>'+no+'</strong> berhasil dilock');
          show_detail(no);
          $('#btn_lock').html('<i class="fa fa-lock "></i>');
        } if (data.trim()=="unlock") {
          showMsg('Informasi','Data Transfer <strong>'+no+'</strong> berhasil diunlock');
          show_detail(no);
          $('#btn_lock').html('<i class="fa fa-unlock-alt "></i>');
        } else if(data.trim()=="notfound"){
          showMsg("Peringatan","Data tidak ditemukan");
          show_detail(no);
        } 
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }


    function cetak_struk() {
      TfANo = $("#tdetail input#TfANo").val();
      if (TfANo.trim()!="") {
        TfANo = TfANo.replace('/','_');
        cetak(site+"transfer_masuk/pdf/"+TfANo+"/cek")
      } else {
        showMsg("Peringatan","Silahkan pilih data dahulu");
      }
    }


    function simpan() {
      if(valid('#tdetail')){
        form = $('#tdetail form');
        inp = $(form).find('input,textarea,select');
        var post = {};
        for (var i = 0; i < inp.length; i++) {
          post[$(inp[i]).attr('name')] = $(inp[i]).val();
        }
        $.ajax({
          url: site+"transfer_masuk/"+$("#action").val(),
          type: "post",
          data : post
        })
        .done(function (data){
          ex = data.split("|");
          id = ex[1];
          if (ex[0].trim()=="simpan") {
            showMsg('Informasi','Transfer Masuk <strong>'+id+'</strong> berhasil disimpan');
            show_detail(id);
          } else if(ex[0].trim()=='edit') {
            showMsg('Informasi','Transfer Masuk <strong>'+id+'</strong> berhasil diubah');
            show_detail(id);
          } else {
            showMsg("Peringatan",data);
          }
          history.pushState(null, null, '<?php echo base_url() ?>transfer_masuk');
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
    }

    function create_jmtm_ok() {
      $.ajax({
        url: site+"transfer_masuk/create_jmtmp",
        type: "post",
        data: {
          'TfANo':$("#no_trfm").val(),
          'JmVouc':$("#no_vouc").val(),
          'JmTgl':$("#jmtm_tgl").val(),
          'ket':$("#jmtmket").val(),
        },
        beforeSend: function() {
          $("#loading").show();
        }
      })
      .done(function (data){
        $("#loading").hide();
        ex = data.split("|");
        if (ex[0].trim()=="simpan") {
          showMsg('Informasi','Data JM Transfer Masuk <strong>'+ex[1]+'</strong> berhasil disimpan');
          $("#jmtmket").val("");
          $("#no_vouc").val("");
          $("#modaljmtm").modal('hide');
        } else if(ex[0].trim()=='sama') {
          showMsg('Peringatan','No Voucher '+$("#no_vouc").val()+' Sudah Digunakan');
        } else {
          showMsg("Peringatan",data);
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        $("#loading").hide();
        $("#modaljmtm").modal('hide');
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }

    function create_jmtm(a,t) {
      $.ajax({
        url: site+"transfer_masuk/get_jmtmp",
        type: "post",
        data: {'TfANo':a},
        beforeSend: function() {
          $("#loading").show();
        }
      })
      .done(function (data){
        $("#loading").hide();
        dt = JSON.parse(data);
        txt = "";
        $("#no_trfm").val(a);
        $("#jmtm_tgl").val(t);
        var x;
        for (x in dt) {
          txt += "<tr><td>" + (parseInt(x)+1) + "</td>";
          txt += "<td>" + dt[x].acpkd + "</td>";
          txt += "<td>" + dt[x].acpnm + "</td>";
          txt += "<td>" + dt[x].dpkd + "</td>";
          txt += "<td>" + dt[x].dpnm + "</td>";
          txt += "<td class='text-right'>" + dt[x].d + "</td>";
          txt += "<td class='text-right'>" + dt[x].k + "</td></tr>";
        }
        $("#jmtm_tbl>tbody").html(txt);
        $("#modaljmtm").modal('show');
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        $("#loading").hide();
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }

  </script>
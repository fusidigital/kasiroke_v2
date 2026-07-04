<style>
  .modal-dialog {
    margin-top: 0;
    margin-bottom: 0;
    height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }
  .modal.fade .modal-dialog {
    transform: translate(0, -100%);
  }
  .modal.in .modal-dialog {
    transform: translate(0, 0);
  }
  th { text-align: center; }
</style>
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Jurnal Penerimaan
    </h1>
    <ol class="breadcrumb">
      <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="Jurnalmanual_masuk">Kas masuk</a></li>
    </ol>
  </section>
  <section class="content" >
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
      <button type="button" id="btn_apr" class="btn btn-warning btn-block" title="Approve" onclick="approve()"><i class="fa fa-check "></i></button>
      <div class="action-devider"></div>
      <button disabled id="btn_cetak" title="Cetak" onclick="cetak_struk()" class="btn btn-block btn-default">
        <i class="fa fa-print "></i>
      </button> 
      <button id="btn_simpan" onclick="simpan()" disabled id="btn_simpan" class="btn btn-block btn-success" title="Simpan Transaksi">
        <i class="fa fa-check "></i>
      </button>
      <button id="btn_close" onclick="batal()"  disabled title="Close" class="btn btn-block btn-danger">
        <i class="fa fa-close "></i>
      </button>
    </div>
    <div class="nav-tabs-custom isi-container" id="sj_tab">
      <ul class="nav nav-tabs">
        <li><a href="#detail" data-toggle="tab" aria-expanded="false"> Detail JM Kas Masuk</a></li>
        <li class="active"><a href="#daftar" data-toggle="tab" aria-expanded="false"> Daftar JM Kas Masuk</a></li>
      </ul>
      <div class="tab-content" style="padding:0">
        <!-- /.tab-pane -->
        <div class="tab-pane" id="detail">
        </div>
        <div class="tab-pane active" id="daftar">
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
                  <div class="col-sm-6"> 
                    <select class="form-control input-sm" name="kolom" id="kolom">
                      <option value="t.JmANo">Jurnal</option>
                      <option value="t.JmTgl">Tanggal</option>
                      <option value="t.JmVouc">No Voucher</option>
                      <option value="t.JmTag">Tag</option>
                      <option value="d.DpKd">Dept</option>
                      <option value="d.AcPKd">Akun Perkiraan</option>
                      <option value="p.AcPNm">Nama Akun Perk.</option>
                      <option value="d.DJmSaldoD">Debit</option>
                      <option value="d.DJmSaldoK">Kredit.</option>
                      <option value="d.DJmKet">Ket Detail</option>
                      <option value="t.JmKet">Ket Umum</option>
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
                      <input type="text" placeholder="Search" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" value="<?php echo $q ?>" id="keyword"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Status : </label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="status" id="status" onchange="getData(0)">
                      <option value=""></option>
                      <option value="Y">Sudah Approve</option>
                      <option value="N">Pending</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Kode/Nama Akun : </label>
                  <div class="col-sm-6">
                    <input class="form-control input-sm" name="input1" id="input1" onKeydown="Javascript: if (event.keyCode==13) getData(0);"/>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Periode : </label>
                  <div class="col-sm-6">
                    <input class="form-control input-sm" name="input2" id="input2" onKeydown="Javascript: if (event.keyCode==13) getData(0);"/>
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
                      <th>No</th>
                      <th>Tanggal</th>
                      <th>#Jurnal</th>
                      <th>Voucher</th>
                      <th>Tag</th>
                      <th>Debet</th>
                      <th>Kredit</th>
                      <th>Keterangan</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="box-footer clearfix">
              <?php echo $pagination ?>
              <a href="#" class="btn btn-default">Total Record : <?php echo $total_rows ?></a>
            </div>
          </div>
        </div>
      </section>
    </div>
    <div class="modal bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
      <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus JM KAS MASUK</h4>
          </div>
          <div class="modal-body">
            <p>Yakin hapus <strong><span id="hps_pd"></span></strong> ini?</p>
            <p class="text-right">
              <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
              <button type="button" id="btnhapus" value="" onclick="hapus_ya($(this).val())" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
            </p>
          </div>
        </div>
      </div>
    </div>
    <div class="modal" id="dlg_approve" tabindex="-1" role="dialog" aria-labelledby="dlg_approve">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" >Approval</h4>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label for="char">Tanggal Approval :</label>
              <input readonly type="text" class="form-control" name="tgl_approve" id="tgl_approve" value="<?php echo date('d/m/Y') ?>" />
            </div>
            <p class="text-right">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="approval_ok()"><i class="fa fa-check"></i> Approve</button>
            </p>
          </div>
        </div>
      </div>
    </div>
    <div class="modal bs-example-modal-sm" id="dlg_batalapr" tabindex="-1" role="dialog" aria-labelledby="dlg_batalapr">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" >Approval</h4>
          </div>
          <div class="modal-body">
            <p>Yakin akan membatalkan approval ?</p>
            <p class="text-right">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="approval_ok()"><i class="fa fa-check"></i> Batalkan Approval</button>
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
            // show_detail("", false);
          <?php endif ?>
          <?php if($this->input->get('det')=='y') { echo '$("#status").val("N");'; } ?>
          getData(0);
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
      function show_detail(JmANo = "", tab = true) {
        if (tab) {
          ganti_tab("detail");
        }
        $('#btn_baru').removeAttr("disabled");
        $('#btn_edit').removeAttr("disabled");
        $('#btn_hapus').removeAttr("disabled");
        $('#btn_apr').removeAttr("disabled");
        $('#btn_bk').removeAttr("disabled");
        $('#btn_cetak').removeAttr("disabled");
        $('#btn_simpan').attr("disabled",true);
        $('#btn_close').attr("disabled",true);
        $.ajax({
          url: site+"jurnalmanual_masuk/read",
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
        if (<?php echo cek_akses('jmm-1')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        } else {
          ganti_tab('detail');
          $('#btn_baru').attr("disabled",true);
          $('#btn_edit').attr("disabled",true);
          $('#btn_hapus').attr("disabled",true);
          $('#btn_apr').attr("disabled",true);
          $('#btn_bk').attr("disabled",true);
          $('#btn_cetak').attr("disabled",true);
          $('#btn_simpan').removeAttr("disabled");
          $('#btn_close').removeAttr("disabled");
          if (id!="") {id = "/"+id}
            $.ajax({
              url: site+"jurnalmanual_masuk/create"+id,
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
      async function edit() {
        if (<?php echo cek_akses('jmm-2')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        } else {
          JmANo = $("#detail input#JmANo").val();
          var tgl = $("#detail input#JmTgl").val();
          if (cek_lock(tgl)=="0") {
            showMsg("Peringatan","Periode Sudah Di Kunci");
          }else{
            if (JmANo.trim()=="") {
              showMsg("Peringatan","Silahkan pilih data dahulu");
            } else {
              if(await cek_approve(JmANo)) {
                showMsg("Peringatan", "Sudah Approve, Tidak Dapat Edit/Hapus")
              } else {
                ganti_tab('detail');
                $('#btn_baru').attr("disabled",true);
                $('#btn_edit').attr("disabled",true);
                $('#btn_hapus').attr("disabled",true);
                $('#btn_apr').attr("disabled",true);
                $('#btn_bk').attr("disabled",true);
                $('#btn_cetak').attr("disabled",true);
                $('#btn_simpan').removeAttr("disabled");
                $('#btn_close').removeAttr("disabled");
                $.ajax({
                  url: site+"jurnalmanual_masuk/update",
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
          }
        }
      }
      async function hapus(){
        if (<?php echo cek_akses('jmm-4')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        } else {
          JmANo = $("#detail input#JmANo").val();
          var tgl = $("#detail input#JmTgl").val();
          if (cek_lock(tgl)=="0") {
            showMsg("Peringatan","Periode Sudah Di Kunci");
          }else{
            if (JmANo.trim()==""){
              showMsg("Peringatan","Silahkan pilih data dahulu");
            } else {
              if(await cek_approve(JmANo)) {
                showMsg("Peringatan", "Sudah Approve, Tidak Dapat Edit/Hapus")
              } else {
                $('#modalHapus #hps_pd').text(JmANo)
                $('#modalHapus #btnhapus').val(JmANo)
                $('#modalHapus').modal('show')
              }
            }
          }
        }
      }
      function hapus_ya(JmANo) {
        $('#modalHapus').modal('hide');
        JmVouc = $('#JmVouc').val();
        $.ajax({
          url: site+"jurnalmanual_masuk/delete",
          type: "post",
          data: {'JmANo':JmANo, 'JmVouc':JmVouc},
          beforeSend : function() {
            $("#loading").show();
          }
        })
        .done(function (data){
          if (data.trim()=="OK") {
            showMsg('Informasi','Jurnal manual masuk <strong>'+JmANo+'</strong> berhasil dihapus');
            show_detail();
          } else if(data.trim()=="notfound"){
            showMsg("Peringatan","Data tidak ditemukan");
            show_detail();
          }
          $("#loading").hide();
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
      function batal() {
        show_detail();
      }
      function valid_tbl() {
        inp = $('#tbl_produk tbody>tr');
        vld = false;
        if (inp.length>0) {vld = true;}
        if (!vld) {
          showMsg("Peringatan","Silahkan tambahkan detail");
        }
        return vld;
      }
      function simpan() {
        var totalHarga = $("#totHrg").val();
        var totdebet = $("#totdebet").val();
        var totkredit = $("#totkredit").val();
        // alert(totalHarga + ' ' + totdebet  + ' ' + totkredit);
        var vendorapi = $("#vendorapi").val();
        var poapi = $("#poapi").val();
        var tgl = $("#detail input#JmTgl").val();
        if (cek_lock(tgl)=="0") {
          showMsg("Peringatan","Periode Sudah Di Kunci");
        }else if(totalHarga == "0" || totalHarga==""){
          $('#btn_simpan').attr("disabled",true);
          k = $('#totkredit').val();
          D = $('#totdebet').val();
          if(valid('#detail') && valid_tbl()){
            form = $('#detail form');
            inp = $(form).find('input,textarea,select');
            var post = {};
            for (var i = 0; i < inp.length; i++) {
              post[$(inp[i]).attr('name')] = $(inp[i]).val();
            }
            $('#btn_simpan').attr("disabled",true)
            $('#btn_close').attr("disabled",true)
            $.ajax({
              url: site+"jurnalmanual_masuk/create_action",
              type: "post",
              data : post,
              beforeSend : function() {
                $("#loading").show();
              }
            })
            .done(function (data){
              ex = data.split("|");
              if (ex[0].trim()=="simpan") {
                showMsg('Informasi','Data JM Kas Masuk <strong>'+ex[1]+'</strong> berhasil disimpan');
                show_detail(ex[1].trim());
              } else if(ex[0].trim()=='edit') {
                showMsg('Informasi','Data JM Kas Masuk <strong>'+ex[1]+'</strong> berhasil diubah');
                show_detail(ex[1].trim());
              } else if(ex[0].trim()=='sama') {
                showMsg('Peringatan','No Voucher '+post.JmVouc+' Sudah Digunakan');
                $('#btn_simpan').removeAttr("disabled");
              } else {
                showMsg("Peringatan",data);
                $('#btn_simpan').removeAttr("disabled");
              }
              $("#loading").hide();
              history.pushState(null, null, '<?php echo base_url() ?>jurnalmanual_masuk');
            })
            .fail(function (jqXHR, textStatus, errorThrown){
              console.error("The following error occurred: "+textStatus, errorThrown);
              console.log(jqXHR.responseText);
            });
          } else {
            $('#btn_simpan').removeAttr("disabled");
          }
        }else if(totalHarga != "0"){
          k = $('#totkredit').val();
          D = $('#totdebet').val();
          if(totkredit > totalHarga){
            showMsg("Peringatan","Debit dan Kredit tidak boleh melebihi total harga PO");
          }else{
            $('#btn_simpan').attr("disabled",true);
            if(valid('#detail') && valid_tbl()){
            form = $('#detail form');
            inp = $(form).find('input,textarea,select');
            var post = {};
            for (var i = 0; i < inp.length; i++) {
              post[$(inp[i]).attr('name')] = $(inp[i]).val();
            }
            $('#btn_simpan').attr("disabled",true)
            $('#btn_close').attr("disabled",true)
            $.ajax({
              url: site+"jurnalmanual_masuk/create_action",
              type: "post",
              data : post,
              beforeSend : function() {
                $("#loading").show();
              }
            })
            .done(function (data){
              ex = data.split("|");
              if (ex[0].trim()=="simpan") {
                showMsg('Informasi','Data JM Kas Masuk <strong>'+ex[1]+'</strong> berhasil disimpan');
                show_detail(ex[1].trim());
              } else if(ex[0].trim()=='edit') {
                showMsg('Informasi','Data JM Kas Masuk <strong>'+ex[1]+'</strong> berhasil diubah');
                show_detail(ex[1].trim());
              } else if(ex[0].trim()=='sama') {
                showMsg('Peringatan','No Voucher '+post.JmVouc+' Sudah Digunakan');
                $('#btn_simpan').removeAttr("disabled");
              } else {
                showMsg("Peringatan",data);
                $('#btn_simpan').removeAttr("disabled");
              }
              $("#loading").hide();
              history.pushState(null, null, '<?php echo base_url() ?>jurnalmanual_masuk');
            })
            .fail(function (jqXHR, textStatus, errorThrown){
              console.error("The following error occurred: "+textStatus, errorThrown);
              console.log(jqXHR.responseText);
            });
          } else {
            $('#btn_simpan').removeAttr("disabled");
          }
          }
        }else{
          $('#btn_simpan').attr("disabled",true);
          k = $('#totkredit').val();
          D = $('#totdebet').val();
          if(valid('#detail') && valid_tbl()){
            form = $('#detail form');
            inp = $(form).find('input,textarea,select');
            var post = {};
            for (var i = 0; i < inp.length; i++) {
              post[$(inp[i]).attr('name')] = $(inp[i]).val();
            }
            $('#btn_simpan').attr("disabled",true)
            $('#btn_close').attr("disabled",true)
            $.ajax({
              url: site+"jurnalmanual_masuk/create_action",
              type: "post",
              data : post,
              beforeSend : function() {
                $("#loading").show();
              }
            })
            .done(function (data){
              ex = data.split("|");
              if (ex[0].trim()=="simpan") {
                showMsg('Informasi','Data JM Kas Masuk <strong>'+ex[1]+'</strong> berhasil disimpan');
                show_detail(ex[1].trim());
              } else if(ex[0].trim()=='edit') {
                showMsg('Informasi','Data JM Kas Masuk <strong>'+ex[1]+'</strong> berhasil diubah');
                show_detail(ex[1].trim());
              } else if(ex[0].trim()=='sama') {
                showMsg('Peringatan','No Voucher '+post.JmVouc+' Sudah Digunakan');
                $('#btn_simpan').removeAttr("disabled");
              } else {
                showMsg("Peringatan",data);
                $('#btn_simpan').removeAttr("disabled");
              }
              $("#loading").hide();
              history.pushState(null, null, '<?php echo base_url() ?>jurnalmanual_masuk');
            })
            .fail(function (jqXHR, textStatus, errorThrown){
              console.error("The following error occurred: "+textStatus, errorThrown);
              console.log(jqXHR.responseText);
            });
          } else {
            $('#btn_simpan').removeAttr("disabled");
          }
        }
      }
      function cetak_struk() {
        if (<?php echo cek_akses('jmm-5')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        } else {
          JmANo = $("#detail input#JmANo").val();
          if (JmANo.trim()!="") {
            JmANo = JmANo.replace('/','-');
            cetak(site+"jurnalmanual_masuk/pdf/"+JmANo+"/cek")
          } else {
            showMsg("Peringatan","Silahkan pilih data dahulu");
          }
        }
      }
      function approve() {
        if (<?php echo cek_akses('jnapr')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses")
        }else{
          JmANo = $("#detail input#JmANo").val()
          if (JmANo.trim()!="") {
            if ($("#detail #JmApprTgl").val()=="BELUM APPROVE") {
              $('#dlg_approve').modal('show')
            } else {
              $('#dlg_batalapr').modal('show')
            } 
          } else {
            showMsg("Peringatan","Silahkan pilih data dahulu")
          }
        }
      }
      function approval_ok() {
        JmANo = $("#detail #JmANo").val()
        tgl   = $("#tgl_approve").val()
        $.ajax({
          url: site+"jurnalumum/approve",
          type: "post",
          data: {
            'JmANo': JmANo, 'tgl': tgl
          },
          beforeSend: function() { $("#loading").show() }
        }).done(function (data){
          var d = JSON.parse(data)
          if (d['stat']=="1") {
            $("#JmApprTgl").val(d['info'])
            $("#JmApprUsr").val('Oleh User : <?php echo $this->session->userdata("username") ?>')
            showMsg("Informasi","Jurnal "+JmANo+" berhasil di approve")
          } else if (d['stat']=="2") {
            $("#JmApprTgl").val("BELUM APPROVE")
            $("#JmApprUsr").val('Oleh User : ')
            showMsg("Informasi","Approval jurnal "+JmANo+" berhasil di batalkan")
          } else if (d['stat']=="0") {
            showMsg("Peringatan", d['info'])
          } else{
            showMsg("Peringatan", data)
          }
          $("#loading").hide()
        }).fail(function (jqXHR, textStatus, errorThrown) {
          $("#loading").hide()
          console.error("The following error occurred: "+textStatus, errorThrown)
          console.log(jqXHR.responseText)
        });
      }
      async function cek_approve(JmANo) {
        try {
          let result = await $.ajax({
            url: site+"jurnalumum/cek_approve",
            type: "post",
            data: { 'JmANo':JmANo }
          })
          return result==1 ? true : false
        } catch (error) {
          console.error(error)
        }
      }
    </script>
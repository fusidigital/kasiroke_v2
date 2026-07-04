<style>
  th { text-align: center; }

  .apvButton{
    font-size: 10px;
  }
  .apvButtonCan{
    font-size: 10px;
  }

  .apvButtonApv{
    font-size: 10px;
    background-color: #4CAF50;
  }

  .apvButtonRej{
    font-size: 10px;
    background-color: #f44336;
  }

  .apvButtonPen{
    font-size: 10px;
    background-color : #FF8C69;
  }

</style>
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>Tagihan</h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo base_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php echo base_url() ?>tagihan">Tagihan</a></li>
    </ol>
  </section>
  <section class="content">
    <div class="action-container">
      <!-- <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()" disabled><i class="fa fa-plus-circle "></i></button>
      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()" disabled><i class="fa fa-pencil "></i></button> -->
      <div class="action-devider"></div>
      <button type="button" id="btn_edit" class="btn btn-warning btn-block" title="Approve / Reject" onclick="approve()"><i class="fa fa-check "></i></button>
      <div class="action-devider"></div>
      <div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Tagihan</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar Tagihan</a></li>
        <?php if (cek_akses('pkt')==1) { ?>
        <li role="presentation"><a href="#perawatan" aria-controls="perawatan" role="tab" data-toggle="tab">Perawatan Tagihan</a></li>
        <?php } ?>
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
                  <div class="col-sm-6"> 
                    <select class="form-control input-sm" name="kolom" id="kolom">
                      <option value="a.poano">No. PO</option>
                      <option value="a.spano">Kode Supplier</option>
                      <option value="c.spnm">Nama Supplier</option>
                      <option value="a.POTot">Total PO</option>
                      <option value="c.sptop">TOP</option>
                      <option value="a.tttgl">Last Update</option>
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
                      <input type="text" onKeydown="Javascript: if (event.keyCode==13) getData(0);" placeholder="Search" class="form-control" name="q" value="<?php echo $q ?>" id="keyword"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-6">Status Approval:</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="select1" id="select1" onchange="getData(0)">
                      <option value="">Semua</option>
                      <option value="A">Approved</option>
                      <option value="P">Pending</option>
                      <option value="R">Rejected</option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-sm-6 ">. :</label>
                    <div class="col-sm-6">
                      <select class="form-control input-sm" name="tipe" id="tipe" onchange="getData(0)">
                        <option value=""></option>
                        <option value="Y">Ya</option>
                        <!-- <option value="N">Tidak</option> -->
                      </select>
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
                      <th>No. PO</th>
                      <th>Kd Supplier</th>
                      <th>Supplier</th>
                      <th>Total PO</th>
                      <th>Last Update</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div role="tabpanel" class="tab-pane" id="perawatan" style="min-height: 450px;">
          <div class="box box-primary">
            <div class="box-header form-horizontal" style="padding-bottom: 0;">
              <div class="col-sm-6 pull-left">
                <div class="form-group">
                    <div class="col-sm-4"> 
                      <select class="form-control input-sm" name="kolomSupplier" id="kolomSupplier">
                        <option value="poano">No. PO</option>
                      </select>
                    </div>
                  <div class="col-sm-6">
                    <div class="input-group input-group-sm">
                      <?php 
                      $keywordSuplier = "";
                      if ($this->input->get('keywordsuplier')) {
                        $keywordSuplier = $this->input->get('keywordsuplier');
                        $keywordSuplier = str_replace_first("_","/",$keywordSuplier);
                      }
                      ?>
                      <input type="text" onKeydown="Javascript: if (event.keyCode==13) getSupplier(0);" placeholder="No PO" class="form-control" name="keywordSuplier" value="<?php echo $keywordSuplier ?>" id="keywordSuplier"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getSupplier(0)"><i class="fa fa-refresh"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div id="tampilSuplier">
            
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

    <div class="modal fade bs-example-modal-sm" id="modalLock" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Konfirmasi Lock</h4>
          </div>
          <div class="modal-body">
            <p>Yakin mengunci(lock) / buka kunci (unlock) Supplier dengan nomor <strong><span id="lo_po"></span></strong>?</p>
            <p class="text-right">
              <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
              <button type="button" name="lock" id="btnlock" value="" onclick="lock_ok($(this).val())" class="btn btn-danger"><i class="fa fa-lock"></i> Lock</button>
              <button type="button" name="unlock" style="display: none;" id="btnunlock" value="" onclick="lock_ok($(this).val())" class="btn btn-success"><i class="fa fa-unlock-alt"></i> Unlock</button>
            </p>
          </div>
        </div>
      </div>
    </div>

    <script type="text/javascript">
      var site = "<?php echo site_url();?>";

      $(document).ready(function() {
        <?php if ($act=="create" && $id_sct!=null) { ?>
          baru('<?php echo $id_sct ?>')
        <?php } else { ?>
          show_detail("",false)
        <?php } ?>

        getData(0)
      })

      function ganti_tab(tab) {
        $('.isi-container a[href="#'+tab+'"]').tab('show')
      }

      function show_detail(POANo = "", tab = true) {
        if(tab) { ganti_tab("detail") }
          $('#btn_baru').removeAttr("disabled")
        $('#btn_edit').removeAttr("disabled")
        $('#btn_hapus').removeAttr("disabled")
        $('#btn_bk').removeAttr("disabled")
        $('#btn_cetak').removeAttr("disabled")
        $('#btn_simpan').attr("disabled", true)
        $('#btn_batal').attr("disabled", true)
        $.ajax({
          url: site+"tagihan/read",
          type: "post",
          data: {'POANo':POANo}
        })
        .done(function(data) {
          $("#detail").html(data)
        })
        .fail(function (jqXHR, textStatus, errorThrown) {
          console.error("The following error occurred: "+textStatus, errorThrown)
          console.log(jqXHR.responseText)
        })
      }

      function baru() {
        if (<?php echo cek_akses('tt-1')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses")
        }else{
          ganti_tab('detail');
          $('#btn_baru').attr("disabled",true);
          $('#btn_edit').attr("disabled",true);
          $('#btn_hapus').attr("disabled",true);
          $('#btn_bk').attr("disabled",true);
          $('#btn_cetak').attr("disabled",true);
          $('#btn_simpan').removeAttr("disabled");
          $('#btn_batal').removeAttr("disabled");
          $.ajax({
            url: site+"tagihan/read/0",
            type: "post"
          })
          .done(function(data) {
            $("#detail").html(data)
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+textStatus, errorThrown);
            console.log(jqXHR.responseText);
          });
        }
      }

      function edit() {
        if (<?php echo cek_akses('tt-2')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses")
        } else {
          POANo = $("#detail input#POANo").val();
          if (POANo.trim()=="") {
            showMsg("Peringatan","Silahkan pilih data dahulu");
          } else {
            ganti_tab('detail');
            $('#btn_baru').attr("disabled",true);
            $('#btn_edit').attr("disabled",true);
            $('#btn_simpan').removeAttr("disabled");
            $('#btn_batal').removeAttr("disabled");
            $.ajax({
              url: site+"tagihan/read/0",
              type: "post",
              data: {'POANo':POANo}
            }).done(function(data) {
              if (data.trim()!="notfound") {
                $("#detail").html(data)
                $("#isedit").val(1)
              } else {
                showMsg("Peringatan","Data tidak ditemukan");
              }
            }).fail(function (jqXHR, textStatus, errorThrown){
              console.error("The following error occurred: "+textStatus, errorThrown);
              console.log(jqXHR.responseText);
            });
          }
        }
      }

      function batal() { 
        if($('#isedit').val()==1) {
          show_detail($('#POANo').val(), false)
        } else {
          show_detail("", false)
        }
      }

      function valid() {
        if($('#POANo').val().trim().length != 15) {
          showMsg("Peringatan", "Data PO tidak valid")
          $('#POANo').focus()
          return false
        }
        if($('#foto1').get(0).files.length===0) {
          showMsg("Peringatan", "Mohon masukkan foto dokumen PO")
          return false
        }
        if($('#foto2').get(0).files.length===0) {
          showMsg("Peringatan", "Mohon masukkan foto dokumen Invoice")
          return false
        }
        if($('#foto3').get(0).files.length===0) {
          showMsg("Peringatan", "Mohon masukkan foto dokumen SJ")
          return false
        }
        return true
      }

      function valid_edit() {
        if($('#foto1changed').val()==1 && $('#foto1').get(0).files.length===0) {
          showMsg("Peringatan", "Mohon masukkan foto dokumen PO")
          return false
        }
        if($('#foto2changed').val()==1 && $('#foto2').get(0).files.length===0) {
          showMsg("Peringatan", "Mohon masukkan foto dokumen Invoice")
          return false
        }
        if($('#foto3changed').val()==1 && $('#foto3').get(0).files.length===0) {
          showMsg("Peringatan", "Mohon masukkan foto dokumen SJ")
          return false
        }
        return true
      }

      function simpan() {
        if($("#isedit").val()==1) {
          if(valid_edit()) { doEdit() }
        } else {
          if(valid()) { doSimpan() }
        }
    }

    function doSimpan() {
      var fd = new FormData()

      fd.append('POANo', $('#POANo').val())
      fd.append('SpANo', $('#id_sup').val())
      fd.append('SpNm', $('#nama_sup').val())
      fd.append('POTgl', $('#po_tgl').val())
      fd.append('POTot', $('#total_po').val())
      fd.append('POKet', $('#po_ket').val())
      fd.append('foto1', $('#foto1')[0].files[0])
      fd.append('foto2', $('#foto2')[0].files[0])
      fd.append('foto3', $('#foto3')[0].files[0])
      fd.append('foto4', $('#foto4')[0].files[0])

      $.ajax({
        url: site+"tagihan/create_action",
        type: 'post',
        data: fd,
        contentType: false,
        processData: false
      }).done(function(data) {
        console.log(data);
        showMsg('Informasi',"Tagihan Anda berhasil disimpan",function() {
          getData(0)
          show_detail($('#POANo').val())
        });
      }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error("The following error occurred: "+textStatus, errorThrown)
        console.log(jqXHR.responseText)
      })
    }

    function doEdit() {
      var po = $('#POANo').val()
      var fd = new FormData()
      fd.append('POANo', po)
      if($('#foto1changed').val()==1) {
        fd.append('foto1', $('#foto1')[0].files[0])
      }
      if($('#foto2changed').val()==1) {
        fd.append('foto2', $('#foto2')[0].files[0])
      }
      if($('#foto3changed').val()==1) {
        fd.append('foto3', $('#foto3')[0].files[0])
      }
      if($('#foto4changed').val()==1) {
        fd.append('foto4', $('#foto4')[0].files[0])
      }
      fd.append('foto4changed', $('#foto4changed').val())

      $.ajax({
        url: site+"tagihan/edit_action",
        type: 'post',
        data: fd,
        contentType: false,
        processData: false
      }).done(function(data) {
        getData(0)
        show_detail(po)
      }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error("The following error occurred: "+textStatus, errorThrown)
        console.log(jqXHR.responseText)
      })
    }

    function getSupplier(){
      var kolom = $('#kolomSupplier').val();
      var keyword = $('#keywordSuplier').val();
      if(keyword==''){
        showMsg("Peringatan", "No PO tidak boleh kosong",function() {
          $('#keywordSuplier').focus();
        });
        
        return false;
      }
      var fd = new FormData();
      fd.append('kolom', kolom);
      fd.append('keyword', keyword);
      $.ajax({
        url: site+"tagihan/carisupplier",
        type: 'post',
        data: fd,
        contentType: false,
        processData: false
      }).done(function(data) {
        $('#tampilSuplier').html(data);
      }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error("The following error occurred: "+textStatus, errorThrown)
        console.log(jqXHR.responseText)
      })
    }

    function approve() {
      swal("Konfirmasi","Approve Tagihan untuk PO "+$('#POANo').val()+"?",{
        buttons: {
          cancel : {
              text : "Batal",
              value : "batal",
              visible : true,
              className: "apvButton",
          },
          no: {
            text: "Reject",
            value: "0",
            className: "apvButtonRej",
          },
          yes: {
            text: "Ya, Approve",
            value: "1",
            className: "apvButtonApv",
            
          },
          pending : {
            text : "Pending",
            value : "2",
            className: "apvButtonPen",
          },
          
        },
      }).then((val) => {
        if (val=="0" || val=="1" || val=="2") {
          $.ajax({
            url: site+"tagihan/approve",
            type: 'post',
            data: {'id':$('#POANo').val(),'apv':val},
            dataType: 'json',
            beforeSend: function () {
              $('#loading').show();
            }
          }).done(function(data) {
            $('#loading').hide();
            showMsg(data.status,data.pesan,function() {
              getData(0)
              show_detail($('#POANo').val())
            })
          }).fail(function(jqXHR, textStatus, errorThrown) {
            $('#loading').hide();
            console.error("The following error occurred: "+textStatus, errorThrown)
            console.log(jqXHR.responseText)
          })
        }
      });

    }

    function perbaikiTagihan(key,noPo){
      var fd = new FormData();
      fd.append('noPo', noPo);
      $.ajax({
        url: site+"tagihan/perbaikan",
        type: 'post',
        data: fd,
        contentType: false,
        processData: false
      }).done(function(data) {
        if(data.status=='Sukses'){
          $('#'+key).remove();
        } 
      }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error("The following error occurred: "+textStatus, errorThrown)
        console.log(jqXHR.responseText)
      })
    }
  </script>

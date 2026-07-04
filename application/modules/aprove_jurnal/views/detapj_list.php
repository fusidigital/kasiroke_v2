  <!-- end modal -->
  <div class="content-wrapper" style="background: #dde2e2;">
    <section class="content-header">
      <h1> Approval Jurnal</h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo base_url(); ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a>Approve Jurnal</a></li>
      </ol>
    </section>

    <section class="content" >
      <div class="action-container">
        <button id="btn_new" onclick="approve()" title="Approve Jurnal" class="btn btn-block btn-success" >
          <i class="fa fa-check "></i>
        </button>
      </div>

      <div class="nav-tabs-custom isi-container" id="sj_tab">
        <ul class="nav nav-tabs">
          <li><a href="#tdetail" data-toggle="tab" aria-expanded="false"> Detail Jurnal</a></li>
          <li class="active"><a href="#tdaftar" data-toggle="tab" aria-expanded="false"> Daftar Jurnal</a></li>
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
                    <div class="col-sm-offset-3 col-sm-3">
                      <select class="form-control input-sm" name="kolom" id="kolom">
                        <option value="t.JmAno">No. Jurnal</option>
                        <option value="t.JmTgl">Tanggal</option>
                        <option value="t.JmVouc">Voucher</option>
                        <option value="t.JmKet">Keterangan</option>
                      </select>
                    </div>
                    <div class="col-sm-6">
                     <?php 
                     $q = isset($_GET['q'])?$_GET['q']:"";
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

              <div class="col-sm-offset-6">
                <div class="form-group">
                  <label class="control-label col-sm-3 col-sm-offset-3">Akun Perkiraan :</label>
                  <div class="col-sm-6">
                    <input class="form-control input-sm" type="text" name="input1" id="input1" onKeydown="Javascript: if (event.keyCode==13) getData(0);" placeholder="Kode / Nama Akun">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-offset-3 col-sm-3">Jenis Jurnal :</label>
                  <div class="col-sm-6">                    
                    <select name="select1" id="select1" class="form-control input-sm" onchange="getData(0)">
                      <option value="">Semua Jurnal</option>
                      <option value="JU">Jurnal Umum</option>
                      <option value="KM">Jurnal Manual Kas Masuk</option>
                      <option value="KK">Jurnal Manual Kas Keluar</option>
                      <option value="GM">Jurnal Manual Giro Masuk</option>
                      <option value="GK">Jurnal Manual Giro Keluar</option>
                      <option value="FM">Jurnal Manual Transfer Masuk</option>
                      <option value="FK">Jurnal Manual Transfer Keluar</option>
                    </select></div>
                  </div>
                </div>

                <div class="col-sm-6">
                  <div class="input-group">
                    <select class="form-control input-sm" name="kolom_order" id="kolom_order">
                      <option value="t.JmAppUsr">Approve</option>
                      <option value="a.UsrNm">App User</option>
                      <option value="t.JmAppTime">Approve Tgl</option>
                      <option value="t.JmTgl">Tanggal</option>
                      <option value="t.JmANo">Surat Jalan #</option>
                      <option value="t.JmVouc">Voucher</option>
                      <option value="t.JmKet">Keterangan</option>
                    </select>
                    <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">
                      <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                      <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
                      <span class="label label-success"> Sudah Approve</span>
                      <span class="label label-danger"> Belum Approve</span>
                    </span>
                  </div>
                </div>
                <div class="col-sm-6">
                <div class="form-group">
                  <label class="control-label col-sm-offset-3 col-sm-3">Status Aproval :</label>
                  <div class="col-sm-6">                    
                    <select name="status" id="status" class="form-control input-sm" onchange="getData(0)">
                      <option value="N">Tidak</option>
                      <option value="Y">Ya</option>
                    </select></div>
                  </div>
                </div>
              </div>

                <?php echo $pagination; ?>
                <div class="box-body" id="tbl_data">
                  <div class="table-responsive" >
                    <table class="table table-bordered">
                      <thead>
                        <tr>
        <th class="text-center">No</th>
        <th class="text-center">Status</th>
        <th class="text-center">Tanggal</th>
        <th class="text-center">Jenis</th>
        <th class="text-center">Jurnal #</th>
        <th class="text-center">Voucher</th>
        <th class="text-center">Debit</th>
        <th class="text-center">Kredit</th>
        <th >Keterangan</th>
                      </thead>
                      <tbody>

                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <!-- box -->
            </div>
            <!-- tabs detail -->
            <div class="tab-pane" id="tdetail">

            </div>
          </div>
        </div>
      </section>
    </div>

    <script type="text/javascript">
      var site = "<?php echo site_url();?>";
      $(document).ready(function() {
            getData(0);
            show_detail("",false);
          });

      function ganti_tab(tab) {
        $('.isi-container a[href="#'+tab+'"]').tab('show');
      }

      function show_detail(JmANo = "", tab = true) {
        if (tab) {
          ganti_tab("tdetail");
        }

        $.ajax({
          url: site+"aprove_jurnal/read",
          type: "post",
          data: {'JmANo':JmANo}
        })
        .done(function (data){
          $("#tdetail").html(data);
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }

      function approve() {
        if (<?php echo cek_akses('apj')?"1":"0"; ?>==0) {
          showMsg("Peringatan","Anda Tidak Punya Akses");
        } else {
          if($('.isi-container>ul.nav-tabs>li.active>a').attr('href')=="#tdaftar"){
            batchapv();
          } else {
            if($("#tdetail input#JmANo").val().trim()==""){
              showMsg("Peringatan","Silahkan pilih data terlebih dahulu");
            } else {
              ganti_tab('tdetail');
              swal("Konfirmasi","Yakin approve jurnal "+$("#tdetail input#JmANo").val()+"?",{
                buttons: {
                  cancel: "Batal",
                  yes: {
                    text: "Ya",
                    value: "y",
                  },
                },
              }).then((val) => {
                if (val=='y') {
                  JmANo = $("#tdetail input#JmANo").val();
                  $.ajax({
                    url: site+"aprove_jurnal/approve",
                    type: "post",
                    data: {'JmANo':JmANo},
                    dataType: 'json',
                    beforeSend: function(){
                      $("#loading").show();
                    }
                  })
                  .done(function (data){
                    $("#loading").hide();
                    if (data.status=='S') {
                      showMsg('Informasi',data.pesan);
                      $('#JmApprTgl').val(data.time);
                      $('#JmApprUsr').val('Oleh user: '+data.user);
                    } else {
                      showMsg('Peringatan',data.pesan);
                    }
                  })
                  .fail(function (jqXHR, textStatus, errorThrown){
                    console.log(jqXHR.responseText);
                    $("#loading").hide();
                  });
                }
              });
            }
          }
        }
      }

      function batchapv() {
        var fd = new FormData()
        var ck = $('table>tbody input[type=checkbox]:checked')
        var jurnals = "";
        for (var i = 0; i < ck.length; i++) {
          inp = $(ck[i]).closest('td').find('input[type=hidden]');
          fd.append($(inp).attr('name'),$(inp).val())
          jurnals += $(inp).val()+", ";
        }
        swal("Konfirmasi","Yakin approve jurnal "+jurnals.substr(0,jurnals.length-2)+"?",{
          buttons: {
            cancel: "Batal",
            yes: {
              text: "Ya",
              value: "y",
            },
          },
        }).then((val) => {
          if (val=='y') {
            $.ajax({
              url: site+'aprove_jurnal/batchapv',
              type: 'post',
              dataType: 'json',
              processData: false,
              contentType: false,
              data: fd,
              beforeSend: function() {
                $('#loading').show()
              }
            })
            .done(function(data) {
              $('#loading').hide();
              if (data.status=='S') {
                showMsg('Informasi',data.pesan);
                $('#JmApprTgl').val(data.time);
                $('#JmApprUsr').val('Oleh user: '+data.user);
                getData();
              } else {
                showMsg('Peringatan',data.pesan);
              }
            })
            .fail(function(jqXHR, textStatus, errorThrown) {
              $('#loading').hide();
              console.log(jqXHR.responseText)
            });
          }
        });
      }
    </script>
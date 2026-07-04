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
</style>
<div class="content-wrapper">
  <section class="content-header">
    <h1>
      PROFORMA INVOICE (PI)
    </h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active"><a>Data PI</a></li>
    </ol>
  </section>
  <section class="content" >
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="show_detail()"><i class="fa fa-file "></i></button>
      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>
      <button type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o "></i></button>
      <div class="action-devider"></div>
      <button onclick="finalize()" id="btn_finalize" title="Finalize" type="button" class="btn btn-block btn-warning">
        <i class="fa fa-check-square-o "></i>
      </button>
      <div class="action-devider"></div><div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail PI</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar PI</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">

        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
          <!-- list -->
          <div class="box box-primary">
            <div class="box-header form-horizontal">  
              <div class="col-sm-offset-7 col-sm-2"> 
                <select class="form-control input-sm text-right" name="kolom" id="kolom">
                  <option value="a.PIANo">PI #</option>
                  <option value="a.PITgl">Tanggal PI</option>
                  <option value="a.SpANo">Kode Supplier</option>
                  <option value="e.SpNm">Nama Supplier</option>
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
                  <div class="input-group input-group-sm " >
                    <input type="text" placeholder="Search" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword" value="<?php echo $q ?>"> 
                    <div class="input-group-btn">
                      <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-sm-offset-6 col-sm-6">
                <div class="form-group">
                  <label class="control-label col-sm-6 ">Status Finalize :</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="f" id="f" onchange="getData(0)">
                      <option value=""></option>
                      <option value="1">Sudah</option>
                      <option value="0">Belum</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="col-sm-8">
                <div class="input-group">
                  <select class="form-control input-sm" name="kolom_order" id="kolom_order">
                    <option value="" selected="">No.</option>
                    <!-- <option value="d.UsrNm">User</option> -->
                  </select>
                  <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">
                    <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                    <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
                    <span class="label label-default"> Belum Final</span>
                    <span class="label label-success"> Sudah Final</span>
                  </span>
                </div>
              </div>            
            </div>
            <?php echo $this->ajax_pagination->create_script() ?>
            <div class="box-body" id="tbl_data">
              <div class="table-responsive" >
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th class="text-center">No</th>
                      <!-- <th class="text-center">User</th> -->
                      <!-- <th class="text-center">Tanggal</th> -->
                      <th class="text-center">PI #</th>
                      <th class="text-center">Tanggal</th>
                      <th class="text-center">Kode Supplier</th>
                      <th class="text-center">Nama Supplier</th>
                      <th class="text-center">PPh</th>
                      <th class="text-center">Tarif PPh</th>
                      <th class="text-center">PPh 4 (2)</th>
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

<div class="modal bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus PI</h4>
      </div>
      <div class="modal-body">
        <p>Yakin hapus Proforma Invoice dengan nomor <strong><span id="hps_pi"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="button" name="hapus" id="btnhapus" onclick="do_hapus_pi()" class="btn btn-danger"><i class="fa fa-trash-o"></i> Hapus</button>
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
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Konfirmasi Lock PO</h4>
      </div>
      <div class="modal-body">
        <p>Yakin mengunci(lock) / buka kunci (unlock) transaksi PO dengan nomor <strong><span id="lo_po"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="button" name="lock" id="btnlock" value="" onclick="do_lock($(this).val())" class="btn btn-danger"><i class="fa fa-lock"></i> Lock</button>
          <button type="button" name="unlock" style="display: none;" id="btnunlock" value="" onclick="do_lock($(this).val())" class="btn btn-success"><i class="fa fa-unlock-alt"></i> Unlock</button>
        </p>
      </div>
    </div>
  </div>
</div>

<div class="modal" id="modalfinalize" tabindex="-1" role="dialog" aria-labelledby="modalfinalize">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Finalize PI</h4>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Tanggal Finalize</label>
          <input readonly type="text" name="tglfinalize" id="tglfinalize" class="form-control dat" value="<?php echo date('d/m/Y') ?>">
        </div>
        <div class="form-group">
          <label>Keterangan</label>
          <textarea name="ketfinalize" id="ketfinalize" class="form-control"></textarea> 
        </div>
        <p class="text-right">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>&nbsp;
          <button type="button" id="btnhapus" value="" onclick="finalizeok()" class="btn btn-success"><i class="fa fa-check"></i> Proses</button>
        </p>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  $(function() {
    getData(0)
    show_detail(0, true, false)
  })

  function ganti_tab(tab) {
    $('.isi-container a[href="#'+tab+'"]').tab('show')
  }

  async function show_detail(id=0, read=false, tab=true) {
    if(<?php echo cek_akses('pok-1')?"1":"0"; ?>==0) {
      showMsg("Peringatan", "Anda Tidak Punya Akses")
    } else {
      if(tab) {
        ganti_tab('detail')
      }
      if(!read) {
        $('#btn_baru').attr("disabled", true)
        $('#btn_edit').attr("disabled", true)
        $('#btn_hapus').attr("disabled", true)
        $('#btn_finalize').attr("disabled", true)
        $('#btn_cetak').attr("disabled", true)
        $('#btn_simpan').removeAttr("disabled")
        $('#btn_batal').removeAttr("disabled")
      } else {
        $('#btn_baru').removeAttr("disabled")
        $('#btn_edit').removeAttr("disabled")
        $('#btn_hapus').removeAttr("disabled")
        $('#btn_finalize').removeAttr("disabled")
        $('#btn_cetak').removeAttr("disabled")
        $('#btn_simpan').attr("disabled", true)
        $('#btn_batal').attr("disabled", true)
      }
      var edit = (id!=0 && !read) ? true : false
      var d = await ajaxx('create', {id:id, edit:edit, read:read})
      $("#detail").html(d)
      // getData(0)
    }
  }

  function valid(paren) {
    input = $(paren).find("input.required")
    for (var i = 0; i < input.length; i++) {
      if($(input[i]).val().trim()=="") {
        showMsg('Peringatan', 'Mohon isi field', function() { $(input[i]).focus() })
        return false
      }
    }
    if($('#SpANo').val().trim()=="") {
      showMsg('Peringatan', 'Mohon isi supplier', function() { $('#nama_sup').focus() })
      return false
    }
    if($('#PIAlmt').val().trim()=="") {
      showMsg('Peringatan', 'Mohon isi alamat', function() { $('#PIAlmt').focus() })
      return false
    }
    return true
  }

  async function simpan() {
    if(valid('#detail')) {
      form = $('#detail form')
      inp = $(form).find('input, textarea, select')
      var post = {}
      for(var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val()
      }
      post['PIFP'] = ($("[name='PIFP']").is(":checked") ? "Y" : "N")
      post['PIPPh'] = ($("[name='PIPPh']").is(":checked") ? "Y" : "N")
      post['PIPPhE'] = ($("[name='PIPPhE']").is(":checked") ? "Y" : "N")
      post['PITarifPPh'] = $("[name='PITarifPPh']").prop('checked')
      var d = await ajaxx('create_action', post)
      d = JSON.parse(d)
      if(d['stat']==0) {
        showMsg('Peringatan', d['info'])
      } else {
        showMsg('Sukses', d['info'])
        show_detail(d['piano'], true)
      }
    }
  }

  async function edit() { 
    var id = $('#PIANo').val().trim()
    if(id=="") {
      showMsg('Peringatan', 'Mohon pilih data')
    } else if(await ajaxx('cek_finalize', {PIANo:id})==1) {
      showMsg('Peringatan', 'PI sudah finalize, tidak dapat Hapus/Edit')
    } else {
      show_detail(id)
    }
  }

  async function hapus() { 
    var id = $('#PIANo').val().trim()
    $('#hps_pi').html(id)
    if(id=="") {
      showMsg('Peringatan', 'Mohon pilih data')
    } else if(await ajaxx('cek_finalize', {PIANo:id})==1) {
      showMsg('Peringatan', 'PI sudah finalize, tidak dapat Hapus/Edit')
    } else {
      $('#modalHapus').modal('show')
    }
  }

  async function do_hapus_pi() {
    $('#modalHapus').modal('hide')
    show_detail(0, true, false)
    await ajaxx('hapus', {id:$('#PIANo').val()})
    getData(0)
    ganti_tab('daftar')
  }

  function batal() { show_detail($('#PIANo').val(), true) }

  async function finalize() {
    var p = $('#PIANo').val()
    if(<?=cek_akses('fnlpi')?"1":"0"?>==0) {
      showMsg("Peringatan", "Anda Tidak Punya Akses")
    } else if(p.trim()=='') {
      showMsg("Peringatan", "Mohon pilih data")
    } else if(await ajaxx('cek_finalize', {PIANo: p})!='0') {
      swal({
        title: "Peringatan",
        text: "PI ini sudah Finalize, batalkan?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      }).then((val) => {
        if(val) { batal_finalize() }
      })
    } else {
      ganti_tab('detail')
      $('#modalfinalize').modal('show')
    }
  }

  async function finalizeok() {
    var d = { 
      id: $('#PIANo').val(), 
      tgl: $('#tglfinalize').val(), 
      ket: $('#ketfinalize').val() 
    }
    await ajaxx('do_finalize', d)
    show_detail($('#PIANo').val(), true)
    $('#modalfinalize').modal('hide')
  }

  async function batal_finalize() {
    var d = { id: $('#PIANo').val(), tgl: '', ket: '' }
    await ajaxx('do_finalize', d)
    show_detail($('#PIANo').val(), true)
    $('#modalfinalize').modal('hide')
  }

  async function ajaxx(url, data={}) {
    try {
      let result = await $.ajax({
        url: site+"pi/"+url,
        type: "post",
        data: data
      })
      return result
    } catch(error) { console.error(error) }
  }

</script>
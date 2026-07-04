<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
     Performa PO Referensi SO
   </h1>
   <ol class="breadcrumb">
    <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active"><a>Data PO Ref. SO</a></li>
  </ol>
</section>

<section class="content">
  <div class="action-container">
    <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-plus-circle "></i></button>
    <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>
    <button type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o "></i></button>
    <div class="action-devider"></div>
    <a disabled="true" onclick="cetak_po()" id="btn_cetak" title="Cetak Struk" class="btn btn-default btn-block">
      <i class="fa fa-print "></i>
    </a>
    <div class="action-devider"></div><div class="action-devider"></div>
    <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>
    <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
  </div>

  <div class="nav-tabs-custom isi-container">
    <ul class="nav nav-tabs" role="tablist">
      <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail PO ref SO</a></li>
      <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar PO ref SO</a></li>
    </ul>

    <div class="tab-content" style="padding: 0">
      <div role="tabpanel" class="tab-pane" id="detail" style="min-height: 450px;">

      </div>
      <div role="tabpanel" class="tab-pane active" id="daftar" style="min-height: 450px;">
        <!-- list -->
        <div class="box box-primary">
          <div class="box-header form-horizontal">
            <div class="col-sm-offset-6 col-sm-6">
              <div class="form-group">
                <div class="col-sm-offset-3 col-sm-3">
                  <select class="form-control input-sm" name="kolom" id="kolom">
                    <option value="a.PSANo"> PO ref SO</option>
                    <option value="a.POTgl"> Tanggal</option>
                    <option value="e.UsrNm"> User</option>
                    <option value="b.SpANo"> Kode Supplier</option>
                    <option value="b.SpNm"> Supplier</option>
                    <option value="a.POTag"> Tag</option>
                    <option value="c.SaANo"> Kode Sales</option>
                    <option value="c.SaNm"> Sales</option>
                    <option value="a.POAlmt"> Alamat</option>
                    <option value="a.POKet"> Keterangan</option>
                    <option value="a.POSopir"> Sopir</option>
                    <option value="a.POstMemo"> Memo</option>
                    <option value="a.POBookTgl"> Booking</option>
                  </select>
                </div>
                <div class="col-sm-6">
                  <div class="input-group input-group-sm " >
                    <?php 
                    $q = "";
                    if ($this->input->get('q')) {
                      $q = $this->input->get('q');
                      $q = str_replace_first("_","/",$q);
                    }
                    ?>
                    <input type="text" placeholder="Pencarian" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword" value="<?php echo $q ?>"> 
                    <div class="input-group-btn">
                      <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-sm-offset-6 col-sm-6">
              <div class="form-group">
                <label class="control-label col-sm-6 ">. :</label>
                <div class="col-sm-6">
                  <select class="form-control input-sm">
                    <option value="N">TIDAK</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-sm-6 ">Status BL/Pengakuan Pembelian :</label>
                <div class="col-sm-6">
                  <select class="form-control input-sm" name="bl" id="bl" onchange="getData(0)">
                    <option value=""></option>
                    <option value="SUDAH BL">Sudah BL</option>
                    <option value="BELUM BL">Belum BL</option>
                  </select>
                </div>
              </div>
            </div>
            <?php
            $p = "";
            if ($this->input->get('p')) {
              $p = $this->input->get('p');
            }
            ?>
            <div class="col-sm-offset-6 col-sm-6">
              <div class="form-group">
                <div class="col-sm-offset-3 col-sm-3">
                 <select class="form-control input-sm text-right" name="kode_field" id="kode_field">
                  <option value="f.PdANo">Kode Produk</option>
                  <option value="f.PdNm">Nama Produk</option>
                  <option value="g.MrANo">Kode Merk</option>
                  <option value="g.MrNm">Nama Merk</option>
                </select>
              </div>
              <div class="col-sm-6">
                <input value="<?php echo $p ?>" type="text" class="form-control input-sm" name="kode" id="kode" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 
              </div>
            </div>
          </div>
          <div class="col-sm-6">
            <label class="checkbox-inline"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
            <label class="checkbox-inline"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
          </div>
        </div>
        <?php echo $this->ajax_pagination->create_script(); ?>
        <div class="box-body" id="tbl_data">
          <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th class="text-center">No</th>
                  <th class="text-center">User</th>
                  <th class="text-center">Tanggal</th>
                  <th class="text-center">Tipe SO</th>
                  <th class="text-center">PO #</th>
                  <th class="text-center">Kode Supplier</th>
                  <th class="text-center">Nama Supplier</th>
                  <th class="text-center">Tag</th>
                  <th class="text-center">Kode Sales</th>
                  <th class="text-center">Nama Sales</th>
                  <th class="text-center">Alamat</th>
                  <th class="text-center">Keterangan</th>
                  <th class="text-center">Sopir</th>
                  <th class="text-center">.</th>
                  <th class="text-center">Pajangan</th>
                  <th class="text-center">Memo</th>
                  <th class="text-center">Booking</th>
                  <th class="text-center">Tgl Booking</th>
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
        <p>Yakin hapus PO ref SO dengan nomor <strong><span id="hps_do"></span></strong>?</p>
        <p class="text-right">
          <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
          <button type="submit" name="hapus" id="btnhapus" value="" class="btn btn-danger" onclick="hapus_po($(this).val())"><i class="fa fa-trash-o"></i> Hapus</button>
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

  function show_detail(PSANo = "", tab = true) {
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
      url: site+"porefso/read",
      type: "post",
      data: {'PSANo':PSANo}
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
    if (<?php echo cek_akses('poso-1')?"1":"0"; ?>==0) {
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
          url: site+"porefso/create"+id,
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
    if (<?php echo cek_akses('poso-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else if($('#fnl').val()!=""){
      showMsg("Peringatan","Tidak dapat dihapus, SO sudah Final");
    }else{

      if ($("#po_sts").val()=="SUDAH BL") {
        showMsg("Peringatan","PO yang sudah di BL tidak dapat diubah/dihapus");
      } else {
        PSANo = $("#detail input#PSANo").val();
        if (PSANo.trim()=="") {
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
            url: site+"porefso/update",
            type: "post",
            data: {'PSANo':PSANo}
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
    if (<?php echo cek_akses('poso-4')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else if($('#fnl').val()!=""){
      showMsg("Peringatan","Tidak dapat dihapus, SO sudah Final");
    }else{
      if ($("#po_sts").val()=="SUDAH BL") {
        showMsg("Peringatan","PO yang sudah di BL tidak dapat diubah/dihapus");
      } else {
        PSANo = $("#detail input#PSANo").val();
        if (PSANo.trim()==""){
          showMsg("Peringatan","Silahkan pilih data dahulu");
        } else{
          $('#modalHapus #hps_po').text(PSANo);
          $('#modalHapus #btnhapus').val(PSANo);
          $('#modalHapus').modal('show');
        }
      }
    }
  }

  function hapus_po(PSANo) {
    $.ajax({
      url: site+"porefso/delete",
      type: "post",
      data: {'PSANo':PSANo}
    })
    .done(function (data){
      $('#modalHapus').modal('hide');
      if (data.trim()=="OK") {
        showMsg('Informasi','Data PO <strong>'+PSANo+'</strong> berhasil dihapus');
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
    PSANo = $("#detail input#PSANo").val();
    if (PSANo.trim()==""){
      showMsg("Peringatan","Silahkan pilih data dahulu");
    } else {
      $('#modalLock #lo_po').text(PSANo);
      $('#modalLock #btnlock').val(PSANo);
      $('#modalLock #btnunlock').val(PSANo);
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

  function do_lock(PSANo) {
    $.ajax({
      url: site+"porefso/lock",
      type: "post",
      data: {'PSANo':PSANo}
    })
    .done(function (data){
      $('#modalLock').modal('hide');
      if (data.trim()=="lock") {
        showMsg('Informasi','Data PO <strong>'+PSANo+'</strong> berhasil dilock');
        show_detail(PSANo);
        $('#btn_lock').html('<i class="fa fa-lock "></i>');
      } if (data.trim()=="unlock") {
        showMsg('Informasi','Data PO <strong>'+PSANo+'</strong> berhasil diunlock');
        show_detail(PSANo);
        $('#btn_lock').html('<i class="fa fa-unlock-alt "></i>');
      } else if(data.trim()=="notfound"){
        showMsg("Peringatan","Data tidak ditemukan");
        show_detail(PSANo);
      } 
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function cetak_po() {
    if (<?php echo cek_akses('poso-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    }else{
      poano = $("#detail input#PSANo").val();
      if (poano.trim()!="") {
          swal("Konfirmasi","Cetak "+poano+" pada kertas ukuran setengah halaman?",{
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
              poano = poano.replace('/','_');
              window.open('porefso/pdf/'+poano+'/'+val,'_blank');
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

  function cek_qtypo() {
    tr = $('#tbl_produk tbody>tr');
    vld = false;
    for (var i = 0; i < tr.length; i++) {
      qty = $($(tr[i]).find("td")[15]).text();
      if (qty>0) {
        vld = true;
        break;
      }
    }
    if (!vld) {
      showMsg("Peringatan","Silahkan isi quantity barang yang di PO.");
    }
    return vld;
  }

  function upload_lampiran(){
      var fd = new FormData();
        var files = $('#file')[0].files;        
        
           fd.append('file',files[0]);
           fd.append('ps_lampiran',$('#ps_lampiran').val());
           fd.append('ps_tgl_lam',$('#ps_tgl_lam').val());
           fd.append('cek_btn_lamp_ps',$('#cek_btn_lamp_ps').val());
           fd.append('lamp_new_val_ps',$('#lamp_new_val_ps').val());
           fd.append('PSANo',$('#PSANo').val());
           $.ajax({
              url: site+'porefso/aksi_upload_lampiran',
              type: 'post',
              data: fd,
              contentType: false,
              processData: false,
              success: function(response){
                 console.log(response)
              },
           });
        
    }

  function simpan() {
    if(valid('#detail') && cek_qtypo()){
      form = $('#detail form');
      inp = $(form).find('input,textarea,select');
      var post = {};
      for (var i = 0; i < inp.length; i++) {
        post[$(inp[i]).attr('name')] = $(inp[i]).val();
      }
      $.ajax({
        url: site+"porefso/create_action",
        type: "post",
        data : post
      })
      .done(function(data){
        if (data.trim()=="simpan") {
          showMsg('Informasi','Data PO <strong>'+post.PSANo+'</strong> berhasil disimpan');
          show_detail(post.PSANo);
          $('#but_upload').trigger('click');
        } else if(data.trim()=='edit') {
          showMsg('Informasi','Data PO <strong>'+post.PSANo+'</strong> berhasil diubah');
          show_detail(post.PSANo);
          $('#but_upload').trigger('click');
        } else {
          showMsg("Peringatan",data);

        }
        history.pushState(null, null, '<?php echo base_url() ?>porefso');
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR.responseText);
      });
    }
  }


</script>
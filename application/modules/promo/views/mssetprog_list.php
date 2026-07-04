<div class="content-wrapper" style="background: #dde2e2;">

  <section class="content-header">

    <h1>

      Setting Promo

    </h1>

    <ol class="breadcrumb">

      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>

      <li><a href="user">Setting Promo</a></li>

    </ol>

  </section>



  <section class="content">

    <div class="action-container">

      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-file "></i></button>

      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>

      <button type="button" id="btn_hapus" class="btn btn-danger btn-block" title="Hapus Data" onclick="hapus()"><i class="fa fa-trash-o "></i></button>

      <div class="action-devider"></div>

      <button type="button" id="btn_lock" class="btn btn-info btn-block" title="Lock / Unlock" onclick="lock()"><i class="fa fa-lock "></i></button>

      <div class="action-devider"></div><div class="action-devider"></div>

      <button type="button" id="btn_lock" class="btn btn-warning btn-block" title="Copy promo" onclick="copy()"><i class="fa fa-copy "></i></button>



      <div class="action-devider"></div>

      <button type="button" id="btn_cetak" class="btn btn-default btn-block" title="Cetak" onclick="cetak()" ><i class="fa fa-print "></i></button>

      <div class="action-devider"></div><div class="action-devider"></div>

      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>

      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>

    </div>



    <div class="nav-tabs-custom isi-container">

      <ul class="nav nav-tabs" role="tablist">

        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Promo</a></li>

        <li role="presentation" class="active"><a onclick="getData(0)" href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar Promo</a></li>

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

                      <option value=d.DcANo>Diskon</option>

                      <option value="d.DcKet"> Keterangan</option>

                      <option value=d.DcTgl1>Periode</option>

                      <option value=d.DcTgl2>Sampai</option>

                      <option value=d.DcJns>Jenis P/M</option>

                      <option value=d.DcAkum>Tipe Promo</option>

                      <option value=d.DcLock>Lock</option>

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

                      <input onKeydown="Javascript: if (event.keyCode==13) getData(0);" type="text" placeholder="Search" class="form-control" name="q" value="<?php echo $q ?>" id="keyword"> 

                      <div class="input-group-btn">

                        <button class="btn btn-danger" type="button" onclick="getData(0)"><i class="fa fa-refresh"></i></button>

                      </div>

                    </div>

                  </div>

                </div>

                <div class="form-group">

                  <label class="control-label col-sm-6 ">Tipe Promo :</label>

                  <div class="col-sm-6">

                    <select class="form-control input-sm" name="select1" id="select1" onchange="getData(0)">

                      <option value=""></option>

                      <option value="U">Promo Umum</option>

                      <option value="A">Member Akumulatif</option>

                      <option value="B">Utamakan Promo Member</option>

                      <option value="C">Utamakan Promo Umum</option>

                    </select>

                  </div>

                </div>

                <div class="form-group">

                  <label class="control-label col-sm-6 ">Locked :</label>

                  <div class="col-sm-6">

                    <select class="form-control input-sm" name="locked" id="locked" onchange="getData(0)">

                      <option value=""></option>

                      <option value="Y">Ya</option>

                      <option value="N">Tidak</option>

                    </select>

                  </div>

                </div>

                <?php

                $p = "";

                if ($this->input->get('p')) {

                  $p = $this->input->get('p');

                }

                ?>

                <div class="form-group">

                  <div class="col-sm-offset-3 col-sm-3">

                    <select class="form-control input-sm text-right" name="kode_field" id="kode_field">

                      <option value="m.PdANo">Kode Produk</option>

                      <option value="m.PdNm">Nama Produk</option>

                      <option value="g.MrANo">Kode Merk</option>

                      <option value="g.MrNm">Nama Merk</option>

                    </select>

                  </div>

                  <div class="col-sm-6">

                    <input value="<?php echo $p ?>" type="text" class="form-control input-sm" name="kode" id="kode" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 

                  </div>

                </div>

                <div class="form-group">

                  <label class="control-label col-sm-6 ">Supplier</label>

                  <div class="col-sm-6">

                    <input value="" type="text" placeholder="ketik ..." class="form-control input-sm" name="input1" id="input1" onKeydown="Javascript: if (event.keyCode==13) getData(0);"> 

                  </div>

                </div>

              </div>



            </div>

            <?php echo $this->ajax_pagination->create_script() ?>

            <div class="box-body" id="tbl_data">

              <div class="table-responsive">

                <table class="table table-bordered">

                  <thead>

                    <tr>

                      <th width="30px">No</th>

                      <th>Diskon#</th>

                      <th>Tipe</th>

                      <th>Periode</th>

                      <th>Sampai</th>

                      <th>Keterangan</th>

                      <th>Locked</th>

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

<div class="modal fade bs-example-modal-sm" id="modalLock" tabindex="-1" role="dialog">

  <div class="modal-dialog modal-sm" role="document">

    <div class="modal-content">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Konfirmasi Lock Produk</h4>

      </div>

      <div class="modal-body">

        <p>Yakin mengunci(lock) / buka kunci (unlock) promo dengan nomor <strong><span id="lo_pd"></span></strong>?</p>

        <p class="text-right">

          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>

          <button type="button" name="lock" id="btnlock" value="" onclick="do_lock($(this).val())" class="btn btn-danger"><i class="fa fa-lock"></i> Lock</button>

          <button type="button" name="unlock" style="display: none;" id="btnunlock" value="" onclick="do_lock($(this).val())" class="btn btn-success"><i class="fa fa-unlock-alt"></i> Unlock</button>

        </p>

      </div>

    </div>

  </div>

</div>



<div class="modal fade bs-example-modal-sm" id="modalcopy" tabindex="-1" role="dialog">

  <div class="modal-dialog modal-sm" role="document">

    <div class="modal-content">

      <div class="modal-header">

        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-copy"></i> Konfirmasi Copy Promo</h4>

      </div>

      <div class="modal-body">

        <div class="form-group">

          <label>No Setting Promo</label>

          <input readonly type="text" id="discano" class="form-control">

        </div>

        <div class="form-group">

          <textarea readonly id="discket" class="form-control"></textarea> 

        </div>

        <div class="form-group">

          <button onclick="proses_copy()" type="button" class="btn btn-success"><i class="fa fa-check"></i> Proses</button>

        </div>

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

      getData(0);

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

        // console.log($(input[i]));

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



  function show_detail(DcANo = "", tab = true) {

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

      url: site+"promo/read",

      type: "post",

      data: {'DcANo':DcANo}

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

    if (<?php echo cek_akses('md-1')?"1":"0"; ?>==0) {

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

          url: site+"promo/create"+id,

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

    if (<?php echo cek_akses('md-2')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    }else{



      DcANo = $("#detail input#DcANo").val();

      if (DcANo.trim()=="") {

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

          url: site+"promo/update",

          type: "post",

          data: {'DcANo':DcANo}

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



  function hapus(){

    if (<?php echo cek_akses('md-4')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    }else{



      DcANo = $("#detail input#DcANo").val();

      if (DcANo.trim()==""){

        showMsg("Peringatan","Silahkan pilih data dahulu");

      } else {

        $('#modalHapus #hps_do').text(DcANo);

        $('#modalHapus #btnhapus').val(DcANo);

        $('#modalHapus').modal('show');

      }

    }

  }



  function hapus_ya(DcANo) {

    $.ajax({

      url: site+"promo/delete",

      type: "post",

      data: {'DcANo':DcANo}

    })

    .done(function (data){

      $('#modalHapus').modal('hide');

      if (data.trim()=="OK") {

        showMsg('Informasi','Data Promo <strong>'+DcANo+'</strong> berhasil dihapus');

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



  function batal() {

    show_detail();

  }



  function valid_tbl() {

    inp = $('#tbl_produk tbody>tr');

    vld = false;

    if (inp.length>0) {vld = true;}

    if (!vld) {

      showMsg("Peringatan","Silahkan tambahkan min 1 produk");

    }

    return vld;

  }

  function simpan() {

    if(valid('#detail') && valid_tbl()){

      form = $('#detail form');

      inp = $(form).find('input,textarea,select');

      var post = {};

      for (var i = 0; i < inp.length; i++) {

        if ($(inp[i]).attr("type")=="radio" || $(inp[i]).attr("type")=="checkbox") {

          if($(inp[i]).is(":checked")){

            post[$(inp[i]).attr('name')] = $(inp[i]).val();

          }

        } else {

          post[$(inp[i]).attr('name')] = $(inp[i]).val();

        }

      }

      console.log(post);

      cekhpp = $("#inchpp").is(":checked");

      if (cekhpp==true && parseFloat($("#dis_hpp1").val())<=0 && parseFloat($("#dis_hpp2").val())<=0 && parseFloat($("#dis_hpp3").val())<=0 && parseFloat($("#dis_hpp3rp").val())<=0) {

        showMsg("Peringatan","Include Hpp Tidak Boleh Kosong");

      // }else if($('.hppover').length > 0){

      }else if(banding_hpp_hj()){

        $.ajax({

          url: site+"promo/create_action",

          type: "post",

          data : post

        }).done(function (data){

          ex = data.split("|");

          if (ex[0].trim()=="simpan") {

            showMsg('Informasi','Promo <strong>'+ex[1]+'</strong> berhasil disimpan');

            show_detail(ex[1]);

          } else if(ex[0].trim()=='edit') {

            showMsg('Informasi','Promo <strong>'+ex[1]+'</strong> berhasil diubah');

            show_detail(ex[1]);

          } else {

            showMsg("Peringatan",data);

          }

          history.pushState(null, null, '<?php echo base_url() ?>promo');

        })

        .fail(function (jqXHR, textStatus, errorThrown){

          console.error("The following error occurred: "+textStatus, errorThrown);

          console.log(jqXHR.responseText);

        });

      }

    }

  }



  function banding_hpp_hj() {

    let zonk = 0

    let data = $('.vtdhpp')

    data.each(function () {

      let pd  = $(this).attr('data-pd')

      let hpp = parseInt($(this).val())

      let hj  = parseInt($('.vtdhj[data-pd="'+pd+'"]').val())

      console.log(pd, hpp, hj)

      if(hpp>hj) {

        zonk = zonk+1

        $(this).closest('tr').addClass('danger')

      } else {

        $(this).closest('tr').removeClass('danger')

      }

    })

    if(zonk>0) {

      showMsg("Peringatan", "Ada produk yg HPP-nya Lebih tinggi dari Harga Jual");

      return false

    } else {

      return true

    }

  }



  function banding_hpp_hj_old() {

    if($("#inchpp").prop("checked")) {

      let disrp = parseInt($('#disrp').val().replace(/,/g, ""))

      let dhprp = parseInt($('#dis_hpp3rp').val().replace(/,/g, ""))

      let base  = (dhprp>disrp ? dhprp : disrp)*10

      if(disrp==0 && dhprp==0) {

        base = 10000

      }



      // hitung hj 

      let prsa = base - (base * parseInt($('#dis1').val().replace(/,/g, "")) / 100)

      let prsb = prsa - (prsa * parseInt($('#dis2').val().replace(/,/g, "")) / 100)

      let prsc = prsb - (prsb * parseInt($('#dis3').val().replace(/,/g, "")) / 100)

      let hj   = prsc - disrp



      // hitung hpp 

      let hppa = base - (base * parseInt($('#dis_hpp1').val().replace(/,/g, "")) / 100)

      let hppb = hppa - (hppa * parseInt($('#dis_hpp2').val().replace(/,/g, "")) / 100)

      let hppc = hppb - (hppb * parseInt($('#dis_hpp3').val().replace(/,/g, "")) / 100)

      let hpp  = hppc - dhprp



      console.log('hpp: '+hpp+' | hj:'+hj)

      let s = hpp>hj ? false : true

      if(!s) {

        showMsg("Peringatan", "HPP Lebih tinggi dari Harga Jual\n\n\n(Base: "+base+", HPP: "+hpp+", HJ: "+hj+")");

      }

      return s

    } else {

      return true

    }

  }



  function lock(){

    if (<?php echo cek_akses('md-3')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    }else{



      DcANo = $("#detail input#DcANo").val();

      if (DcANo.trim()==""){

        showMsg("Peringatan","Silahkan pilih data dahulu");

      } else {

        $('#modalLock #lo_po').text(DcANo);

        $('#modalLock #btnlock').val(DcANo);

        $('#modalLock #btnunlock').val(DcANo);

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



  function do_lock(DcANo) {

    $.ajax({

      url: site+"promo/lock",

      type: "post",

      data: {'DcANo':DcANo}

    })

    .done(function (data){

      $('#modalLock').modal('hide');

      if (data.trim()=="lock") {

        showMsg('Informasi','PROMO Diskon <strong>'+DcANo+'</strong> berhasil dilock');

        show_detail(DcANo);

        $('#btn_lock').html('<i class="fa fa-lock "></i>');

      } if (data.trim()=="unlock") {

        showMsg('Informasi','PROMO Diskon <strong>'+DcANo+'</strong> berhasil diunlock');

        show_detail(DcANo);

        $('#btn_lock').html('<i class="fa fa-unlock-alt "></i>');

      } else if(data.trim()=="notfound"){

        showMsg("Peringatan","Data tidak ditemukan");

        show_detail(DcANo);

      } 

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+textStatus, errorThrown);

      console.log(jqXHR.responseText);

    });

  }

  function cetak() {

    if (<?php echo cek_akses('md-5')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    }else{

      DcANo = $("#detail input#DcANo").val();

      if (DcANo.trim()!="") {

        swal("Konfirmasi","Cetak "+DcANo+" pada kertas ukuran setengah halaman?",{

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

            DcANo = DcANo.replace('/','_');

            window.open('promo/pdf/'+DcANo+'/html/'+val,'_blank');

          }

        });

      } else {

        showMsg("Peringatan","Silahkan pilih data dahulu");

      }

    }

  }

  function copy() {

    DcANo = $("#detail input#DcANo").val();

    DcKet = $('#detail #DcKet').val();

    if (DcANo.trim()==""){

      showMsg("Peringatan","Silahkan pilih data dahulu");

    } else {

      $('#modalcopy #discano').val(DcANo.trim());

      $('#modalcopy #discket').val(DcKet.trim());

      $('#modalcopy').modal("show");

    }

  }

  function proses_copy() {

    DcANo = $("#modalcopy #discano").val();

    $.ajax({

      url: site+"promo/copy_produk",

      type: "post",

      data :{'DcANo':DcANo},

    })

    .done(function (data){

      ex = data.split("|");

      if (ex[0].trim()=="simpan") {

        show_detail(ex[1].trim(), false);

        showMsg("Informasi", "Setting Promo "+ex[1]+" Berhasil");

      }

      $('#modalcopy').modal("hide");

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+textStatus, errorThrown);

      console.log(jqXHR.responseText);

    });

  }



  function jenis_ganti() {

    if($('#jenis').val()=='M') {

      $('.prod-only').hide()

    } else {

      $('.prod-only').show()

    }

  }



</script>
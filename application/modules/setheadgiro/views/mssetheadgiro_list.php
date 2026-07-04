<div class="content-wrapper" style="background: #dde2e2;">

  <section class="content-header">

    <h1>

      Setting Header Giro & Transaksi

    </h1>

    

    <ol class="breadcrumb">

      <li><a href="<?php  echo base_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>

      <li><a href="<?php  echo base_url() ?>setheadgiro">Setting Header Giro & Transaksi</a></li>

    </ol>

  </section>



  <section class="content">

    <div class="action-container">

      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>

      <div class="action-devider"></div>

      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>

      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>

    </div>



    <div class="nav-tabs-custom isi-container">

      <ul class="nav nav-tabs" role="tablist">

        <li role="presentation" class="active"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Setting</a></li>

      </ul>



      <div class="tab-content" style="padding: 0">

        <div role="tabpanel" class="tab-pane active" id="tdetail" style="min-height: 450px;">

         <form action="" method="post">

        <div class="box box-primary">

          <div class="box-header with-border">



          </div>

          <div class="box-body form-horizontal">

            <div class="col-md-6">

              <div class="panel panel-default" style="border: 2px #ccc dotted;margin:5px;padding:10px;">

                <b style="font-size:16px;color:Red;">Jurnal Manual Giro Masuk</b>

                <div class="panel-body form-horizontal">

                  <div class="row">

                    <div class="col-md-5">

                      <label>Akun Perkiraan</label>

                      <input type="text" class="form-control input-sm" name="header_jurnal_giro_masuk[accperkiraan][acc]" value="<?=$header_jurnal_giro_masuk->accperkiraan->acc?>" id="jurnal_giro_masuk" readonly placeholder="Ketik"/>

                    </div>

                    <div class="col-md-7">

                      <label>Nama Perkiraan</label>

                      <input type="text" readonly class="form-control input-sm" name="header_jurnal_giro_masuk[accperkiraan][acc_name]"  value="<?=$header_jurnal_giro_masuk->accperkiraan->acc_name?>"  id="nmjurnal_giro_masuk" />

                    </div>

                  </div>

                  <div class="row">

                    <div class="form-group col-md-5">

                      <label>Departemen</label>

                      <input placeholder="Ketik" type="text" class="form-control input-sm" name="header_jurnal_giro_masuk[departemen][acc]"  value="<?=$header_jurnal_giro_masuk->departemen->acc?>"  readonly id="dep_giro_masuk"  />

                    </div>

                    <div class="form-group col-md-7">

                      <label>Nama Departemen</label>

                        <input type="search" readonly class="form-control input-sm" name="header_jurnal_giro_masuk[departemen][acc_name]" id="nmdep_giro_masuk"  value="<?=$header_jurnal_giro_masuk->departemen->acc_name?>"  readonly />

                    </div>

                  </div>

                </div>

              </div>

            </div>



            <div class="col-md-6">

              <div class="panel panel-default" style="border: 2px #ccc dotted;margin:5px;padding:10px;background-color:#fafafa;">

                <b style="font-size:16px;color:Red;">Jurnal Manual Giro Keluar</b>

                <div class="panel-body form-horizontal">

                  <div class="row">

                    <div class="col-md-5">

                      <label>Akun Perkiraan</label>

                      <input type="search" class="form-control input-sm" name="header_jurnal_giro_keluar[accperkiraan][acc]" id="jurnal_giro_keluar"  value="<?=$header_jurnal_giro_keluar->accperkiraan->acc?>"  readonly placeholder="Ketik"/>

                    </div>

                    <div class="col-md-7">

                      <label>Nama Perkiraan</label>

                        <input type="search" readonly class="form-control input-sm" name="header_jurnal_giro_keluar[accperkiraan][acc_name]"  id="nmjurnal_giro_keluar"  value="<?=$header_jurnal_giro_keluar->accperkiraan->acc_name?>"  />

                    </div>

                  </div>

                  <div class="row">

                    <div class="form-group col-md-5">

                      <label>Departemen</label>

                      <input placeholder="Ketik" type="text" class="form-control input-sm" name="header_jurnal_giro_keluar[departemen][acc]" readonly id="dep_giro_keluar" value="<?=$header_jurnal_giro_keluar->departemen->acc?>"   />

                    </div>

                    <div class="form-group col-md-7">

                      <label>Nama Departemen</label>

                        <input type="search" readonly class="form-control input-sm" name="header_jurnal_giro_keluar[departemen][acc_name]" id="nmdep_giro_keluar" readonly value="<?=$header_jurnal_giro_keluar->departemen->acc_name?>"  />

                    </div>

                  </div>

                </div>

              </div>

            </div>



            <div class="col-md-6">

              <div class="panel panel-default" style="border: 2px #ccc dotted;margin:5px;padding:10px;">

              <b style="font-size:16px;color:Red;">Jurnal Manual Transfer Masuk</b>

                <div class="panel-body form-horizontal">

                  <div class="row">

                    <div class="col-md-5">

                      <label>Akun Perkiraan</label>

                      <input type="search" class="form-control input-sm" name="header_jurnal_transfer_masuk[accperkiraan][acc]" id="jurnal_transfer_masuk" readonly placeholder="Ketik" value="<?=$header_jurnal_transfer_masuk->accperkiraan->acc?>" />

                    </div>

                    <div class="col-md-7">

                      <label>Nama Perkiraan</label>

                        <input type="search" readonly class="form-control input-sm" name="header_jurnal_transfer_masuk[accperkiraan][acc_name]"  id="nmjurnal_transfer_masuk" value="<?=$header_jurnal_transfer_masuk->accperkiraan->acc_name?>"  />

                    </div>

                  </div>

                  <div class="row">

                    <div class="form-group col-md-5">

                      <label>Departemen</label>

                      <input placeholder="Ketik" type="text" class="form-control input-sm" name="header_jurnal_transfer_masuk[departemen][acc]" readonly id="dep_transfer_masuk" value="<?=$header_jurnal_transfer_masuk->departemen->acc?>"   />

                    </div>

                    <div class="form-group col-md-7">

                      <label>Nama Departemen</label>

                        <input type="search" readonly class="form-control input-sm" name="header_jurnal_transfer_masuk[departemen][acc_name]" id="nmdep_transfer_masuk" readonly value="<?=$header_jurnal_transfer_masuk->departemen->acc_name?>"  />

                    </div>

                  </div>

                </div>

              </div>

            </div>



            <div class="col-md-6">

              <div class="panel panel-default" style="border: 2px #ccc dotted;margin:5px;padding:10px;background-color:#fafafa;">

              <b style="font-size:16px;color:Red;">Jurnal Manual Transfer Keluar</b>

                <div class="panel-body form-horizontal">

                  <div class="row">

                    <div class="col-md-5">

                      <label>Akun Perkiraan</label>

                      <input type="search" class="form-control input-sm" name="header_jurnal_transfer_keluar[accperkiraan][acc]" id="jurnal_transfer_keluar" readonly  placeholder="Ketik" value="<?=$header_jurnal_transfer_keluar->accperkiraan->acc?>" />

                    </div>

                    <div class="col-md-7">

                      <label>Nama Perkiraan</label>

                        <input type="search" readonly class="form-control input-sm" name="header_jurnal_transfer_keluar[accperkiraan][acc_name]"   id="nmjurnal_transfer_keluar" value="<?=$header_jurnal_transfer_keluar->accperkiraan->acc_name?>"  />

                    </div>

                  </div>

                  <div class="row">

                    <div class="form-group col-md-5">

                      <label>Departemen</label>

                      <input placeholder="Ketik" type="text" class="form-control input-sm" name="header_jurnal_transfer_keluar[departemen][acc]" readonly id="dep_transfer_keluar"  value="<?=$header_jurnal_transfer_keluar->departemen->acc?>"   />

                    </div>

                    <div class="form-group col-md-7">

                      <label>Nama Departemen</label>

                        <input type="text" readonly class="form-control input-sm" name="header_jurnal_transfer_keluar[departemen][acc_name]" id="nmdep_transfer_keluar"  readonly value="<?=$header_jurnal_transfer_keluar->departemen->acc_name?>"  />

                    </div>

                  </div>

                </div>

              </div>

            </div>



          </div>

        </div>

      </div>

    </div>

  </section>

</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type='text/javascript'>

  function simpan() {

    $('#btn_simpan').attr('disabled', true);

    $('#btn_batal').attr('disabled', true);

    form = $('#tdetail form');

    inp = $(form).find('input');

    var post = {};

      for (var i = 0; i < inp.length; i++) {

        post[$(inp[i]).attr('name')] = $(inp[i]).val();

      }

    $.ajax({

        url: site+"setheadgiro/create_action",

        type: "post",

        data: post,

        beforeSend: function(){

          $("#loading").show();

        },

        success: function(data) {

        showMsg("Informasi","Data setting berhasil disimpan");

        $("#loading").hide();

        $('#jurnal_giro_masuk').attr('readonly', true);

        $('#dep_giro_masuk').attr('readonly', true);

        $('#jurnal_giro_keluar').attr('readonly', true);

        $('#dep_giro_keluar').attr('readonly', true);

        $('#jurnal_transfer_masuk').attr('readonly', true);

        $('#dep_transfer_masuk').attr('readonly', true);

        $('#jurnal_transfer_keluar').attr('readonly', true);

        $('#dep_transfer_keluar').attr('readonly', true);

      },

      error: function(jqXHR, exception)

      {

        if (exception!="abort") {

          toast("Error: Terjadi Kesalahan<br> Code: "+exception+" "+jqXHR.status,"<i class=\'fa fa-warning \'></i>","fadeout","center");

          console.log(jqXHR.responseText);

        }

      }



    });

  }



  function edit(){

    $('#jurnal_giro_masuk').removeAttr("readonly");

    $('#dep_giro_masuk').removeAttr("readonly");

    $('#jurnal_giro_keluar').removeAttr("readonly");

    $('#dep_giro_keluar').removeAttr("readonly");

    $('#jurnal_transfer_masuk').removeAttr("readonly");

    $('#dep_transfer_masuk').removeAttr("readonly");

    $('#jurnal_transfer_keluar').removeAttr("readonly");

    $('#dep_transfer_keluar').removeAttr("readonly");

    $('#btn_simpan').removeAttr('disabled', true);

    $('#btn_batal').removeAttr('disabled', true);

  }



  function batal(){

    $('#jurnal_giro_masuk').attr("readonly", true);

    $('#dep_giro_masuk').attr("readonly", true);

    $('#jurnal_giro_keluar').attr("readonly", true);

    $('#dep_giro_keluar').attr("readonly", true);

    $('#jurnal_transfer_masuk').attr("readonly", true);

    $('#dep_transfer_masuk').attr("readonly", true);

    $('#jurnal_transfer_keluar').attr("readonly", true);

    $('#dep_transfer_keluar').attr("readonly", true);

    $('#btn_simpan').attr('disabled', true);

    $('#btn_batal').attr('disabled', true);

  }



  $('#jurnal_giro_masuk').autocomplete({

      serviceUrl: site+'setheadgiro/cari',

      autoSelectFirst:true,

      width: 'auto',

      onSelect: function (data){

        $('#jurnal_giro_masuk').val(''+data.id);

        $('#nmjurnal_giro_masuk').val(''+data.nama);

      }

    });



   $('#jurnal_giro_keluar').autocomplete({

      serviceUrl: site+'setheadgiro/cari',

      autoSelectFirst:true,

      width: 'auto',

      onSelect: function (data){

        $('#jurnal_giro_keluar').val(''+data.id);

        $('#nmjurnal_giro_keluar').val(''+data.nama);

      }

    });

    

    $('#dep_giro_masuk').autocomplete({

      serviceUrl: site+'setheadgiro/cari_dep',

      autoSelectFirst:true,

      width: 'auto',

      onSelect: function (data){

        $('#dep_giro_masuk').val(''+data.id);

        $('#nmdep_giro_masuk').val(''+data.nama);

      }

    });



    $('#dep_giro_keluar').autocomplete({

      serviceUrl: site+'setheadgiro/cari_dep',

      autoSelectFirst:true,

      width: 'auto',

      onSelect: function (data){

        $('#dep_giro_keluar').val(''+data.id);

        $('#nmdep_giro_keluar').val(''+data.nama);

      }

    });



    $('#jurnal_transfer_masuk').autocomplete({

      serviceUrl: site+'setheadgiro/cari',

      autoSelectFirst:true,

      width: 'auto',

      onSelect: function (data){

        $('#jurnal_transfer_masuk').val(''+data.id);

        $('#nmjurnal_transfer_masuk').val(''+data.nama);

      }

    });



    $('#dep_transfer_masuk').autocomplete({

      serviceUrl: site+'setheadgiro/cari_dep',

      autoSelectFirst:true,

      width: 'auto',

      onSelect: function (data){

        $('#dep_transfer_masuk').val(''+data.id);

        $('#nmdep_transfer_masuk').val(''+data.nama);

      }

    });



    $('#jurnal_transfer_keluar').autocomplete({

      serviceUrl: site+'setheadgiro/cari',

      autoSelectFirst:true,

      width: 'auto',

      onSelect: function (data){

        $('#jurnal_transfer_keluar').val(''+data.id);

        $('#nmjurnal_transfer_keluar').val(''+data.nama);

      }

    });



    $('#dep_transfer_keluar').autocomplete({

      serviceUrl: site+'setheadgiro/cari_dep',

      autoSelectFirst:true,

      width: 'auto',

      onSelect: function (data){

        $('#dep_transfer_keluar').val(''+data.id);

        $('#nmdep_transfer_keluar').val(''+data.nama);

      }

    });



</script>
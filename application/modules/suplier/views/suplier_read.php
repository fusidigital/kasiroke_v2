<div class="box box-primary">

 <input readonly type="hidden" name="btn" value="<?php echo $button; ?>" />

 <div class="box-header no-padding">

   <?php 

   $locked = ($SpLock=="Y"?"":"display:none;");

   if ($SpLock=="Y") {

    echo "<script>$('#btn_lock').html('<i class=\"fa fa-lock \"></i>');</script>";

  } else {

    echo "<script>$('#btn_lock').html('<i class=\"fa fa-unlock-alt \"></i>');</script>";

  }

  ?>

  <button type="button" id="btnstslock" value="<?php echo $SpLock ?>" onclick="lock()" style="<?php echo $locked ?>" class="btn btn-lg btn-danger btn-sts-lock pull-right"><i class="fa fa-lock "></i><span>LOCKED</span></button>

</div>

<div class="box-body form-horizontal">

  <div class="row no-margin">

    <div class="col-md-6">

      <div class="form-group">

        <label class="col-md-3 control-label text-left">Kode Supplier</label>

        <div class="col-md-9">

          <input readonly type="text" class="form-control input-sm " name="SpANo" id="SpANo" value="<?php echo $SpANo; ?>" />

        </div>

      </div>

      <div class="form-group">

        <label class="col-md-3 control-label text-left">Supplier</label>

        <div class="col-md-9">

          <input readonly type="text" class="form-control input-sm required" name="SpNm" id="SpNm" value="<?php echo $SpNm; ?>" />

        </div>

      </div>

    </div>

    <div class="col-md-6">

      <div class="form-group">

        <label><input readonly type="checkbox" <?php echo $SpKonsy=="Y"?"checked":""; ?> name="SpKonsy" id="SpKonsy" value="Y"> Konsy</label>

      </div>

      <div class="form-group">

        <label><input readonly type="checkbox" <?php echo $SpPKP=="Y"?"checked":""; ?> name="SpPKP" id="SpPKP" value="Y"> PKP</label>

      </div>

    </div>

  </div>

  <div class="nav-tabs-custom">

    <ul class="nav nav-tabs">

      <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Info</a></li>

      <li><a href="#tab2" data-toggle="tab" aria-expanded="false">Fungsi Khusus</a></li>

    </ul>

    <div class="tab-content">

      <!-- /.tab-pane -->

      <div class="tab-pane active row" style="margin: 0" id="tab1">

        <div class="col-md-6">

          <div class="form-group">

            <label class="col-md-3 control-label text-left">Alamat</label>

            <div class="col-md-9">

              <textarea readonly class="form-control input-sm required" name="SpAlmt" id="SpAlmt"><?php echo $SpAlmt; ?></textarea>

            </div>

          </div>

          <div class="form-group">

            <label class="col-md-3 control-label text-left">Kota</label>

            <div class="col-md-9">

              <input readonly type="text" class="form-control input-sm" name="SpKota" id="SpKota" value="<?php echo $SpKota; ?>" />

            </div>

          </div>

          <div class="form-group">

            <label class="col-md-3 control-label text-left">Telp</label>

            <div class="col-md-9">

              <input readonly type="text" class="form-control input-sm required" name="SpTelp" id="SpTelp" value="<?php echo $SpTelp; ?>" />

            </div>

          </div>

          <div class="form-group">

            <label class="col-md-3 control-label text-left">Fax</label>

            <div class="col-md-9">

              <input readonly type="text" class="form-control input-sm" name="SpFax" id="SpFax" value="<?php echo $SpFax; ?>" />

            </div>

          </div>

          <div class="form-group">

            <label class="col-md-3 control-label text-left">Email</label>

            <div class="col-md-9">

              <input readonly type="text" class="form-control input-sm" name="SpEmail" id="SpEmail" value="<?php echo $SpEmail; ?>" />

            </div>

          </div>

          <div class="form-group">

            <label class="col-md-3 control-label text-left">Ket</label>

            <div class="col-md-9">

              <input readonly type="text" class="form-control input-sm" name="SpKet" id="SpKet" value="<?php echo $SpKet; ?>" />

            </div>

          </div>

          <div class="form-group">

            <label class="col-md-3 control-label text-left">Password</label>

            <div class="col-md-9">

              <input readonly type="password" autocomplete="new-password" class="form-control input-sm" name="SpPass" id="SpPass" value="<?php echo $SpPass; ?>" />

            </div>

          </div>

        </div>

        <div class="col-md-6">

          <div class="form-group">

            <label class="col-md-3 control-label text-left">CP</label>

            <div class="col-md-9">

              <input readonly type="text" class="form-control input-sm " name="SpCP" id="SpCP" value="<?php echo $SpCP; ?>" />

            </div>

          </div>

          <div class="form-group">

            <label class="col-md-3 control-label text-left">NPWP</label>

            <div class="col-md-9">

              <input readonly type="text" class="form-control input-sm" name="SpNPWP" id="SpNPWP" value="<?php echo $SpNPWP; ?>" />

            </div>

          </div>

          <div class="form-group">

            <label class="col-md-3 control-label text-left">Rekening Bank</label>

            <div class="col-md-9">

              <input readonly type="text" class="form-control input-sm" name="SpBank" id="SpBank" value="<?php echo $SpBank; ?>" />

            </div>

          </div>

          <div class="form-group">

            <label class="col-md-3 control-label text-left">TOP</label>

            <div class="col-md-9">

              <input readonly type="number" class="form-control input-sm required" name="SpTOP" id="SpTOP" value="<?php echo $SpTOP; ?>" />

            </div>

          </div>

          <div class="panel panel-default">

            <div class="panel-heading">

              <button type="button" id="btncek" onclick="cek_limit()" class="btn btn-sm btn-danger"><i class="fa fa-pencil"></i> </button>

              <button type="button" id="btnset" onclick="set_limit()" disabled class="btn btn-sm btn-success"><i class="fa fa-check"></i> </button>

            </div>

            <div class="panel-body">

              <div class="form-group">

                <label class="col-md-3 control-label text-left">Limit PO Bulanan</label>

                <div class="col-md-9">

                  <input readonly type="number" readonly class="form-control input-sm" name="SpLimitPOBulanan" id="SpLimitPOBulanan" value="<?php echo $SpLimitPOBulanan; ?>" />

                </div>

              </div>

              <div class="form-group">

                <label class="col-md-3 control-label text-left">Cek Total PO :</label>

                <div class="col-md-3">

                  <select class="form-control input-sm" id="bln">

                    <option value="01">Jan</option>

                    <option value="02">Feb</option>

                    <option value="03">Mar</option>

                    <option value="04">Apr</option>

                    <option value="05">Mei</option>

                    <option value="06">Jun</option>

                    <option value="07">Jul</option>

                    <option value="08">Agt</option>

                    <option value="09">Sep</option>

                    <option value="10">Okt</option>

                    <option value="11">Nov</option>

                    <option value="12">Des</option>

                  </select>

                </div>

                <div class="col-md-6">

                  <div class="input-group" style="width:100%">

                    <div class="input-group-btn" style="width:95px">

                      <input type="number" class="form-control input-sm" name="thn" id="thn" value="<?php echo date('Y') ?>" />

                    </div>

                    <input readonly type="text" class="form-control input-sm" id="totpobln"/>

                    <div class="input-group-btn">

                      <button onclick="total_pobulanan()" type="button" class="btn btn-danger btn-sm"> >> </button>

                    </div>

                  </div>

                </div>

              </div>

            </div>

          </div>

        </div>

      </div>



      <div class="tab-pane" style="margin: 0" id="tab2">

        <div class="panel panel-default">

          <div class="panel-body">

            <button type="button" onclick="set_pajangan()" class="btn btn-primary">Set Produk dari Suplier Ini Menjadi Pajangan</button><br><br>

            <button type="button" onclick="set_notpajangan()" class="btn btn-danger">Set Produk dari Suplier Ini Menjadi Tidak Pajangan</button>

          </div>

        </div>

      </div>

    </div>

  </div>

</div>

</div>

<script type="text/javascript">

  function total_pobulanan() {

    SpANo = $("#detail input#SpANo").val();

    bln = $("#bln").val();

    thn = $("#thn").val();

    $.ajax({

      url: site+"suplier/total_pobulanan",

      type: "post",

      data: {'SpANo':SpANo, 'bln':bln, 'thn':thn }

    })

    .done(function (data){

      $('#totpobln').val(rp(data));

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+textStatus, errorThrown);

      console.log(jqXHR.responseText);

    });

  }



  function set_pajangan() {

    if (<?php echo cek_akses('setpjk')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    }else{

      SpANo = $("#detail input#SpANo").val();

      $.ajax({

        url: site+"suplier/set_pajangan",

        type: "post",

        data: {'SpANo':SpANo}

      })

      .done(function (data){

        if (data.trim()=="ok") {

          showMsg("Informasi","Berhasil Set Semua Produk Menjadi Pajangan");

        }

      })

      .fail(function (jqXHR, textStatus, errorThrown){

        console.error("The following error occurred: "+textStatus, errorThrown);

        console.log(jqXHR.responseText);

      });

    }

  }

  function set_notpajangan() {

    if (<?php echo cek_akses('setpjk')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    }else{

      SpANo = $("#detail input#SpANo").val();

      $.ajax({

        url: site+"suplier/set_notpajangan",

        type: "post",

        data: {'SpANo':SpANo}

      })

      .done(function (data){

        if (data.trim()=="ok") {

          showMsg("Informasi","Berhasil Set Semua Produk Menjadi Pajangan");

        }

      })

      .fail(function (jqXHR, textStatus, errorThrown){

        console.error("The following error occurred: "+textStatus, errorThrown);

        console.log(jqXHR.responseText);

      });

    }

  }



  function cek_limit() {

    if (<?php echo cek_akses('setlmt')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    }else{

      $('#SpLimitPOBulanan').removeAttr("readonly");

      $('#btncek').attr("disabled",true);

      $('#btnset').removeAttr("disabled");

    }

  }



  function set_limit() {

    if (<?php echo cek_akses('setlmt')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    }else{

      SpANo = $("#detail input#SpANo").val();

      limit = $("#detail input#SpLimitPOBulanan").val();

      $.ajax({

        url: site+"suplier/set_limit",

        type: "post",

        data: {'SpANo':SpANo,'limit':limit}

      })

      .done(function (data){

        if (data.trim()=="ok") {

          showMsg("Informasi","Berhasil Set Limit PO");

          $('#btnset').attr("disabled",true);

          $('#btncek').removeAttr("disabled");

        }

      })

      .fail(function (jqXHR, textStatus, errorThrown){

        console.error("The following error occurred: "+textStatus, errorThrown);

        console.log(jqXHR.responseText);

      });

    }

  }

</script>
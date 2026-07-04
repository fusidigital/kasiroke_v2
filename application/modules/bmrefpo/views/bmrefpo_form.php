<form method="POST" action="<?php echo site_url('bmrefpo/create_action') ?>">
  <div class="box box-primary">
    <div class="box-header">
    </div>
    <div class="box-body">
      <section class="col-md-5">
        <div class="form-group col-md-12">
          <label for="char">Referensi pembelian</label>
          <input type="hidden" name="btn" id="btn" value="<?php echo $button ?>">
          <div class="input-group">
            <div class="input-group-btn">
              <button type="button" onclick="$('#modal_cari_po').modal('show');" class="btn btn-primary"><i class="fa fa-search"></i></button>
            </div>
            <input readonly type="text" class="form-control" name="POANo" <?php echo $button=="Update"?"readonly":$POANo!=""?"readonly":"" ?> required id="POANo" placeholder="Ref PO" value="<?php echo $POANo ?>" autocomplete="off" />
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url() ?>'+($('#POANo').val().substr(3,2)=='PK'?'potitik':'po')+'?q='+$('#POANo').val().replace('/','_'),'_blank');" class="btn btn-default" title="Link PO / Purchase Order"><i class="fa fa-arrow-right"></i></button>
            </div>
          </div>
        </div>
        <div class="form-group col-md-12">
          <label for="char">No Transaksi</label>
          <input type="text" class="form-control" readonly name="BMANo" id="BMANo" placeholder="Auto" value="<?php echo $BMANo ?>" />
        </div>
        <?php if ($button=="Update") {
          $gdg = "readonly";
        }else{
          $gdg = "";
        } ?>

        <div class="form-group">
          <div class="col-md-12">
            <label class="control-label">Gudang</label>
            <div class="input-group">
              <div class="input-group-btn" style="min-width:120px">
                <input type="text" class="form-control " required name="GdKd" value="" placeholder="Kode Gudang" id="GdKd">
              </div>
              <input type="text" class="form-control" name="gdnama" value="" id="GdNama" readonly>
              <input type="hidden" class="form-control" name="GdANo" value="" id="GdANo">
              <input type="hidden" class="form-control" name="GdANo_lama" value="<?php echo $GdANo ?>" id="GdANo_lama">
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang/read") ?>/'+$('#GdANo').val(),'_blank');" class="btn btn-default" title="Link Gudang"><i class="fa fa-arrow-right"></i></button>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="col-md-4">
        <div class="form-group">
          <label for="char">Nomor SJ Supplier</label>
          <input type="text" class="form-control" required name="BMSJSupp" id="BMSJSupp" value="<?php echo $BMSJSupp ?>" />
        </div>
        <div class="form-group">
          <label for="char">Keterangan</label>
          <textarea class="form-control" required name="BMKet" id="BMKet" rows="4"><?php echo $BMKet ?></textarea>
        </div>
      </section>
      <section class="col-md-3">
        <div class="form-group">
          <label for="char">Status</label>
          <input type="text" class="form-control sts" readonly name="bm_sts" id="bm_sts" value="<?php echo $bmsts ?>" />
        </div>
        <div class="form-group">
          <label for="char">Tanggal Datang</label>
          <input type="text" class="form-control date" required name="bm_tgl" id="bm_tgl" placeholder="Tanggal" value="<?php echo $BMTgl ?>" />
        </div>

        <div class="form-group">
          <label for="char">Tanggal Surat Jalan</label>
          <input type="text" class="form-control date" required name="BMTglSj" id="BMTglSj" placeholder="Tanggal" value="<?php echo $BMTglSj ?>" />
        </div>
      </section>

      <div class="nav-tabs-custom col-md-12" id="po_tab">
        <ul class="nav nav-tabs">
          <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
          <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
          <li class=""><a href="#tab3" data-toggle="tab" aria-expanded="false">Shortcut</a></li>
        </ul>
        <div class="tab-content">
          <!-- /.tab-pane -->
          <div class="tab-pane" id="tab1">
            <legend>Informasi Referensi PO</legend>
            <div class="form-horizontal">
              <div class="form-group">
                <label class="control-label col-sm-1 text-left">Supplier</label>
                <div class="col-sm-5">
                  <div class="input-group" style="width:100%">
                    <div class="input-group-btn" style="width:20%">
                      <input type="text" readonly name="spano" id="spano" class="form-control" value="<?php echo $spano;?>">
                    </div>
                    <input type="text" name="spnm" id="spnm" class="form-control" value="<?php echo $spnm;?>">
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier?q=") ?>'+$('#spano').val(),'_blank');" class="btn btn-default" title="Link Supplier"><i class="fa fa-arrow-right"></i></button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label class="control-label col-sm-1 text-left">Tanggal PO</label>
                <div class="col-sm-3">
                  <input readonly type="text" name="tglpo" id="tglpo" class="form-control" value="<?php echo $POTgl;?>">
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-sm-1 text-left">Konsy</label>
                <div class="col-sm-3">
                  <input readonly type="text" name="SpKonsy" id="SpKonsy" class="form-control" value="">
                  <label><input type="checkbox" name="pkp" id="pkp"> PKP</label>
                </div>
              </div>
              
              <div class="form-group">
                <label class="control-label col-sm-1 text-left">Keterangan PO</label>
                <div class="col-sm-5">
                  <textarea readonly class="form-control" name="poket" id="poket" rows="3"><?php echo $POKet ?></textarea>
                </div>
              </div>
            </div>
          </div>

          <!-- /.tab-pane -->
          <div class="tab-pane active" id="tab2">
            <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>
            <div class="table-responsive">
              <table class="table table-bordered " id="tbl_produk">
                <thead>
                  <tr>
                    <th>No</th>
                    <th class="text-center">Nomor Produk</th>
                    <th class="text-center">Nama Produk</th>
                    <th class="text-center">Merk</th>
                    <th class="text-center">Satuan</th>
                    <th class="text-center">Seri</th>
                    <th class="text-center">Qty PO</th>
                    <th class="text-center">Belum BM</th>
                    <th class="text-center">Sudah BM</th>
                    <th class="text-center">Qty BM</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
            </div>
          </div>

          <!-- tab 3 -->
          <div class="tab-pane" id="tab3">
            <legend>Shotcut</legend>
            <div class="form-group">
              <button type="button" class="btn btn-danger" onclick="javascript:window.open('<?php echo site_url("blrefbm/search?q=") ?>'+encodeURIComponent($('#BMANo').val()),'_blank');">Link BL / Pengakuan Pembelian</button>
            </div>
          </div>
          <!-- end tab -->
        </div> <!-- konten -->
      </div>
    </div>
    <div class="box-footer">
    </div>
  </div>
</form>

<div class="modal fade bs-example-modal-sm" id="dlg" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><i class="fa fa-warning text-warning"></i> Peringatan!</h4>
      </div>
      <div class="modal-body">
        <p>Harap isi jumlah barang yang masuk (Qty BM) minimal 1</p>
        <p class="text-right">
          <button type="button" class="btn btn-warning" data-dismiss="modal">OK</button>
        </p>
      </div>
    </div>
  </div>
</div>

<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script type='text/javascript' src='<?php echo base_url();?>assets/plugins/datepicker/bootstrap-datepicker.js'></script>

<script type='text/javascript'>
  var site = "<?php echo site_url();?>";
    $('#spnm').autocomplete({
    serviceUrl: site+'suplier/cari/non-konsinyasi',
    autoSelectFirst:true,
    width: '300px',
    onSelect: function (data){
      $('#spano').val(''+data.id);
      sup = data.id;
      pkp = data.SpPKP;
      $('#spnm').val(''+data.nama);
      $('#SpKonsy').val(''+data.konsy);
      if (pkp.trim()=="Y") {
        $('#pkp').prop('checked',true);
      }else{
        $('#pkp').removeAttr('checked');
      }
    }
  });

  $(document).ready(function() {
    uppercase();
    $(window).keydown(function(e){
      var keyCode = e.keyCode || e.which;
      if (keyCode === 13) { 
        if($(e.target).context.localName != "textarea" && $(e.target).context.localName!="button"){
          e.preventDefault();
          return false;
        }
      }
    });

    $("input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});

    $("input.date").datepicker({
     format: 'dd/mm/yyyy',
     autoclose: true,
     forceParse: true,
     Default: true,
     pickDate: true,
     todayHighlight: true,
   });
  });

  var formHasChanged = false;
  var submitted = false;
  $(document).on('change', 'form input, form select, form textarea', function (e) {
    formHasChanged = true;
  });
  $(document).ready(function () {
    window.onbeforeunload = function (e) {
      if (formHasChanged && !submitted) {
        var message = "You have not saved your changes.", e = e || window.event;
        if (e) {
          e.returnValue = message;
        }
        return message;
      }
    }
    $("form").submit(function() {
      tbl = $("input[name='qtybm[]']");
      valid = false;
      for (var i = 0; i < tbl.length; i++) {
        if (!($(tbl[i]).val()=='' || parseFloat($(tbl[i]).val())==0)) {
          valid = true;
        }
      }
      if (!valid) {
        $("#dlg").modal('show');
      } else {
        submitted = true;
      }
      return valid;
    });
  });


  $('#btn_simpan').click(function() {
    inp = $('#tab1').find("input[required]");
    txt = $('#tab1').find("textarea[required]");
    vld = true;
    if (vld) {
      for (var i = 0; i < inp.length; i++) {
        if($(inp[i]).val()==""){
          vld = false;
        }
      }
      for (var i = 0; i < txt.length; i++) {
        if($(txt[i]).val()==""){
          vld = false;
        }
      }
      if (!vld){
        $('#po_tab li>a[href="#tab1"]').tab('show');
      }
    }
    return true;
  });

  $('input').focus(function(){
    $(this).select();
  });

  <?php if ($button=="Simpan"): ?>
    $('#POANo').change(function (e) {
      if ($(this).val()=='') {
        $('#BMANo').val("");
      }
    });

    <?php if ($POANo!=NULL && $button=="Simpan"): ?>
      $.ajax({
        url: site+"bmrefpo/cari_refpo",
        type: "get",
        data: {
          'query':"<?php echo urlencode($POANo) ?>"
        }
      })
      .done(function (data){
        dt = JSON.parse(data);
        data = dt.suggestions[0];
        if (data.id=="") {
          showMsg("Peringatan","Barang pada PO <?php echo $POANo ?> sudah di BM semua.");
          batal();
        } else {
          $('#POANo').val(data.id);
          $('#GdANo').val(data.gd_id);
          $('#GdNama').val(data.gd_nm);
          $('#GdKd').val(data.gd_kd);
          $('#tglpo').val(data.tglpo);
          $('#spano').val(data.spano);
          $('#spnm').val(data.spnm);
          $('#poket').text(data.poket);
          $('#SpKonsy').val(data.SpKonsy);
          $.ajax({
            url: site+"bmrefpo/get_bmrefpo_id",
            type: "post",
            data: {
              'po':data.id
            }
          })
          .done(function (data){
            $("#BMANo").val(data.trim());
            tampil_pd();
          })
          .fail(function (jqXHR, textStatus, errorThrown){
            console.error("The following error occurred: "+textStatus, errorThrown);
            console.log(jqXHR);
          });
        }
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown);
        console.log(jqXHR);
      });
    <?php endif ?>

  <?php else : 
    echo "tampil_pd();";
  endif ?>
  <?php if ($button=='Simpan' && $POANo==""): ?>
    $('#modal_cari_po').on('shown.bs.modal', function (e) {
      $("#modal_cari_po #keyword_po").focus();
      $("#modal_cari_po #bm option[value='SUDAH BM']").remove();
      $("#modal_cari_po #locked option[value='Y']").remove();
      $("#modal_cari_po #locked option[value='']").remove();
      $("#modal_cari_po #bm option[value='']").remove();
      getData_po(0);
    });
    $('#modal_cari_po').modal('show');
  <?php endif ?>

  $('#GdKd').autocomplete({
    serviceUrl: site+'gudang/cari',
    autoSelectFirst:true,
    width:'250px',
    onSelect: function (data){
      $('#GdANo').val(''+data.id);
      $('#GdKd').val(''+data.kode);
      $('#GdNama').val(''+data.nama);
    }
  });

  function update_aksi_qty() {
    $("#tbl_produk tbody>tr>td input[type='number']").keydown(function(event) {
      ri = $(this).closest("tr");
      ri = ri[0].rowIndex;
      inp = $("#tbl_produk tbody>tr>td input[type='number']");
      if (event.which==40) {
        event.preventDefault();
        if (ri<inp.length) {
          $(inp[ri]).focus();
          $(inp[ri]).select();
        }
      } else if (event.which==37) {
        event.preventDefault();
        $(this).closest("tr").find("td>input.form-control[type='text']").focus();
        $(this).closest("tr").find("td>input.form-control[type='text']").select();
      } else if (event.which==38) {
        event.preventDefault();
        if (ri>0) {
          $(inp[ri-2]).focus();
          $(inp[ri-2]).select();
        }
      }
    });
    $("#tbl_produk tbody>tr>td input.form-control[type='text']").keydown(function(event) {
      ri = $(this).closest("tr");
      ri = ri[0].rowIndex;
      inp = $("#tbl_produk tbody>tr>td input.form-control[type='text']");
      if (event.which==40) {
        event.preventDefault();
        if (ri<inp.length) {
          $(inp[ri]).focus();
          $(inp[ri]).select();
        }
      } else if (event.which==39) {
        event.preventDefault();
        $(this).closest("tr").find("td>input[type='number']").focus();
        $(this).closest("tr").find("td>input[type='number']").select();
      } else if (event.which==38) {
        event.preventDefault();
        if (ri>0) {
          $(inp[ri-2]).focus();
          $(inp[ri-2]).select();
        }
      }
    });

  }

  function tampil_seri(PdANo,target,val) {
    $.ajax({
      url: site+"perubahanseri/tampilseri",
      type: "post",
      data: {'PdANo':PdANo}
    })
    .done(function (data){
      $(target).html(data);
      $(target).val(val);
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);
    });
  }

  function tampil_pd() {
    BMANo = $('#BMANo').val();
    POANo = $('#POANo').val();
    $.ajax({
      url: site+"bmrefpo/get_produk/<?php echo $button ?>",
      type: "post",
      data: {'BMANo':BMANo,'POANo':POANo}
    })
    .done(function (data){
      $("#tbl_produk tbody").html(data);
      $(".edt").hide();
      $(".sp").show();
      update_aksi_qty();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+ textStatus, errorThrown);
      console.log(jqXHR);
    });
  }

  function pilih(tr) {
    td = $(tr).find('td');
    $('#POANo').val($(td[4]).text());
    $('#GdANo').val($(tr).find('.GdANo').text());
    $('#GdANo_lama').val($(tr).find('.GdANo').text());
    $('#GdNama').val($(tr).find('.GdNm').text());
    $('#GdKd').val($(td[8]).text());
    $('#tglpo').val($(td[3]).text());
    $('#spano').val($(td[5]).text());
    $('#spnm').val($(td[6]).text());
    $('#poket').text($(td[10]).text());
    $('#SpKonsy').val($(td[12]).text());
    $.ajax({
      url: site+"bmrefpo/get_bmrefpo_id",
      type: "post",
      data: {
        'po':$('#POANo').val()
      }
    })
    .done(function (data){
      $("#BMANo").val(data.trim());
      tampil_pd();
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR);
    });
  };


</script>

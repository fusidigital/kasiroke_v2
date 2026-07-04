  <form method="POST" action="<?php echo site_url('bkrefrb/create_action') ?>">
    <div class="box box-primary">
      <div class="box-header">
        <input type="hidden" name="btn" value="<?php echo $button ?>">
      </div>
      <div class="box-body">
        <section class="col-md-5">
          <div class="form-group">
            <label>Ref. RB #</label>
            <div class="input-group">
              <div class="input-group-btn">
                <button onclick="cari_rb()" type="button" class="btn btn-default"><i class="fa fa-search"></i></button>
              </div>
              <input type="text" readonly class="form-control" name="RBANo" required id="RBANo" placeholder="Nomor RB Referensi" value="<?php echo $RBANo ?>" />
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url() ?>'+($('#RBANo').val().substr(3,2)=='RK'?'rbtitik':'rb')+'?q=/'+$('#RBANo').val().replace('/','-'),'_blank');" class="btn btn-default" title="Link RB / Retur Beli"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
          <div class="form-group col-md-12">
            <label for="char">BK#</label>
            <input type="text" class="form-control" readonly name="BKANo" id="BKANo" placeholder="AUTO" value="<?php echo $BKANo ?>" />
          </div>
          <div class="form-group">
            <div class="col-md-12">
              <label class="control-label">Gudang</label>
              <div class="input-group">
                <div class="input-group-btn" style="min-width:120px">
                  <input type="text" class="form-control " required name="GdKd" value="<?php echo $GdKd ?>" placeholder="Kode Gudang" id="GdKd">
                </div>
                <input type="text" class="form-control" name="gdnama" value="<?php echo $GdNm ?>" id="GdNama" readonly>
                <input type="hidden" class="form-control" name="GdANo" value="<?php echo $GdANo ?>" id="GdANo">
                <div class="input-group-btn">
                  <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang/read") ?>/'+$('#GdANo').val(),'_blank');" class="btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
                </div>
              </div>
            </div>
          </div>
        </section>
        <section class="col-md-offset-3 col-md-4">
          <div class="form-group">
            <label for="char">Kontra Bon</label>
            <div class="input-group">
              <input type="text" class="form-control sts" readonly name="kb" id="kb" value="<?php echo $kb ?>" />
              <div class="input-group-btn">
                <button type="button" onclick="javascript:window.open('<?php echo site_url("kontrabon/read") ?>/'+$('#kb').val(),'_blank');" class="btn btn-default" title="Link Kontra Bon"><i class="fa fa-link"></i></button>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label for="char">Tanggal BK</label>
            <input type="text" class="form-control date" required name="tgl" id="tgl" placeholder="Tanggal" value="<?php echo $BKTgl ?>" />
          </div>
        </section>

        <div class="nav-tabs-custom col-md-12" id="po_tab">
          <ul class="nav nav-tabs">
            <li class=""><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
            <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="false">Produk</a></li>
          </ul>
          <div class="tab-content">
            <!-- /.tab-pane -->
            <div class="tab-pane" id="tab1">
              <div class="form-horizontal">
                <div class="form-group">
                  <label class="control-label col-sm-1 text-left">Keterangan</label>
                  <div class="col-sm-5">
                    <textarea class="form-control" name="bkket" id="bkket" rows="3"><?php echo $BKKet ?></textarea>
                  </div>
                </div>
              </div>
              <legend>Informasi Referensi RB</legend>
              <div class="form-horizontal">
                <div class="form-group">
                  <label class="control-label col-sm-1 text-left">.</label>
                  <div class="col-sm-3">
                    <input readonly type="text" name="rbkonsi" id="rbkonsi" class="form-control" value="<?php echo $RBKonsy;?>">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-1 text-left">Tanggal RB</label>
                  <div class="col-sm-3">
                    <input readonly type="text" name="tglrb" id="tglrb" class="form-control" value="<?php echo $RBTgl;?>">
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-1 text-left">Supplier</label>
                  <div class="col-sm-5">
                    <div class="input-group" style="width:100%">
                      <div class="input-group-btn" style="width:20%">
                        <input readonly type="text" name="spano" id="spano" class="form-control" value="<?php echo $spano;?>">
                      </div>
                      <input readonly type="text" name="spnm" id="spnm" class="form-control" value="<?php echo $spnm;?>">
                      <div class="input-group-btn">
                        <button type="button" onclick="javascript:window.open('<?php echo site_url("suplier/read") ?>/'+$('#spano').val(),'_blank');" class="btn btn-default" title="Link Supplier"><i class="fa fa-link"></i></button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label class="control-label col-sm-1 text-left">Ket. RB</label>
                  <div class="col-sm-5">
                    <textarea readonly class="form-control" name="rbket" id="rbket" rows="3"><?php echo $RBKet ?></textarea>
                  </div>
                </div>
              </div>
            </div>

            <!-- /.tab-pane -->
            <div class="tab-pane active" id="tab2">
              <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>
              <div style="margin-top:15px;">
                <div class="table-responsive">
                  <table class="table table-bordered " id="tbl_produk">
                    <thead>
                      <tr>
                        <th class="text-center">Nomor Produk</th>
                        <th class="text-center">Nama Produk</th>
                        <th class="text-center">Merk</th>
                        <th class="text-center">Satuan</th>
                        <th class="text-center">Seri</th>
                        <th class="text-center">Qty RB</th>
                        <th class="text-center">Belum BK</th>
                        <th class="text-center">Sudah BK</th>
                        <th class="text-center">Qty BK</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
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
          <p>Harap isi jumlah barang yang keluar (Qty BK) minimal 1</p>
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
    $(document).ready(function() {
      $(window).keydown(function(e){
        var keyCode = e.keyCode || e.which;
        if (keyCode === 13) { 
          if($(e.target).context.localName != "textarea" && $(e.target).context.localName!="button"){
            e.preventDefault();
            return false;
          }
        }
      });
      <?php if ($RBANo!="") { ?>
       tampil_pd();
     <?php } ?>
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
        tbl = $("input[name='qtybk[]']");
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
      <?php if ($button=="Update"): ?>
        tampil_pd();
      <?php endif ?>
      <?php if ($button=='Simpan' && $RBANo!=""): ?>
        get_id($('#RBANo').val());
        <?php elseif ($button=='Simpan'): ?>
          $('#modal_cari_rb').on('shown.bs.modal', function (e) {
            $("#modal_cari_rb #keyword_rb").focus();
          });
          $('#modal_cari_rb').modal('show');
        <?php endif ?>

      });

    <?php if ($button=="Simpan"): ?>
      function get_id(RBANo) {
        $.ajax({
          url: site+"bkrefrb/get_bk_id",
          type: "post",
          data: {'RBANo':RBANo}
        })
        .done(function (data){
          if (data=="") {
            reset_tr();
          } else {
            data = JSON.parse(data);
            $("#RBANo").val(data.RBANo);
            $('#tglrb').val(data.tglrb);
            $('#spano').val(data.spano);
            $('#spnm').val(data.spnm);
            $('#rbket').val(data.rbket);
            $('#bkket').val(data.bkket);
            $('#rbkonsi').val(data.rbkonsi);
            add_produk();
          }
        })
        .fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
    <?php endif ?>
    function reset_tr() {
      $("#RBANo").val("");
      $('#tglrb').val("");
      $('#spano').val("");
      $('#spnm').val("");
      $('#rbket').val("");
      $('#bkket').val("");
      $('#rbkonsi').val("");
    }

    $('input').focus(function(){
      $(this).select();
    });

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

    function tampil_pd() {
      BKANo = $('#BKANo').val();
      RBANo = $('#RBANo').val();
      $.ajax({
        url: site+"bkrefrb/get_produk",
        type: "post",
        data: {'BKANo':BKANo,'RBANo':RBANo}
      })
      .done(function (data){
        $("#tbl_produk tbody").html(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR);
      });
    }

    function add_produk() {
      RBANo = $('#RBANo').val();
      $.ajax({
        url: site+"bkrefrb/add_produk",
        type: "post",
        data: {'RBANo':RBANo}
      })
      .done(function (data){
        $("#tbl_produk tbody").append(data);
      })
      .fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+ textStatus, errorThrown);
        console.log(jqXHR);
      });
    }

    function cari_rb(){
      $('#modal_cari_rb').modal('show');
    }

    function pilih_rb(tr) {
      td = $(tr).find('td');
      $("#RBANo").val($(td[2]).text());
      $('#tglrb').val($(td[1]).text());
      $('#spano').val($(td[3]).text());
      $('#spnm').val($(td[4]).text());
      $('#rbket').text($(td[8]).text());
      $('#bkket').text($(td[8]).text());
      $('#rbkonsi').val($(td[9]).text());
      add_produk();
    }

  </script>

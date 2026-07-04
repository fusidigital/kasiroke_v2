<form method="post">

  <div class="box box-danger">

    <div class="box-header with-border" id="box-find-mts" style="background: #f9f9f9;box-shadow: 0px 3px 9px -5px #000;">

      <div class="row" style="margin: 0">

        <div class="col-md-6">

          <input type="text" id="inpMuANo" value="<?=$MuANo?>" class="bg-black form-control input-lg" maxlength="15" placeholder="Scan/Input No. Mutasi" autofocus />

        </div>

      </div>

      <input type="hidden" name="btn" id="btn" value="<?=$button?>">

    </div>

    <div class="box-body">

      <div class="form-horizontal">

        <div class="col-md-6">

          <div class="form-group">

            <label class="control-label text-left col-sm-3">RETUR #</label>

            <div class="col-sm-4">

              <input type="text" class="form-control input-sm" name="RtMuANo" id="RtMuANo" placeholder="Nomor Retur Mutasi" value="<?=$RtMuANo?>" readonly>

            </div>  

            <label class="control-label col-sm-2">Tanggal : <span class="msg text-danger"></span></label>

            <div class="col-sm-3">

              <input type="text" class="form-control input-sm date" name="RtMuTgl" id="RtMuTgl" placeholder="Tanggal Retur" value="<?=$RtMuTgl?>" required>

            </div>

          </div>

          <div class="form-group">

            <label class="control-label text-left col-sm-3">Gudang Sumber</label>

            <div class="col-sm-9">

              <div class="input-group">

                <div class="input-group-btn" style="min-width:150px">

                  <input type="text" class="form-control input-sm" name="GdKd1" required value="<?=$GdKd1?>" id="GdKd1">

                </div>

                <input type="hidden" class="form-control input-sm" name="GdANo1" value="<?=$GdANo1?>" id="GdANo1">

                <input required type="text" class="form-control input-sm" name="GdNama1" value="<?= $GdKd1!=NULL?$GdNm1:'' ?>" id="GdNama1" readonly>

                <div class="input-group-btn">

                  <button type="button" onclick="javascript:window.open('<?= site_url("gudang") ?>?q='+$('#GdANo1').val(),'_blank');" class="btn-sm btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>

                </div>

              </div>

            </div>

          </div>

          <div class="form-group">

            <label class="control-label text-left col-sm-3">Gudang Tujuan</label>

            <div class="col-sm-9">

              <div class="input-group">

                <div class="input-group-btn" style="min-width:150px">

                  <input type="text" class="form-control input-sm" name="GdKd2" required value="<?php echo $GdKd2 ?>" placeholder="" id="GdKd2">

                </div>

                <input type="hidden" class="form-control input-sm" name="GdANo2" id="GdANo2" value="<?php echo $GdANo2 ?>">

                <input required type="text" class="form-control input-sm" name="GdNama2" value="<?php echo $GdKd2!=NULL?$GdNm2:'' ?>" id="GdNama2" readonly>

                <div class="input-group-btn">

                  <button type="button" onclick="javascript:window.open('<?= site_url("gudang") ?>?q='+$('#GdANo2').val(),'_blank');" class="btn-sm btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>

                </div>

              </div>

            </div>

          </div>

          <div class="form-group">

            <label class="control-label text-left col-sm-3">Sopir</label>

            <div class="col-sm-9">

              <input type="text" class="form-control input-sm" name="RtMuSopir" value="<?= $RtMuSopir ?>" placeholder="" id="RtMuSopir" style="text-transform: uppercase;">

            </div>

          </div>

        </div>

        <div class="col-md-6">

          <?php if($button=='read') { ?>

            <div class="form-group">

              <label class="control-label text-left col-sm-3 red">Tgl Konfirmasi <span class="msg text-danger"></span></label>

              <div class="col-sm-4">

                <input readonly type="text" class="form-control input-sm text-red" name="RtMuKonfTgl" id="RtMuKonfTgl" value="<?= $RtMuKonfTgl==""?"BELUM KONFIRMASI":$RtMuKonfTgl; ?>">

              </div>  

              <div class="col-sm-5">

                <input readonly type="text" class="form-control input-sm text-red" name="RtMuKonfUsr" id="RtMuKonfUsr" value="<?= $RtMuKonfUsr; ?>">

              </div>  

            </div>

          <?php } else { ?>  

            <div class="form-group">

              <label class="control-label text-left col-sm-3">Tgl Konfirmasi <span class="msg text-danger"></span></label>

              <div class="col-sm-4">

                <input readonly type="text" class="form-control input-sm text-red" id="RtMuKonfTgl" value="<?= $RtMuKonfTgl; ?>">

              </div>  

              <div class="col-sm-5">

                <input readonly type="text" class="form-control input-sm text-red" id="RtMuKonfUsr" value="<?= $RtMuKonfUsr; ?>">

              </div>  

            </div>

          <?php } ?>  

          <div class="form-group">

            <label class="control-label text-left col-sm-3">Keterangan <span class="msg text-danger"></span></label>

            <div class="col-sm-9">

              <textarea class="form-control input-sm" name="RtMuKet" id="RtMuKet" rows="3" required style="text-transform: uppercase;"><?= $RtMuKet ?></textarea>

            </div>  

          </div>

        </div>

      </div>



      <div class="nav-tabs-custom col-md-12" id="do_tab">

        <ul class="nav nav-tabs">

          <li><a href="#tab0" data-toggle="tab" aria-expanded="false">Info Referensi</a></li>

          <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Produk</a></li>

        </ul>

        <div class="tab-content" style="border: 1px solid #ddd">

          <div class="tab-pane" id="tab0">



           <div class="form-horizontal">

            <div class="col-md-6">

              <div class="form-group">

                <label class="control-label text-left col-sm-3">Mutasi #</label>

                <div class="col-sm-9">

                  <input type="text" class="form-control input-sm" name="MuANo" id="MuANo" value="<?=@$MuANo?>" readonly>

                </div>  

              </div>

              <div class="form-group">

                <label class="control-label text-left col-sm-3">Gudang Sumber</label>

                <div class="col-sm-9">

                  <div class="input-group">

                    <div class="input-group-btn" style="min-width:150px">

                      <input type="text" class="form-control input-sm" id="MuGdKd1" value="<?=@$GdKd2?>" disabled />

                    </div>

                    <input type="text" class="form-control input-sm" id="MuGdNama1" value="<?=@$GdNm2?>" disabled />

                  </div>

                </div>

              </div>

              <div class="form-group">

                <label class="control-label text-left col-sm-3">Gudang Tujuan</label>

                <div class="col-sm-9">

                  <div class="input-group">

                    <div class="input-group-btn" style="min-width:150px">

                      <input type="text" class="form-control input-sm" id="MuGdKd2" value="<?=@$GdKd1?>" disabled />

                    </div>

                    <input type="text" class="form-control input-sm" id="MuGdNama2" value="<?=@$GdNm1?>" disabled />

                  </div>

                </div>

              </div>

              <div class="form-group">

                <label class="control-label text-left col-sm-3">Requester</label>

                <div class="col-sm-9">

                  <input type="text" class="form-control input-sm" id="MuSaNm" value="<?=@$SaNm?>" disabled />

                </div>

              </div>

            </div>

            <div class="col-md-6">

              <div class="form-group">

                <label class="control-label text-left col-sm-3">Tanggal Mutasi</label>

                <div class="col-sm-9">

                  <input disabled type="text" class="form-control input-sm" value="<?=@$MuTgl?>" id="MuTgl">

                </div>  

              </div>

              <div class="form-group">

                <label class="control-label text-left col-sm-3">Keterangan <span class="msg text-danger"></span></label>

                <div class="col-sm-9">

                  <textarea class="form-control input-sm" id="MuKet" rows="3" disabled><?=@$MuKet?></textarea>

                </div>  

              </div>

              <div class="form-group">

                <label class="control-label text-left col-sm-3">Sopir</label>

                <div class="col-sm-9">

                  <input type="text" class="form-control input-sm" id="MuSopir" value="<?=@$MuSopir?>" disabled />

                </div>

              </div>

            </div>

          </div>

          <div>&nbsp;</div>



        </div>

        <div class="tab-pane active" id="tab1">

          <div class="table-responsive">

            <table class="table table-bordered " id="tbl_produk">

              <thead>

                <tr>

                  <th class="text-center">No</th>

                  <th class="text-center">Nomor Produk</th>

                  <th class="text-center">Nama Produk</th>

                  <th class="text-center">Merk</th>

                  <th class="text-center">Satuan</th>

                  <th class="text-center">Seri</th>

                  <th class="text-center">Qty<?= $button=='read'? '' : ' (max)' ?></th>

                  <th class="text-center">Qty Retur</th>

                </tr>

              </thead>

              <tbody>

              </tbody>

            </table>

          </div>

        </div>

      </div>

    </div>

    <div class="box-footer">

      <p class="pull-right">

        Akses Terakhir : <?php echo $user.' '.last_tgl($tgl); ?>

      </p>

    </div>

  </div>

</form>



<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

<script type="text/javascript">

  var site   = "<?= site_url();?>"

  var action = "<?= $button ?>"

  var seq    = 0

  var locale = "en-US"

  $(window).keydown(function(e) {

    var keyCode = e.keyCode || e.which

    if (keyCode === 13) { 

      if($(e.target).context.localName != "textarea" && $(e.target).context.localName!="button") {

        e.preventDefault()

        return false

      }

    }

  })

  var formHasChanged = false;

  var submitted = false;

  $(document).on('change', 'form input, form select, form textarea', function (e) {

    formHasChanged = true;

  })



  <?php if($button=='read') { ?>

    $(function() {

      tampil_detail()

    })

    $('#detail #box-find-mts').hide()

    $('#detail input, #detail textarea').attr('disabled', true)



    function tampil_detail() {

      $.ajax({

        url : site+"retur_mutasi/get_produk/"+action,

        type: "post",

        data: { RtMuANo: $('#RtMuANo').val() },

        beforeSend: function() {

          loading = "<tr><td colspan='8' class='text-center'><i class='fa fa-spinner fa-spin '></i> Loading...</td></tr>";

          $("#tbl_produk tbody").html(loading);

        }

      }).done(function(data) {

        $("#tbl_produk tbody").html(data)

      }).fail(function(jqXHR, textStatus, errorThrown) {

        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown)

      })

    }



  <?php } else { ?>

    <?php if($button=='upd_ret_mts') { ?>

      $('#detail #box-find-mts').hide()

      dm_to_tmp({'id': '<?=$RtMuANo?>'}, false)

    <?php } ?>



    $(function() {

      $(".select2").select2()

      window.onbeforeunload = function (e) {

        if (formHasChanged && !submitted) {

          var message = "You have not saved your changes.", e = e || window.event;

          if (e) {

            e.returnValue = message;

          }

          return message;

        }

      }

      $("form").submit(function() { submitted = true })

      $("input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});

      $("input.date").datepicker({

        format: 'dd/mm/yyyy',

        autoclose: true,

        forceParse: true,

        Default: true,

        pickDate: true,

        todayHighlight: true,

      })

    })



    valid_det = true



    function tampil_tempo() {

      $.ajax({

        url: site+"retur_mutasi/get_produk_tempo/"+action,

        type: "post",

        data: {},

        beforeSend: function() {

          loading = "<tr><td colspan='8' class='text-center'><i class='fa fa-spinner fa-spin '></i> Loading...</td></tr>";

          $("#tbl_produk tbody").html(loading);

        }

      }).done(function (data){

        $("#tbl_produk tbody").html(data)

        $('.qtyretur').focus(function() { $(this).select() })

        $('.qtyretur').click(function() { $(this).select() })

        $('.qtyretur').keyup(function() {

          let seq = $(this).attr('seq')

          if(parseInt($(this).val()) > parseInt($('#qrmax-'+seq).val())) {

            $(this).val($('#qrmax-'+seq).val())

          }

        })

      }).fail(function (jqXHR, textStatus, errorThrown){

        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown);

      });

    }



    $('#inpMuANo').autocomplete({

      serviceUrl: site+'retur_mutasi/cari_mu',

      autoSelectFirst:true,

      onSelect: function (data){

        dm_to_tmp(data)

      }

    })



    function dm_to_tmp(data, isi_mu=true) {

      $.ajax({

        url: site+"retur_mutasi/dm_to_tmp/"+action,

        type: "post",

        data: {'id': data.id}

      }).done(function(res) {

        if(isi_mu) {

          $('#inpMuANo').val(data.id)

          $('#MuANo').val(data.id)

          $('#GdKd1').val(data.GdKd2)

          $('#GdANo1').val(data.GdANob)

          $('#GdNama1').val(data.GdNmb)

          $('#GdKd2').val(data.GdKd1)

          $('#GdANo2').val(data.GdANoa)

          $('#GdNama2').val(data.GdNma)



          $('#MuGdKd1').val(data.GdKd1)

          $('#MuGdNama1').val(data.GdNma)

          $('#MuGdKd2').val(data.GdKd2) 

          $('#MuGdNama2').val(data.GdNmb)

          $('#MuTgl').val(data.MuTgl)

          $('#MuKet').html(data.MuKet)

          $('#MuSaNm').val(data.SaNm)

          $('#MuSopir').val(data.MuSopir)

        }

        tampil_tempo()

      }).fail(function(jqXHR, textStatus, errorThrown) {

        console.error("The following error occurred: "+jqXHR+ textStatus, errorThrown)

      })

    }



    $('#SaNm').autocomplete({

      serviceUrl: site+'sales/cari',

      autoSelectFirst:true,

      onSelect: function (data){

        $('#SaNm').val(''+data.nama)

      }

    })

  <?php } ?>



  window.addEventListener("keyup", function(e) {

    if(e.keyCode == 44) {

      navigator.clipboard.writeText("")

    }

  })



</script>
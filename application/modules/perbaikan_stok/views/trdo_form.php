<form action="<?php echo base_url() ?>delivery/create_action" method="post">
  <input type="hidden" name="btn" value="<?php echo $button ?>">
  <div class="box box-danger">
    <div class="box-body">
      <section class="col-md-6">
        <div class="form-group col-md-9">
          <label>Ref. SO</label>
          <div class="input-group">
            <div class="input-group-btn">
              <button type="button" class="btn btn-default" data-toggle="modal" data-target="#modal_cari_so" <?php echo $button!='Simpan'?'disabled':'' ?>><i class="fa fa-search"></i></button>
            </div>
            <input type="search" readonly <?php echo $button=="Update"?"readonly":""; ?> class="form-control" name="so" id="so" value="<?php echo $so; ?>" />
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("so") ?>?q='+$('#so').val(),'_blank');" class="btn btn-default" title="Link SO"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
        <div class="form-group col-md-9">
          <label>DO# <?php echo form_error('DOANo') ?></label>
          <input type="hidden" name="doprint" id="doprint" value="<?php echo $doprint ?>">
          <input readonly type="text" class="form-control" name="DOANo" id="DOANo" value="<?php echo $DOANo; ?>" />
        </div>
        <div class="form-group col-md-3">
          <label for="char">Tanggal DO</label>
          <input type="text" class="form-control date" name="DOTgl" id="DOTgl" value="<?php echo $DOTgl; ?>" />
        </div>
        <div class="form-group col-md-12">
          <label class="control-label">Gudang</label>
          <div class="input-group">
            <div class="input-group-btn" style="min-width:120px">
              <input type="text" class="form-control " required name="GdKd" value="<?php echo $GdKd ?>" placeholder="Ketik 2 Huruf" id="GdKd">
            </div>
            <input type="text" class="form-control" required name="gdnama" value="<?php echo $GdNm ?>" id="GdNama" readonly>
            <input type="hidden" class="form-control" required name="GdANo" value="<?php echo $GdANo ?>" id="GdANo">
            <input type="hidden" id="tmp_gdkd" />
            <div class="input-group-btn">
              <button type="button" onclick="javascript:window.open('<?php echo site_url("gudang/read") ?>/'+$('#GdANo').val(),'_blank');" class="btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
            </div>
          </div>
        </div>
      </section>
      <section class="col-md-offset-4 col-md-2">
        <div class="col-md-12">
          <label for="char">Tanggal BK <?php echo form_error('DOTglBK') ?></label>
          <input type="text" class="form-control" readonly name="DOTglBK" id="DOTglBK" value="<?php echo $DOTglBK; ?>" />
        </div>
      </section>

      <div class="nav-tabs-custom col-md-12" id="do_tab">
        <ul class="nav nav-tabs">
          <li><a href="#tab1" data-toggle="tab" aria-expanded="false">Header</a></li>
          <li class="active"><a href="#tab2" data-toggle="tab" aria-expanded="true">Info Produk</a></li>
        </ul>
        <div class="tab-content bg">
          <div class="tab-pane" id="tab1">
            <div class="form-horizontal">
              <div class="form-group">
                <label class="control-label col-md-2 text-left">Sopir</label>
                <div class="col-md-2">
                  <input type="text" class="form-control" id="DONmSopir" name="DONmSopir" value="<?php echo $DONmSopir ?>" placeholder="Nama Sopir">
                </div>
                <div class="col-md-5">
                  <label class="checkbox-inline form-inline" style="padding-top: 0">
                    <input type="checkbox" name="booking" id="booking" value="1" <?php echo ($DOBookTgl!="" && $DOBookTgl!="//")?"checked":"" ?> style="margin-top:12px;"> 
                    Booking: <input type="text" <?php echo ($DOBookTgl!="" && $DOBookTgl!="//")?"":"disabled" ?> name="do_book_tgl" id="book_tgl" class="form-control date" placeholder="Tanggal Booking" value="<?php echo $DOBookTgl!='//'?$DOBookTgl:"" ?>">
                  </label>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-2 text-left">Keterangan</label>
                <div class="col-md-5">
                  <textarea class="form-control" id="DOKet" name="DOKet" rows="3"><?php echo $DOKet ?></textarea>
                </div>
              </div>

              <legend>Info SO Referensi</legend>
              <div class="form-group">
                <label class="control-label col-md-2 text-left">Tanggal SO</label>
                <div class="col-md-2">
                  <input class="form-control" readonly type="text" name="SOTgl" id="SOTgl" value="<?php echo $SOTgl ?>">
                </div>
                <div class="col-md-3">
                  <label class="control-label col-md-5">Tgl Finalize :</label>
                  <div class="col-md-7">
                    <input class="form-control" readonly type="text" name="SOTglFnlz" id="SOTglFnlz" value="<?php echo $SOTglFnlz ?>">
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-2 text-left">Customer</label>
                <div class="col-md-5">
                  <div class="input-group">
                    <input class="form-control" readonly type="text" name="SOCsNm" id="SOCsNm" value="<?php echo $SOCsNm ?>">
                    <input type="hidden" name="cust" id="cust" value="<?php echo $CsANo ?>">
                    <div class="input-group-btn">
                      <button type="button" onclick="javascript:window.open('<?php echo site_url("konsumen/read") ?>/'+$('#cust').val(),'_blank');" class="btn btn-default" title="Link Gudang"><i class="fa fa-link"></i></button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-2 text-left">Alamat</label>
                <div class="col-md-5">
                  <textarea class="form-control" readonly name="SOAlmt" id="SOAlmt" rows="3"><?php echo $SOAlmt ?></textarea>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-2 text-left">Keterangan SO</label>
                <div class="col-md-5">
                  <textarea class="form-control" readonly name="SOKet" id="SOKet" rows="3"><?php echo $SOKet ?></textarea>
                </div>
              </div>
            </div>
          </div>
          <!-- tabs -->
          <div class="tab-pane active" id="tab2">
            <legend>Detail Produk <span class="text-danger" id="msg_pd"></span></legend>
            <div class="">
              <table class="table table-bordered " id="tbl_produk">
                <thead>
                  <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">KO</th>
                    <th class="text-center">Kode Supp.</th>
                    <th class="text-center">Jasa</th>
                    <th class="text-center">No Produk</th>
                    <th class="text-center">Nama Produk</th>
                    <th class="text-center">Merk</th>
                    <th class="text-center">Satuan</th>
                    <th class="text-center">Seri</th>
                    <th class="text-center">Qty SO</th>
                    <th class="text-center">Sudah Retur</th>
                    <th class="text-center">Sudah Kirim</th>
                    <th class="text-center">Qty DO</th>
                    <th class="text-center">BL .</th>
                    <th class="text-center">SJ</th>
                    <th class="text-center">Gdg</th>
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
  </form>

  <div class="box-footer">
    <b>Akses Terakhir : <?php echo $user ?> Pada : <?php echo $tgl ?></b>
  </div>
  <div class="modal fade bs-example-modal-sm" id="dlgpesan" tabindex="-1" role="dialog" aria-labelledby="dlgpesan">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel"><i class="fa fa-warning"></i> Peringatan</h4>
        </div>
        <div class="modal-body">
          <p>SO <strong><span id="pesan_so"></span></strong> sudah pernah di DO.</p>
          <p class="text-right">
            <button type="button" class="btn btn-success" data-dismiss="modal">OK</button>
          </p>
        </div>
      </div>
    </div>
  </div>


  <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
  <script type='text/javascript'>
    var qty_ok = 0
    $(function() {
      $("input.date").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
      $("input.date").on('focus',function() {
        $(this).select();
      });
      $("input.date").datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        forceParse: true,
        Default: true,
        pickDate: true,
        todayHighlight: true,
      });

      <?php if ($button=='Simpan' && $so!="") { ?>
        get_id($('#so').val());
      <?php } elseif ($button=='Simpan') { ?>
        $('#modal_cari_so').on('shown.bs.modal', function (e) {
          $("#modal_cari_so #keyword_so").focus();
        });
        $('#modal_cari_so').modal('show');
      <?php } elseif ($button=='Update') { ?>
        qty_ok = 1
      <?php } ?>

      $(window).keydown(function(e){
        var keyCode = e.keyCode || e.which;
        if (keyCode === 13) { 
          if($(e.target).context.localName != "textarea" && $(e.target).context.localName != "button"){
            console.log($(e.target).context.localName);
            e.preventDefault();
            return false;
          }
        }
      });

      var formHasChanged = false;
      var submitted = false;
      $(document).on('change', 'form input, form select, form textarea', function (e) {
        formHasChanged = true;
      });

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
        submitted = true;
      });
    });

    tampil_pd();

    var seq = 0;

    $("#booking").change(function(a) {
      $("#book_tgl").prop("disabled",!$(this).is(":checked"));
      if (!$(this).is(":checked")) {
        $("#book_tgl").val("");
      }
    });

    <?php if ($button=="Simpan"): ?>

      function get_id(so) {
        $.ajax({
          url: site+"delivery/get_do_id",
          type: "post",
          data: {
            'so':so
          }
        }).done(function (data){
          if (data=="") {
            reset_tr();
          } else {
            data = JSON.parse(data);
            if (parseFloat(data.id_do.substr(18,3))>99) {
              showMsg("Peringatan","DO Melebihi Batas Maximal Penomoran");
            }else{
              $("#DOANo").val(data.id_do);
              $("#SOTgl").val(data.SOTgl);
              $("#SOTglFnlz").val(data.SOTglFnlz);
              $("#SOCsNm").val(data.SOCsNm);
              $("#cust").val(data.SOCsNm);
              $("#SOKet").text(data.SOKet);
              $("#SOAlmt").text(data.SOAlmt);
              tampil_pd();
            }

          }
        }).fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }

      function pilih(tr) {
        td = $(tr).find('td');
        $('#so').val($(td[6]).text());
        $("#SOTgl").val($(td[5]).text());
        $("#SOTglFnlz").val($(td[3]).text());
        $("#SOCsNm").val($(td[12]).text());
        $("#cust").val($(td[12]).text());
        $("#SOKet").text($(td[9]).text());
        $("#SOAlmt").text($(td[13]).text());
        so = $(td[6]).text();
        get_id(so);
        $('#GdKd').focus();
      };
    <?php endif ?>

    function reset_tr() {
      $('#so').val("");
      $("#SOTgl").val("");
      $("#SOTglFnlz").val("");
      $("#SOCsNm").val("");
      $("#cust").val("");
      $("#SOKet").text("");
      $("#SOAlmt").text("");
      $('#so').focus();
    }

    $('#GdKd').autocomplete({
      serviceUrl: site+'gudang/cari',
      autoSelectFirst:true,
      width:'250px',
      onSelect: function (data){
        isi_qdo(data)
      }
    });
    $('#GdKd').keydown(function(e) {
      if (e.keyCode===13) {
        $('.autocomplete-suggestions').hide();
      }
    })

    function isi_qdo(data) {
      if(qty_ok==0) {
        $('#GdANo').val(''+data.id)
        $('#GdKd').val(''+data.kode)
        $('#GdNama').val(''+data.nama)
        $('#tmp_gdkd').val(''+data.kode)
        $('[data-gd]').val(0)
        $('[data-gd="'+data.kode+'"]').each(function() {
          $(this).val($(this).attr('max'))
        })
        qty_ok = 1
      } else {
        swal("Peringatan",'Qty DO yg sudah ditulis akan di reset',{
          buttons: {
            cancel: "Batal",
            yes: "Lanjut"
          },
        }).then((val) => {
          if(val=='yes') {
            qty_ok = 0
            isi_qdo(data)
          } else {
            $('#GdKd').val($('#tmp_gdkd').val())
          }
        })
      }
    }

    function tampil_pd() {
      so = $('#so').val();
      doid = $('#DOANo').val();
      if (so!='' && doid!='') {
        $.ajax({
          url: site+"delivery/get_produk/<?php echo $button ?>",
          type: "post",
          data: {'so':so,'do':doid}
        }).done(function(data){
          $("#tbl_produk tbody").html(data);
          $(".edt").hide();
          $(".sp").show();
          update_aksi_qty();
        }).fail(function (jqXHR, textStatus, errorThrown){
          console.error("The following error occurred: "+ textStatus, errorThrown);
          console.log(jqXHR.responseText);
        });
      }
    }

    function update_aksi_qty() {
      $("#tbl_produk tbody>tr>td input[type='number']").focus(function() { $(this).select() })
      $("#tbl_produk tbody>tr>td input[type='number']").click(function() { $(this).select() })
      $("#tbl_produk tbody>tr>td input[type='number']").keyup(function() {
        let max = parseInt($(this).attr('max'))
        if(parseInt($(this).val()) > max) {
          $(this).val(max)
        }
      })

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

    function reset_pd() {
      $('#produk').val('');
      $('#qty').val('1');
      $('#seri').val('');
      $('#namaproduk').val('');
      $('#merk').val('');
      $('#satuan').val('');
      tampil_pd();
    }
    $(document).keydown(function(event) {
      if (event.which == 40) {
        event.preventDefault();
        $('#input1').focus();
      }
    });

    $('#input1').keydown(function(e) {
      e.stopPropagation();
    });
  </script>
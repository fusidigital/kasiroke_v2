<link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/daterangepicker/daterangepicker.css">
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>Notes Form</h1>
    
    <ol class="breadcrumb">
      <li><a href="<?=base_url()?>"><i class="fa fa-dashboard"></i>Home</a></li>
      <li><a href="<?=base_url()?>notes_form">Data Notes Form</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-file "></i></button>
      <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>
      <button id="btn_hapus" title="Hapus" onclick="hapus()" class="btn btn-block btn-danger"><i class="fa fa-trash-o "></i></button>
      <div class="action-devider"></div>
      <button id="btn_cetak" title="Cetak" onclick="cetak_nf()" class="btn btn-block"><i class="fa fa-print "></i></button>
      <div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan & Cetak" onclick="simpan()" disabled><i class="fa fa-check-square-o "></i></button>
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <ul class="nav nav-tabs" role="tablist">
        <li role="presentation"><a href="#det_tt" aria-controls="det_tt" role="tab" data-toggle="tab">Tanda Terima</a></li>
        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Notes Form</a></li>
        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar Notes Form</a></li>
      </ul>

      <div class="tab-content" style="padding: 0">
        <div role="tabpanel" class="tab-pane" id="det_tt">
        </div>
        <div role="tabpanel" class="tab-pane" id="detail">
        </div>
        <div role="tabpanel" class="tab-pane active" id="daftar">
          <div class="box box-danger">
            <div class="box-header form-horizontal">
              <div class="col-sm-offset-6 col-sm-6">
                <div class="col-sm-offset-2 col-sm-4"> 
                  <select class="form-control input-sm" name="kolom" id="kolom">
                    <option value=s.SpNm>Nama Supplier</option>
                    <option value=o.SpANo>Kode Supplier</option>
                  </select>
                </div>
                <?php 
                $q = "";
                if ($this->input->get('q')) {
                  $q = $this->input->get('q');
                  $q = str_replace_first("_","/",$q);
                }
                ?>

                <div class="col-sm-6">
                  <div class="form-group">
                    <div class="input-group input-group-sm">
                      <input type="text" placeholder="Search" onKeydown="Javascript: if (event.keyCode==13) getData(0);" class="form-control" name="q" id="keyword" value="<?php echo $q ?>"> 
                      <div class="input-group-btn">
                        <button class="btn btn-danger" type="button" onclick="getData(0)">
                          <i class="fa fa-refresh"></i>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="form-group">
                  <label class="control-label col-sm-6">Via</label>
                  <div class="col-sm-6">
                    <select class="form-control input-sm" name="select2" id="select2" onchange="getData(0)">
                      <option value=""></option>
                      <option value="Ekspedisi">Ekspedisi</option>
                      <option value="TT">TT</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="col-sm-6">
                <div class="form-group">
                  <div class="col-sm-10">
                    <div class="input-group">
                      <select class="form-control input-sm" name="kolom_order" id="kolom_order" onchange="getData(0)">
                        <option value="" selected="">No.</option>
                        <option value="s.SpNm">Supplier</option>
                        <option value="total">Total</option>
                      </select>
                      <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">
                        <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>
                        <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <?php echo $this->ajax_pagination->create_script() ?>
            <div class="box-body" id="tbl_data" style="padding-top: 0">
              <div class="table-responsive" >
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Tanggal</th>
                      <th>Supplier</th>
                      <th>Via</th>
                      <th>Total</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="modal fade bs-example-modal-sm" id="modalLock" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel"><i class="fa fa-lock"></i> Konfirmasi Lock</h4>
        </div>
        <div class="modal-body">
          <p>Yakin mengunci(lock) / buka kunci (unlock) Notes Form dengan nomor <strong><span id="lo_po"></span></strong>?</p>
          <p class="text-right">
            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
            <button type="button" name="lock" id="btnlock" value="" onclick="lock_ok($(this).val())" class="btn btn-danger"><i class="fa fa-lock"></i> Lock</button>
            <button type="button" name="unlock" style="display: none;" id="btnunlock" value="" onclick="lock_ok($(this).val())" class="btn btn-success"><i class="fa fa-unlock-alt"></i> Unlock</button>
          </p>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade bs-example-modal-sm" id="modalHapus" tabindex="-1" role="dialog" aria-labelledby="konfirmHapus">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Konfirmasi Hapus</h4>
        </div>
        <div class="modal-body">
          <p>Yakin hapus data Notes Form ini?</p>
          <p class="text-right">
            <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
            <button type="submit" name="hapus" id="btnhapus" value="" class="btn btn-danger" onclick="hapus_ya($(this).val())"><i class="fa fa-trash-o"></i> Hapus</button>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="<?php echo base_url(); ?>assets/plugins/daterangepicker/daterangepicker.js"> </script>
<script type="text/javascript">
  var site = "<?php echo site_url();?>"
  $(function() {
    getData(0)
    show_detail("", false)
    // baru()

    // MARK
    // ganti_tab("det_tt")
  })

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
          $(input[i]).focus()
          is_valid = false
          break
        }
      }
    } 
    return is_valid
  }

  function ganti_tab(tab) {
    $('.isi-container a[href="#'+tab+'"]').tab('show')
  }

  function show_detail(NFANo="", tab=true) {
    if(tab) {
      ganti_tab("detail")
    }
    $('#btn_baru').removeAttr("disabled")
    $('#btn_edit').removeAttr("disabled")
    $('#btn_hapus').removeAttr("disabled")
    $('#btn_cetak').removeAttr("disabled")
    $('#btn_simpan').attr("disabled", true)
    $('#btn_batal').attr("disabled", true)
    $.ajax({
      url: site+"notes_form/read",
      type: "post",
      data: {'NFANo': NFANo}
    }).done(function(data) {
      $("#detail").html(data)
      show_tt(NFANo)
    }).fail(function(jqXHR, textStatus, errorThrown) {
      console.error("The following error occurred: "+textStatus, errorThrown)
      console.log(jqXHR.responseText)
    })
  }

  function show_tt(NFANo="") {
    $.ajax({
      url: site+"notes_form/read_tt",
      type: "post",
      data: {'NFANo': NFANo}
    }).done(function(data) {
      $("#det_tt").html(data)
    }).fail(function(jqXHR, textStatus, errorThrown) {
      console.error("The following error occurred: "+textStatus, errorThrown)
      console.log(jqXHR.responseText)
    });
  }

  function baru(id="") {
    if (<?php echo cek_akses('nf-1')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    } else {
      ganti_tab('detail')
      $('#btn_baru').attr("disabled",true);
      $('#btn_edit').attr("disabled",true);
      $('#btn_hapus').attr("disabled",true);
      $('#btn_bk').attr("disabled",true);
      $('#btn_cetak').attr("disabled",true);
      $('#btn_simpan').removeAttr("disabled");
      $('#btn_batal').removeAttr("disabled");
      if (id!="") {
        id = "/"+id
      }
      $.ajax({
        url: site+"notes_form/create"+id,
        type: "post"
      }).done(function(data) {
        $("#detail").html(data)
      }).fail(function (jqXHR, textStatus, errorThrown){
        console.error("The following error occurred: "+textStatus, errorThrown)
        console.log(jqXHR.responseText)
      })
    }
  }

  function edit() {
    if (<?php echo cek_akses('nf-2')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses")
    } else {
      var NFANo = $("#detail input#NFANo").val()
      if (NFANo.trim()=="") {
        showMsg("Peringatan", "Silahkan pilih data dahulu")
      } else {
        $.ajax({
          url: site+"notes_form/update",
          type: "post",
          data: {'NFANo':NFANo}
        }).done(function(data) {
          if (data.trim()!="notfound") {
            ganti_tab('detail')
            $('#btn_baru').attr("disabled",true)
            $('#btn_edit').attr("disabled",true)
            $('#btn_hapus').attr("disabled",true)
            $('#btn_bk').attr("disabled",true)
            $('#btn_cetak').attr("disabled",true)
            $('#btn_simpan').removeAttr("disabled")
            $('#btn_batal').removeAttr("disabled")
            $("#detail").html(data)
          } else {
            showMsg("Peringatan", "Data tidak ditemukan")
          }
        }).fail(function(jqXHR, textStatus, errorThrown) {
          console.error("The following error occurred: "+textStatus, errorThrown)
          console.log(jqXHR.responseText)
        })
      }
    }
  }

  function hapus(){
    if (<?php echo cek_akses('nf-4')?"1":"0"; ?>==0) {
      showMsg("Peringatan", "Anda Tidak Punya Akses")
    } else {
      NFANo = $("#detail input#NFANo").val()
      if(NFANo.trim()=="") {
        showMsg("Peringatan", "Silahkan pilih data dahulu")
      } else {
        $('#modalHapus #btnhapus').val(NFANo)
        $('#modalHapus').modal('show')
      }
    }
  }

  function hapus_ya(NFANo) {
    $.ajax({
      url : site+"notes_form/delete",
      type: "post",
      data: {'NFANo':NFANo}
    }).done(function(data) {
      $('#modalHapus').modal('hide')
      if(data.trim()=="OK") {
        showMsg('Informasi', 'Data Notes Form <strong>'+NFANo+'</strong> berhasil dihapus')
      } else if(data.trim()=="notfound") {
        showMsg("Peringatan", "Data tidak ditemukan")
      }
      show_detail()
      ganti_tab('daftar')
      getData(0)
    }).fail(function(jqXHR, textStatus, errorThrown) {
      console.error("The following error occurred: "+textStatus, errorThrown)
      console.log(jqXHR.responseText)
    })
  }

  function batal() {
    show_detail($('#NFANo').val())
  }
  
  function simpan() {
    let spano = $('#SpANo').val()
    if($.trim(spano)=='') {
      showMsg('Peringatan', 'Mohon pilih supplier')
      $('#SpNm').focus()
      return false
    }

    let det = []
    $('.trappend').each(function() {
      let tipe = $(this).attr('data-type')
      if(tipe=='dt') {
        let cb  = $(this).find('.cb-bl')
        let cek = cb.is(':checked') ? 1 : 0
        det.push({
          'DNFTipe': 'dt', 'DNFTgl': $(this).find('.bltgl').html(), 'DNFNoInv': $(this).find('.blinv').html(), 
          'DNFNoFP': $(this).find('.blfak').html(), 'DNFInv': cb.attr('inv'), 'DNFCek': cek, 'DNFBLAno': $(this).find('.blano').html()
        })
      } else if(tipe=='cn') {
        det.push({
          'DNFTipe': 'cn', 'DNFTgl': '', 'DNFNoInv': 'CN', 'DNFNoFP': '', 'DNFCek': 1, 'DNFBLAno': '',
          'DNFInv': parseFloat($(this).find('.inp-cn').val().replace(/[^0-9-.]/g,''))*-1
        })
      }
    })
    $('#btn_simpan').attr("disabled", true)
    $('#btn_batal').attr("disabled", true)
    $.ajax({
      url : site+"notes_form/create_action",
      type: "post",
      data: { 
        'spano': spano, 'via': $('#NFVia').val(), 'tgl': $('#NFTgl').val(), 'tta': $('#tta').val(), 
        'det': det, 'ttb': $('#ttb').val(), 'ttc': $('#ttc').val(), 'ttd': $('#ttd').val(),
        'btn': $('#btn').val(), 'nfano': $('#NFANo').val()
      }
    }).done(function(data) {
      data = JSON.parse(data)
      if(data.stat.trim()=="simpan") {
        cetak_nf(data.id)
        show_detail(data.id)
      } else if(data.stat.trim()=='edit') {
        cetak_nf(data.id)
        show_detail(data.id)
      } else {
        showMsg("Peringatan", data)
      }
      getData(0)
      history.pushState(null, null, '<?php echo base_url() ?>notes_form')
    }).fail(function (jqXHR, textStatus, errorThrown) {
      console.error("The following error occurred: "+textStatus, errorThrown)
      console.log(jqXHR.responseText)
    })
  }

  function cetak_nf(id=null) {
    if(<?php echo cek_akses('nf-5')?"1":"0"; ?>==0) {
      showMsg("Peringatan","Anda Tidak Punya Akses");
    } else {
      if(id=="" || id==null) {
        id = $("#detail input#NFANo").val()
      }
      if(id=="" || id==undefined) {
        showMsg("Peringatan","Silahkan pilih data dahulu")
      } else {
        if($("table.dntt").is(":visible")) {
          cetak(site+"notes_form/cetak_tt/"+id)
        } else {
          cetak(site+"notes_form/cetak/"+id)
        }
      }
    }
  }

</script>
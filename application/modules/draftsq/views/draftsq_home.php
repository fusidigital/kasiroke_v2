<link rel="stylesheet" type="text/css" href="assets/plugins/toastr/toastr.min.css">

<style>

  th {

    text-align: center;

  }

</style>

<div class="content-wrapper" style="background: #dde2e2;">

  <section class="content-header">

    <h1>Draft SQ</h1>



    <ol class="breadcrumb">

      <li><a href="<?php  echo base_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>

      <li><a href="#">Draft SQ</a></li>

    </ol>

  </section>



  <section class="content">

    <div class="action-container">

      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Draft Baru" onclick="baru()">

        <i class="fa fa-plus-circle "></i>

      </button>

      <button type="button" id="btn_simpan" class="btn btn-default btn-block ep-elem" title="Simpan dan Kirim ke Sales" onclick="kirim()" disabled style="margin-bottom: 20px; display: none;">

        <i class="fa fa-check "></i>

      </button>

      <button type="button" id="btn_hapus" class="btn btn-danger btn-block ep-elem" title="Hapus Draft" onclick="batal()" disabled style="display: none;">

        <i class="fa fa-trash "></i>

      </button>

      <button type="button" id="btn_proses" class="btn btn-success btn-block ep-elem" title="Proses ke SQ" onclick="proses()" disabled style="display: none;">

        <i class="fa fa-arrow-right "></i>

      </button>

      <!-- <button type="button" id="btn_proses" class="btn btn-warning btn-block ep-elem" title="Njajal" onclick="ping()"> -->

        <!-- <i class="fa fa-arrow-right "></i> -->

        <!-- </button> -->

      </div>



      <div class="nav-tabs-custom isi-container">

        <ul class="nav nav-tabs" role="tablist">

          <li><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab" onclick="ep(1)">Detail Draft SQ</a></li>

          <li class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab" onclick="ep(0)">Daftar Draft SQ</a></li>

        </ul>



        <div class="tab-content" style="padding: 0; min-height: 450px;">

          <div role="tabpanel" class="tab-pane" id="detail" >

          </div>



          <div role="tabpanel" class="tab-pane active" id="daftar" >

            <div class="box box-danger">

              <?php echo $this->ajax_pagination->create_script(); ?>

              <div class="box-body" id="tbl_data">

                <div class="table-responsive" >

                  <table class="table table-bordered">

                    <thead>

                      <tr>

                        <th>No</th>

                        <th data="a.tgl">Waktu</th>

                        <th data="a.SOSales">Sales</th>

                        <th data="a.SOCsNm">Customer</th>

                        <th data="a.SOKet">Keterangan</th>

                        <th data="a.status">Status</th>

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

  </div>

  <input type="hidden" id="cur_usr" value="<?=md5($this->session->userdata("user_id"))?>">



  <script src="node_modules/socket.io/node_modules/socket.io-client/socket.io.js"></script>

  <script src="assets/plugins/toastr/toastr.min.js"></script>

  <script type="text/javascript">

    $(document).ready(function() {

      doBaru(0, true)

      getData(0)

      connect_socket()

    })



    function connect_socket() {

      // socket = io.connect( '//'+window.location.hostname+':3000' )

      socket = io.connect('//192.168.50.2:3000', { reconnection: false })

      socket.on('connect_error', function() { tos(1) })

      socket.on('disconnect', function () { tos(1) })



      socket.on('webchat', function(data) {

        console.log(data['sudah'])

        if($('#cur_usr').val()==data['tele_no']) {

          if($('#cur_seq').val()==data['notransaksi']) {

            read(data['notransaksi'], false, false)

          }

          if(data['sudah']=='yes') {

            tos(2, data['notransaksi'], data['sales_nm'])

          }

        }

        getData(0)

      })

    }



    function tos(type=0, seq=0, sales='') {

      toastr.options = {

        "closeButton": true,

        "debug": false,

        "newestOnTop": false,

        "progressBar": false,

        "positionClass": "toast-bottom-right",

        "preventDuplicates": false,

        "showDuration": "200",

        "hideDuration": "1000",

        "timeOut": "0",

        "extendedTimeOut": "0",

        "showEasing": "swing",

        "hideEasing": "linear",

        "showMethod": "fadeIn",

        "hideMethod": "fadeOut"

      }



      switch(type) {

        case 1:

        toastr.options.onclick = function() { location.reload() }

        toastr['error']("Klik pesan ini untuk mencoba lagi", "Server socket dan fitur realtime data tidak tersedia")

        break;

        case 2:

        toastr.options.onclick = function() { read(seq) }

        toastr['info']("Klik pesan ini untuk membuka", "Respon dari sales "+sales+" diterima")

        break;

      }

    }



    function ep(pos=0) {

      if(pos==0) {

        $('.ep-elem').slideUp('fast')

      } else {

        $('.ep-elem').slideDown('fast')

      }

    }



    function baru() {

      if(<?php echo cek_akses('dsq')?1:0; ?>==0) {

        showMsg("Peringatan", "Anda Tidak Punya Akses")

      } else {

        if(!$('#btn_simpan').is(':disabled')) {

          $('[href="#detail"]').trigger('click')

          swal({

            title: "Reset data form?",

            icon: "warning",

            buttons: true,

            dangerMode: true

          })

          .then((yes) => { if(yes) { doBaru(1) } })

        } else { doBaru() }

      }

    }



    function doBaru(reset=0, onload=false) {

      $.ajax({

        url: site+"draftsq/create/"+reset,

        type: "post",

        data: {}

      })

      .done(function(data) {

        $("#detail").html(data)

        if(!onload) {

          $('[href="#detail"]').trigger('click')

          $('#btn_simpan').removeAttr('disabled')

          $('#btn_hapus').removeAttr('disabled')

          $('#cur_seq').val(0)

          $('#SaNm').focus()

          read(0, true)

          $('.inputable').removeAttr('disabled')

        } else {

          $('.inputable').attr('disabled', true)

        }

      })

      .fail(function (jqXHR, textStatus, errorThrown) {

        console.error("The following error occurred: "+ textStatus, errorThrown)

      })

    }



    function read(seq=0, tbl_only=false, gnt_tab=true) {

      $.ajax({

        url: site+"draftsq/read/"+seq,

        type: "post",

        data: {}

      }).done(function(data){

        if(gnt_tab) {

          $('[href="#detail"]').trigger('click')

        }

        var data = JSON.parse(data)

        var info = 'Draft SQ Baru'

        if(!tbl_only) {

          switch(data['ons']) {

            case "1": 

            info = 'Menunggu respon sales..'

            $('#btn_simpan').attr('disabled', true)

            $('#btn_batal').attr('disabled', true)

            break

            case "2": 

            info = 'Sedang diproses oleh sales'

            break

            case "3": 

            info = 'Respon dari sales telah diterima' 

            $('#btn_edit').removeAttr('disabled')

            $('#btn_proses').removeAttr('disabled')

            break

          }



          if(objlen(data['drd']) > 0) {

            $('#SaANo').val(data['drd']['SOSales'])

            $('#SaNm').val(data['drd']['SaNm'])

            $('#csno').val(data['drd']['CsANo'])

            $('#csnm').val(data['drd']['CsNm'])

            $('#so_alamat').val(data['drd']['SOAlmt'])

            $('#SOKet').val(data['drd']['SOKet'])

            $('#CsMbNo').val(data['drd']['CsMbNo'])

            $('#CsMbNm').val(data['drd']['CsMbNm'])

            $('#status').val(data['drd']['status'])

          }

          $('#cur_seq').val(seq)

          $('#cur_ons').val(data['ons'])

        }

        $('#tb_prod').html(data['prod'])

        $('#info_stat').html(info);



        if(data['ons']==1 || data['ons']==2) {

          $('.onsyes').hide()

          $('input, textarea').attr('disabled', true)

        } else {

          $('.onsyes').show()

          $('input, textarea').removeAttr('disabled')

        }

        // $('#status').val(data['ons'])

        refreshBtn()

        getData(0)

        fintouch()



      }).fail(function (jqXHR, textStatus, errorThrown) {

        console.error("The following error occurred: "+ textStatus, errorThrown)

        console.log(jqXHR.responseText)

      })

    }



    function objlen(obj) {

      var len = 0, key

      for (key in obj) {

        if (obj.hasOwnProperty(key)) len++;

      }

      return len

    }



    function fintouch() {

      var ons = $('#cur_ons').val()

      switch(ons) {

        case "3": 

        $('.kolinfo').show()

        break

        default:

        $('.kolinfo').hide()

        break

      }

    }



    function kirim() {

      if($('#SaANo').val().trim()=='') {

        act = function() {

          $('#SaNm').closest(".form-group").addClass("has-error")

          $('#SaNm').focus()

        }

        showMsg('Peringatan','Sales belum diisi', act)



      } else if($('#tb_prod').html().trim()=='') {

        act = function() {

          $('#produk').closest(".form-group").addClass("has-error")

          $('#produk').focus()

        }

        showMsg('Peringatan','Mohon tambahkan produk', act)



      } else {

        var seq = $('#cur_seq').val()

        swal({

          title: "Simpan dan Kirim Draft SQ ke Sales "+$('#SaNm').val()+"?",

          icon: "warning",

          buttons: {

            cancel: "Batal",

            save: "Simpan Saja",

            send: "Simpan & Kirim",

          },

          dangerMode: true

        }).then((yes) => {

          if(yes!=null) {

            $.ajax({

              url: site+"draftsq/kirim",

              type: "post",

              data: {

                'SOSales': $('#SaANo').val(), 'CsANo': $('#csno').val(), 'SOCsNm': $('#csnm').val(), 

                'SOAlmt' : $('#so_alamat').val(), 'SOKet': $('#SOKet').val(), 'CsMbNo': $('#CsMbNo').val(),

                'CsMbNm' : $('#CsMbNm').val(), 'status' : $('#status').val(), 

                'seq'    : seq,

                'action' : yes

              }

            }).done(function(data) {

              var data = JSON.parse(data)

              if(yes=='send') {

                socket.emit('kirim_draft_sq', { 

                  tele_nm: data['tele_nm'],

                  sales: data['sales'],

                  notransaksi: data['seq']

                })

              }

              read(data['seq'])

              getData(0)

              $('a[href="#tab1"]').trigger('click')

            }).fail(function(jqXHR, textStatus, errorThrown) {

              console.error("The following error occurred: "+ textStatus, errorThrown)

            })

          }

        })

      }

    }



    function batal() {

      swal({

        title: "Hapus data Draft SQ ini?",

        icon: "warning",

        buttons: true,

        dangerMode: true

      })

      .then((yes) => {

        $.ajax({

          url: site+"draftsq/delete",

          type: "post",

          data: {'seq': $('#cur_seq').val()}

        }).done(function(data) {

          doBaru(0, true)

          getData()

          $('[href="#daftar"]').trigger('click')

        }).fail(function(jqXHR, textStatus, errorThrown) {

          console.error("The following error occurred: "+ textStatus, errorThrown)

        })

      })

    }



    function proses() {

      swal({

        title: "Konfirmasi Proses SQ",

        text: "Data di form ini akan diteruskan ke SQ\nPastikan semua status barang SIAP.",

        icon: "warning",

        buttons: true,

        dangerMode: true

      })

      .then((yes) => {

        if(yes) {

          doProses()

          // if($('#all_rdy').val()!='1') { 

          //   swal({

          //     title: "Konfirmasi Proses SQ",

          //     text: "Data di form ini akan diteruskan ke SQ",

          //     icon: "warning",

          //     buttons: true,

          //     dangerMode: true

          //   })

          //   .then((yes) => {

          //     if(yes) { doProses() }

          //   })

          // }

        }

      })

    }



    function doProses() {

      var seq = $('#cur_seq').val()

      $.ajax({

        url: site+"draftsq/proses",

        type: "post",

        data: {'seq': seq}

      }).done(function(data) {

        var win = window.open('<?=base_url()?>sq/index/'+data, '_blank')

        if(win) {

          win.focus()

        } else {

          alert('Mohon ijinkan pop-up')

        }

      }).fail(function(jqXHR, textStatus, errorThrown) {

        console.error("The following error occurred: "+ textStatus, errorThrown)

      })

    }

  </script>




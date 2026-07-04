<!DOCTYPE html>

<html lang="id">

<head>

  <meta charset="utf-8">

  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <title><?php echo getconfig("nmpt"); ?></title>

  <!-- Tell the browser to be responsive to screen width -->

  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <link rel="shortcut icon" type="image/png" href="<?php echo base_url(); ?>assets/images/favicon.png"/>

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bootstrap/css/bootstrap.min.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/font-awesome-4.3.0/css/font-awesome.min.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/skins/_all-skins.min.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/font-awesome-4.3.0/css/awe.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/print.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/datepicker/datepicker3.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/daterangepicker/daterangepicker.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/timepicker/bootstrap-timepicker.min.css">

  <link rel="stylesheet" href="<?=site_url()?>assets/plugins/datatables/dataTables.bootstrap.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/pace/pace.css">

  <link href='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.css' rel='stylesheet' />

  <link href='<?php echo base_url();?>assets/dist/autocomplete/css/default.css' rel='stylesheet' />

  <link href='<?php echo base_url();?>assets/dist/summernote.css' rel='stylesheet' />

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/select2/select2.min.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/sweet-alert.min.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/AdminLTE.css">

  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/spinkit/spinkit.min.css">

  <!-- <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/fancybox/jquery.fancybox.min.css"> -->

  <script src="<?php echo base_url(); ?>assets/plugins/jQuery/jquery-2.2.4.min.js"></script>

  <script src="<?php echo base_url(); ?>assets/plugins/jQueryUI/jquery-ui.min.js"></script>

  <script src="<?php echo base_url(); ?>assets/bootstrap/js/bootstrap.min.js"></script>

  <script src="<?php echo base_url(); ?>assets/bootstrap/js/moment.js"></script>

  <script src="<?php echo base_url(); ?>assets/dist/summernote.min.js"></script>

  <script src="<?php echo base_url(); ?>assets/plugins/daterangepicker/daterangepicker.js"></script>

  <script src="<?php echo base_url(); ?>assets/plugins/datepicker/bootstrap-datepicker.js"></script>

  <script src="<?php echo base_url(); ?>assets/plugins/timepicker/bootstrap-timepicker.min.js"></script>

  <script src="<?=site_url()?>assets/plugins/datatables/jquery.dataTables.min.js"></script>

  <script src="<?=site_url()?>assets/plugins/datatables/dataTables.bootstrap.min.js"></script>

  <script src="<?php echo base_url(); ?>assets/plugins/pace/pace.min.js"></script>

  <script src="<?php echo base_url(); ?>assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>

  <script src="<?php echo base_url(); ?>assets/plugins/slimScroll/jquery.slimscroll.min.js"></script>

  <script src="<?php echo base_url(); ?>assets/plugins/fastclick/fastclick.js"></script>

  <script src="<?php echo base_url(); ?>assets/plugins/input-mask/jquery.inputmask.js"></script>

  <script src="<?php echo base_url(); ?>assets/plugins/input-mask/jquery.inputmask.date.extensions.js"></script>

  <script src="<?php echo base_url(); ?>assets/plugins/input-mask/jquery.inputmask.extensions.js"></script>

  <script src="<?php echo base_url(); ?>assets/plugins/select2/select2.full.min.js"></script>

  <script src="<?php echo base_url(); ?>assets/dist/js/sweet-alert.min.js"></script>

  <style type="text/css">
    button:disabled {
      display: none;
    }
    .nav-tabs-custom > .nav-tabs > li > a, .nav-tabs-custom > .nav-tabs > li > a:hover {
      background: #f7f7f7;
      margin: 0;
    }
    .nav-tabs-custom {
      background: #f7f7f7;
    }
    .nav-tabs-custom > .nav-tabs > li.active > a, .nav-tabs-custom > .nav-tabs > li.active:hover > a
    Specificity: (0,3,2)
    {
      background-color: #f7f7f7;
      color: #625eab;
    }
    .nav-tabs-custom > .nav-tabs > li > a {
      color: #262626;
      border-radius: 10px 10px 0 0;
    }
    /* Track */
    ::-webkit-scrollbar-track {
      box-shadow: inset 0 0 5px grey; 
      border-radius: 6px;
    }

/* Handle */
::-webkit-scrollbar-thumb {
  background-image: linear-gradient(#c9c9c9, #808080);
  border-radius: 4px;
}

/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
  background:#808080;
}

.nav-tabs-custom > .nav-tabs > li.active > a, .nav-tabs-custom > .nav-tabs > li.active:hover > a {
  background-color: #5c5c5c;
  color: #ffec00;
}
.nav-tabs-custom > .tab-content {
  border-bottom-right-radius: 6px;
  border-bottom-left-radius: 6px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  font-size: 14px;
  border: none;
}
.content-wrapper {
  background: #ffffff !important;
}
.skin-purple-light .main-header .navbar {
  background: linear-gradient(to bottom, #7a75c9, #605ca8, #4d4991);
  /* Tambahan efek 3D halus */
  box-shadow: inset 0 -1px 0 rgba(255,255,255,0.1), 0 2px 4px rgba(0,0,0,0.2);
  color: #fff;
}
button:disabled {
  display: none;
}
tr:nth-child(even) {

  background-color: #f9f9f9;

}

input#seri {

  text-transform: uppercase;

}

.btnred{

  background: red;

  color: #fff;

}

div#print>iframe{

  display: block;

  height: 0;

  width: 0;

  border:none;

}

button:active {

  /*background-color: #3e8e41;*/

  box-shadow: 0 5px #666;

  transform: translateY(3px);

  box-shadow: 0 9px #999;

}

.datepicker-days tr {

  background: #fff !important;

}

#kolom_order {

  min-width: 100px;

}

.btn-home-refresh:active {

  background-color: initial!important;

  box-shadow: inset 0 1px -1px #666;

}
.skin-blue .main-header .navbar {
  background-color: #FF9800;
}

</style>



<script type="text/javascript">

  var locale = "en-US";

  var site = "<?php echo site_url();?>";

  var iframe = null; var div = null;

  function cetak(url) {

    if(iframe!=null){ div.removeChild(iframe); }

    if(div!=null){ document.body.removeChild(div); }

    div = document.createElement("div");

    div.id="print";

    iframe = document.createElement("iframe");

    iframe.src = url;

    iframe.name = "frame";

    div.appendChild(iframe);

    document.body.appendChild(div);

  }



  $(function() {

    $("input.date2").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});



    $("input.date").datepicker({

     format: 'dd/mm/yyyy',

     autoclose: true,

     forceParse: true,

     Default: true,

     pickDate: true,

     todayHighlight: true,

   });

    $(".select2").select2();



    $("input.timepicker").timepicker({

      showInputs: false

    });

  });

</script> 

<script type="text/javascript">

  function hapus()

  {

    var x = confirm('Yakin Mau Hapus Data?');

    if(x){

      return true;

    }else{

      return false;

    }

  }



</script>

<script type="text/javascript">

  $(document).ajaxStart(function() { 

    Pace.restart();

  });





  function showMsg(title,pesan,calback = null) {

    const wrapper = document.createElement('div');

    wrapper.innerHTML = pesan;

    ket_p = (title=="Peringatan")?"error":"success";

    if (calback!=null) {

      swal({

        title: title,

        content: wrapper,

        icon: ket_p

      }).then((value) => {

        calback();

      });

    } else {

      swal({

        title: title,

        content: wrapper,

        icon: ket_p

      });

    }

  }



  function rp(nom) {

    nm = isNaN(parseFloat(nom))?0:parseFloat(nom);

    if (nm==0) {

      return "0";

    } else {

      nm = nm.toLocaleString(locale, {minimumFractionDigits: 2});

      ex = nm.split(".");

      if (ex[1]=="00") {

        return ex[0];

      } else {

        return nm;

      }

    }

  }



  function cek_lock(periode){

    if (periode!="") {

      per = periode.split("/");

      tgl = per[2]+per[1];

      if (tgl <= <?php echo cek_periode() ?>) {

        return "0"

      }else{

        return "1"

      }

    }

  }



  function get_periode() {

    return "<?php echo cek_periode() ?>";

  }



  function uppercase(){

    $('textarea,input').on('input', function(evt) {

      $(this).val(function(_, val) {

        return val.toUpperCase();

      });

    });

  }



  function valid_tgl(tgl) {

    t = tgl.split('/');

    t = t[2]+'/'+t[1]+'/'+t[0];

    return (new Date(t)!='Invalid Date');

  }



  function cek_print_device(callback) {

    $.ajax({

      url: site+"print_service/check_devices",

      type: "post",

      data: {'deviceid':window.localStorage.getItem("_DEVICEID_")}

    })

    .done(function (data){

      if (data.trim()=="Y") {

        swal({

          title: "Konfirmasi",

          text: "Komputer ini sudah ditambahkan ke printer konter, mau hapus komputer ini?",

          icon: "warning",

          buttons: true,

          dangerMode: true,

        })

        .then((willDelete) => {

          if (willDelete) {

            $.ajax({

              url: site+"print_service/remove_devices",

              type: "post",

              data: {'deviceid':window.localStorage.getItem("_DEVICEID_")}

            })

            .done(function (data){

              if(data.trim()!="")

                showMsg("Informasi",data);

            })

            .fail(function (jqXHR, textStatus, errorThrown){

              console.error("The following error occurred: "+textStatus, errorThrown);

              console.log(jqXHR.responseText);

            }); 

          } 

        });

      } else {

        callback();

      }

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+textStatus, errorThrown);

      console.log(jqXHR.responseText);

    }); 

  }



  function setNmPt(){

    var nmptval = $("#pilNmpt").val();

    showMsg('Informasi','Sedang proses mengganti nama PT');

    $.ajax({

      url: site+"home/setconses",

      type: "post",

      data: {'key':'nmpt',

      'val':nmptval}

    })

    .done(function (data){

      location.reload();

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      showMsg('Peringatan','Nama PT gagal dirubah');

    }); 



  };



  function setPpn(){

    var ppnval = $("#pilPpn").val();

    showMsg('Informasi','Sedang proses mengganti PPN');

    $.ajax({

      url: site+"home/setconses",

      type: "post",

      data: {'key':'ppn',

      'val':ppnval}

    })

    .done(function (data){

      location.reload();

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      showMsg('Peringatan','PPN gagal dirubah');

    }); 



  };



  function add_to_print_list() {

    cek_print_device(function () {

      swal({

        text: 'Nama Komputer Ini : ',

        content: "input",

        button: {

          text: "Simpan",

          closeModal: false,

        },

      })

      .then(name => {

        if(name.trim() != ""){

         $.ajax({

          url: site+"print_service/add_devices",

          type: "post",

          data: {'deviceid':window.localStorage.getItem("_DEVICEID_"),

          'comp_name':name.trim()}

        })

         .done(function (data){

          swal.stopLoading();

          swal.close();

          if(data.trim()!="")

            showMsg(data.search('sudah ada')?'Peringatan':'Informasi',data);

        })

         .fail(function (jqXHR, textStatus, errorThrown){

          console.error("The following error occurred: "+textStatus, errorThrown);

          console.log(jqXHR.responseText);

        }); 

       }

     });

    });

  }



</script>



</head>

<!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->

<body class="hold-transition skin-purple-light layout-top-nav fixed">

  <!-- Modal pesan -->

  <div class="modal fade bs-example-modal-sm" id="dlg" tabindex="-1" role="dialog" aria-labelledby="dlg">

    <div class="modal-dialog modal-sm" role="document">

      <div class="modal-content">

        <div class="modal-header">

          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

          <h4 class="modal-title" id="dlg_title"></h4>

        </div>

        <div class="modal-body">

          <p id="dlg_pesan"></p>

          <p class="text-right">

            <button type="button" autofocus class="btn btn-danger" data-dismiss="modal">CLose</button>

          </p>

        </div>

      </div>

    </div>

  </div>

  <div class="wrapper">

    <header class="main-header">

      <nav class="navbar navbar-static-top">

        <div class="container" style="margin: 0; width: 100%">

          <div class="navbar-header">

            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">

              <i class="fa fa-fw fa-bars"></i>Menu

            </button>

          </div>

          <div class="navbar-collapse pull-left collapse" id="navbar-collapse" aria-expanded="false">

            <ul class="nav navbar-nav">

              <li class="active"><a href="<?php echo base_url(); ?>home"><i class="fa fa-fw fa-home"></i></a></li>

              <li class="dropdown"> 

                <?php echo cek_akses('master')?'<a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Data Master</a>':"" ?>

                <ul class="dropdown-menu">
                  <?php echo cek_akses('mu')?'<li><a href="'.base_url().'cabang"><i class="fa fa-fw fa-gear"></i>Cabang</a></li>':"";?>

                  <li>

                    <a href="#"><i class="fa fa-fw fa-group"></i>User <i class="fa fa-caret-right"></i></a>

                    <ul>

                      <?php echo cek_akses('mu')?'<li><a href="'.base_url().'user"><i class="fa fa-fw fa-user"></i>Data User</a></li>':"" ?>

                      <?php echo cek_akses('mug')?'<li><a href="'.base_url().'usergroup"><i class="fa fa-fw fa-user"></i>User Group</a></li>':"" ?>

                    </ul>

                  </li>

                  <li><a href="#"><i class="fa fa-fw fa-gear"></i>Data Produk <i class="fa fa-caret-right"></i></a>

                    <ul>

                      <?php echo cek_akses('mp')?'<li><a href="'.base_url().'produk">Produk</a></li>':""?>


                      <?php echo cek_akses('mm')?'<li><a href="'.base_url().'merek">Merk</a></li>':"";?>

                      <?php echo cek_akses('mj')?'<li><a href="'.base_url().'jenis">Jenis</a></li>':"";?>

                      <?php echo cek_akses('mk')?'<li><a href="'.base_url().'kategori">Kategori</a></li>':"";?>

                      <li class="devider"></li>

                      <?php echo cek_akses('sf')?'<li><a href="'.base_url().'formula">Setting Formula</a></li>':"";?>

                    </ul> 

                  </li>



                  <?php echo cek_akses('md')?'<li><a href="'.base_url().'promo"><i class="fa fa-fw fa-gear"></i>Setting Promo Diskon</a></li>':"";?>

                  <?php echo cek_akses('mc')?'<li><a href="'.base_url().'konsumen"><i class="fa fa-fw fa-gear"></i>Customer</a></li>':"";?>

                  <?php echo cek_akses('ms')?'<li><a href="'.base_url().'suplier"><i class="fa fa-fw fa-gear"></i>Suplier</a></li>':"";?>

                  <?php echo cek_akses('mg')?'<li><a href="'.base_url().'gudang"><i class="fa fa-fw fa-gear"></i>Gudang</a></li>':"";?>

                  <?php echo cek_akses('sl')?'<li><a href="'.base_url().'sales"><i class="fa fa-fw fa-gear"></i>Sales</a></li>':"";?>

                  <?php echo cek_akses('tp')?'<li><a href="'.base_url().'tagpromo"><i class="fa fa-fw fa-gear"></i>Tag Promo</a></li>':"";?>

                  <?php echo cek_akses('mb')?'<li><a href="'.base_url().'mobil"><i class="fa fa-fw fa-gear"></i>Mobil</a></li>':"";?>

                  <?php echo cek_akses('msp')?'<li><a href="'.base_url().'sopir"><i class="fa fa-fw fa-gear"></i>Sopir</a></li>':"";?>

                  <?php echo cek_akses('mso')?'<li><a href="'.base_url().'ongkir"><i class="fa fa-fw fa-gear"></i>Ongkos Kirim</a></li>':"";?>


                  <li>

                    <a href="" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-fw fa-gear"></i>Pembukuan & Keuangan<i class="fa fa-caret-right"></i></a>

                    <ul>

                      <?php echo cek_akses('ag')?'<li><a href="'.base_url().'group_akun_perkiraan">Group COA</a></li>':"";?>

                      <?php echo cek_akses('as')?'<li><a href="'.base_url().'subperkiraan">SubGroup COA</a></li>':"";?>

                      <?php echo cek_akses('ap')?'<li><a href="'.base_url().'perkiraan">COA</a></li>':"";?>

                      <?php echo cek_akses('at')?'<li><a href="'.base_url().'pembayaran">Tipe Pembayaran</a></li>':"";?>

                      <?php echo cek_akses('ar')?'<li><a href="'.base_url().'rekening">Rekening Bank</a></li>':"";?>

                      <?php echo cek_akses('av')?'<li><a href="'.base_url().'voucer">Voucher</a></li>':"";?>

                      <?php echo cek_akses('ad')?'<li><a href="'.base_url().'departemen">Department</a></li>':"";?>

                      <li class="devider"></li>

                      <?php echo cek_akses('sjt')?'<li><a href="'.base_url().'setjuoto"> Setting Jurnal Transaksi</a></li>':"";?>

                      <?php echo cek_akses('sach')?'<li><a href="'.base_url().'setheadgiro"> Setting Header Giro & Transaksi</a></li>':"";?>

                    </ul>

                  </li>

                </ul>

              </li>

              <li class="dropdown">

                <?php echo cek_akses('beli')?'<a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Pembelian</a>':"";?>

                <ul class="dropdown-menu">

                  <?php echo cek_akses('rp')?'<li><a href="'.base_url().'rp"><i class="fa fa-fw fa-user"></i>Permintaan Pembelian</a></li>':"";?>
                  <?php echo cek_akses('rp')?'<li><a href="'.base_url().'rptitik"><i class="fa fa-fw fa-user"></i>Permintaan Pembelian *Konsy</a></li>':"";?>
                  <?php echo cek_akses('pok')?'<li><a href="'.base_url().'po"><i class="fa fa-fw fa-user"></i>Pesanan Pembelian</a></li>':"";?>
                  <?php echo cek_akses('pok')?'<li><a href="'.base_url().'potitik"><i class="fa fa-fw fa-user"></i>Pesanan Pembelian *Konsy</a></li>':"";?>
                  <li class="devider"></li>
                  <?php echo cek_akses('bm')?'<li><a href="'.base_url().'bmrefpo"><i class="fa  fa-fw fa-arrow-down"></i>Penerimaan Barang</a></li>':"";?>
                  <li class="devider"></li>
                  <?php echo cek_akses('rb')?'<li><a href="'.base_url().'rb"><i class="fa fa-fw fa-user"></i>Retur Beli</a></li>':"";?>
                  <?php echo cek_akses('rbk')?'<li><a href="'.base_url().'rbtitik"><i class="fa fa-fw fa-user"></i>Retur Beli *Konsy</a></li>':"";?>
                  <?php echo cek_akses('poso')?'<li><a href="'.base_url().'porefso"><i class="fa fa-fw fa-user"></i>Inden</a></li>':"";?>

                </ul>

              </li>



              <li class="dropdown">

                <?php echo cek_akses('penj')?'<a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Penjualan</a>':"";?>

                <ul class="dropdown-menu">

                  <?php echo cek_akses('sq')?'<li><a href="'.base_url().'sample"><i class="fa fa-send-o"></i>Form Sample</a></li>':"";?>
                  <?php echo cek_akses('sq')?'<li><a href="'.base_url().'sq"><i class="fa fa-send-o"></i>Keranjang Belanja</a></li>':"";?>

                  <?php echo cek_akses('so')?'<li><a href="'.base_url().'so"><i class="fa fa-fw fa-check-square"></i>Sales Order</a></li>':"";?>
                  <?php echo (cek_akses('apso1') || cek_akses('apso2') || cek_akses('aptdp'))?'<li><a href="'.base_url().'so_approval"><i class="fa fa-fw fa-check-square-o"></i>Approval SO Owner</a></li>':"";?>
                  <?php echo cek_akses('so')?'<li><a href="'.base_url().'penagih"><i class="fa fa-fw fa-check-square"></i>Piutang Konsumen</a></li>':"";?>

                  <?php echo cek_akses('pos')?'<li><a href="'.base_url().'pos"><i class="fa fa-fw fa-check-square"></i>POS</a></li>':"";?>

                  <?php echo cek_akses('rj')?'<li><a href="'.base_url().'rj"><i class="fa fa-fw fa-check-square"></i>Retur Jual</a></li>':"";?>

                  <?php echo cek_akses('pn')?'<li><a href="'.base_url().'penukaran_point"><i class="fa fa-fw fa-check-square"></i>Penukaran Point</a></li>':"";?>

                  <?php echo cek_akses('py')?'<li><a href="'.base_url().'penyesuaian_point"><i class="fa fa-fw fa-check-square"></i>Penyesuaian Point</a></li>':"";?>

                </ul>

              </li>



              <li class="dropdown">

                <?php echo cek_akses('stok')?'<a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Stok</a>':"";?>

                <ul class="dropdown-menu">

                  <?php echo cek_akses('is')?'<li><a href="'.base_url().'stok">Stok Produk</a></li>':"";?>

                  <?php echo cek_akses('iss')?'<li><a href="'.base_url().'stok_store">Stok Toko</a></li>':"";?>
                  <?php echo cek_akses('bs')?'<li><a href="'.base_url().'booking">Booking Produk</a></li>':"";?>

                  <?php echo cek_akses('ps')?'<li><a href="'.base_url().'perubahanseri">Edit Seri</a></li>':"";?>
                  <?php echo cek_akses('pus')?'<li><a href="'.base_url().'penyesuaian_stok">Stok Ogname</a></li>':"";?>

                </ul>

              </li>

              <li class="dropdown">

                <?php echo cek_akses('kirim')?'<a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Pengiriman</a>':"";?>

                <ul class="dropdown-menu" style="width: 330px;">

                  <?php echo cek_akses('bk')?'<li><a href="'.base_url().'bkrefrb"><i class="fa  fa-fw fa-arrow-circle-o-up"></i>Barang Keluar Retur BEli</a></li>':"";?>

                  <?php echo cek_akses('do')?'<li><a href="'.base_url().'delivery"><i class="fa fa-fw fa-gear"></i>Delivery Order</a></li>':"";?>

                  <?php echo cek_akses('sj')?'<li><a href="'.base_url().'surat_jalan"><i class="fa fa-fw fa-gear"></i>Surat Jalan</a></li>':"";?>

                  <?php echo cek_akses('mtsr')?'<li><a href="'.base_url().'mutasi_req"><i class="fa fa-fw fa-gear"></i>Permintaan Mutasi</a></li>':"";?>

                  <?php echo cek_akses('mts')?'<li><a href="'.base_url().'mutasi"><i class="fa fa-fw fa-gear"></i>Mutasi</a></li>':"";?>

                  <?php echo cek_akses('rmts')?'<li><a href="'.base_url().'retur_mutasi"><i class="fa fa-fw fa-gear"></i>Retur Mutasi</a></li>':"";?>

                </ul>

              </li>

              <li class="dropdown">

                <?php echo cek_akses('keu')?'<a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Keuangan</a>':"";?>
                <ul class="dropdown-menu" style="width: 279px;">
                  <li><a href="#"><i class="fa fa-fw fa-money"></i>Tagihan dari Supplier <i class="fa fa-caret-right"></i></a>
                    <ul>
                      <?php echo cek_akses('bl')?'<li><a href="'.base_url().'blrefbm"> <i class="fa fa-fw fa-money"></i>Tagihan Supplier</a></li>':"";?>
                      <li class="devider"></li>
                      <?php echo cek_akses('bl')?'<li><a href="'.base_url().'blrefpo"> <i class="fa fa-fw fa-money"></i>NOta Credit</a></li>':"";?>

                      <?php echo cek_akses('kb')?'<li><a href="'.base_url().'kontrabon"><i class="fa  fa-fw fa-money"></i>Kontrabon</a></li>':"";?>
                      <li class="devider"></li>
                      <?php echo cek_akses('bl')?'<li><a href="'.base_url().'bl_konsi"> <i class="fa fa-fw fa-money"></i>Tagihan dari Supplier (Konsy)</a></li>':"";?>
                      <li class="devider"></li>
                    </ul>
                  </li>

                  <li>

                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-circle-o"></i>Giro dan Transfer <i class="fa fa-caret-right"></i></a>

                    <ul>

                      <?php echo cek_akses('gm')?'<li><a href="'.base_url().'giro_masuk"> <i class="fa  fa-circle-o"></i> Giro Masuk</a></li>':"";?>

                      <?php echo cek_akses('gk')?'<li><a href="'.base_url().'giro_keluar"> <i class="fa  fa-circle-o"></i> Giro Keluar </a></li>':"";?>

                      <?php echo cek_akses('tm')?'<li><a href="'.base_url().'transfer_masuk"> <i class="fa  fa-circle-o"></i> Transfer Masuk </a></li>':"";?>

                      <?php echo cek_akses('tk')?'<li><a href="'.base_url().'transfer_keluar"> <i class="fa  fa-circle-o"></i> Transfer Keluar </a></li>':"";?>

                      <li class="devider"></li>

                      <?php echo cek_akses('jmgm')?'<li><a href="'.base_url().'jm_giro_masuk"> <i class="fa  fa-circle-o"></i> Jurnal Manual Giro Masuk </a></li>':"";?>

                      <?php echo cek_akses('jmgk')?'<li><a href="'.base_url().'jm_giro_keluar"> <i class="fa  fa-circle-o"></i> Jurnal Manual Giro Keluar </a></li>':"";?>

                      <?php echo cek_akses('jmtm')?'<li><a href="'.base_url().'jm_transfer_masuk"> <i class="fa  fa-circle-o"></i> Jurnal Manual Transfer Masuk </a></li>':"";?>

                      <?php echo cek_akses('jmtk')?'<li><a href="'.base_url().'jm_transfer_keluar"> <i class="fa  fa-circle-o"></i> Jurnal Manual Transfer Keluar </a></li>':"";?>

                    </ul>

                  </li>



                  <?php echo cek_akses('ju')?'<li><a href="'.base_url().'jurnalumum"><i class="fa fa-circle-o"></i>Jurnal Umum</a></li>':"";?>

                  <?php echo cek_akses('jmm')?'<li><a href="'.base_url().'jurnalmanual_masuk"><i class="fa fa-circle-o"></i>Jurnal Pemasukan</a></li>':"";?>

                  <?php echo cek_akses('jmk')?'<li><a href="'.base_url().'jurnalmanual_keluar"><i class="fa fa-circle-o"></i>Jurnal Pengeluaran</a></li>':"";?>

                  <?php echo cek_akses('apj')?'<li><a href="'.base_url().'aprove_jurnal"><i class="fa fa-circle-o"></i>Approve Jurnal</a></li>':"";?>

                  <li>

                    <?php echo cek_akses('pjmo')?'<li><a href="'.base_url().'posting"><i class="fa fa-circle-o"></i> Posting</a></li>':"";?>

                  </li>
                  <li>

                    <?php echo cek_akses('juto')?'<li><a href="'.base_url().'jurnal"><i class="fa fa-table"></i> Jurnal Otomatis</a></li>':"";?>

                  </li>

                  <li>

                    <?php echo cek_akses('jnrc')?'<li><a href="'.base_url().'neraca"><i class="fa fa-table"></i> Jurnal Neraca</a></li>':"";?>

                  </li>

                </ul>

              </li>

              <li class="dropdown">

                <?php echo cek_akses('lap')?'<a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Laporan</a>':"";?>

                <ul class="dropdown-menu" style="width: 279px;">

                  <?php echo cek_akses('sb')?'<li><a href="'.base_url().'barcode">Print Label Barcode</a></li>':"";?>

                  <li><a href="<?php echo base_url(); ?>laporan">Laporan</a></li>
                  <li><a href="<?php echo base_url(); ?>posting">Posting Transaksi</a></li>
                  <?php echo cek_akses('sb')?'<li><a href="'.base_url().'hitung_ulang_stok">Hitung Ulang Stok</a></li>':"";?>


                </ul>

              </li>
            </ul>



          </div>

          <!-- Navbar Right Menu -->

          <div class="navbar-custom-menu">

            <style type="text/css">

              li.header-drp {

                border-top-left-radius: 4px;

                border-top-right-radius: 4px;

                border-bottom-right-radius: 0;

                border-bottom-left-radius: 0;

                background-color: #ffffff;

                padding: 7px 10px;

                border-bottom: 1px solid #f4f4f4;

                color: #444444;

                font-size: 14px;

              }



              ul.menu {}



              ul.menu-drp {

                position: relative !important;

                max-height: 200px;

                margin: 0;

                padding: 0;

                list-style: none;

                overflow-x: hidden;

                display: block !important;

                left: 0 !important;

              }

              .menu-drp>li>a {

                color: #444444 !important;

                overflow: hidden;

                text-overflow: ellipsis;

                padding: 10px !important;

                display: block !important;

                white-space: nowrap;

                border-bottom: 1px solid #f4f4f4;

                background: white;

              }

            </style>

            <ul class="nav navbar-nav">

              <li class="dropdown user user-menu">

                <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">

                  <img src="<?php echo get_foto($this->session->userdata('user_id')); ?>" class="user-image" alt="User Image">

                  <span class="hidden-xs"><?php echo $this->session->userdata('nama'); ?> <?php 
                      $cabang = get_cabang_by_id($this->session->userdata('id_cabang'));
                      ?>
                      <?= $cabang["nama"]; ?></span>

                </a>

                <ul class="dropdown-menu">

                  <li class="user-header">

                    <img src="<?php echo get_foto($this->session->userdata('user_id')); ?>" class="img-circle" alt="User Image">



                    <p style="color: #FFF !important;">

                      <?php echo $this->session->userdata('nama'); ?><br>
                      <?php 
                      $cabang = get_cabang_by_id($this->session->userdata('id_cabang'));
                      ?>
                      <?= $cabang["nama"]; ?>

                    </p>

                  </li>

                  <li class="user-footer text-center">

                    <div class="btn-group">

                      <a href="<?php echo base_url(); ?>user/read/<?php echo $this->session->userdata('user_id') ?>" class="btn btn-default btn-flat">Profile</a>

                      <a href="<?php echo base_url(); ?>login/logout_post" class="btn btn-default btn-flat">Sign out</a>

                    </div>

                  </li>

                </ul>

              </li>

            </ul>

          </div>

        </div>

      </nav>

    </header>

    <div id="loading" style="display:none">

      <img src="<?php echo base_url().'assets/imageupload/img/loading.gif' ?>"/>

    </div>


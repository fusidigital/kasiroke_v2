<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Posting
    </h1>
    <ol class="breadcrumb">
      <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="sms">Posting</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="action-container">
      <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-file "></i></button>
      <button type="button" id="btn_lock" class="btn btn-warning btn-block" title="Buka Kunci Periode" onclick="buka_periode()"><i class="fa fa-unlock-alt "></i></button>
      <div class="action-devider"></div>
      <div class="action-devider"></div>
      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="simpan()" disabled><i class="fa fa-check "></i></button>
      <!-- <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan" onclick="show_in_db('202009')" disabled><i class="fa fa-check "></i></button> -->
      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>
    </div>

    <div class="nav-tabs-custom isi-container">
      <div class="box box-primary">
        <div class="box-header">
        </div>
        <div class="box-body">
          <div class="col-md-4">
            <div class="panel panel-default">
              <div class="panel-heading">
                <h3 class="panel-title">Kunci Periode</h3>
              </div>
              <div class="panel-body form-horizontal">
                <div class="form-group" >
                  <div class="col-md-6">
                    <label>Kunci Periode</label>
                    <select class="form-control input-sm" name="bulan1" id="bulan1" disabled>
                      <?php 
                      if (isset($lock_periode)) {
                        $lp = $lock_periode;
                        $thn = substr($lp, 0,4);
                        $bln_i = substr($lp, 4,2);
                      } else {
                        $thn = "2010";
                        $bln_i = "01";
                      }
                      $bln_i = intval($bln_i);
                      $bln = array('Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
                      for ($i=0; $i < count($bln); $i++) { 
                        $sel = "";
                        if ($i+1 == $bln_i) {
                          $sel = "selected";
                        }
                        echo "<option value='".str_pad(($i+1),2,"0",STR_PAD_LEFT)."' ".$sel.">".$bln[$i]."</option>";
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label>Tahun</label>
                    <input type="number" min="2008" max="9999" value="<?php echo $thn ?>" disabled class="form-control input-sm"  name="tahun1" id="tahun1" value="" />
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-md-6">
                    <label>Closing Periode</label>
                    <select class="form-control input-sm" name="bulan2" id="bulan2" disabled>
                      <?php 
                      $close_periode = getconfig("close");
                      if (isset($close_periode)) {
                        $cp = $close_periode;
                        $thn_cp = substr($cp, 0,4);
                        $bln_cp = substr($cp, 4,2);
                      } else {
                        $thn_cp = "2010";
                        $bln_cp = "01";
                      }
                      $bln_cp = intval($bln_cp);
                      for ($i=0; $i < count($bln); $i++) {
                        $sel = "";
                        if ($i+1 == $bln_cp) {
                          $sel = "selected";
                        }
                        echo "<option value='".str_pad(($i+1),2,"0",STR_PAD_LEFT)."' ".$sel.">".$bln[$i]."</option>";
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label>Tahun</label>
                    <input type="number" min="2008" max="9999" value="<?php echo $thn ?>" class="form-control input-sm" disabled name="tahun2" id="tahun2" value="" />
                  </div>
                </div>
                <div class="form-group">
                  <div class="checkbox">
                    <label><input type="checkbox" value="Y" id="cklock" name="ckLock">Termasuk Kunci Periode</label>
                  </div>
                  <div class="pull-right">
                    <button type="button" onclick="closing();" class="btn btn-warning btn-sm">Close Periode</button>
                  </div>
                </div>
              </div>
            </div>

            <div class="panel panel-default">
              <div class="panel-heading">
                <h3 class="panel-title">Posting</h3>
              </div>
              <div class="panel-body form-horizontal">
                <div class="form-group">
                  <div class="col-md-6">
                    <label>Periode</label>
                    <select class="form-control input-sm" name="blnpos" id="blnpos" disabled>
                      <?php 
                      for ($i=0; $i < count($bln); $i++) { 
                        $sel = "";
                        if ($i+1 == $bln_i) {
                          $sel = "selected";
                        }
                        echo "<option value='".str_pad(($i+1),2,"0",STR_PAD_LEFT)."' ".$sel.">".$bln[$i]."</option>";
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label>Tahun</label>
                    <input type="number" min="2025" value="<?= date('Y') ?>" class="form-control input-sm" disabled name="thnpos" id="thnpos"/>
                  </div>
                </div>
                <div class="form-group">
                  <div class="checkbox">
                    <label><input type="checkbox" id="ckposdb" name="ckposdb" disabled>Tampilkan di dashboard</label>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <div class="col-md-8">
            <div class="form-group">
              <label>Keterangan</label>
              <textarea class="form-control" id="log_ket" rows="20" disabled></textarea>
            </div>
          </div>

        </div>
        <!-- tabs -->
      </section>
    </div>

    <div class="modal fade bs-example-modal-sm" id="modal_bukakunci" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" id="myModalLabel"><i class="fa fa-trash-o"></i> Buka Kunci Periode</h4>
          </div>
          <div class="modal-body">
            <form>
              <div class="form-group">
                <label>Periode :</label>
                <div class="input-group">
                  <select class="form-control input-sm" name="bulan3" id="bulan3" style="width: 150px">
                    <?php 
                    if (isset($lock_periode)) {
                      $lp = $lock_periode;
                      $thn = substr($lp, 0,4);
                      $bln_i = substr($lp, 4,2);
                    } else {
                      $thn = "2010";
                      $bln_i = "01";
                    }
                    $bln_i = intval($bln_i);
                    $bln = array('Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember');
                    for ($i=0; $i < count($bln); $i++) {
                      $sel = "";
                      if ($i+1 == $bln_i) {
                        $sel = "selected";
                      }
                      echo "<option value='".str_pad(($i+1),2,"0",STR_PAD_LEFT)."' ".$sel.">".$bln[$i]."</option>";
                    }
                    ?>
                  </select>
                  <div class="input-group-btn" style="width: 100%; border-radius: 0 8px 8px 0;">
                    <input type="number" min="2008" max="9999" value="<?php echo $thn ?>" class="form-control input-sm"  name="tahun3" id="tahun3" value="" />
                  </div>
                </div>
              </div>
              <p class="text-right">
                <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>
                <button type="button" name="buka" id="btnbuka" value="" class="btn btn-primary" onclick="buka_periode_do()"><i class="fa fa-unlock-alt"></i> Buka Kunci</button>
              </p>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script type="text/javascript">
    $(function() {
      // baru()
    })
    var textarea = document.getElementById('log_ket');
    textarea.scrollTop = textarea.scrollHeight;

    var site = "<?php echo site_url();?>";
    function baru(){
      $('input').attr("disabled",false);
      $('select').attr("disabled",false);
      $('#btn_batal').attr("disabled",false);
      $('#btn_simpan').attr("disabled",false);
      $('#btn_baru').attr("disabled",true);
    }

    function batal(){
      $('input[type=number]').attr("disabled",false);
      $('select').attr("disabled",false);
      $('#btn_baru').attr("disabled",false);
      $('#btn_batal').attr("disabled",true);
      $('#btn_simpan').attr("disabled",true);
      $('#blnpos').attr("disabled",true);
      $('#thnpos').attr("disabled",true);
      $('#ckposdb').attr("disabled",true);
    }

    function buka_periode() {
      $("#modal_bukakunci").modal("show");
    }

    function buka_periode_do() {
      thn_lock = $("#tahun3").val();
      bln_lock = $("#bulan3").val();

      $.ajax({
        url: site+"posting/kunci_periode",
        type: "post",
        data: {'thn_lock':thn_lock, 'bln_lock':bln_lock, 'cklock':'Y'},
        beforeSend: function(){
          $("#loading").show();
        },
        success: function(data) {
          if (data.trim()=="ok") {
            showMsg("Informasi","Buka Kunci Periode Berhasil");
          } else {
            showMsg("Peringatan","Buka Kunci Periode Gagal \n"+data);
          }
          $("#loading").hide();
          scrol_down();
        },
        error: function(jqXHR, exception)
        {
          $("#loading").hide();
          alert("BUKA KUNCI PERIODE ERROR");
          console.log(jqXHR.responseText);
        }
      });
    }

    function _getTime() {
      d = new Date();
      return ("0"+d.getDate()).slice(-2)+"/"+("0"+(d.getMonth() + 1)).slice(-2)+"/"+d.getFullYear()+" "+("0"+d.getHours()).slice(-2)
      +":"+("0"+d.getMinutes()).slice(-2)+":"+("0"+d.getSeconds()).slice(-2)+" ";
    }

    function simpan() {
      tgl = $('#blnpos').val()
      thn = $('#thnpos').val()

      if(thn.trim()=="" || tgl.trim()=="") {
        showMsg("Peringatan", "Harap isi Periode Posting")
      } else {
        mulai_posting()
      }
    }

    function mulai_posting() {
      tgl = $('#blnpos').val()
      thn = $('#thnpos').val()

      $.ajax({
        url: site+"posting/persiapan_data",
        type: "post",
        data: {'tgl':tgl, 'thn':thn},
        beforeSend: function(){
          $("#loading").show();
          $('#log_ket').text("");
          $('#log_ket').append('Persiapan data\n   -> '+_getTime()+' - Mulai\n');
        },
        success: function(data) {
          $('#log_ket').append('   -> '+_getTime()+' - Selesai\n');
          $("#loading").hide();
          scrol_down();
          posting_hpp();
        },
        error: function(jqXHR, exception)
        {
          console.log(jqXHR.responseText);
          $("#loading").hide();
          alert("POSTING ERROR, Harap Posting Ulang Jika Masih Terdapat Eror Hubungi Tim IT");
        }
      });
    }

    function posting_hpp() {
      tgl = $('#blnpos').val()
      thn = $('#thnpos').val()

      if (thn.trim()=="" || tgl.trim()=="") {
        showMsg("Peringatan","Harap isi Periode Posting")
        // } else if (thn<2018) {
        //   showMsg("Peringatan","Tahun 2017 sudah dikunci, silahkan posting diatas tahun 2017");
      } else {
        $.ajax({
          url: site+"posting/posting_hpp",
          type: "post",
          data: {'tgl':tgl, 'thn':thn},
          beforeSend: function(){
            $('#log_ket').append('Perhitungan HPP Produk \n   -> '+_getTime()+' - Mulai \n');
            $("#loading").show();
          },
          success: function(data) {
            $('#log_ket').append('   -> '+_getTime()+' - Selesai \n');
            $("#loading").hide();
            scrol_down();
            posting_pos();
          },
          error: function(jqXHR, exception)
          {
            $("#loading").hide();
            alert("POSTING ERROR, Harap Posting Ulang Jika Masih Terdapat Eror Hubungi Tim IT");
            console.log(jqXHR.responseText);
          }
        });
      }
    }

    function posting_pos(){
      tgl = $('#blnpos').val();
      thn = $('#thnpos').val();

      if (thn.trim()=="" || tgl.trim()=="") {
        showMsg("Peringatan","Harap isi Periode Posting");
        // } else if (thn<2018) {
        //   showMsg("Peringatan","Tahun 2017 sudah dikunci, silahkan posting diatas tahun 2017");
      } else {
        $.ajax({
          url: site+"posting/posting_pos",
          type: "post",
          data: {'tgl':tgl, 'thn':thn},
          beforeSend: function(){
            $('#log_ket').append('Transaksi POS & Retur POS\n   -> '+_getTime()+' - Mulai\n');
            $("#loading").show();
          },
          success: function(data) {
            $('#log_ket').append('   -> '+_getTime()+' - Selesai\n');
            $("#loading").hide();
            scrol_down();
            posting_sok();
          },
          error: function(jqXHR, exception)
          {
            $("#loading").hide();
            console.log(jqXHR);
            console.log(jqXHR.responseText);
            alert("POSTING ERROR, Harap Posting Ulang Jika Masih Terdapat Eror Hubungi Tim IT");
          }
        });
      }
    }

    function posting_sok(){
      tgl = $('#blnpos').val();
      thn = $('#thnpos').val();

      $.ajax({
        url: site+"posting/posting_sok",
        type: "post",
        data: {'tgl':tgl, 'thn':thn},
        beforeSend: function(){
          $("#loading").show();
          $('#log_ket').append('Transaksi Pembayaran, Pengiriman, Finalize dan Retur SO-Konsumen \n   -> '+_getTime()+' - Mulai\n');
        },
        success: function(data) {
          $('#log_ket').append('   -> '+_getTime()+' - Selesai\n');
          $("#loading").hide();
          scrol_down();
          posting_sod();
        },
        error: function(jqXHR, exception)
        {
          $("#loading").hide();
          alert("POSTING ERROR, Harap Posting Ulang Jika Masih Terdapat Eror Hubungi Tim IT");
          console.log(jqXHR.responseText);
        }
      });
    }

    function posting_sod(){
      tgl = $('#blnpos').val();
      thn = $('#thnpos').val();

      $.ajax({
        url: site+"posting/posting_sod",
        type: "post",
        data: {'tgl':tgl, 'thn':thn},
        beforeSend: function(){
          $("#loading").show();
          $('#log_ket').append('Transaksi Pembayaran, Pengiriman, Finalize dan Retur SO-Distribusi \n   -> '+_getTime()+' - Mulai\n');
        },
        success: function(data) {
          $('#log_ket').append('   -> '+_getTime()+' - Selesai\n');
          $("#loading").hide();
          scrol_down();
          posting_soc();
        },
        error: function(jqXHR, exception)
        {
          $("#loading").hide();
          alert("POSTING ERROR, Harap Posting Ulang Jika Masih Terdapat Eror Hubungi Tim IT");
          console.log(jqXHR.responseText);
        }
      });
    }

    function posting_soc(){
      tgl = $('#blnpos').val();
      thn = $('#thnpos').val();

      $.ajax({
        url: site+"posting/posting_soc",
        type: "post",
        data: {'tgl':tgl, 'thn':thn},
        beforeSend: function(){
          $("#loading").show();
          $('#log_ket').append('Transaksi Pembayaran, Pengiriman, Finalize dan Retur SO-Toko \n   -> '+_getTime()+' - Mulai\n');
        },
        success: function(data) {
          $('#log_ket').append('   -> '+_getTime()+' - Selesai\n');
          $("#loading").hide();
          scrol_down();
          posting_rjtr();
        },
        error: function(jqXHR, exception)
        {
          $("#loading").hide();
          alert("POSTING ERROR, Harap Posting Ulang Jika Masih Terdapat Eror Hubungi Tim IT");
          console.log(jqXHR.responseText);
        }
      });
    }

    function posting_rjtr(){
      tgl = $('#blnpos').val();
      thn = $('#thnpos').val();

      $.ajax({
        url: site+"posting/posting_rjtr",
        type: "post",
        data: {'tgl':tgl, 'thn':thn},
        beforeSend: function(){
          $("#loading").show();
          $('#log_ket').append('Transaksi Retur Jual Tanpa Referensi \n   -> '+_getTime()+' - Mulai\n');
        },
        success: function(data) {
          $('#log_ket').append('   -> '+_getTime()+' - Selesai\n');
          $("#loading").hide();
          scrol_down();
          posting_pembelian();
        },
        error: function(jqXHR, exception)
        {
          $("#loading").hide();
          alert("POSTING ERROR, Harap Posting Ulang Jika Masih Terdapat Eror Hubungi Tim IT");
          console.log(jqXHR.responseText);
        }
      });
    }

    function posting_pembelian(){
      tgl = $('#blnpos').val();
      thn = $('#thnpos').val();

      $.ajax({
        url: site+"posting/posting_pembelian",
        type: "post",
        data: {'tgl':tgl, 'thn':thn},
        beforeSend: function(){
          $("#loading").show();
          $('#log_ket').append('Transaksi Pembelian dan Retur Beli \n   -> '+_getTime()+' - Mulai\n');
        },
        success: function(data) {
          $('#log_ket').append('   -> '+_getTime()+' - Selesai\n');
          $("#loading").hide();
          scrol_down();
          posting_kb();
        },
        error: function(jqXHR, exception)
        {
          $("#loading").hide();
          alert("POSTING ERROR, Harap Posting Ulang Jika Masih Terdapat Eror Hubungi Tim IT"+jqXHR);
          console.log(jqXHR.responseText);
        }
      });
    }

    function posting_kb() {
      tgl = $('#blnpos').val();
      thn = $('#thnpos').val();

      $.ajax({
        url: site+"posting/posting_kb",
        type: "post",
        data: {'tgl':tgl, 'thn':thn},
        beforeSend: function(){
          $("#loading").show();
          $('#log_ket').append('Transaksi Kontra Bon \n   -> '+_getTime()+' - Mulai\n');
        },
        success: function(data) {
          $('#log_ket').append('   -> '+_getTime()+' - Selesai\n');
          $("#loading").hide();
          scrol_down();
          posting_pystok();
        },
        error: function(jqXHR, exception)
        {
          $("#loading").hide();
          alert("POSTING ERROR, Harap Posting Ulang Jika Masih Terdapat Eror Hubungi Tim IT");
          console.log(jqXHR.responseText);
        }
      });
    }

    function posting_pystok() {
      tgl = $('#blnpos').val();
      thn = $('#thnpos').val();

      $.ajax({
        url: site+"posting/posting_pystok",
        type: "post",
        data: {'tgl':tgl, 'thn':thn},
        beforeSend: function(){
          $("#loading").show();
          $('#log_ket').append('Transaksi Penyesuaian Stok \n   -> '+_getTime()+' - Mulai\n');
        },
        success: function(data) {
          $('#log_ket').append('   -> '+_getTime()+' - Selesai\n');
          $("#loading").hide();
          scrol_down();
          posting_trfgir();
        },
        error: function(jqXHR, exception)
        {
          $("#loading").hide();
          alert("POSTING ERROR, Harap Posting Ulang Jika Masih Terdapat Eror Hubungi Tim IT");
          console.log(jqXHR.responseText);
        }
      });
    }

    function posting_trfgir() {
      tgl = $('#blnpos').val();
      thn = $('#thnpos').val();

      $.ajax({
        url: site+"posting/posting_trfgir",
        type: "post",
        data: {'tgl':tgl, 'thn':thn},
        beforeSend: function(){
          $("#loading").show();
          $('#log_ket').append('Transaksi Transfer dan Giro \n   -> '+_getTime()+' - Mulai\n');
        },
        success: function(data) {
          $('#log_ket').append('   -> '+_getTime()+' - Selesai\n');
          $("#loading").hide();
          scrol_down();
          posting_laba_rugi();
        },
        error: function(jqXHR, exception)
        {
          $("#loading").hide();
          alert("POSTING ERROR, Harap Posting Ulang!! Jika Masih Terdapat Eror Hubungi Tim IT");
          console.log(jqXHR.responseText);
        }
      });
    }
// POSTING TERAKHIR
function posting_laba_rugi() {
  tgl = $('#blnpos').val();
  thn = $('#thnpos').val();

  $.ajax({
    url: site+"posting/posting_laba_rugi",
    type: "post",
    data: {'tgl':tgl, 'thn':thn},
    beforeSend: function(){
      $("#loading").show();
      $('#log_ket').append('Hitung Laba Rugi \n   -> '+_getTime()+' - Mulai\n');
    },
    success: function(data) {
      $('#log_ket').append('   -> '+_getTime()+' - Selesai\n');
      $("#loading").hide();
      scrol_down();
      hitung_saldo();
    },
    error: function(jqXHR, exception)
    {
      $("#loading").hide();
      alert("POSTING ERROR, Harap Posting Ulang Jika Masih Terdapat Eror Hubungi Tim IT");
      console.log(jqXHR.responseText);
    }
  });
}
function hitung_saldo() {
  tgl = $('#blnpos').val();
  thn = $('#thnpos').val();

  $.ajax({
    url: site+"posting/hitung_saldo",
    type: "post",
    data: {'tgl':tgl, 'thn':thn},
    beforeSend: function(){
      $("#loading").show();
      $('#log_ket').append('Hitung Laba Rugi \n   -> '+_getTime()+' - Mulai\n');
    },
    success: function(data) {
      $('#log_ket').append('   -> '+_getTime()+' - Selesai\n');
      $("#loading").hide();
      scrol_down();
      cek_neraca();
    },
    error: function(jqXHR, exception)
    {
      $("#loading").hide();
      alert("POSTING ERROR, Harap Posting Ulang Jika Masih Terdapat Eror Hubungi Tim IT");
      console.log(jqXHR.responseText);
    }
  });
}

function cek_neraca() {
  tgl = $('#blnpos').val();
  thn = $('#thnpos').val();

  $.ajax({
    url: site+"posting/cek_neraca",
    type: "post",
    data: {'tgl':tgl, 'thn':thn},
    beforeSend: function(){
      $("#loading").show();
      $('#log_ket').append('Membuat Neraca Berimbang \n   -> '+_getTime()+' - Mulai\n');
    },
    success: function(data) {
      data = JSON.parse(data);
      if (data.status.trim()=="ok") {
        $('#log_ket').append('   -> '+_getTime()+' - Selesai\n');
        $("#loading").hide();
        if ($("#cklock").is(':checked')) {
          lock_periode();
        } else {
          show_in_db(''+thn+tgl);
          showMsg("Informasi","Posting Neraca Berimbang Periode "+tgl+"/"+thn+" Selesai");
        }
      }else{
        console.log(data);
        showMsg("Peringatan","Posting Neraca "+tgl+"/"+thn+" Tidak Balance.<br>"+data.ket);
        $("#loading").hide();
      }
      scrol_down();
    },
    error: function(jqXHR, exception)
    {
      $("#loading").hide();
      alert("POSTING ERROR, Harap Posting Ulang Jika Masih Terdapat Eror Hubungi Tim IT");
      console.log(jqXHR.responseText);
    }
  });
}

function lock_periode() {
  tgl = $('#blnpos').val();
  thn = $('#thnpos').val();
  cklock = $("#cklock").is(':checked')?"Y":"";
  thn_lock = $("#tahun1").val();
  bln_lock = $("#bulan1").val();

  $.ajax({
    url: site+"posting/kunci_periode",
    type: "post",
    data: {'thn_lock':thn, 'bln_lock':tgl, 'cklock':cklock},
    beforeSend: function(){
      $("#loading").show();
      $('#log_ket').append('Kunci Periode \n   -> '+_getTime()+' - Mulai\n');
    },
    success: function(data) {
      if (data.trim()=="ok") {
        $('#log_ket').append('   -> '+_getTime()+' - Selesai\n');
        $("#loading").hide();
        show_in_db(''+thn+tgl);
        showMsg("Informasi","Posting Neraca Berimbang Periode "+tgl+"/"+thn+" Selesai");
      } else {
        showMsg("Peringatan","Kunci Periode Gagal, Harap Posting Ulang");
      }
      scrol_down();
    },
    error: function(jqXHR, exception)
    {
      $("#loading").hide();
      alert("POSTING ERROR, Harap Posting Ulang Jika Masih Terdapat Eror Hubungi Tim IT");
      console.log(jqXHR.responseText);
    }
  });
}

function show_in_db(time) {
  $.ajax({
    url: site+"posting/show_in_db",
    type: "post",
    data: {'time': $('#ckposdb').prop('checked') ? time : '000000'},
    beforeSend: function(){
      $("#loading").show()
      $('#log_ket').append('Menyimpan setting dashboard \n   -> '+_getTime()+' - Mulai\n')
    },
    success: function(data) {
      $('#log_ket').append('   -> '+_getTime()+' - Selesai\n')
      $("#loading").hide()
      scrol_down()
    },
    error: function(jqXHR, exception) {
      $("#loading").hide()
      alert("POSTING ERROR, Harap Posting Ulang Jika Masih Terdapat Eror Hubungi Tim IT")
      console.log(jqXHR.responseText)
    }
  })
}

function closing() {
  thn_close = $("#tahun2").val();
  bln_close = $("#bulan2").val();
  swal("Konfirmasi","Yakin Closing Periode "+bln_close+"/"+thn_close+"?",{
    buttons: {
      cancel: "Batal",
      yes: {
        text: "Ya, Closing",
        value: "ya",
      },
    },
  }).then((val) => {
    if (val=='ya') {
      close_periode();
    }
  });
}

function close_periode() {
  thn_close = $("#tahun2").val();
  bln_close = $("#bulan2").val();

  $.ajax({
    url: site+"posting/close_periode",
    type: "post",
    data: {'thn_close':thn_close, 'bln_close':bln_close},
    beforeSend: function(){
      $("#loading").show();
    },
    success: function(data) {
      $("#loading").hide();
      if (data.trim()=="ok") {
        showMsg("Informasi","Closing Periode "+bln_close+"/"+thn_close+" Berhasil");
        batal();
      } else {
        showMsg("Peringatan","Kunci Periode Gagal, Harap Posting Ulang");
      }
    },
    error: function(jqXHR, exception)
    {
      $("#loading").hide();
      showMsg("ERROR","Gagal Closing");
      console.log(jqXHR.responseText);
    }
  });
}

function is_close_lock(callback = null) {
  tgl = $('#blnpos').val();
  thn = $('#thnpos').val();
  $.ajax({
    url: site+"posting/is_close_lock",
    type: "post",
    data: {'thn':thn, 'bln':bln},
    beforeSend: function(){
      $("#loading").show();
    },
    success: function(data) {
      if (data.trim()=="ok") {
        callback();
      } else {
        showMsg("Peringatan",data);
      }
    },
    error: function(jqXHR, exception)
    {
      $("#loading").hide();
      showMsg("ERROR","Gagal Posting, Koneksi Gagal");
      console.log(jqXHR.responseText);
    }
  });
}

function scrol_down() {
  var txpos = $('#log_ket');
  if(txpos.length)
   txpos.scrollTop(txpos[0].scrollHeight - txpos.height());
}

$('#log_ket').change(function() {
  scrol_down();
});
</script>
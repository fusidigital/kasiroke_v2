<?php
  if(empty($id_fakturpajak)){
    echo '<td colspan="5" class="text-center"><i><b>Silakan pilih data dulu</b></i></td>';
  }else{
?>
<div class="nav-tabs-custom" id="po_tab">
  <ul class="nav nav-tabs">
    <li class="active"><a href="#tab1" data-toggle="tab" aria-expanded="false">Dokumen Transaksi</a></li>
    <li><a href="#tab2" data-toggle="tab" aria-expanded="false">Lawan Transaksi</a></li>
    <li><a href="#tab3" data-toggle="tab" aria-expanded="false">Detail Transaksi</a></li>
  </ul>

  <div class="tab-content">
    <div class="tab-pane row active" style="margin: 0" id="tab1">
      <div class="box-header form-horizontal">
        <div class="col-sm-6">
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Detail Transaksi</label>
            <div class="col-sm-9">
                <select name="detTransaksi" class="form-control input-sm" readonly id="detTransaksi">
                  <option <?php echo($kd_jenis_transaksi == '1') ? "selected" :"" ?> value="01">01 - Kepada Pihak yang Bukan Pemungut PPN</option>
                  <option <?php echo($kd_jenis_transaksi == '2') ? "selected" :"" ?> value="02">02 - Kepada Pemungut Bendaharawan</option>
                  <option <?php echo($kd_jenis_transaksi == '3') ? "selected" :"" ?> value="03">03 - Kepada Pemungut Selain Bendaharawan</option>
                  <option <?php echo($kd_jenis_transaksi == '4') ? "selected" :"" ?> value="04">04 - DPP Nilai Lain</option>
                  <option <?php echo($kd_jenis_transaksi == '6') ? "selected" :"" ?> value="06">06 - Penyerahan Lainnya</option>
                  <option <?php echo($kd_jenis_transaksi == '7') ? "selected" :"" ?> value="07">07 - Penyerahan yang PPN-nya Tidak Dipungut</option>
                  <option <?php echo($kd_jenis_transaksi == '8') ? "selected" :"" ?> value="08">08 - Penyerahan yang PPN-nya Dibebaskan</option>
                  <option <?php echo($kd_jenis_transaksi == '9') ? "selected" :"" ?> value="09">09 - Penyerahan Aktiva (Pasal 16D UU PPN)</option>
                </select>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Jenis Faktur</label>
            <div class="col-sm-9">
                <select name="jenFaktur" class="form-control input-sm" readonly id="jenFaktur">
                  <option <?php echo($fg_pengganti == '0') ? "selected" :"" ?> value="0">0 - Faktur Pajak</option>
                  <option <?php echo($fg_pengganti == '1') ? "selected" :"" ?> value="1">1 - Faktur Pajak Pengganti</option>
                </select>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Tanggal Dokumen</label>
            <div class="col-sm-9">
             
              <input type="hidden" class="form-control input-sm"  name="id_fakturpajak" id="id_fakturpajak" value="<?php echo $id_fakturpajak; ?>">
              
              <div class="col-sm-6">
                <input type="text" class="form-control input-sm " readonly name="tglFaktur" value="<?php echo $tanggal; ?>" id="tglFaktur">
              </div>
              <div class="col-sm-6">
                  (dd/mm/yyyy)
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Laporan SPT</label>
            <div class="col-sm-9">
              <div class="col-sm-6">
                Masa Pajak <input type="text" class="form-control input-sm " readonly name="masa" value="<?= $masa ?>" id="masa">
              </div>
              <div class="col-sm-6">
                Tahun Pajak <input type="text" class="form-control input-sm " readonly name="tahun" value="<?=$tahun?>" id="tahun">
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-6 text-left">Masukkan Nomor Seri Faktur Pajak</label>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Nomor Seri Faktur</label>
            <div class="col-sm-2">
              <input type="text" class="form-control input-sm" readonly name="noFaktur1" id="noFaktur1"  value="<?= substr($no_faktur,0,3)?>" />
            </div>
            <div class="col-sm-2">
              <input type="text" class="form-control input-sm" readonly name="noFaktur2" id="noFaktur2"  value="<?=substr($no_faktur,-13,-10) ?>" />
            </div>
            <div class="col-sm-2">
              <input type="text" class="form-control input-sm" readonly name="noFaktur3" id="noFaktur3"  value="<?=substr($no_faktur,-10,-8) ?>" />
            </div>
            
            <div class="col-sm-3">
              <input type="text" class="form-control input-sm" readonly name="noFaktur4" id="noFaktur4"  value="<?= substr($no_faktur,-8,16)  ?>" />
            </div>
            <!-- substr($no_faktur,-8,16) -->
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Referensi / No. SO</label>
            <div class="col-sm-9">
                <input type="text" class="form-control input-sm " readonly name="refrensi" value="<?=$referensi ?>" id="refrensi">
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 text-left"></label>
            <div class="col-sm-9">
                <button type="button" onclick="lanjutkanLawan()" class="btn btn-success btn-block btn-sm">Lanjutkan</button>
            </div>
          </div>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          Lawan Transaksi
        </div>
      </div>
    </div>
    <div class="tab-pane row" style="margin: 0" id="tab2">
    <div class="box-header form-horizontal">
        <div class="col-sm-6">
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">NPWP</label>
            <div class="col-sm-9">
              <div class="input-group">
                <input type="text" class="form-control input-sm " readonly name="npwp" value="<?=$npwp_lawan ?>" id="npwp">
                <div class="input-group-btn">
                  <button type="button" onclick="tambahLawan()" class="btn btn-default btn-sm" title="Lawan Transaksi Baru"><i class="fa fa-plus"></i></button>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Nama</label>
            <div class="col-sm-9">
                <input type="text" class="form-control input-sm " readonly name="namaLawan" value="<?=$nama ?>" id="namaLawan">
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 text-left">Alamat</label>
            
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Jalan</label>
            <div class="col-sm-9">
                <input type="text" class="form-control input-sm " readonly name="jalan" value="<?=$jalan ?>" id="jalan">
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Blok</label>
            <div class="col-sm-9">
              <div class="col-sm-3">
                <input type="text" class="form-control input-sm " readonly name="blok" value="<?=$blok ?>" id="blok">
              </div>
              <div class="col-sm-3">
                  <label class="col-sm-6 control-label text-left">Nomor</label>
                  <div class="col-sm-6">
                      <input type="text" class="form-control input-sm " readonly name="noRumah" value="<?=$no_rumah ?>" id="noRumah">
                  </div>
              </div>
              <div class="col-sm-3">
                <label class="col-sm-6 control-label text-left">RT</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control input-sm " readonly name="rt" value="<?=$rt ?>" id="rt">
                </div>
              </div>
              <div class="col-sm-3">
                <label class="col-sm-6 control-label text-left">RW</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control input-sm " readonly name="rw" value="<?=$rw ?>" id="rw">
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Kelurahan</label>
            <div class="col-sm-9">
              <div class="col-sm-4"><input type="text" class="form-control input-sm " readonly name="kelurahan" value="<?=$kelurahan ?>" id="kelurahan"></div>
              <div class="col-sm-8">
                <div class="form-group">
                  <label class="col-sm-4 control-label text-left">Kecamatan</label>
                  <div class="col-sm-8">
                      <input type="text" class="form-control input-sm " readonly name="kecamatan" value="<?=$kecamatan ?>" id="kecamatan">
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Kabupaten/Kota</label>
            <div class="col-sm-9">
              <div class="col-sm-4"><input type="text" class="form-control input-sm " readonly name="kabupaten" value="<?=$kabupaten ?>" id="kabupaten"></div>
              <div class="col-sm-8">
                <div class="form-group">
                  <label class="col-sm-4 control-label text-left">Propinsi</label>
                  <div class="col-sm-8">
                      <input type="text" class="form-control input-sm " readonly name="propinsi" value="<?=$propinsi ?>" id="propinsi">
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Kode Pos</label>
            <div class="col-sm-4">
                <input type="text" class="form-control input-sm " readonly name="kodepos" value="<?=$kode_pos ?>" id="kodepos">
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 control-label text-left">Nomor Telepon</label>
            <div class="col-sm-4">
                <input type="text" class="form-control input-sm " readonly name="notelp" value="<?=$no_telp ?>" id="notelp">
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-3 text-left"></label>
            <div class="col-sm-9">
              <div class="col-sm-6"><button type="button" onclick="backDokumen()" class="btn btn-warning btn-block btn-sm" readonly name="TmbBackDokumen" id="TmbBackDokumen">Kembali</button></div>
              <div class="col-sm-6"><button type="button" onclick="lanjutkanDetail()" class="btn btn-success btn-block btn-sm" readonly name="TmbNextDokumen" id="TmbNextDokumen">Lanjutkan</button></div>
                
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="tab-pane row" style="margin: 0" id="tab3">
      <div class="box-header form-horizontal">
        <div class="col-sm-12">
          <div class="table-responsive" >
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th class="text-center">KODE PRODUK</th>
                  <th class="text-center">NAMA BARANG</th>
                  <th class="text-center">HARGA SATUAN</th>
                  <th class="text-center">JUMLAH</th>
                  <th class="text-center">DPP</th>
                  <th class="text-center">PPN</th>
                  <th class="text-center">PPnBM</th>
                </tr>
              </thead>
              <tbody id="dt_detail">
               
              
                <?php
                $dpptot = 0;
                $ppntot = 0;
                 foreach($det as $dt){
                   $satuan = $dt->DSOHrgSatNet;
                  $ht = $dt->DSOHrgSatNet*$dt->DSOQty;
                  $dpp = $ht / 1.1;
                  $ppn = $ht - $dpp;
                  $dpptot += ($dt->DSOHrgSatNet*$dt->DSOQty) / 1.1;
          $ppntot += $ht - $dpp;
                echo'
                <tr>
                  <td>'.$dt->PdANo.'</td>
                  <td>'.$dt->PdNm.'</td>
                  <td>'.number_format($satuan,2,'.',',').'</td>
                  <td class="text-right">'.$dt->DSOQty.'</td>
                  <td class="text-right">'.number_format($dpp,2,'.',',').'</td>
                  <td class="text-right">'.number_format($ppn,2,'.',',').'</td>
                  <td class="text-right">0</td>
                </tr>';
                 }

                ?>
              </tbody>
            </table>
            
          </div>  
          <div class="col-sm-12">
            <label class="col-sm-4 control-label text-left">Dasar Pengenaan Pajak (DPP)</label>
            <div class="col-sm-8 control-label text-left" id="dpp">
            <?php echo number_format(floor($dpptot)); ?>
            <?php  $dppedit = $dpptot; ?>
            <input type="hidden" name="dppedit" id="dppedit" value="<?php echo $dppedit ?>">
            </div>
          </div>
          <div class="col-sm-12">
            <label class="col-sm-4 control-label text-left">Pajak Pertambahan Nilai (PPN)</label>
            <div class="col-sm-8 control-label text-left" id="ppn">
            <?php echo number_format(floor($ppntot)); ?>
            <?php $ppnedit = $ppntot; ?>
            <input type="hidden" name="ppnedit" id="ppnedit" value="<?php echo $ppnedit ?>">
            </div>
          </div>
          <div class="col-sm-12">
            <label class="col-sm-4 control-label text-left">Pajak Penjualan atas Barang Mewah (PPnBM)</label>
            <div class="col-sm-8 control-label text-left" id="ppnbm">
                0
            </div>
          </div>
          <div class="form-group">
            <div class="col-sm-3">
              <br />
              <div class="col-sm-6"><button type="button" onclick="backLawan()" class="btn btn-warning btn-block btn-sm" readonly name="TmbBackDokumen" id="TmbBackDokumen">Kembali</button></div>
            </div>
          </div>
          
        </div>
      </div>
    </div>
  </div>
</div>
<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>
<script>
  $(function() {
  })

</script>

<script>
  var npwp_scaned = [];
  
  $('#npwp').autocomplete({
    serviceUrl: site+'fakturpajak/cari_npwp',
    minLength: 4,
    autoSelectFirst:true,

    onSelect: function (data){
			
			$('#namaLawan').attr('readonly', true).val(data.nama);
			$('#jalan').attr('readonly', true).val(data.jalan);
			$('#blok').attr('readonly', true).val(data.blok);
			$('#noRumah').attr('readonly', true).val(data.noRumah);
			$('#rt').attr('readonly', true).val(data.rt);
			$('#rw').attr('readonly', true).val(data.rw);
			$('#kelurahan').attr('readonly', true).val(data.kelurahan);
			$('#kecamatan').attr('readonly', true).val(data.kecamatan);
			$('#kabupaten').attr('readonly', true).val(data.kabupaten);
			$('#propinsi').attr('readonly', true).val(data.propinsi);
			$('#kodepos').attr('readonly', true).val(data.kodepos);
			$('#notelp').attr('readonly', true).val(data.telp);
			
		}
  });

  function edit(){
    
    $('#npwp').attr('readonly', false);
    $('#namaLawan').attr('readonly', false);
    $('#jalan').attr('readonly', false);
    $('#blok').attr('readonly', false);
    $('#noRumah').attr('readonly', false);
    $('#rt').attr('readonly', false);
    $('#rw').attr('readonly', false);
    $('#kelurahan').attr('readonly', false);
    $('#kecamatan').attr('readonly', false);
    $('#kabupaten').attr('readonly', false);
    $('#propinsi').attr('readonly', false);
    $('#kodepos').attr('readonly', false);
    $('#notelp').attr('readonly', false);

    $('#detTransaksi').attr('readonly', false);
    $('#jenFaktur').attr('readonly', false);
    $('#tglFaktur').attr('readonly', false);
    $('#masa').attr('readonly', false);
    $('#tahun').attr('readonly', false);
    $('#noFaktur1').attr('readonly', false);
    $('#noFaktur2').attr('readonly', false);
    $('#noFaktur3').attr('readonly', false);
    $('#noFaktur4').attr('readonly', false);
    $('#refrensi').attr('readonly', false);

    $('#btn_simpan').attr("disabled", false);

    
    
  }

  var so_scaned = [];

  $('#refrensi').autocomplete({
    serviceUrl: site+'fakturpajak/cari_so',
    minLength: 3,
    autoSelectFirst:true,
    onSelect: function (data){
      if (!so_scaned.includes(data.id)) {
        $.ajax({
          url: site+"fakturpajak/detailtransaksi",
          type: "post",
          data: {'noSo':data.id}
        }).done(function(data) {
          $("#det_transaksi").html(data)
          get_data(0);
        }).fail(function(jqXHR, textStatus, errorThrown) {
          console.error("The following error occurred: "+textStatus, errorThrown)
          console.log(jqXHR.responseText)
        })
      }
    }
  });

  





</script>

<?php
  }
?>

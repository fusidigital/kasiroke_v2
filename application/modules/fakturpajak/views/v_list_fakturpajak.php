<div class="content-wrapper" style="background: #dde2e2;">

  <section class="content-header">

    <h1>FAKTUR PAJAK</h1>

    

    <ol class="breadcrumb">

    <li><a href="<?=base_url()?>"><i class="fa fa-dashboard"></i>Home</a></li>

    <li><a href="<?=base_url()?>fakturpajak">Faktur Pajak</a></li>

    </ol>

  </section>

  <section class="content">

    <div class="action-container">

    <button type="button" id="btn_baru" class="btn btn-primary btn-block" title="Data Baru" onclick="baru()"><i class="fa fa-plus-circle "></i></button>

    <button type="button" id="btn_edit" class="btn btn-success btn-block" title="Ubah Data" onclick="edit()"><i class="fa fa-pencil "></i></button>

   

    <button id="btn_hapus" title="Hapus" onclick="hapus()" class="btn btn-block btn-danger"><i class="fa fa-trash-o "></i></button>

      

    <div class="action-devider"></div>

      <a  onclick="javascript:window.open('<?php echo site_url("fakturpajak/csv") ?>/'+$('#detail #id_fakturpajak').val().replace('/','_'));" id="btn_cetak" title="Export CSV" class="btn btn-default btn-block">

        <i class="fa fa-plus-circle-excel-o "></i>

      </a>

    <div class="action-devider"></div>

      <button type="button" id="btn_simpan" class="btn btn-primary btn-block" title="Simpan & Cetak" onclick="simpan()" disabled><i class="fa fa-check-square-o "></i></button>

      <button type="button" id="btn_batal" class="btn btn-danger btn-block" title="Batal" onclick="batal()" disabled><i class="fa fa-times "></i></button>

    </div>



    <div class="nav-tabs-custom isi-container">

      <ul class="nav nav-tabs" role="tablist">

        <li role="presentation" class="active"><a href="#daftar" aria-controls="daftar" role="tab" data-toggle="tab">Daftar Faktur Pajak</a></li>

        <li role="presentation"><a href="#detail" aria-controls="detail" role="tab" data-toggle="tab">Detail Faktur</a></li>

        <li role="presentation"><a href="#lawanTransaksi" aria-controls="lawanTransaksi" role="tab" data-toggle="tab">Lawan Transaksi</a></li>

        

      </ul>

   



      <div class="tab-content" style="padding: 0">

        <div class="tab-content" style="padding: 0">

          <div role="tabpanel" class="tab-pane active" id="daftar">

            <div class="box box-danger">

            <div class="box-header form-horizontal">

                <div class="col-sm-offset-6 col-sm-6">

                  <div class="form-group">

                    <div class="col-sm-offset-2 col-sm-4"> 

                      <select class="form-control input-sm" name="kolom" id="kolom">

                        <option value="no_faktur" selected>No Faktur Pajak</option>

                        <option value="referensi">No SO</option>

                        <option value="npwp_lawan">No NPWP</option>

                        <option value="nama">Nama Lawan Transaksi</option>

                        <option value="tanggal">Tanggal Faktur</option>

                      </select>

                    </div>

                    <div class="col-sm-6">

                      <div class="form-group">

                        <div class="input-group input-group-sm">

                          

                          <input type="text" placeholder="Search" onKeydown="Javascript: if (event.keyCode==13) getDataPajak(0);" class="form-control" name="qPajak" id="keyword" value="<?php echo $qPajak ?>" >

                          <div class="input-group-btn">

                            <button class="btn btn-danger" type="button" onclick="getDataPajak(0)">

                              <i class="fa fa-refresh"></i>

                            </button>

                          </div>

                        </div>

                      </div>

                    </div>

                  </div>

                  <div class="form-group">

                    <label class="control-label col-sm-6 ">Masa Pajak :</label>

                    <div class="col-sm-6">

                      <select class="form-control input-sm" name="select1" id="select1" onchange="read_pajak($(this).val())">

                      

                        <?php 

                          for($bln=1;$bln<=12;$bln++){

                            if($bln==date('n')){

                              echo '<option value="'.$bln.'" selected>'.$bln.'</option>';

                            }elseif($bln==$blnSearch){

                              echo '<option value="'.$blnSearch.'" selected>'.$blnSearch.'</option>';

                            }else{

                              echo '<option value="'.$bln.'">'.$bln.'</option>';

                            }

                            

                          }

                        ?>

                      </select>

                    </div> 

                  </div>

                  <div class="form-group">

                    <label class="control-label col-sm-6 ">Tahun Pajak :</label>

                    <div class="col-sm-6">

                      <select class="form-control input-sm" name="select2" id="select2" onchange="read_pajak($(this).val())">

                        <option value='' selected></option>

                        <?php 

                          for($thn=date('Y');$thn>=2015;$thn--){

                            

                            if($thn==date('Y')){

                              echo '<option value="'.$thn.'" selected>'.$thn.'</option>';

                            }elseif($thn==$thnSearch){

                              echo '<option value="'.$thnSearch.'" selected>'.$thnSearch.'</option>';

                            }else{

                              echo '<option value="'.$thn.'">'.$thn.'</option>';

                            }

                          }

                        ?>

                      </select>

                    </div> 

                  </div>                  

                </div>



                <div class="col-sm-4">



                  <div class="input-group">



                    <select class="form-control input-sm" name="kolom_order" id="kolom_order">



                      <option value="no_faktur">NOMOR FAKTUR</option>



                      <option value="tanggal">TANGGAL FAKTUR</option>



                      <option value="masa">MASA</option>



                      <option value="tahun">TAHUN</option>



                      <option value="nama">NAMA</option>



                      <option value="tp.npwp">NPWP</option>



                      <option value="tp.create_at">TANGGAL REKAM</option>



                      <option value="referensi">REFERENSI</option>



                      



                    </select>



                    <span class="input-group-addon" style="border:1px solid #b5b5b5; padding: 5px; border-radius: 0 7px 7px 0;">



                      <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="ckdesc"> Descending</label>



                      <label class="checkbox-inline" style="padding-top: 0;"><input type="checkbox" checked="true" name="cklimit"> Limit 20 Data</label>



                    </span>



                  </div>



                </div>



                



              </div>

            </div>

           

             

            <?php echo $this->ajax_pagination->create_script(); ?>



                <div class="box-body" id="tbl_data" style="padding-top: 0">



                  <div class="table-responsive" >



                    <table class="table table-bordered">



                      <thead>



                        <tr>



                          <th data="No">No</th>



                          <th data="npwp_lawan">NPWP</th>



                          <th data="nama">NAMA</th>



                          <th data="no_faktur">NOMOR FAKTUR</th>



                          <th data="tanggal">TANGGAL FAKTUR</th>



                          <th data="masa">MASA</th>



                          <th data="tahun">TAHUN</th>



                          <th data="dpp">DPP</th>



                          <th data="ppn">PPN</th>



                          <th data="ppnbm">PPnBM</th>



                          <th data="referensi">REFRENSI</th>



                          <th data="create_at">TANGGAL REKAM</th>



                        </tr>



                      </thead>



                      <tbody>



                      





                      </tbody>



                    </table>



                  </div>



                </div>



                <!-- end box body tbl -->



          </div>

          <div role="tabpanel" class="tab-pane" id="detail">

            <div class="box box-danger">

              <div class="box-header form-horizontal">

              </div>

            </div>

            <div class="box-body" id="tbl_data_pajak" style="padding-top: 0">

             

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

                                <option value="1">1 - Kepada Pihak yang Bukan Pemungut PPN</option>

                                <option value="2">2 - Kepada Pemungut Bendaharawan</option>

                                <option value="3">3 - Kepada Pemungut Selain Bendaharawan</option>

                                <option value="4">4 - DPP Nilai Lain</option>

                                <option value="6">6 - Penyerahan Lainnya</option>

                                <option value="7">7 - Penyerahan yang PPN-nya Tidak Dipungut</option>

                                <option value="8">8 - Penyerahan yang PPN-nya Dibebaskan</option>

                                <option value="9">9 - Penyerahan Aktiva (Pasal 16D UU PPN)</option>

                              </select>

                          </div>

                        </div>

                        <div class="form-group">

                          <label class="col-sm-3 control-label text-left">Jenis Faktur</label>

                          <div class="col-sm-9">

                              <select name="jenFaktur" class="form-control input-sm" readonly id="jenFaktur">

                                <option value="1">1 - Faktur Pajak</option>

                                <option value="2">2 - Faktur Pajak Pengganti</option>

                              </select>

                          </div>

                        </div>

                        <div class="form-group">

                          <label class="col-sm-3 control-label text-left">Tanggal Dokumen</label>

                          <div class="col-sm-9">

                            <div class="col-sm-6">

                            

                              <input type="text" class="form-control input-sm " readonly name="tglFaktur" value="<?=date('d/m/Y') ?>" id="tglFaktur">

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



                              Masa Pajak <input type="text" class="form-control input-sm " readonly name="masa" value="<?=date('n') ?>" id="masa">

                            </div>

                            <div class="col-sm-6">

                              Tahun Pajak <input type="text" class="form-control input-sm " readonly name="tahun" value="<?=date('Y') ?>" id="tahun">

                            </div>

                          </div>

                        </div>

                        <div class="form-group">

                          <label class="col-sm-6 text-left">Masukkan Nomor Seri Faktur Pajak</label>

                        </div>

                        <div class="form-group">

                          <label class="col-sm-3 control-label text-left">Nomor Seri Faktur</label>

                          <div class="col-sm-2">

                            <input type="text" class="form-control input-sm" readonly name="noFaktur1" id="noFaktur1"  value="010" />

                          </div>

                          <div class="col-sm-2">

                            <input type="text" class="form-control input-sm" readonly name="noFaktur2" id="noFaktur2"  value="002" />

                          </div>

                          <div class="col-sm-2">

                            <input type="text" class="form-control input-sm" readonly name="noFaktur3" id="noFaktur3"  value="18" />

                          </div>

                          <div class="col-sm-3">

                            <input type="text" class="form-control input-sm" readonly name="noFaktur4" id="noFaktur4"  value="" />

                          </div>

                        </div>

                        <div class="form-group">

                          <label class="col-sm-3 control-label text-left">Referensi / No. SO</label>

                          <div class="col-sm-9">

                              <input type="text" class="form-control input-sm " readonly name="refrensi" value="" id="refrensi">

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

                              <input type="text" class="form-control input-sm " readonly name="npwp" value="" id="npwp">

                              <div class="input-group-btn">

                                <button type="button" onclick="tambahLawan()" class="btn btn-default btn-sm" title="Lawan Transaksi Baru"><i class="fa fa-plus"></i></button>

                              </div>

                            </div>

                          </div>

                        </div>

                        <div class="form-group">

                          <label class="col-sm-3 control-label text-left">Nama</label>

                          <div class="col-sm-9">

                              <input type="text" class="form-control input-sm " readonly name="namaLawan" value="" id="namaLawan">

                          </div>

                        </div>

                        <div class="form-group">

                          <label class="col-sm-3 text-left">Alamat</label>

                         

                        </div>

                        <div class="form-group">

                          <label class="col-sm-3 control-label text-left">Jalan</label>

                          <div class="col-sm-9">

                              <input type="text" class="form-control input-sm " readonly name="jalan" value="" id="jalan">

                          </div>

                        </div>

                        <div class="form-group">

                          <label class="col-sm-3 control-label text-left">Blok</label>

                          <div class="col-sm-9">

                            <div class="col-sm-3">

                              <input type="text" class="form-control input-sm " readonly name="blok" value="" id="blok">

                            </div>

                            <div class="col-sm-3">

                                <label class="col-sm-6 control-label text-left">Nomor</label>

                                <div class="col-sm-6">

                                    <input type="text" class="form-control input-sm " readonly name="noRumah" value="" id="noRumah">

                                </div>

                            </div>

                            <div class="col-sm-3">

                              <label class="col-sm-6 control-label text-left">RT</label>

                              <div class="col-sm-6">

                                  <input type="text" class="form-control input-sm " readonly name="rt" value="" id="rt">

                              </div>

                            </div>

                            <div class="col-sm-3">

                              <label class="col-sm-6 control-label text-left">RW</label>

                              <div class="col-sm-6">

                                  <input type="text" class="form-control input-sm " readonly name="rw" value="" id="rw">

                              </div>

                            </div>

                              

                            

                          </div>

                        </div>

                        <div class="form-group">

                          <label class="col-sm-3 control-label text-left">Kelurahan</label>

                          <div class="col-sm-9">

                            <div class="col-sm-4"><input type="text" class="form-control input-sm " readonly name="kelurahan" value="" id="kelurahan"></div>

                            <div class="col-sm-8">

                              <div class="form-group">

                                <label class="col-sm-4 control-label text-left">Kecamatan</label>

                                <div class="col-sm-8">

                                    <input type="text" class="form-control input-sm " readonly name="kecamatan" value="" id="kecamatan">

                                </div>

                              </div>

                            </div>

                          </div>

                        </div>

                        <div class="form-group">

                          <label class="col-sm-3 control-label text-left">Kabupaten/Kota</label>

                          <div class="col-sm-9">

                            <div class="col-sm-4"><input type="text" class="form-control input-sm " readonly name="kabupaten" value="" id="kabupaten"></div>

                            <div class="col-sm-8">

                              <div class="form-group">

                                <label class="col-sm-4 control-label text-left">Propinsi</label>

                                <div class="col-sm-8">

                                    <input type="text" class="form-control input-sm " readonly name="propinsi" value="" id="propinsi">

                                </div>

                              </div>

                            </div>

                          </div>

                        </div>

                        <div class="form-group">

                          <label class="col-sm-3 control-label text-left">Kode Pos</label>

                          <div class="col-sm-4">

                              <input type="text" class="form-control input-sm " readonly name="kodepos" value="" id="kodepos">

                          </div>

                        </div>

                        <div class="form-group">

                          <label class="col-sm-3 control-label text-left">Nomor Telepon</label>

                          <div class="col-sm-4">

                              <input type="text" class="form-control input-sm " readonly name="notelp" value="" id="notelp">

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

                                <th class="text-center">NAMA BARANG</th>

                                <th class="text-center">JUMLAH</th>

                                <th class="text-center">DPP</th>

                                <th class="text-center">PPN</th>

                                <th class="text-center">PPnBM</th>

                              </tr>

                            </thead>

                            <tbody id="dt_detail">

                              <tr>

                                <td>NAMA BARANG</td>

                                <td class="text-right">JUMLAH</td>

                                <td class="text-right">DPP</td>

                                <td class="text-right">PPN</td>

                                <td class="text-right">PPnBM</td>

                              </tr>

                              <tr>

                                <td>NAMA BARANG</td>

                                <td class="text-right">JUMLAH</td>

                                <td class="text-right">DPP</td>

                                <td class="text-right">PPN</td>

                                <td class="text-right">PPnBM</td>

                              </tr>

                            </tbody>

                          </table>

                          

                        </div>  

                        <div class="col-sm-12">

                          <label class="col-sm-4 control-label text-left">Dasar Pengenaan Pajak (DPP)</label>

                          <div class="col-sm-8 control-label text-left" id="dpp">

                          20.000

                          </div>

                        </div>

                        <div class="col-sm-12">

                          <label class="col-sm-4 control-label text-left">Pajak Pertambahan Nilai (PPN)</label>

                          <div class="col-sm-8 control-label text-left" id="ppn">

                              10.000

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

              

            </div>

          </div>

          <div role="tabpanel" class="tab-pane" id="lawanTransaksi">

            <div class="box box-danger">

              <div class="box-header form-horizontal">

                <div class="col-sm-offset-6 col-sm-6">

                  <div class="col-sm-offset-2 col-sm-4"> 

                    <select class="form-control input-sm" name="kolomLawan" id="kolomLawan">

                      <option value="npwp" selected>No NPWP</option>

                      <option value="nama">Nama</option>

                    </select>

                  </div>

                  



                  <div class="col-sm-6">

                    <div class="form-group">

                      <div class="input-group input-group-sm">

                        <input type="text" placeholder="Search" onKeydown="Javascript: if (event.keyCode==13) getDataLawan(0);" class="form-control" name="qLawan" id="keyLawan" value="<?php echo $qLawan ?>"> 

                        <div class="input-group-btn">

                          <button class="btn btn-danger" type="button" onclick="getDataLawan(0)">

                            <i class="fa fa-refresh"></i>

                          </button>

                        </div>

                      </div>

                    </div>

                  </div>

                </div>



                <div class="col-sm-6">

          

                </div>

              </div>

            </div>

            <div class="box-body" id="tbl_data_lawan" style="padding-top: 0">

              <div class="table-responsive" >

                <table class="table table-bordered">

                  <thead>

                    <tr>

                      <th>NPWP</th>

                      <th>NAMA</th>

                      <th>ALAMAT</th>

                      <th>TELEPON</th>

                      <th>TANGGAL REKAM</th>

                    </tr>

                  </thead>

                  <tbody id="dt_lawan">

                    <tr>

                      <td colspan="5" class="text-center">Lakukan Filter Data</td>

                    </tr>

                  </tbody>

                </table>

              </div>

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

              <p>Yakin hapus data Faktur Pajak ini?</p>

              <p class="text-right">

                <button type="button" class="btn btn-success" data-dismiss="modal">Batal</button>

                <button type="submit" name="hapus" id="btnhapus" value="" class="btn btn-danger" onclick="hapus_ya($(this).val())"><i class="fa fa-trash-o"></i> Hapus</button>

              </p>

            </div>

          </div>

        </div>

      </div>

    </div>

  </section>



  

  

</div>



<script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>





<script type="text/javascript">

var site = "<?php echo site_url();?>"

  $(function() {

    getData(0)

    show_detail("", false)

  })

  var status='0';

  var cek;

  

  



$(document).ready(function() {



  getData(0);

})



  function lanjutkanLawan(){

    if(status=='baru'){

      if($('#refrensi').val()==''){

        showMsg("Peringatan","Referensi / No. SO harus diisi");

      }else if($('#noFaktur4').val()==''){

        showMsg("Peringatan","No seri faktur harus lengkap");

      }else if($('#tahun').val()==''){

        showMsg("Peringatan","Tahun pajak harus diisi");

      }else if($('#masa').val()==''){

        showMsg("Peringatan","Masa pajak harus diisi");

      }else if($('#tglFaktur').val()==''){

        showMsg("Peringatan","Tanggal dokumen harus diisi");

      }else{

        $('.isi-container a[href="#tab2"]').tab('show')

      }

    }else{

      $('.isi-container a[href="#tab2"]').tab('show')

    }

    

  }



  function backDokumen(){

    $('.isi-container a[href="#tab1"]').tab('show')

  }



  function lanjutkanDetail(){

    $('.isi-container a[href="#tab3"]').tab('show')

    $('#btn_simpan').removeAttr("disabled");

    $('#btn_batal').removeAttr("disabled");

  }



  function backLawan(){

    $('.isi-container a[href="#tab2"]').tab('show')

  }



  function getDataPajak($page){

    getData($page);

  }



  

  



  function baru(id="") {

    if (1==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    } else {

      

      $('#btn_baru').attr("disabled",true);

      $('#btn_edit').attr("disabled",true);

      $('#btn_hapus').attr("disabled",true);

      $('#btn_bk').attr("disabled",true);

      $('#btn_cetak').attr("disabled",true);

      $('#btn_simpan').removeAttr("disabled");

      $('#btn_batal').removeAttr("disabled");

      $('#tab1 input').removeAttr("readonly");

      $('#detTransaksi').removeAttr("readonly");

      $('#jenFaktur').removeAttr("readonly");

      $('#npwp').removeAttr("readonly");

      status = 'baru'

      if (id!="") {

        id = "/"+id

      }

      $.ajax({

        url: site+"fakturpajak/create"+id,

        type: "post"

      }).done(function(data) {

        $("#detail").html(data)

        ganti_tab('detail')

      }).fail(function (jqXHR, textStatus, errorThrown){

        console.error("The following error occurred: "+textStatus, errorThrown)

        console.log(jqXHR.responseText)

      })

    }

  }



  function tambahLawan(){

    $('#tab2 input').removeAttr("readonly");

  }



  function lawanTransaksi() {

    if (1==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses");

    }else{

      ganti_tab('lawanTransaksi')

      $('#btn_baru').attr("disabled",false);

      $('#btn_edit').attr("disabled",false);

      $('#btn_hapus').attr("disabled",false);

      $('#btn_bk').attr("disabled",false);

      $('#btn_cetak').attr("disabled",false);

      $('#btn_simpan').removeAttr("disabled");

      $('#btn_batal').removeAttr("disabled");

    

      $.ajax({

        url: site+"fakturpajak/datalawan",

        type: "post"

      }).done(function(data) {

        console.log(data);

        $("#lawanTransaksi").html(data)

      }).fail(function (jqXHR, textStatus, errorThrown){

        console.error("The following error occurred: "+textStatus, errorThrown)

        console.log(jqXHR.responseText)

      })

    }

  }



  function ganti_tab(tab) {

    $('.isi-container a[href="#'+tab+'"]').tab('show')

  }



  function batal() {

    show_detail($('#id_fakturpajak').val())

  }



  function getDataLawan(){

    $.ajax({

      url: site+"fakturpajak/searchLawan",

      type: "post",

      data: {'field':$('#kolomLawan').val(),'key': $('#keyLawan').val()}

    }).done(function(data) {

      $("#dt_lawan").html(data)

    }).fail(function(jqXHR, textStatus, errorThrown) {

      console.error("The following error occurred: "+textStatus, errorThrown)

      console.log(jqXHR.responseText)

    })

  }



//cek jika error

  function show_detail(id_fakturpajak="", tab=true) {

    if(tab) {

      ganti_tab("detail")

    }

    $('#btn_baru').removeAttr("disabled")

    $('#btn_edit').removeAttr("disabled")

    $('#btn_hapus').removeAttr("disabled")

    $('#btn_cetak').removeAttr("disabled")

    $('#btn_simpan').attr("disabled", true)

    $('#btn_batal').attr("disabled", false)

    $.ajax({

      url: site+"fakturpajak/read",

      type: "post",

      data: {'id_fakturpajak': id_fakturpajak}

    }).done(function(data) {

      $("#detail").html(data)

      show_tt(id_fakturpajak)

    }).fail(function(jqXHR, textStatus, errorThrown) {

      console.error("The following error occurred: "+textStatus, errorThrown)

      console.log(jqXHR.responseText)

    })

  }

  

/*lanjut sini*/



function offEdit(){

$('#npwp').attr('readonly', true).val();$('#namaLawan').attr('readonly', true).val();$('#jalan').attr('readonly', true).val();

$('#blok').attr('readonly', true).val();$('#noRumah').attr('readonly', true).val();$('#rt').attr('readonly', true).val();

$('#rw').attr('readonly', true).val();$('#kelurahan').attr('readonly', true).val();$('#kecamatan').attr('readonly', true).val();$('#kabupaten').attr('readonly', true).val();$('#propinsi').attr('readonly', true).val();$('#kodepos').attr('readonly', true).val();$('#notelp').attr('readonly', true).val();

$('#detTransaksi').attr('readonly', true).val();$('#jenFaktur').attr('readonly', true).val();$('#noFaktur1').attr('readonly', true).val();$('#noFaktur2').attr('readonly', true).val();$('#noFaktur3').attr('readonly', true).val();$('#noFaktur4').attr('readonly', true).val();$('#tglFaktur').attr('readonly', true).val();$('#refrensi').attr('readonly', true).val();$('#masa').attr('readonly', true).val();$('#tahun').attr('readonly', true).val();

}



 function simpan() {

       

  //  alert(document.getElementById('dppedit').val());

    $.ajax({

      url : site+"fakturpajak/create_action",

      

      type: "post",



            data: { 



                'id_fakturpajak' : $('#id_fakturpajak').val(),

                'npwp': $('#npwp').val(), 'namaLawan': $('#namaLawan').val(), 

                'jalan': $('#jalan').val(), 'blok': $('#blok').val(), 'noRumah': $('#noRumah').val(),

                'rt': $('#rt').val(), 'rw': $('#rw').val(), 'kabupaten': $('#kabupaten').val(), 'kelurahan': $('#kelurahan').val(), 'kecamatan': $('#kecamatan').val(), 'propinsi': $('#propinsi').val(), 'kodepos': $('#kodepos').val(), 'notelp': $('#notelp').val(), 'jenFaktur': $('#jenFaktur').val(), 'noFaktur1': $('#noFaktur1').val(),'noFaktur2': $('#noFaktur2').val(),'noFaktur3': $('#noFaktur3').val(),'noFaktur4': $('#noFaktur4').val(), 'tglFaktur': $('#tglFaktur').val(),'refrensi': $('#refrensi').val(),'masa': $('#masa').val(),'tahun': $('#tahun').val(),



                'detTransaksi': $('#detTransaksi').val(),

                

                'dpp': $('#dppget').val(),

                'ppn': $('#ppnget').val(),



                'dppedit': $('#dppedit').val(),

                'ppnedit': $('#ppnedit').val(),

                

                'dppadd': $('#dppadd').val(),

                'ppnadd': $('#ppnadd').val(),

                'npwpget': $('#npwpget').val()

                



              },

              success: function(data) {

                if (data.trim()=="simpan") {

                  showMsg('Informasi','Data Faktur Pajak  berhasil disimpan');

                  ganti_tab('daftar');

                  getData(0);

                  $('#btn_baru').attr("disabled",false)

                  $('#btn_simpan').attr("disabled",true)

                  $('#btn_batal').attr("disabled", true)



                } else if(data.trim()=="edit") {

                  offEdit()

                  showMsg('Informasi','Data Faktur Pajak berhasil diubah');

                  ganti_tab('detail');

                  getData(0);

                } else {

                  showMsg("Peringatan","Data tidak ditemukan");

                }



                history.pushState(null, null, '<?php echo base_url() ?>fakturpajak');

        }

              

  })

  

  

  }



  function edit() {

    if (<?php echo cek_akses('nf-2')?"1":"0"; ?>==0) {

      showMsg("Peringatan","Anda Tidak Punya Akses")

    } else {

      var id_fakturpajak = $("#detail input#id_fakturpajak").val()

      if (id_fakturpajak.trim()=="") {

        showMsg("Peringatan", "Silahkan pilih data dahulu")

      } else {

        $.ajax({

          url: site+"fakturpajak/update",

          type: "post",

          data: {'id_fakturpajak':id_fakturpajak}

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



    



  function cetak_fp(id=null) {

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

          cetak(site+"fakturpajak/cetak_tt/"+id)

        } else {

          cetak(site+"fakturpajak/cetak/"+id)

        }

      }

    }

  }



 

 

  



  function hapus(){

    if (<?php echo cek_akses('nf-4')?"1":"0"; ?>==0) {

      showMsg("Peringatan", "Anda Tidak Punya Akses")

    } else {

      id_fakturpajak = $("#detail input#id_fakturpajak").val()

      if(id_fakturpajak.trim()=="") {

        showMsg("Peringatan", "Silahkan pilih data dahulu")

      } else {

        $('#modalHapus #btn_hapus').val(id_fakturpajak)

        $('#modalHapus').modal('show')

      }

    }

  }



  function hapus_ya(NFANo) {

    $.ajax({

      url : site+"fakturpajak/delete",

      type: "post",

      data: {'id_fakturpajak':id_fakturpajak}

    }).done(function(data) {

      $('#modalHapus').modal('hide')

      if(data.trim()=="OK") {

        showMsg('Informasi', 'Data Faktur Pajak berhasil dihapus')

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





  



  



  



  



  

  



  



  

</script>
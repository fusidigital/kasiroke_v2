<div class="content-wrapper" style="background: #dde2e2;">
    <section class="content-header">
        <h1>
            Daftar Transaksi Penjualan Pajangan
        </h1>

        <ol class="breadcrumb">
            <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="<?php echo site_url('pajangan') ?>">Pajangan</a></li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header">
                <div class="col-md-6">
                    <button class="btn btn-danger" type="button" id="btn_export" onclick="pjk_export()"><i class="fa fa-upload"></i> Post data ke server pajak</button>
                    <button class="btn btn-danger" type="button" id="btn_export_load" disabled style="display: none;"><i class="fa fa-circle-o-notch fa-spin"></i> Posting data...</button>
                    <button class="btn btn-danger" type="button" id="btn_export_ket" disabled style="display: none;"><i class="fa fa-check"></i> Post data ke server pajak sukses</button>
                </div>
                <div class="col-sm-2">
                    <div class="input-group">
                        <span class="input-group-addon">Periode: </span>
                        <select class="form-control input-sm" name="select1" onchange="getData(0); refresh_persen();">
                            <?php 
                                $bln = "Januari|Februari|Maret|April|Mei|Juni|Juli|Agustus|September|Oktober|November|Desember";
                                $b = explode('|', $bln); 
                                for ($j=0; $j < count($b); $j++) {  
                                $sel = "";  
                                if (date('m')==$j+1) {
                                    $sel = "selected";
                                }                                
                            ?>
                            <option value="<?php echo str_pad(($j+1), 2, '0', STR_PAD_LEFT) ?>" <?php //echo $sel ?>><?php echo $b[$j] ?></option>
                            <?php }  ?>
                        </select>
                    </div>
                </div>
                <div class="col-sm-1">
                    <select class="form-control input-sm" name="select2" onchange="getData(0); refresh_persen();">
                        <?php 
                            for ($i=date('Y'); $i >=2010 ; $i--) {                                   
                        ?>
                        <option value="<?php echo $i ?>"><?php echo $i ?></option>
                        <?php }  ?>
                    </select>
                </div>
                <div class="col-sm-3">
                    <div class="input-group input-group-sm " >
                        <input type="text" placeholder="Search" class="form-control" name="q" id="keyword"> 
                        <div class="input-group-btn">
                            <button class="btn btn-danger" type="button" onclick="getData(0); refresh_persen();">Search</button>
                        </div>
                    </div>
                </div>
                <div class="col-sm-offset-8 col-sm-4" style="margin-top: 10px;">
                    <div class="form form-horizontal">
                        <div class="form-group">
                            <label class="control-label col-sm-6">Satus Pajangan :</label>
                            <div class="col-sm-6">
                                <select class="form-control input-sm" name="select3" onchange="getData(0); refresh_persen();">
                                    <option value="all">Semua</option>
                                    <option value="ya">Pajangan</option>
                                    <option value="tidak">Tidak Pajangan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php echo $this->ajax_pagination->create_script() ?>

            <div class="box-body" id="tbl_data">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Nomor SO</th>
                                <th class="text-center">Tgl Final</th>
                                <th class="text-center">Tanggal</th>
                                <th class="text-center">POS</th>
                                <th class="text-center">Tipe</th>
                                <th class="text-center">Sales</th>
                                <th class="text-center">Customer</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">Sisa Bayar</th>
                                <th class="text-center">Pajangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="text-center" colspan="11"><i class="fa fa-circle-o-notch fa-spin "></i> Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">   
                <div class="col-md-offset-6 col-md-6 text-center" style="margin-bottom: 10px; margin-top: -60px;">
                <button type="button" class="btn btn-default btn-sm" onclick="refresh_persen()" id="btn_refresh" style="display: none;"><i class="fa fa-refresh"></i> Refresh Laporan Penjualan</button> 
                <button type="button" class="btn btn-warning btn-sm" id="loading_pajak"><i class="fa fa-circle-o-notch fa-spin"></i> Refreshing laporan Penjualan...</button>
                </div>
                <div class="col-md-offset-6 col-md-6" id="persen_pajak" style="padding-right: 30px; margin-top: -20px;"> 
                    <table class='table table-bordered table-condensed'>
                        <tr>
                            <th class='text-center'>Keterangan</th>
                            <th class='text-center'>Accounting</th>
                            <th class='text-center'>Pajak</th>
                            <th class='text-center'>Perbandingan</th>
                        </tr>
                        <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="box-footer clearfix">
            </div>


        </div>
    </section>
</div>

<script type="text/javascript">
    $(document).ready(function() {
       getData(0); 
       refresh_persen();
    });

    function refresh_persen() {
        thn = $('select[name=select2]').val()+$('select[name=select1]').val();
        $.ajax({
            method: "POST",
            url: site+'pajangan/persen',
            data: { 'tahun' : thn},
            beforeSend: function(){
                $('#loading_pajak').show();
                $('#btn_refresh').hide();
            },
            success: function(data){
                $('#loading_pajak').hide();
                $('#btn_refresh').show();
                $("#persen_pajak").html(data);
            },
            error: function(jqXHR, exception)
            {
                if (exception!="abort") {
                    toast("Error: Terjadi Kesalahan<br> Code: "+exception+" "+jqXHR.status,"<i class=\'fa fa-warning \'></i>","fadeout","center");
                }
                $("#loading_pajak").hide();
                $('#btn_refresh').show();
            }
        });
    }

    function pjk_export() {
        $.ajax({
            method: "POST",
            url: site+'pajangan/export',
            beforeSend: function(){
                $('#btn_export_load').show();
                $('#btn_export').hide();
                $('#btn_export_ket').hide();
            },
            success: function(data){
                if (data.trim()=='y') {
                    $('#btn_export_load').hide();
                    $('#btn_export_ket').html('<i class="fa fa-check"></i> Post data ke server pajak sukses');
                    $('#btn_export_ket').show();
                    toast("Post data ke server pajak sukses","<i class=\'fa fa-check \'></i>","fadeout","center");
                    setTimeout(function(){$('#btn_export').show(); $('#btn_export_ket').hide();}, 3000);
                } else if(data.trim()=='n') {
                    $("#btn_export_load").hide();
                    $('#btn_export_ket').html('<i class="fa fa-times"></i> Posting data gagal');
                    $('#btn_export_ket').show();
                    toast("Post data ke server pajak gagal","<i class=\'fa fa-warning \'></i>","fadeout","center");
                    setTimeout(function(){$('#btn_export').show(); $('#btn_export_ket').hide();}, 3000);
                } else {
                    $('#btn_export_load').hide();
                    $('#btn_export_ket').hide();
                    $('#btn_export').show();
                }
            },
            error: function(jqXHR, exception)
            {
                if (exception!="abort") {
                    toast("Error: Terjadi Kesalahan<br> Code: "+exception+" "+jqXHR.status,"<i class=\'fa fa-warning \'></i>","fadeout","center");
                }
                $("#btn_export_load").hide();
                $('#btn_export_ket').html('<i class="fa fa-times"></i> Posting data gagal');
                $('#btn_export_ket').show();
                setTimeout(function(){ $('#btn_export').show(); $('#btn_export_ket').hide();}, 3000);
            }
        });
    }
</script>
<div class="content-wrapper" style="background: #dde2e2;">
    <section class="content-header">
        <h1>
            Informasi Stok dan Harga
        </h1>

        <ol class="breadcrumb">
            <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="<?php echo site_url('stok_store') ?>">Data Stok dan Harga</a></li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header">
                <div class="row form-horizontal" style="margin: 0;">
                    <div class="form-group">
                    <div class="col-sm-offset-7 col-sm-2">
                        <select class="form-control input-sm" name="kolom" id="kolom">
                            <option value="p.PdANo">Kode Produk</option>
                            <option value="p.PdNm">Nama Produk</option>
                            <option value="p.MrANo">Kode Merk</option>
                            <option value="m.MrNm">Merk</option>
                            <option value="j.JnsNm">Jenis</option>
                            <option value="s.SpNm">Supplier</option>
                            <option value="p.PdNoAlter">Kode Alternatif</option>
                            <option value="p.PdSat">Satuan</option>
                            <option value="p.PdKw">KW</option>
                            <option value="p.PdIsi">Isi</option>
                            <option value="p.PdUkrn">Ukuran</option> 
                            <option value="p.PdKonsy">.</option> 
                            <option value="p.PdPajak">Pajangan</option> 
                            <option value="p.PdJasa">Jasa</option>  
                            <option value="p.PdLock">Lock</option> 
                            <option value="p.PdFormula">Formula</option> 
                        </select>
                    </div>
                    <div class="col-sm-3">
                        <div class="input-group input-group-sm " >
                            <input type="text" placeholder="Search" class="form-control" name="q" id="keyword"> 
                            <div class="input-group-btn">
                                <?php if ($q <> ''){ ?>
                                <a href="<?php echo site_url('stok'); ?>" class="btn btn-default">Reset</a>
                                <?php } ?>
                                <button class="btn btn-danger" type="button" onclick="getData(0)">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
                    <div class="form-group">
                        <div class="col-sm-offset-7 col-sm-2">
                            <span>Stok Produk : </span>
                        </div>
                        <div class="col-sm-3">
                            <select class="form-control input-sm" name="status" id="status">
                                <option value=""></option>
                                <option value="0">0 (Kosong)</option>
                                <option value="1">>0</option>
                            </select>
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
                                <th class="text-center">Kode Produk</th>
                                <th class="text-center">Nama Produk</th>
                                <th class="text-center">Jenis</th>
                                <th class="text-center">Merk</th>
                                <th class="text-center">Satuan</th>
                                <th class="text-center">KW</th>
                                <th class="text-center">Isi</th>
                                <!-- <th class="text-center">Ukuran</th>  -->
                                <!-- <th class="text-center">Min. Stok</th>  -->
                                <th class="text-center">Total Stok</th> 
                                <th class="text-center">Booking</th> 
                                <th class="text-center">Harga Min</th> 
                                <th class="text-center">Harga Default</th> 
                                <!-- <th class="text-center">Status</th>  -->
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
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
   });
</script>
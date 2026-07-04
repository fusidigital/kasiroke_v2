<div class="content-wrapper" style="background: #dde2e2;">
    <section class="content-header">
        <h1>
            Informasi Stok di Store
        </h1>

        <ol class="breadcrumb">
            <li><a href="<?php echo site_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="<?php echo site_url('stok_store') ?>">Data Stok Store</a></li>
        </ol>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header">
                <div class="col-sm-offset-7 col-sm-2">
                    <div class="input-group">
                        <span class="input-group-addon">Status: </span>
                        <select class="form-control input-sm" name="status" onchange="getData(0)">
                            <option value=""></option>
                            <option value="LIMIT">LIMIT</option>
                            <option value="CUKUP">CUKUP</option>
                        </select>
                    </div>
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
                <p>Informasi Stok di Gudang 131 / Gudang Store</p>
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
                                <th class="text-center">Ukuran</th> 
                                <th class="text-center">Min. Stok</th> 
                                <th class="text-center">Store</th> 
                                <th class="text-center">Booking</th> 
                                <th class="text-center">Status</th> 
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
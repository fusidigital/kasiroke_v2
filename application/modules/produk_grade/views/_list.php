<div class="content-wrapper" style="background: #dde2e2;">
    <section class="content-header">
        <h1>
            Informasi Grade Produk
        </h1>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-header">
                <div class="col-sm-7 form-horizontal">
                    <div class="form-group">
                        <label class="col-md-6">Produk : </label>
                        <div class="col-md-6">
                            <input type="text" placeholder="Cari produk"  class="form-control input-sm" name="input3" onKeydown="Javascript: if (event.keyCode==13) getData(0);">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-6">Merk : </label>
                        <div class="col-md-6">
                            <input type="text" placeholder="Cari Merk"  class="form-control input-sm" id="merk" name="kode" onKeydown="Javascript: if (event.keyCode==13) getData(0);">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-6">Kategori : </label>
                        <div class="col-md-6">
                            <input type="text" placeholder="Cari Kategori"  class="form-control input-sm" id="kat" name="sales" onKeydown="Javascript: if (event.keyCode==13) getData(0);">
                        </div>
                    </div>
                </div>

                <div class="col-sm-2">
                    <div class="input-group">
                        <span class="input-group-addon">Grade: </span>
                        <select class="form-control input-sm" name="status" onchange="getData(0)">
                            <option value=""></option>
                            <option value="PLATINUM">PLATINUM</option>
                            <option value="GOLD">GOLD</option>
                            <option value="SILVER">SILVER</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="input-group input-group-sm " >
                        <input type="text" placeholder="Search" class="form-control" name="q" id="keyword"> 
                        <div class="input-group-btn">
                            <button class="btn btn-danger" type="button" onclick="getData(0)">Search</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-md-6">Stok</label>
                        <div class="col-md-6">
                            <select class="form-control input-sm" name="kirim" onchange="getData(0)">
                                <option value="">ALL</option>
                                <option value="positif">Lebih Dari 1</option>
                                <option value="negatif">Kurang Dari 1</option>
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
    <script type='text/javascript' src='<?php echo base_url();?>assets/dist/autocomplete/js/jquery.autocomplete.js'></script>

    <script type="text/javascript">
        $(document).ready(function() {
           getData(0); 
       });
        $('#merk').autocomplete({
          serviceUrl: site+'produk/cari_merk',
          autoSelectFirst:true,
          onSelect: function (data){
            $('#merk').val(''+data.nama);
        }
    });
        $('#kat').autocomplete({
          serviceUrl: site+'autocomplete/cari_kategori',
          autoSelectFirst:true,
          onSelect: function (data){
            $('#kat').val(data.nama);
        }
    });
</script>
<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Produksi
    </h1>
    
    <ol class="breadcrumb">
      <li><a href="<?php  echo base_url() ?>"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="<?php  echo base_url() ?>Antriansq">Data</a></li>
    </ol>
  </section>

  <section class="content">
    <div class="box box-primary">
      <div class="box-header">
      </div>
      <div class="box-body">

        <div class="isi-container">
          <!-- Proses Produksi -->
          <section class="content">
            <div class="container-fluid">
              <form id="formProduksi" method="POST" action="<?= base_url('produksi/save') ?>">
                <div class="card card-primary">
                  <div class="card-header">
                    <h3 class="card-title">Form Proses Produksi</h3>
                  </div>
                  <div class="card-body">

                    <!-- Produk -->
                    <div class="form-group">
                      <label for="produk_id">Produk</label>
                      <select class="form-control" id="produk_id" name="produk_id">
                        <option value="">-- Pilih Produk --</option>
                        <?php foreach($produk as $p): ?>
                          <option value="<?= $p->PdANo ?>"><?= $p->PdNm ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>

                    <!-- BOM -->
                    <div class="form-group">
                      <label for="bom">Bill of Materials (BOM)</label>
                      <table class="table table-bordered" id="bom_table">
                        <thead>
                          <tr>
                            <th>Bahan Baku</th>
                            <th>Kuantitas</th>
                            <th>Satuan</th>
                            <th><button type="button" class="btn btn-sm btn-success" id="add_bom_row">+</button></th>
                          </tr>
                        </thead>
                        <tbody>
                          <!-- Baris input dinamis -->
                        </tbody>
                      </table>
                    </div>

                    <!-- MRP -->

                    <div class="form-group">
                      <label for="jadwal_produksi">Jadwal Produksi</label>
                      <input type="date" class="form-control" name="jadwal_produksi" required>
                    </div>

                    <div class="form-group">
                      <label for="qty_produksi">Kuantitas Produksi</label>
                      <input type="number" class="form-control" name="qty_produksi" required>
                    </div>

                    <div class="form-group">
                      <label for="hasil_jadi">Hasil Produksi (Barang Jadi)</label>
                      <input type="number" class="form-control" name="hasil_jadi" readonly>
                    </div>

                  </div>
                  <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan Produksi</button>
                  </div>
                </div>
              </form>
            </div>
          </section>
        </div>
      </div>
    </section>
  </div>


  <script type="text/javascript">
    var site = "<?php echo site_url();?>";
    $(document).ready(function() {
  // Tambah baris BOM
  $('#add_bom_row').click(function() {
    $('#bom_table tbody').append(`
      <tr>
      <td><div class="form-group">
      <select name="bahan_baku[]" class="form-control bahan-select" required>
      <option value="">-- Pilih Bahan --</option>
      <?php foreach($bahan_baku as $b): ?>
        <option value="<?= $b->id ?>" data-stok="<?= $b->stok ?>">
        <?= $b->nama_bahan ?> (Stok: <?= $b->stok ?> <?= $b->satuan ?>)
        </option>
      <?php endforeach; ?>
      </select>
      </div></td>
      <td><input type="number" name="qty_bahan[]" class="form-control" required></td>
      <td>  <select name="satuan_bahan[]" class="form-control" required>
    <option value="">-- Pilih Satuan --</option>
    <option value="kg">Kilogram (kg)</option>
    <option value="g">Gram (g)</option>
    <option value="liter">Liter</option>
    <option value="ml">Mililiter</option>
    <option value="butir">Butir</option>
    <option value="pack">Pack</option>
    <option value="pcs">Pcs</option>
  </select> </td>
      <td><button type="button" class="btn btn-sm btn-danger remove-row">x</button></td>
      </tr>
      `);
  });

  // Hapus baris
  $(document).on('click', '.remove-row', function() {
    $(this).closest('tr').remove();
  });

  // Simulasikan hasil produksi dari qty produksi (misalnya 98% yield)
  $('input[name="qty_produksi"]').on('input', function() {
    let qty = parseFloat($(this).val());
    let hasil = qty * 0.98; // 98% yield
    $('input[name="hasil_jadi"]').val(Math.floor(hasil));
  });
});

$(document).on('change', '.bahan-select', function() {
  let option = $(this).find('option:selected');
  let stok = parseFloat(option.data('stok'));
  let row = $(this).closest('tr');

  // Masukkan stok ke data-row (jika kamu mau simpan/cek)
  row.data('stok', stok);
});

</script>
<div class="container py-4">
  <h4 class="mb-4">Input PO</h4>

  <form id="form-po">
    <div class="row mb-3">
<div class="col-md-4">
  <label>Customer</label>
  <div class="input-group">
    <input type="hidden" name="customer_id" id="customer_id">
    <input type="text" name="customer_nama" id="customer_nama" class="form-control" placeholder="Pilih customer..." readonly required>
    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalCustomer">Cari</button>
  </div>
</div>
      <div class="col-md-4">
        <label>Tanggal</label>
        <input value="<?= date('Y-m-d') ?>" type="date" name="tanggal" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label>Total</label>
        <input type="text" name="total" id="total" class="form-control" readonly>
      </div>
    </div>

    <hr>

    <div class="d-flex justify-content-between mb-2">
      <h5>Daftar Produk</h5>
      <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalProduk">+ Tambah Produk</button>
    </div>

    <table class="table table-bordered" id="tabel-produk">
      <thead>
        <tr>
          <th>Nama Produk</th>
          <th>Harga</th>
          <th>Qty</th>
          <th>Total</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>

    <button type="submit" class="btn btn-success">Simpan PO</button>
  </form>
</div>

<!-- Modal Customer -->
<div class="modal fade" id="modalCustomer" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5>Pilih Customer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="text" id="cari-customer" class="form-control mb-3" placeholder="Cari nama customer...">
        <table class="table table-sm table-bordered" id="tabel-cari-customer">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Alamat</th>
              <th>Pilih</th>
            </tr>
          </thead>
          <tbody id="hasil-customer">
            <!-- AJAX load here -->
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>


<!-- Modal Produk -->
<div class="modal fade" id="modalProduk" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5>Pilih Produk</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="text" id="cari-produk" class="form-control mb-3" placeholder="Cari nama produk...">
        <table class="table table-sm table-bordered" id="tabel-cari-produk">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Pilih</th>
            </tr>
          </thead>
          <tbody id="hasil-pencarian">
            <!-- AJAX load here -->
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  $('#cari-customer').on('keyup', function() {
  const keyword = $(this).val();
  $.ajax({
    url: '<?= base_url("mobile/searchcustomer_ajax") ?>',
    method: 'POST',
    data: { keyword },
    success: function(res) {
      const data = JSON.parse(res);
      let html = '';
      data.forEach(item => {
        html += `
          <tr>
            <td>${item.CsNm}</td>
            <td>${item.CsAlmt}</td>
            <td><button class="btn btn-sm btn-primary" onclick='pilihCustomer(${JSON.stringify(item)})'>Pilih</button></td>
          </tr>
        `;
      });
      $('#hasil-customer').html(html);
    }
  });
});

function pilihCustomer(item) {
  $('#customer_id').val(item.CsANo);
  $('#customer_nama').val(item.CsNm);
  $('#modalCustomer').modal('hide');
}


  let produkTerpilih = [];

  function hitungTotal() {
    let total = 0;
    produkTerpilih.forEach(p => total += p.qty * p.harga);
    $('#total').val(total);
  }

  function renderTabelProduk() {
    const tbody = $('#tabel-produk tbody');
    tbody.empty();

    produkTerpilih.forEach((item, index) => {
      tbody.append(`
        <tr>
        <td>${item.PdNm}</td>
        <td>${item.harga}</td>
        <td>
        <div class="input-group input-group-sm">
        <button class="btn btn-outline-secondary btn-minus" data-index="${index}" type="button">−</button>
        <input type="number" class="form-control text-center qty-input" data-index="${index}" value="${item.qty}" min="1">
        <button class="btn btn-outline-secondary btn-plus" data-index="${index}" type="button">+</button>
        </div>
        </td>
        <td>${item.harga * item.qty}</td>
        <td>
        <button class="btn btn-danger btn-sm" onclick="hapusProduk(${index})">Hapus</button>
        </td>
        </tr>
        `);

    });

    hitungTotal();
  }

// Event untuk tombol + dan -
$(document).on('click', '.btn-plus', function () {
  const index = $(this).data('index');
  produkTerpilih[index].qty++;
  renderTabelProduk();
});

$(document).on('click', '.btn-minus', function () {
  const index = $(this).data('index');
  if (produkTerpilih[index].qty > 1) {
    produkTerpilih[index].qty--;
    renderTabelProduk();
  }
});


function hapusProduk(index) {
  produkTerpilih.splice(index, 1);
  renderTabelProduk();
}

$(document).on('input', '.qty-input', function() {
  const index = $(this).data('index');
  produkTerpilih[index].qty = parseInt($(this).val()) || 1;
  renderTabelProduk();
});

// pencarian produk AJAX
$('#cari-produk').on('keyup', function() {
  const keyword = $(this).val();
  $.ajax({
    url: '<?= base_url("mobile/searchproduk_ajax") ?>',
    method: 'POST',
    data: { keyword },
    success: function(res) {
      const data = JSON.parse(res);
      let html = '';
      data.forEach(item => {
        html += `
        <tr>
        <td>${item.PdNm}</td>
        <td>${item.harga}</td>
        <td>${item.stok}</td>
        <td><button class="btn btn-sm btn-primary" onclick='pilihProduk(${JSON.stringify(item)})'>Pilih</button></td>
        </tr>
        `;
      });
      $('#hasil-pencarian').html(html);
    }
  });
});

function pilihProduk(item) {
  item.qty = 1;
  produkTerpilih.push(item);
  renderTabelProduk();
  $('#modalProduk').modal('hide');
}

// simpan po (AJAX)
$('#form-po').on('submit', function(e) {
  e.preventDefault();
  const formData = $(this).serializeArray();
  formData.push({ name: 'produk', value: JSON.stringify(produkTerpilih) });

  $.post('<?= base_url("po/simpan") ?>', formData, function(res) {
    alert('PO berhasil disimpan!');
    location.reload();
  });
});
</script>
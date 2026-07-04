<div class="container-fluid bg-white shadow-sm py-2 px-3 d-flex align-items-center justify-content-between">
  <button class="btn-ios-back" onclick="history.back()">
   <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="me-1">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
  </svg> Kembali
</button>
<h6 class="mb-0 fw-bold text-danger">Menu Konsumen</h6>
</div>

<div class="table-responsive mt-3 mb-3 p-2" style="border: 1px solid #ddd; border-radius: 10px; background-color: #fff;">
  <h3>Daftar PO</h3>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>ID</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Limit</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($list_ as $index => $po): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= $po->CsANo ?></td>
          <td><?= $po->CsNm ?></td>
          <td><?= $po->CsAlmt ?></td>
          <td>Rp <?= number_format($po->CsLimit, 0, ',', '.') ?></td>
          <td><button class="btn btn-info btn-sm" onclick="lihatDetail('<?= $po->CsANo ?>')">Detail</button></td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>

  <!-- Modal -->
  <div class="modal fade" id="modalDetail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Detail</h5>
        </div>
        <div class="modal-body">
          <h5>Info Customer</h5>
          <p><b>Nama:</b> <span id="namaCustomer"></span></p>
          <p><b>Alamat:</b> <span id="alamatCustomer"></span></p>
          <p><b>Limit:</b> <span id="limit"></span></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function lihatDetail(soano) {
    $.ajax({
      url: '<?= base_url("mobile/get_cust_detail") ?>/' + soano,
      method: 'GET',
      success: function(res) {
        const data = JSON.parse(res);
        const header = data.header;
        const produk = data.produk;

        $('#namaCustomer').text(header.CsNm);
        $('#alamatCustomer').text(header.CsAlmt ?? '-');
        $('#limit').text(header.CsLimit);

        $('#modalDetail').modal('show');
      },
      error: function() {
        alert('Gagal mengambil detail PO');
      }
    });
  }
</script>

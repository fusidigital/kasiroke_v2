<div class="container-fluid bg-white shadow-sm py-2 px-3 d-flex align-items-center justify-content-between">
  <button class="btn-ios-back" onclick="history.back()">
     <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="me-1">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
    </svg> Kembali
  </button>
  <h6 class="mb-0 fw-bold text-danger">Menu Stok Produk</h6>
</div>
<div class="container py-4">
  <h4 class="text-center mb-4">Data Stok Produk</h4>

  <div class="row g-3">
    <?php foreach ($produk as $item): ?>
      <div class="col-6 col-sm-4">
        <div class="card produk-card" onclick="showDetail(<?= htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8') ?>)">
          <img src="<?= $item->foto ? base_url('uploads/produk/' . $item->foto) : base_url('assets/images/no_photo.jpg') ?>" class="card-img-top img-fluid" alt="<?= $item->PdNm ?>">
          <div class="card-body p-2 text-center">
            <h6 class="card-title mb-1"><?= $item->PdNm ?></h6>
            <p class="card-text small">Stok: <?= $item->stok ?></p>
            <p class="card-text small"><?= $item->MrNm ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Modal Detail Produk -->
<div class="modal fade" id="produkModal" tabindex="-1" aria-labelledby="produkModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="produkModalLabel">Detail Produk</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <img id="modalImage" src="" class="img-fluid mb-2" alt="">
        <h6 id="modalNama"></h6>
        <p id="modalDeskripsi" class="mb-1"></p>
        <p id="modalStok"></p>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function showDetail(data) {
    const baseUrl = "<?= base_url() ?>";
    const image = data.foto ? baseUrl + 'uploads/produk/' + data.foto : baseUrl + 'assets/images/no_photo.jpg';

    document.getElementById('modalImage').src = image;
    document.getElementById('modalNama').innerText = data.PdNm;
    document.getElementById('modalDeskripsi').innerText = data.MrNm || 'Tidak ada deskripsi.';
    document.getElementById('modalStok').innerText = "Stok: " + data.stok;

    const modal = new bootstrap.Modal(document.getElementById('produkModal'));
    modal.show();
  }
</script>
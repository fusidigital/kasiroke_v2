<div class="row g-3">
  <?php foreach ($produk as $item): ?>
    <div class="col-6 col-sm-4">
      <div class="card produk-card" onclick="showDetail(<?= htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8') ?>)">
        <img src="<?= @$item->foto ? base_url('uploads/produk/' . $item->foto) : base_url('assets/images/nophoto.png') ?>" class="card-img-top img-fluid" alt="<?= $item->PdNm ?>">
        <div class="card-body p-2 text-center">
          <h6 class="card-title mb-1"><?= $item->PdNm ?></h6>
          <p class="card-text small">Stok: <?= $item->stok ?></p>
          <p class="card-text small"><?= $item->MrNm ?></p>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

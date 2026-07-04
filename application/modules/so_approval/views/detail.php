<?php
$summary = isset($payload['summary']) && is_array($payload['summary']) ? $payload['summary'] : array();
$product = isset($payload['product']) && is_array($payload['product']) ? $payload['product'] : array();
$products = isset($payload['products']) && is_array($payload['products']) ? $payload['products'] : array();
$payments = isset($payload['payments']) && is_array($payload['payments']) ? $payload['payments'] : array();
?>
<div class="content-wrapper" style="background: #eeeeee;">
  <section class="content-header">
    <h1>Detail Approval SO</h1>
  </section>
  <section class="content">
    <div class="box box-danger">
      <div class="box-header">
        <a href="<?= site_url('so_approval') ?>" class="btn btn-sm btn-danger"><i class="fa fa-arrow-left"></i> Back</a>
        <?php if ($row->status == 'P'): ?>
          <form method="post" action="<?= site_url('so_approval/approve') ?>" style="display:inline">
            <input type="hidden" name="id" value="<?= $row->id ?>">
            <button type="submit" class="btn btn-sm btn-success"><i class="fa fa-check"></i> ACC</button>
          </form>
          <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalReject">
            <i class="fa fa-times"></i> Reject
          </button>
        <?php endif ?>
      </div>
      <div class="box-body">
        <div class="row">
          <div class="col-sm-6">
            <table class="table table-bordered">
              <tr><th style="width:180px">No Request</th><td>#<?= $row->id ?></td></tr>
              <tr><th>Jenis</th><td><?= $row->approval_type ?> (<?= $row->approval_access ?>)</td></tr>
              <tr><th>Status</th><td>
                <?php if ($row->status == 'A'): ?>
                  <span class="label label-success">Approved</span>
                <?php elseif ($row->status == 'R'): ?>
                  <span class="label label-danger">Rejected</span>
                <?php else: ?>
                  <span class="label label-warning">Pending</span>
                <?php endif ?>
              </td></tr>
              <tr><th>Waktu Request</th><td><?= $row->request_time ?></td></tr>
              <tr><th>Kasir</th><td><?= $row->request_name != '' ? $row->request_name : $row->request_usr ?></td></tr>
              <tr><th>Cabang</th><td><?= $row->cabang ?></td></tr>
              <tr><th>SO</th><td><?= $row->SOANo ?></td></tr>
            </table>
          </div>
          <div class="col-sm-6">
            <table class="table table-bordered">
              <tr><th style="width:180px">Customer</th><td><?= isset($summary['customer']) ? $summary['customer'] : '' ?></td></tr>
              <tr><th>Total SO</th><td class="text-right"><?= isset($summary['total']) ? $summary['total'] : '' ?></td></tr>
              <tr><th>Terbayar</th><td class="text-right"><?= isset($summary['terbayar']) ? $summary['terbayar'] : '' ?></td></tr>
              <tr><th>Minimal DP</th><td class="text-right"><?= isset($summary['dp']) ? $summary['dp'] : '' ?></td></tr>
              <tr><th>Limit Customer</th><td class="text-right"><?= isset($summary['limit']) ? $summary['limit'] : '' ?></td></tr>
              <tr><th>Diapprove Oleh</th><td><?= $row->approval_name != '' ? $row->approval_name : $row->approval_usr ?></td></tr>
              <tr><th>Waktu Approval</th><td><?= $row->approval_time ?></td></tr>
            </table>
          </div>
        </div>

        <div class="callout callout-warning">
          <h4>Alasan Request</h4>
          <p><?= $row->reason ?></p>
          <?php if ($row->reject_reason != ''): ?>
            <p><strong>Alasan Reject:</strong> <?= $row->reject_reason ?></p>
          <?php endif ?>
        </div>

        <?php if (!empty($product)): ?>
          <h4>Produk Yang Meminta Approval</h4>
          <table class="table table-bordered">
            <tr><th>Kode</th><td><?= isset($product['pdano']) ? $product['pdano'] : '' ?></td></tr>
            <tr><th>Nama</th><td><?= isset($product['pdnm']) ? $product['pdnm'] : '' ?></td></tr>
            <tr><th>Qty</th><td class="text-right"><?= isset($product['qty']) ? $product['qty'] : '' ?></td></tr>
            <tr><th>Harga Jual</th><td class="text-right"><?= isset($product['nett']) ? $product['nett'] : '' ?></td></tr>
            <tr><th>HJK Normal</th><td class="text-right"><?= isset($product['hjknet']) ? $product['hjknet'] : '' ?></td></tr>
            <tr><th>Harga Minimum</th><td class="text-right"><?= isset($product['hjkmin']) ? $product['hjkmin'] : '' ?></td></tr>
            <tr><th>HPP</th><td class="text-right"><?= isset($product['hpp']) ? $product['hpp'] : '' ?></td></tr>
            <tr><th>Harga Promo</th><td class="text-right"><?= isset($product['hrgpromo']) ? $product['hrgpromo'] : '' ?></td></tr>
          </table>
        <?php endif ?>

        <h4>Daftar Produk SO</h4>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th class="text-center">No</th>
                <th>Kode</th>
                <th>Produk</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Harga Jual</th>
                <th class="text-right">HJK Min</th>
                <th class="text-right">HPP</th>
                <th class="text-right">Total</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($products)): ?>
                <tr><td colspan="8" class="text-center text-muted">Belum ada produk di payload</td></tr>
              <?php endif ?>
              <?php $no = 1; foreach ($products as $p): ?>
                <tr>
                  <td class="text-center"><?= $no++ ?></td>
                  <td><?= isset($p['pdano']) ? $p['pdano'] : '' ?></td>
                  <td><?= isset($p['pdnm']) ? $p['pdnm'] : '' ?></td>
                  <td class="text-right"><?= isset($p['qty']) ? $p['qty'] : '' ?></td>
                  <td class="text-right"><?= isset($p['nett']) ? $p['nett'] : '' ?></td>
                  <td class="text-right"><?= isset($p['hjkmin']) ? $p['hjkmin'] : '' ?></td>
                  <td class="text-right"><?= isset($p['hpp']) ? $p['hpp'] : '' ?></td>
                  <td class="text-right"><?= isset($p['total']) ? $p['total'] : '' ?></td>
                </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>

        <h4>Pembayaran</h4>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th class="text-center">No</th>
                <th>Tipe</th>
                <th>Ref</th>
                <th>Keterangan</th>
                <th class="text-right">Rp</th>
                <th class="text-right">Kembali</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($payments)): ?>
                <tr><td colspan="6" class="text-center text-muted">Belum ada pembayaran di payload</td></tr>
              <?php endif ?>
              <?php $no = 1; foreach ($payments as $p): ?>
                <tr>
                  <td class="text-center"><?= $no++ ?></td>
                  <td><?= isset($p['tipe']) ? $p['tipe'] : '' ?></td>
                  <td><?= isset($p['ref']) ? $p['ref'] : '' ?></td>
                  <td><?= isset($p['ket']) ? $p['ket'] : '' ?></td>
                  <td class="text-right"><?= isset($p['rp']) ? $p['rp'] : '' ?></td>
                  <td class="text-right"><?= isset($p['kembali']) ? $p['kembali'] : '' ?></td>
                </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</div>

<div class="modal fade" id="modalReject" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form method="post" action="<?= site_url('so_approval/reject') ?>">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Reject Approval</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" value="<?= $row->id ?>">
          <label>Alasan Reject</label>
          <textarea name="reject_reason" class="form-control" rows="3" required></textarea>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-warning">Reject</button>
        </div>
      </form>
    </div>
  </div>
</div>

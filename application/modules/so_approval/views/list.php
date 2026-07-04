<div class="content-wrapper" style="background: #eeeeee;">
  <section class="content-header">
    <h1>Approval SO Owner</h1>
  </section>
  <section class="content">
    <div class="box box-danger">
      <div class="box-header">
        <form method="get" class="form-inline">
          <label>Status</label>
          <select name="status" class="form-control input-sm" onchange="this.form.submit()">
            <option value="P" <?= $status == 'P' ? 'selected' : '' ?>>Pending</option>
            <option value="A" <?= $status == 'A' ? 'selected' : '' ?>>Approved</option>
            <option value="R" <?= $status == 'R' ? 'selected' : '' ?>>Rejected</option>
            <option value="" <?= $status == '' ? 'selected' : '' ?>>Semua</option>
          </select>
        </form>
      </div>
      <div class="box-body table-responsive">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th class="text-center">No</th>
              <th>Waktu</th>
              <th>Jenis</th>
              <th>SO</th>
              <th>Kasir</th>
              <th>Cabang</th>
              <th>Alasan</th>
              <th>Status</th>
              <th class="text-center">Detail</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($rows)): ?>
              <tr>
                <td colspan="9" class="text-center text-muted">Tidak ada data approval</td>
              </tr>
            <?php endif ?>
            <?php $no = 1; foreach ($rows as $r): ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= $r->request_time ?></td>
                <td><span class="label label-info"><?= $r->approval_type ?></span></td>
                <td><?= $r->SOANo ?></td>
                <td><?= $r->request_name != '' ? $r->request_name : $r->request_usr ?></td>
                <td><?= $r->cabang ?></td>
                <td><?= $r->reason ?></td>
                <td>
                  <?php if ($r->status == 'A'): ?>
                    <span class="label label-success">Approved</span>
                  <?php elseif ($r->status == 'R'): ?>
                    <span class="label label-danger">Rejected</span>
                  <?php else: ?>
                    <span class="label label-warning">Pending</span>
                  <?php endif ?>
                </td>
                <td class="text-center">
                  <a class="btn btn-xs btn-primary" href="<?= site_url('so_approval/detail/'.$r->id) ?>">
                    <i class="fa fa-search"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

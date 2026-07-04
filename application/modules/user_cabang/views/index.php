<div class="content-wrapper" style="background: #dde2e2;">
  <section class="content-header">
    <h1>
      Master User
    </h1>
    <ol class="breadcrumb">
      <li><a href="home"><i class="fa fa-dashboard"></i> Home</a></li>
      <li><a href="user">Data User</a></li>
    </ol>
  </section>

  <section class="content">
  <div class="box">
  <div class="box-header">
    <h3 class="box-title">Akses Cabang untuk User: <b><?= @$user->UsrNm ?></b></h3>
  </div>

  <div class="box-body">

    <form action="<?= site_url('user_cabang/save') ?>" method="post">

      <input type="hidden" name="user_id" value="<?= @$user->UsrANo ?>">

      <label>Pilih cabang yang boleh diakses:</label><br>

      <?php 
        $allowed = array_column($list, 'cabang_id');
      ?>

      <?php foreach ($cabang as $c): ?>
        <div class="checkbox">
          <label>
            <input type="checkbox" 
                   name="cabang[]" 
                   value="<?= $c->id ?>"
                   <?= in_array($c->id, $allowed) ? 'checked' : '' ?>>
            <?= $c->cabang ?>
          </label>
        </div>
      <?php endforeach; ?>

      <button class="btn btn-primary btn-sm">Simpan</button>
    </form>

    <hr>

    <h4>Cabang yang dimiliki user:</h4>
    <table class="table table-bordered">
      <tr>
        <th>Cabang</th>
        <th>Action</th>
      </tr>
      <?php foreach ($list as $item): ?>
        <tr>
          <td><?= $this->db->get_where('cabang',['id'=>$item->cabang_id])->row()->cabang ?></td>
          <td>
            <a href="<?= site_url('user_cabang/delete/'.$item->id.'/'.$user->UsrANo) ?>" 
               class="btn btn-danger btn-xs"
               onclick="return confirm('Hapus cabang ini?')">
               Hapus
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>

  </div>
</div>
</section>
</div>

<div class="table-responsive" >
  <table class="table table-bordered">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th data="a.RBANo" class="text-center">No</th>
          <th data="a.RBTgl" class="text-center">Tanggal</th>
          <th data="a.RBANo" class="text-center">@RB</th>
          <th data="a.SpANo" class="text-center">Kode Supplier</th>
          <th data="b.SpNm" class="text-center">Nama Supplier</th>
          <th data="a.RBTag" class="text-center">Tag</th>
          <th data="a.RBUsr" class="text-center">Kode Sales</th>
          <th data="c.SaNm" class="text-center">Nama Sales</th>
          <th data="a.RBKet" class="text-center">Keterangan</th>
          <th data="a.RBKonsy" class="text-center">.</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (isset($data)) {
          $i=0;
          foreach ($data as $row) { $i++;
              ?>
              <tr ondblclick="show_detail('<?php echo $row->RBANo ?>')">
                <td width="20px" class="text-center"><?php echo ++$start ?></td>
                <td class="text-center"><?php echo ($row->RBTgl) ?></td>
                <td class="text-center"><?php echo $row->RBANo ?></td>
                <td class="text-center"><?php echo $row->SpANo ?></td>
                <td><?php echo $row->SpNm ?></td>
                <td><?php echo $row->RBTag ?></td>
                <td class="text-center"><?php echo $row->SaANo ?></td>
                <td><?php echo $row->SaNm ?></td>
                <td><?php echo $row->RBKet ?></td>
                <td class="text-center"><?php echo $row->RBKonsy ?></td>
              </tr>
              <?php
            }
          }
          ?>
        </tbody>
      </table>
    </div>
    <div class="col-md-8">
      <?php echo $pagination ?>
    </div>
  </div>
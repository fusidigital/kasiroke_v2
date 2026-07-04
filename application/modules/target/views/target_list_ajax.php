<div class="table-responsive" >
  <table class="table table-bordered">
    <thead>
      <tr>
        <th data="" class="text-center">No</th>
        <th data="a.TgStart" class="text-center">Periode Mulai</th>
        <th data="a.TgEnd" class="text-center">Periode Selesai</th>
        <th data="total" class="text-center">Total Target</th>
      </tr>
    </thead>
    <tbody>
      <?php if(isset($data)) { 
        foreach($data as $row) { ?>
          <tr ondblclick="show_detail('<?= $row->TgId ?>')" data-id="<?= $row->TgId ?>" >
            <td width="20px" class="text-center"><?php echo ++$start ?></td>
            <td class="text-center"><?= tgl($row->TgStart) ?></td>
            <td class="text-center"><?= tgl($row->TgEnd) ?></td>
            <td class="text-right"><?= rp($row->total) ?></td>
          </tr>
        <?php }
      } ?>
    </tbody>
  </table>
</div>

<div class="col-md-12">
  <?php echo $pagination ?>
</div>

<script type="text/javascript">
  var site = "<?= site_url() ?>";
  $(function () {
    get_aktif()
  })

  async function get_aktif() {
    let result = await $.ajax({
      url: site+"target/get_aktif",
      type: "get",
    })
    $('[data-id="'+result+'"]').addClass('success')
  }

  $(".table thead th").click(function() {
    $('#kolom').val($(this).attr("data"))
    getData(0)
  })
</script>
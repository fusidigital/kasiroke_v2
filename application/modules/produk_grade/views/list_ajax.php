<style type="text/css">.label {
    padding: 5px 10px;
    border-radius: 5px;
    color: white;
    font-weight: bold;
}
.gold { background-color: #FFD700; } /* Warna emas */
.platinum { background-color: #E5E4E2; color: black; } /* Warna platinum */
.silver { background-color: #C0C0C0; color: black; } /* Warna silver */
.uncategorized { background-color: #FF5733; } /* Warna merah (karena negatif) */</style>
<div class="table-responsive">
    <button type="button" onclick="tableToExcel('tabel_excel', 'QHomepro');" class="btn btn-sm btn-primary"> Eksport Excel</button>
    <table class="table table-bordered" id="tabel_excel">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">Grade</th> 
                <th class="text-center">Kode Produk</th>
                <th class="text-center">Nama Produk</th>
                <th class="text-center">Kode Merk</th>
                <th class="text-center">Merk</th>
                <th class="text-center">Kategori</th>
                <th class="text-center">Stok</th>
                <?php if (cek_akses('hppgrdp')){ ?>
                    <th class="text-center">HJK</th>
                    <th class="text-center">Target</th>
                    <th class="text-center">HPP</th>
                    <th class="text-center">Margin</th>
                    <th class="text-center">Margin %</th>
                    <th class="text-center">Target Margin</th> 
                    <th class="text-center">Presentase margin</th> 
                <?php } ?>
            </tr>
        </thead>
        <tbody><?php
        foreach ($data as $row)
        {
            if ($row->category=="Gold") {
                $warna = '<span class="label gold">Gold</span>';
            }else if($row->category=="Platinum"){
                $warna = '<span class="label platinum">Platinum</span>';
            }else if($row->category=="Silver"){
                $warna = '<span class="label silver">Silver</span>';
            }
            ?>
            <tr>
                <td class="text-center"><?php echo ++$start ?></td>
                <td class="text-center">
                    <strong><?= $warna ?></strong>
                </td>
                <td class="text-left"><?php echo $row->PdANo ?></td>
                <td class="text-left"><?php echo $row->PdNm ?></td>
                <td class="text-center"><?php echo $row->MrANo ?></td>
                <td class="text-center"><?php echo $row->MrNm ?></td>
                <td class="text-center"><?php echo $row->KtgNm ?></td>
                <td class="text-center"><?php echo $row->stok ?></td>
                <?php if (cek_akses('hppgrdp')){ ?>
                <td class="text-center"><?php echo rp($row->hjk) ?></td>
                    <td class="text-center"><?php echo ($row->Bonus) ?> %</td>
                    <td class="text-center"><?php echo rp($row->hpp) ?></td>
                    <td class="text-center"><?php echo rp($row->margin_rp) ?></td>
                    <td class="text-center active"><?php echo $row->margin_percent ?>%</td>
                    <td class="text-center success"><?php echo $row->target_margin_percent ?>%</td>
                    <td class="text-center danger"><?php echo $row->percent_of_target_margin ?>%</td>
                <?php } ?>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>
</div>

<div class="col-md-8">
    <?php echo $pagination ?>
</div>

<script type="text/javascript">
  var tableToExcel = (function() {
    var uri = 'data:application/vnd.ms-excel;base64,'
    , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
    , base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
    , format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
    return function(table, name) {
      if (!table.nodeType) table = document.getElementById(table)
    var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML.replace(/,/gi, "").replace(/\./gi, ",").replace(/wy,/gi, "wy.")} //.replace(/,/gi, "").replace(/\./gi, ",")
window.location.href = uri + base64(format(template, ctx))
}
})();
</script>
<!doctype html>
<html>
<head>
  <title>Laporan Analis Produk</title>
  <style>
  @page {
   margin: 5mm;
 }
 body{
  font-family: "Arial", Gadget, sans-serif;
}

.word-table {
  border:none;
  border-collapse: collapse;
  width: 100%;
}
.word-table th, .word-table td{
  padding: 2px 5px;
  vertical-align: top;
}
.word-table thead th,.word-table tfoot th,
.word-table thead td,.word-table tfoot td{
  border:1px solid #000; 
  border-left: none;
  border-right: none;
}
h3,h2,h1,h4,p,pre{
  margin-top: 0;
  margin-bottom: 0;
}
pre,p {

  font-family: "Arial", Gadget, sans-serif;
  font-size: 12px;
}
hr{
  margin-top:10px;
  margin-bottom:10px;
  border-top-color: #000;
}
.text-left{
  text-align: left;
}
.text-center{
  text-align: center;
}
.text-right{
  text-align: right;
}
.bagi{
  width:50%;
  float: left;
  min-height: 1px;
  display: block;
  margin-bottom: 5px;
}
.bagi table, table{
  font-size: 11px;
  width: 100%;
}
.bagi table td {
  vertical-align: top;
  padding:0 5px;
}
.txt-red{
  color: #d73925;
}
.txt-big{
  font-size: 13px;
}
</style>
</head>
<body>
  <table border="0" style="border:none" style="margin-right:0px;">
    <tr>
      <td>
        <font style="font-size:18;font-weight:bold;">LAPORAN Analisis Umur Produk</font> <br>
        <b> Tanggal : <?php echo $key->Tanggal; ?></b>
      </td>
    </tr>
  </table>

  <table class="word-table" style="margin-bottom: 0px">
    <thead>
      <tr style="background:yellow">
        <th width="20px"></th>
        <th class="text-left" rowspan=2>Kode Barang</th>
        <th class="text-left" rowspan=2>Nama Barang</th>
        <th class="text-left" rowspan="2">Sisa Stok</th>
        <th colspan=2 style="font-size:10px;">Barang Masuk Terakhir</th>
        <th class="text-left" rowspan=2>Terjual Terakhir TGL</th>
        <th class="text-left" rowspan=2>Turn Over</th>
        <th colspan=3>Tanggal Pembelian</th>
        <th colspan=2>Prediksi Barang Masuk</th>
        <th rowspan=2>Rata2 Jual /Bulan</th>
        <th rowspan=2>Kategori</th>
      </tr>
      <tr style="background:#ddd">
        <th>No</th>
        <th class="text-left">Tanggal</th>
        <th class="text-left">QTY</th>
        <th class="text-left">PR</th>
        <th class="text-left">PO</th>
        <th class="text-left">QTY</th>
        <th class="text-left">Tanggal</th>
        <th class="text-left">QTY</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      foreach ($data as $key) {
        echo"<tr> 
        <td>".$no."</td>
        <td>".$key->kode."</td>
        <td nowrap>".$key->nama_barang."</td>
        <td>".$key->sisa_stok."</td>
        <td>".$key->tgl_bm_terakhir."</td>
        <td> ".$key->bm_terahir_qty."</td>
        <td>".$key->tglso."</td>
        <td nowrap>".$key->umur."</td>
        <td>".$key->tgl_pembelian_pr."</td>
        <td>".$key->tgl_pembelian_po."</td>
        <td>".$key->poqty."</td>
        <td>".$key->prediksi_bm_tgl."</td>
        <td>".$key->prediksi_bm_qty."</td>
        <td class='text-center'>".$key->rata2."</td>
        <td>".$key->kategori."</td>
        </tr>";
        $no++;
      }
      ?>
    </tbody>
    <tfoot>
      <tr>
        <td colspan=17></td>
      </tr>
    </tfoot>
  </table>  
  <table>
    <tr>
      <td class="text-center" width="20%">
        Dibuat Oleh<br><br><br><br><br>
        ( _________________ )<br>
      </td>
      <td class="text-center" width="20%">
        SPV<br><br><br><br><br>
        ( _________________ )<br>
      </td>
      <td width="40%"></td>
      <td class="text-center" width="20%">
        Head MD<br><br><br><br><br>
        ( _________________ )<br>
      </td>
    </tr>
  </table>
  <script type="text/javascript">
    window.print();
  </script>
</body>
</html>
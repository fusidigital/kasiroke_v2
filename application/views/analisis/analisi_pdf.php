<?php
$id=$this->input->post('id');
$sqlprod = $this->db->query("select top 200 * from analis.dbo.umur u left join BJProData.dbo.MsProd p on p.PdANo=u.kode
 left join BJProData.dbo.MsMerk m on m.MrANo=p.MrANo where u.admin='$id' order by u.id asc");
$tgl=date('d-M-Y');
?>
<div id="body">
  <div id="section_header">
  </div>
  <div id="content">
    <div class="page" style="font-size: 8pt">
      <table style="width: 100%;" class="header">
        <tr>
          <td>
            <font style="font-size:18;font-weight:bold;">LAPORAN STOCK TERAKHIR MD BJ HOME  | </font> 
            <font style="text-align:right">   <?php echo "$merk[MrNm]"; ?></font><br>
            <font style="font-size:11;"> Tanggal : <?php echo "$tgl"; ?></font>
          </tr>
        </table>

        <table id="exel" border="1" cellspacing="0" class="tengah table table-responsive table-bordered table-stripped">
          <thead>
            <tr style="background:yellow">
              <th width="20px"></th>
              <th style="text-align:center" width="70px" rowspan=2>Kode Barang</th>
              <th style="text-align:center" width="180px" rowspan=2>Nama Barang</th>
              <th width="40px" rowspan="2">Sisa Stok</th>
              <th  colspan=2 style="font-size:10px;">Barang Masuk Terakhir</th>
              <th width="70px" rowspan=2>Terjual Terakhir TGL</th>
              <th width="30px" rowspan=2>Turn Over</th>
              <th  colspan=3>Tanggal Pembelian</th>
              <th colspan=2 style="font-size:10px;">Prediksi Barang Masuk</th>
              <th width="30px" rowspan=2>Rata2 Jual /Bulan</th>
              <th width="70px" rowspan=2>Kategori</th>
              <th rowspan=2 style="font-size:10px;">Ket</th>
            </tr>
            <tr style="background:#ddd">
              <th width="20px">No</th>
              <th width="75px">Tanggal</th>
              <th style="font-size:10px;">QTY</th>
              <th width="70px">PR</th>
              <th width="70px">PO</th>
              <th style="font-size:10px;">QTY</th>
              <th width="70px">Tanggal</th>
              <th style="font-size:10px;">QTY</th>
            </tr>
          </thead>
          <tbody>

            <?php
            $no = 1;
  // query  bm
            $sqlbm = db("select top 200 * from analis.dbo.umur where admin='$id'");
    // menampilkan data bm
            while ($data = aray($sqlbm)) {
              $id=$data['id'];
              $kode=$data['kode'];
              $pr=date('d-m-Y');
              $po=substr($data['tgl_pembelian_po'],0,12);
              $tgl_bm_terakhir=substr($data['tgl_bm_terakhir'],0,11);
              $prediksi_bm_tgl=substr($data['prediksi_bm_tgl'],0,11);
              $so=substr($data['tgl_so'],0,11);

              echo"<tr> 
              <td > $no </td>
              <td>$data[kode]</td>
              <td >$data[nama_barang]</td>

              <td>$data[sisa_stok_qty]</td>
              <td > $tgl_bm_terakhir</td>
              <td> $data[bm_terahir_qty] </td>

              <td >$so</td>
              <td> $data[umur]</td>

              <td> $pr </td>
              <td> $po</td>
              <td> $data[tgl_pembelian_qty]</td>


              <td style='font-size:12px;'>$prediksi_bm_tgl</td>
              <td> $data[prediksi_bm_qty]</td>


              <td> $data[rata2] </td>

              <td> $data[kategori]</td>";
              echo"<td>
              <a href='?p=hapus-umur&id=$id&kode=$kode' class='btn btn-danger btn-xs' alt='Hapus Data'><i class='fa fa-trash-o' ></i></a>
              </td> </tr>";
              $no++;


            }

            ?>
            <tr>
             <td colspan=16 style="border:0px 0px 0px"></td>
           </tr>
           <tr>
             <td style="border:0px 0px 0px"></td>
           </tr>
           <tr>
             <td style="border:0px 0px 0px"></td>
           </tr>
           <tr>
             <td colspan=12 style="border:0px 0px 0px"></td>
             <td colspan=2>HEAD MD</td>
             <td colspan=2>GM</td>
           </tr>
           <tr style="border:0px 0px 0px">
             <td colspan=12 style="border:0px 0px 0px"></td>
             <td colspan=2 rowspan=6></td>
             <td colspan=2 rowspan=6></td>
           </tr>
           <tr>
           </tr>
           <tr>
           </tr>
           <tr>
           </tr>
           <tr>
           </tr>
           <tr>
           </tr>

         </tbody>
       </table>

     </div>
   </div>
 </div>
</body>
</html>




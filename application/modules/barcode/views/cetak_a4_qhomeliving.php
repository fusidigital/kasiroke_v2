<!doctype html>
<html>
<head>
  <title>barcode</title>
  <style>
    body {
      margin: 0;
      padding:0;
      font-family: "Arial";
    }
    .paper{
      width: 200mm;
      height: 295mm;
      padding-top: 2.3mm;
      padding-left: 15mm;
      display: block;
      margin: auto;
      /*border: 1px solid #000; */
    }
    .header{
      height: 21mm;
    }
    .label{
      /* border: 1px solid #000; */
      /* background: #ddd; */
      width: 62.2mm;
      padding-right: 0mm;
      height: 31.1mm;
      float: left;
    }
    .harga {
      font-size: 18px;
      text-align: left;
      font-weight: bold;
      margin-top: .5mm;
    }
    .nama{
      font-size: 10px;
      text-align: left;
      display: inline-block;
      line-height: 1;
    }
    .harga-coret{
      width: 100%;
      font-size: 20px;
      height: 24mm;
      text-align: right;
      font-weight: bold;
      text-decoration: line-through;
    }
    .color{
      width: 100%;
      height: 20mm;
      font-size: 12px;
      text-align: right;
    }
    .container-barcode{
      float: left;
    }
    .container-barcode>img{
      width: 16mm;
    }
    .container-desc{
      width: 44mm;
      float: left;
    }
    .code {
      font-weight:bold;
      font-size: 14px;
      float: left;
      line-height: 1;
      width: 73px;
    }
    .merk{
      float:right;
      font-size: 10px;
      width: calc(100% - 73px);
      text-align: right;
    }
    span.small {
      font-size: 10px;
    }
  </style>
</head>
<body >
  <?php $i=0; foreach ($data as $row) : $i++; 
  if ($i==1) {
    echo "<div class='paper'>";
  }
  ?>
  <div class="label">
    <div class="header"></div>
    <div class="container-barcode">
      <?php         
      echo '<img src="'.site_url('barcode/cetak_qr/'.$row->PdANo).'" />';
      ?>
    </div>
    <div class="container-desc">
      <div class="harga">
        <?php if ($tr->print_harga=="Y") {
          if ($tr->jenis_harga!="Harga Pricelist" && $row->PdHrg!=$row->PdHrgPL) {
            echo $row->PdHrg!=0?"".rupiah($row->PdHrg):"";
          }else{
            echo $row->PdHrgPL!=0?"".rupiah($row->PdHrgPL):""; 
          }    
          echo "<span class='small'> /".$row->PdSat."</span>";              
        } else {
          echo "";
        } ?>
      </div>
      <div class="code">
        <?php echo $row->PdANo ?>
      </div>
      <div class="merk">
        <?php echo $row->MrNm ?>
      </div>
      <div class="nama">
        <?php echo substr($row->PdNm,0,50) ?>
      </div>
    </div>
  </div>
  <?php 
  if ($i % 27 == 0) {
    echo "</div>";
    echo "<div style='page-break-after: always;'></div>";
    echo "<div class='paper'>";
  }
endforeach;
?>
</div>
<script type="text/javascript">
  window.print();
</script>
</body>
</html>
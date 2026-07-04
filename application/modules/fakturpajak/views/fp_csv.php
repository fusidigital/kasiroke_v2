<?php

defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
 <head> 

 </head>
 <body>
   <!-- Export Data --> 
   <a href='<?= base_url() ?>fakturpajak/exportCSV' onclick='exportCsv()'>Export</a><br><br>
<input type="text" name="id_fakturpajak" id="id_fakturpajak" value="<?= $dataCsv->id_fakturpajak ?>">
   <!-- User Records --> 
   <table border='1' style='border-collapse: collapse;'> 
     <thead> 
      <tr> 
       <th>FK</th> 
       <th>KD_JENIS_TRANSAKSI</th> 
       <th>FG_PENGGANTI</th> 
       <th>NOMOR_FAKTUR</th> 
      </tr> 
     </thead> 
     <tbody> 

   <tr>
      
   </tr>

     </tbody> 
    </table>
  </body>
</html>

<script>
    
    function exportCsv(){
        $.ajax({
          url: site+"fakturpajak/exportCsv",
          type: "post",
          data: {'id_fakturpajak':id_fakturpajak}
        }).done(function(data) {
            "OKKK";
        }
    }
</script>

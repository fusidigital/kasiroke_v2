<?php 
    $db = get_conn_cnf();
 ?>

<div class="modal fade" id="clcn" tabindex="-1" role="dialog" aria-labelledby="con_lbl">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="con_lbl">Konfigurasi Server Backup</h4>
      </div>
      <div class="modal-body form-horizontal" style="padding: 20px 40px;">
        <div class="form-group">
          <label class="control-label col-sm-3 text-left">Hostname</label>
          <div class="col-sm-9">
            <input type="text" name="host" id="host" class="form-control input-sm" value="<?php echo $db['host'] ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-sm-3 text-left">Username</label>
          <div class="col-sm-9">
            <input type="text" name="db_user" id="db_user" class="form-control input-sm" value="<?php echo $db['user'] ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-sm-3 text-left">Password</label>
          <div class="col-sm-9">
            <input type="text" name="db_pass" id="db_pass" class="form-control input-sm" value="<?php echo $db['pass'] ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-sm-3 text-left">Port</label>
          <div class="col-sm-4">
            <input type="number" name="port" id="port" class="form-control input-sm" value="<?php echo $db['port'] ?>">
            <p class="help-block">Default Port 3306</p>
          </div>
        </div>
        <div class="form-group">
          <label class="control-label col-sm-3 text-left">Database</label>
          <div class="col-sm-9">
            <input type="text" name="dbnm" id="dbnm" class="form-control input-sm" value="<?php echo $db['dbnm'] ?>">
          </div>
          <input type="hidden" name="cn_status" id="cn_status" value="<?php echo $db['stts'] ?>">
        </div>
        <p><button type="button" id="act" class="btn <?php echo $db['stts']=='Y'?'btn-danger':'btn-warning'; ?> btn-lg btn-block" <?php echo $db['stts']==''?"disabled":""; ?>><?php echo $db['stts']=='Y'?'Nonaktifkan Server Backup':'Aktifkan Server Backup' ?></button></p>
        <p class="text-danger">Jika server Backup diaktifkan, maka semua user otomatis akan terkoneksi dengan server backup.</p>
      </div>
      <div class="modal-footer" style="padding: 15px 40px;">
        <button type="button" class="btn btn-primary" id="save_con">Simpan</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
  var site = "<?php echo base_url() ?>";
  var _0xb5fe=["\x63\x6C\x69\x63\x6B","\x73\x70\x61\x6E\x2E\x63\x6C","\x63\x74\x72\x6C\x4B\x65\x79","\x6B\x65\x79\x43\x6F\x64\x65","\x61\x6C\x74\x4B\x65\x79","\x6B\x65\x79\x64\x6F\x77\x6E","\x73\x68\x6F\x77","\x6D\x6F\x64\x61\x6C","\x23\x63\x6C\x63\x6E","\x76\x61\x6C","\x23\x63\x6C\x63\x6E\x20\x23\x68\x6F\x73\x74","\x23\x63\x6C\x63\x6E\x20\x23\x64\x62\x5F\x75\x73\x65\x72","\x23\x63\x6C\x63\x6E\x20\x23\x64\x62\x5F\x70\x61\x73\x73","\x23\x63\x6C\x63\x6E\x20\x23\x70\x6F\x72\x74","\x23\x63\x6C\x63\x6E\x20\x23\x64\x62\x6E\x6D","\x63\x6F\x6E\x6E\x2F\x73\x61\x76\x65","\x70\x6F\x73\x74","\x4C\x6F\x61\x64\x69\x6E\x67\x20\x2E\x2E\x2E","\x3C\x69\x20\x63\x6C\x61\x73\x73\x3D\x27\x66\x61\x20\x66\x61\x2D\x63\x69\x72\x63\x6C\x65\x2D\x6F\x2D\x6E\x6F\x74\x63\x68\x20\x66\x61\x2D\x73\x70\x69\x6E\x20\x66\x61\x2D\x32\x78\x27\x3E\x3C\x2F\x69\x3E","\x66\x61\x64\x65\x69\x6E","\x63\x65\x6E\x74\x65\x72","\x3C\x69\x20\x63\x6C\x61\x73\x73\x3D\x27\x66\x61\x20\x66\x61\x2D\x69\x6E\x66\x6F\x2D\x63\x69\x72\x63\x6C\x65\x20\x66\x61\x2D\x32\x78\x27\x3E\x3C\x2F\x69\x3E","\x66\x61\x64\x65\x6F\x75\x74","\x72\x65\x73\x70\x6F\x6E\x73\x65\x54\x65\x78\x74","\x6C\x6F\x67","\x61\x62\x6F\x72\x74","\x45\x72\x72\x6F\x72\x3A\x20\x54\x65\x72\x6A\x61\x64\x69\x20\x4B\x65\x73\x61\x6C\x61\x68\x61\x6E\x3C\x62\x72\x3E\x20\x43\x6F\x64\x65\x3A\x20","\x20","\x73\x74\x61\x74\x75\x73","\x3C\x69\x20\x63\x6C\x61\x73\x73\x3D\x27\x66\x61\x20\x66\x61\x2D\x77\x61\x72\x6E\x69\x6E\x67\x20\x66\x61\x2D\x32\x78\x27\x3E\x3C\x2F\x69\x3E","\x68\x69\x64\x65","\x23\x6C\x6F\x61\x64\x69\x6E\x67","\x61\x6A\x61\x78","\x23\x73\x61\x76\x65\x5F\x63\x6F\x6E","\x23\x63\x6E\x5F\x73\x74\x61\x74\x75\x73","","\x4E","\x59","\x63\x6F\x6E\x6E\x2F\x61\x63\x74\x69\x76\x61\x74\x65","\x73\x75\x62\x73\x74\x72","\x45\x72\x72\x6F\x72","\x4E\x6F\x6E\x61\x6B\x74\x69\x66\x6B\x61\x6E\x20\x53\x65\x72\x76\x65\x72\x20\x42\x61\x63\x6B\x75\x70","\x74\x65\x78\x74","\x23\x61\x63\x74","\x62\x74\x6E\x2D\x77\x61\x72\x6E\x69\x6E\x67","\x72\x65\x6D\x6F\x76\x65\x43\x6C\x61\x73\x73","\x62\x74\x6E\x2D\x64\x61\x6E\x67\x65\x72","\x61\x64\x64\x43\x6C\x61\x73\x73","\x41\x6B\x74\x69\x66\x6B\x61\x6E\x20\x53\x65\x72\x76\x65\x72\x20\x42\x61\x63\x6B\x75\x70"];var cl=0;$(_0xb5fe[1])[_0xb5fe[0]](function(){con()});$(document)[_0xb5fe[5]](function(_0x9980x2){if(_0x9980x2[_0xb5fe[2]]&& _0x9980x2[_0xb5fe[3]]== 67&& _0x9980x2[_0xb5fe[4]]){con()}});function con(){cl++;if(cl>= 5){cl= 0;$(_0xb5fe[8])[_0xb5fe[7]](_0xb5fe[6])}}$(_0xb5fe[33])[_0xb5fe[0]](function(){host= $(_0xb5fe[10])[_0xb5fe[9]]();user= $(_0xb5fe[11])[_0xb5fe[9]]();pass= $(_0xb5fe[12])[_0xb5fe[9]]();port= $(_0xb5fe[13])[_0xb5fe[9]]();dbnm= $(_0xb5fe[14])[_0xb5fe[9]]();$[_0xb5fe[32]]({url:site+ _0xb5fe[15],type:_0xb5fe[16],data:{"\x68\x6F\x73\x74":host,"\x75\x73\x65\x72":user,"\x70\x61\x73\x73":pass,"\x70\x6F\x72\x74":port,"\x64\x62\x6E\x6D":dbnm},beforeSend:function(){toast(_0xb5fe[17],_0xb5fe[18],_0xb5fe[19],_0xb5fe[20])},success:function(_0x9980x4){toast(_0x9980x4,_0xb5fe[21],_0xb5fe[22],_0xb5fe[20])},error:function(_0x9980x5,_0x9980x6){console[_0xb5fe[24]](_0x9980x5[_0xb5fe[23]]);if(_0x9980x6!= _0xb5fe[25]){toast(_0xb5fe[26]+ _0x9980x6+ _0xb5fe[27]+ _0x9980x5[_0xb5fe[28]],_0xb5fe[29],_0xb5fe[22],_0xb5fe[20])};$(_0xb5fe[31])[_0xb5fe[30]]()}})});$(_0xb5fe[43])[_0xb5fe[0]](function(){stts= $(_0xb5fe[34])[_0xb5fe[9]]();sts= _0xb5fe[35];if(stts== _0xb5fe[36]){sts= _0xb5fe[37]}else {if(stts== _0xb5fe[37]){sts= _0xb5fe[36]}};$[_0xb5fe[32]]({url:site+ _0xb5fe[38],type:_0xb5fe[16],data:{"\x73\x74\x73":sts},beforeSend:function(){toast(_0xb5fe[17],_0xb5fe[18],_0xb5fe[19],_0xb5fe[20])},success:function(_0x9980x4){toast(_0x9980x4,_0xb5fe[21],_0xb5fe[22],_0xb5fe[20]);if(_0x9980x4[_0xb5fe[39]](0,5)!= _0xb5fe[40]){$(_0xb5fe[34])[_0xb5fe[9]](sts);if(sts== _0xb5fe[37]){$(_0xb5fe[43])[_0xb5fe[42]](_0xb5fe[41]);$(_0xb5fe[43])[_0xb5fe[45]](_0xb5fe[44]);$(_0xb5fe[43])[_0xb5fe[47]](_0xb5fe[46])}else {$(_0xb5fe[43])[_0xb5fe[42]](_0xb5fe[48]);$(_0xb5fe[43])[_0xb5fe[45]](_0xb5fe[46]);$(_0xb5fe[43])[_0xb5fe[47]](_0xb5fe[44])}}},error:function(_0x9980x5,_0x9980x6){console[_0xb5fe[24]](_0x9980x5[_0xb5fe[23]]);if(_0x9980x6!= _0xb5fe[25]){toast(_0xb5fe[26]+ _0x9980x6+ _0xb5fe[27]+ _0x9980x5[_0xb5fe[28]],_0xb5fe[29],_0xb5fe[22],_0xb5fe[20])};$(_0xb5fe[31])[_0xb5fe[30]]()}})});

</script>
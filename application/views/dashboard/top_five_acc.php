<style>
  .list-group-item, .panel-heading {
    padding: 5px 7px;
  }
  .list-group-item {
    font-size: 11px;
  }
  .panel-title {
    font-size: 13px;
  }
  .bdg-det {
    margin-top: 0px;
    display: none;
  }
  .badge {
    font-size: 10px;
  }
  .spinn {
    position: absolute;
    top: 55%;
    left: 50%;
    margin: -25px 0 0 -25px;
  }
  .notbadge {
    float: right;
  }
  .panelacc {
    margin-bottom: 5px;
  }
</style>
<div class="box box-default" style="margin-top: 15px;">
  <div class="box-body" style="padding: 20px;">
    <div class="row" style="margin: -20px 10px 0;">
      <div class="col-md-6" style="">
        <h3 style="font-size: 22px"><?=$header?></h3>
      </div>
      <div class="col-md-6" style="text-align: right; display: none;">
        <h3>
          <button id="btr-<?=$akses?>" class="btn btn-home-refresh" onclick="refresh('<?=$akses?>', true)" title="Refresh"><i class="fa fa-fw fa-refresh"></i></button>
        </h3>
      </div>
    </div>
    <div class="row" style="margin: 5px;">
      <div class="col-md-4">
        <div class="col-sm-12">
          <div class="panel panelacc panel-info">
            <div class="panel-heading">
              <font id="pt-0-<?=$akses?>" class="panel-title">Memuat judul..</font>
              <a id="det-1-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
            </div>
            <div id="data-1-<?=$akses?>" class="list-group" style="height: 294px"></div>
          </div>
        </div>
        <div class="col-sm-12">
          <div class="panel panelacc panel-primary">
            <div class="panel-heading">
              <font id="pt-9-<?=$akses?>" class="panel-title">Memuat judul..</font>
              <a id="det-10-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
            </div>
            <div id="data-10-<?=$akses?>" class="list-group" style="height: 294px"></div>
          </div>
        </div>
        <div class="col-sm-12">
          <div class="panel panelacc panel-info">
            <div class="panel-heading">
              <font id="pt-10-<?=$akses?>" class="panel-title">Memuat judul..</font>
              <a id="det-11-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
            </div>
            <div id="data-11-<?=$akses?>" class="list-group" style="height: 294px"></div>
          </div>
        </div>
      </div>  
      <div class="col-md-4">
        <div class="panel panelacc panel-danger">
          <div class="panel-heading">
            <font id="pt-1-<?=$akses?>" class="panel-title">Memuat judul..</font>
            <a id="det-2-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
          </div>
          <div id="data-2-<?=$akses?>" class="list-group" style="height: 129px"></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="panel panelacc panel-warning">
          <div class="panel-heading">
            <font id="pt-2-<?=$akses?>" class="panel-title">Memuat judul..</font>
            <a id="det-3-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
          </div>
          <div id="data-3-<?=$akses?>" class="list-group" style="height: 129px"></div>
        </div>
      </div>                
      <div class="col-md-4">
        <div class="panel panelacc panel-success">
          <div class="panel-heading">
            <font id="pt-3-<?=$akses?>" class="panel-title">Memuat judul..</font>
            <a id="det-4-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
          </div>
          <div id="data-4-<?=$akses?>" class="list-group" style="height: 129px"></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="panel panelacc panel-info">
          <div class="panel-heading">
            <font id="pt-4-<?=$akses?>" class="panel-title">Memuat judul..</font>
            <a id="det-5-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
          </div>
          <div id="data-5-<?=$akses?>" class="list-group" style="height: 129px"></div>
        </div>
      </div>              
      <div class="col-md-4">
        <div class="panel panelacc panel-danger">
          <div class="panel-heading">
            <font id="pt-5-<?=$akses?>" class="panel-title">Memuat judul..</font>
            <a id="det-6-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
          </div>
          <div id="data-6-<?=$akses?>" class="list-group" style="height: 129px"></div>
        </div>
      </div>              
      <div class="col-md-4">
        <div class="panel panelacc panel-warning">
          <div class="panel-heading">
            <font id="pt-6-<?=$akses?>" class="panel-title">Memuat judul..</font>
            <a id="det-7-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
          </div>
          <div id="data-7-<?=$akses?>" class="list-group" style="height: 129px"></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="panel panelacc panel-success">
          <div class="panel-heading">
            <font id="pt-7-<?=$akses?>" class="panel-title">Memuat judul..</font>
            <a id="det-8-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
          </div>
          <div id="data-8-<?=$akses?>" class="list-group" style="height: 129px"></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="panel panelacc panel-info">
          <div class="panel-heading">
            <font id="pt-8-<?=$akses?>" class="panel-title">Memuat judul..</font>
            <a id="det-9-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
          </div>
          <div id="data-9-<?=$akses?>" class="list-group" style="height: 129px"></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="panel panelacc panel-warning">
          <div class="panel-heading">
            <font id="pt-11-<?=$akses?>" class="panel-title">Memuat judul..</font>
            <a id="det-12-<?=$akses?>" class="bdg-det" target="_blank"><span class="badge">DETAIL</span></a>
          </div>
          <div id="data-12-<?=$akses?>" class="list-group" style="height: 129px"></div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  $(function() {
    get_tf_acc('title', '<?=$akses?>')
    <?php for ($i=1; $i < 13; $i++) { 
      if(cek_akses('db'.$akses.$i)) {
        echo "get_tf_acc('$i', '$akses');";
      } else {
        echo "get_tf_acc('$i', '$akses', true);";
      }
    } ?>
  })
  async function get_tf_acc(tipe, akses, e=false) {
    if(e) { 
      setTimeout(function() { 
        $('#data-'+tipe+'-'+akses).html('') 
        $('#det-'+tipe+'-'+akses).remove()
      }, 800)
    } else {
      var result = await ajaxx('get_top_five', {kode: akses, type: tipe})
      var r = JSON.parse(result)
      switch(tipe) {
        case 'title':
        d = r[1]
        r = r[0]
        for (i = 0; i < 12; i++) {
          $('#pt-'+i+'-'+akses).html(r[i])
          if(d[i]=='') {
            $('#det-'+(i+1)+'-'+akses).remove()
          } else {
            $('#det-'+(i+1)+'-'+akses).attr('href', d[i])
          }
        }
        break
        default:
        var i
        if(r.length>1) {
          $('#det-'+tipe+'-'+akses).show()
          $('#data-'+tipe+'-'+akses).attr('stylex', $('#data-'+tipe+'-'+akses).attr('style'))
          $('#data-'+tipe+'-'+akses).removeAttr('style')
          $('#data-'+tipe+'-'+akses).html('')
        } else {
          $('#data-'+tipe+'-'+akses).html('<font class="spinn" style="left: 45%">Belum ada data</font>')
        }
        for (i = 0; i < r.length; i++) {
          if(tipe=='1' && r[i]['a']=='[placeholder_f1]') {
            $('#data-'+tipe+'-'+akses).append('<font class="list-group-item" id="ft-furn">FURNITURE 1 <input type="text" id="furninp" \
              onkeypress="javascript: if(event.keyCode==13) dashTable(this);" class="notbadge currency text-right" /></font>')
            currency()
          } else {
            var bdg = r[i]['bdg']==0 ? "not" : ""
            $('#data-'+tipe+'-'+akses).append('<font class="list-group-item">'+r[i]['a']+' <span class="'+bdg+'badge">'+r[i]['b']+'</span></font>')
          }
        }
        break
      }
    }
  }
  async function dashTable(t) {
    // console.log($(t).val())
    var d = {
      teks: 'FURNITURE 1',
      rp: $('#furninp').val()
    }
    var result = await ajaxx('dash_table', d)
    var r = JSON.parse(result)
    // console.log(r)
    if(r['status']=='1') {
      $('#furninp').remove()
      $('#ft-furn').append('<span class="badge">Rp '+d['rp']+'</span>')
    } else {
      showMsg('peringatan', 'Gagal menginput data, silahkan coba kembali')
    }
  }
  function currency() {
    $('input.currency').bind("keyup change",function (){
      rpp = parseFloat($(this).val().replace(/[^0-9-.]/g,''));
      rpp = isNaN(rpp)?0:rpp;
      b = $(this).val();
      if (b.substr(b.length - 1)!=".") {
        if ((rpp % 1)<0) {
          $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 2}));
        } else {
          if (b.substr(b.length - 2)!=".0") {
            $(this).val(rpp.toLocaleString(locale, {minimumFractionDigits: 0}));
          }
        }
      }
    });
  }
</script>
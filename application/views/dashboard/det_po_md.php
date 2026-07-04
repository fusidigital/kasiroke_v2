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
</style>

<div class="box box-default" style="margin-top: -1px;">
  <div class="box-body" style="padding: 20px;">
    <div class="row" style="margin: -20px 10px 0;">
      
      <div class="col-md-6" style="text-align: right; display: none;">
        <h3>
          
        </h3>
      </div>
    </div>
    <div class="row" style="margin: 5px;">
      
      <div class="col-md-12">
        <div class="row" style="margin: 0 5px;">
        <?php if(cek_akses('rppendfive')){?>
          <div class="col-md-4">
            <div class="panel panel">
              <div class="panel-heading" style="background-color:#d2d6de">
                <font id="pt-3-" class="panel-title">RP Masih Pending</font>
                <a  class="bdg-det" style="margin-top: 2px; display: inline;" target="_blank" href="rp#rpp"><span class="badge">DETAIL</span></a>
              </div>
              <table class="table" id="data_rp_msh_pending">
              </table>
            </div>
          </div>
           <?php } ?>
          <?php if(cek_akses('rptpendfiv')){?>
          <div class="col-md-4">
            <div class="panel panel">
              <div class="panel-heading" style="background-color:#d2d6de">
                <font id="pt-3-" class="panel-title">RP . Masih Pending</font>
                <a  class="bdg-det" style="margin-top: 2px; display: inline;" target="_blank" href="rpkonsi#rppt"><span class="badge">DETAIL</span></a>
              </div>
              <table class="table" id="data_rp_msh_pending_konsy">
              </table>
            </div>
          </div>
          <?php } ?>
           <?php if(cek_akses('poblengkap')){?>
          <div class="col-md-4">
            <div class="panel panel">
              <div class="panel-heading" style="background-color:#00a65a">
                <font id="pt-4-" class="panel-title">PO Belum Lengkap</font>
                <a  class="bdg-det" style="margin-top: 2px; display: inline;" target="_blank" href="po#bl"><span class="badge">DETAIL</span></a>
              </div>
              <table class="table" id="tbl_po_blm_lengkap">
              </table>
            </div>
          </div>
          <?php } ?>
                        
        </div>
        
        <div class="row" style="margin: 0 5px;">
         <?php if(cek_akses('potblengka')){?>
          <div class="col-md-4">
            <div class="panel panel">
              <div class="panel-heading" style="background-color:#00a65a">
                <font id="pt-4-" class="panel-title">PO . Belum Lengkap</font>
                <a  class="bdg-det" style="margin-top: 2px; display: inline;" target="_blank" href="potitik#bl"><span class="badge">DETAIL</span></a>
              </div>
              <table class="table" id="tbl_po_blm_lengkap_konsy">
              </table>
            </div>
          </div>
          <?php } ?>
          
        <?php if(cek_akses('pomngaprv')){?>
          <div class="col-md-4">
            <div class="panel panel">
              <div class="panel-heading" style="background-color:#F8CBAD">
                <font id="pt-3-" class="panel-title">PO Menunggu Approve Direktur <span class="badge badge-info"><div id="poapvdir"></div></span> </font>
                <a  class="bdg-det" style="margin-top: 2px; display: inline;" target="_blank" href="po#exc"><span class="badge">DETAIL</span></a>
              </div>
              <table class="table" id="po_exc_apv">
            </table>
            </div>
          </div>
          <?php } ?>
          <?php if(cek_akses('potmngaprv')){?>
          <div class="col-md-4">
            <div class="panel panel">
              <div class="panel-heading" style="background-color:#F8CBAD">
                <font id="pt-3-" class="panel-title">PO . Menunggu Approve Direktur <span class="badge badge-info"><div id="potapvdir"></div></span></font>
               <a  class="bdg-det" style="margin-top: 2px; display: inline;" target="_blank" href="potitik#exc"><span class="badge">DETAIL</span></a>
              </div>
              <table class="table" id="po_konsy_exc_apv">
                
            </table>
            </div>
          </div>
           <?php } ?>
           

         
          
                        
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  $(document).ready(function(){
    five_po_belum_lengkap_konsi();
    five_po_belum_lengkap();
    five_po_apv();
    five_po_konsy_apv();
    five_rp_pending();
    five_rp_pending_konsy();
    five_data_performa();
    total_data_all_dash();
  })
  function five_po_belum_lengkap_konsi(){
     $.ajax({

      url: site+"po/five_po_konsi",

      type: "get"

    })

    .done(function (data){
      $('#tbl_po_blm_lengkap_konsy').html(data);

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+ textStatus, errorThrown);

      console.log(jqXHR);

    });

  }

  function five_po_belum_lengkap(){
     $.ajax({

      url: site+"po/five_po",

      type: "get"

    })

    .done(function (data){
      $('#tbl_po_blm_lengkap').html(data);

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+ textStatus, errorThrown);

      console.log(jqXHR);

    });

  }

  function five_po_apv(){
     $.ajax({

      url: site+"po/five_apv_po",

      type: "get"

    })

    .done(function (data){
      $('#po_exc_apv').html(data);

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+ textStatus, errorThrown);

      console.log(jqXHR);

    });

  }

  function five_po_konsy_apv(){
     $.ajax({

      url: site+"po/five_apv_po_konsy",

      type: "get"

    })

    .done(function (data){
      $('#po_konsy_exc_apv').html(data);

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+ textStatus, errorThrown);

      console.log(jqXHR);

    });

  }

  

  function five_rp_pending(){
     $.ajax({

      url: site+"po/five_data_rp_pending",

      type: "get"

    })

    .done(function (data){
      $('#data_rp_msh_pending').html(data);

    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+ textStatus, errorThrown);

      console.log(jqXHR);

    });

  }

  
  function five_rp_pending_konsy(){
     $.ajax({

      url: site+"po/five_data_rp_konsy_pending",

      type: "get"

    })

    .done(function (data){
      $('#data_rp_msh_pending_konsy').html(data);
    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+ textStatus, errorThrown);

      console.log(jqXHR);

    });

  }

  

  function five_data_performa(){
     $.ajax({

      url: site+"po/five_data_performa",

      type: "get"

    })

    .done(function (data){
      $('#data_performa').html(data);
    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+ textStatus, errorThrown);

      console.log(jqXHR);

    });

  }

  function total_data_all_dash(){
    $.ajax({

      url: site+"po/total_data_all_dash",

      type: "get",

      dataType : 'json',

    })

    .done(function (data){
      $('#poapvdir').text('Total : '+data.poapvdir);
      $('#potapvdir').text('Total : '+data.potapvdir);
      
    })

    .fail(function (jqXHR, textStatus, errorThrown){

      console.error("The following error occurred: "+ textStatus, errorThrown);

      console.log(jqXHR);

    });

  }

</script>

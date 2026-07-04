<link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/plugins/toastr/toastr.min.css">
<style type="text/css">
  .toast {
    opacity: .9 !important;
  }
</style>
<script src="<?= base_url() ?>assets/plugins/toastr/toastr.min.js"></script>
<script type="text/javascript">
  function toast(msg = "Test Toast", title="", type = 'info',  onclick = null, position="top-right") {
    toastr.options = {
      "closeButton": true,
      "debug": false,
      "newestOnTop": true,
      "progressBar": false,
      "positionClass": "toast-"+position,
      "preventDuplicates": false,
      "showDuration": "300",
      "hideDuration": "1000",
      "timeOut": "5000",
      "extendedTimeOut": "1000",
      "showEasing": "swing",
      "hideEasing": "linear",
      "showMethod": "fadeIn",
      "hideMethod": "fadeOut"
    }

    toastr.options.onclick = onclick;
    toastr[type](msg,title);
  }

  <?php if (getconfig('ntf_sys')=='Y'): ?>
  var i = 0;
  function cek_notif() {
    $.ajax({
        url: site+"notifikasi/cek_notif",
        type: "post",
        dataType: "json"
      })
    .done(function (data){
      if (data.length>0) {
        notif(data);
      }
    })
    .fail(function (jqXHR, textStatus, errorThrown){
      console.error("The following error occurred: "+textStatus, errorThrown);
      console.log(jqXHR.responseText);
    });
  }

  function notif(data) {
    setTimeout(function(){
      if (data[i].pesan!='') {
        url = data[i].url;
        toast(data[i].pesan,'','warning', function() {
          window.open(url, '_blank');
        });
      }
      i++;
      if (i<data.length) {
        notif(data);
      }
    }, i*6000);
  }

  cek_notif();
  <?php endif ?>
</script>

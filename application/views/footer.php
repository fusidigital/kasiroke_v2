<script type="text/javascript">    
    $(document).ready(function($) {
      $(".tr-click").dblclick(function() {
        window.location = $(this).data("href");
      });
    });

    $('.table-responsive').on('show.bs.dropdown', function () {
      $('.table-responsive').css( "overflow", "inherit" );
    });

    $('.table-responsive').on('hide.bs.dropdown', function () {
      $('.table-responsive').css( "overflow", "auto" );
    });
  </script>
  <footer class="main-footer">
    <div class="container">
      <div class="pull-right hidden-xs">
        
      </div>
      <p><span id="deviceid" style="display: none;"></span></p>
    </div>
  </footer>
</div>
<?php $this->load->view('notif'); ?>
</body>
</html>



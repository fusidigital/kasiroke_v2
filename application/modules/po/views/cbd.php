<form method="POST" action="<?php echo site_url('cbd/create_action') ?>" enctype="multipart/form-data">
  <div class="box box-primary">
    <div class="box-header with-border" style="background: #f9f9f9; box-shadow: 0px 3px 9px -5px #000;">
      <h3 class="box-title">Form Cash Before Delivery (CBD)</h3>
    </div>

    <div class="box-body form-horizontal">
      <!-- Nomor PO -->
      <div class="form-group">
        <label class="col-sm-2 control-label">Nomor PO</label>
        <div class="col-sm-6">
          <select name="PO_No" id="PO_No" class="form-control select2" required>
            <option value="">-- Pilih Nomor PO --</option>
            <?php foreach($list_po as $po): ?>
              <option value="<?= $po->POANo ?>"><?= $po->POANo ?> - <?= $po->SupplierName ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <!-- Nama Supplier -->
      <div class="form-group">
        <label class="col-sm-2 control-label">Supplier</label>
        <div class="col-sm-6">
          <input type="text" name="SupplierNm" id="SupplierNm" class="form-control" readonly>
        </div>
      </div>

      <!-- Tanggal Bayar -->
      <div class="form-group">
        <label class="col-sm-2 control-label">Tanggal Bayar</label>
        <div class="col-sm-3">
          <input type="date" name="PaymentDate" id="PaymentDate" class="form-control" required>
        </div>
      </div>

      <!-- Total PO -->
      <div class="form-group">
        <label class="col-sm-2 control-label">Total PO</label>
        <div class="col-sm-4">
          <input type="text" id="TotalAmount" class="form-control" readonly>
        </div>
      </div>

      <!-- Sisa Tagihan -->
      <div class="form-group">
        <label class="col-sm-2 control-label">Sisa Tagihan</label>
        <div class="col-sm-4">
          <input type="text" id="RemainingAmount" class="form-control" readonly>
        </div>
      </div>

      <!-- Jumlah Bayar -->
      <div class="form-group">
        <label class="col-sm-2 control-label">Jumlah Bayar</label>
        <div class="col-sm-4">
          <input type="number" name="PaymentAmount" id="PaymentAmount" class="form-control" placeholder="0" required>
          <small class="text-danger" id="validationMsg" style="display:none;">
            Jumlah bayar tidak boleh lebih besar dari sisa tagihan!
          </small>
        </div>
      </div>

      <!-- Metode Pembayaran -->
      <div class="form-group">
        <label class="col-sm-2 control-label">Metode</label>
        <div class="col-sm-4">
          <select name="PaymentMethod" id="PaymentMethod" class="form-control" required>
            <option value="Transfer">Transfer Bank</option>
            <option value="Cash">Cash</option>
          </select>
        </div>
      </div>

      <!-- Bukti Transfer -->
      <div class="form-group">
        <label class="col-sm-2 control-label">Bukti Transfer</label>
        <div class="col-sm-6">
          <input type="file" name="PaymentProof" id="PaymentProof" class="form-control">
        </div>
      </div>

      <!-- Catatan -->
      <div class="form-group">
        <label class="col-sm-2 control-label">Catatan</label>
        <div class="col-sm-6">
          <textarea name="Note" id="Note" class="form-control" rows="3"></textarea>
        </div>
      </div>
    </div>

    <div class="box-footer">
      <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
      <a href="<?php echo site_url('cbd') ?>" class="btn btn-default">Batal</a>
    </div>
  </div>
</form>

<script>
$(document).ready(function(){
  // Saat ganti nomor PO
  $("#PO_No").change(function(){
    let POANo = $(this).val();

    if(POANo !== ""){
      $.ajax({
        url: "<?php echo site_url('po/get_po_detail'); ?>",
        type: "POST",
        data: { PO_No: POANo },
        dataType: "json",
        success: function(response){
          if(response.status){
            $("#SupplierNm").val(response.data.supplier_name);
            $("#TotalAmount").val(response.data.total_amount);
            $("#RemainingAmount").val(response.data.remaining_amount);
            $("#PaymentAmount").val(response.data.remaining_amount); // default isi sisa
          } else {
            alert("Data PO tidak ditemukan!");
            $("#SupplierNm, #TotalAmount, #RemainingAmount, #PaymentAmount").val("");
          }
        },
        error: function(){
          alert("Gagal mengambil data PO!");
        }
      });
    } else {
      $("#SupplierNm, #TotalAmount, #RemainingAmount, #PaymentAmount").val("");
    }
  });

  // Validasi jumlah bayar (parsial diperbolehkan)
  $("#PaymentAmount").on("input", function(){
    let bayar = parseFloat($(this).val());
    let sisa  = parseFloat($("#RemainingAmount").val());

    if(bayar > sisa){
      $("#validationMsg").show();
      $(this).val(sisa); // auto set ke max
    } else {
      $("#validationMsg").hide();
    }
  });
});
</script>

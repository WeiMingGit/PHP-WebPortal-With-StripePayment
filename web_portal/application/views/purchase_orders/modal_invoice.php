<div class="modal fade" id="invoiceModal" tabindex="-1" aria-labelledby="invoiceModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="invoiceModalLabel"><i class="bi bi-receipt"></i> Purchase Invoice Summary</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <p><strong>Purchase Invoice No:</strong> <span id="modal-po-number"></span></p>
          <p><strong>Address:</strong> <span id="modal-address"></span></p>
          <p><strong>Remarks:</strong> <span id="modal-remarks"></span></p>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-striped" id="modal-items-table">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Product Code</th>
                <th>Product Name</th>
                <th>Description</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Price</th>
                <th class="text-end">Sub Total</th>
              </tr>
            </thead>
            <tbody>
            </tbody>
            <tfoot>
              <tr>
                <th colspan="6" class="text-end">Grand Total</th>
                <th class="text-end" id="modal-grand-total">$0.00</th>
              </tr>
            </tfoot>
          </table>
        </div>

        <div class="text-end mt-3">
          <small class="text-muted">Total Items: <strong id="modal-items-count">0</strong></small>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="bi bi-x-circle"></i> Close
        </button>
        <button type="button" class="btn btn-primary" data-po-id="" id="payNowBtn">
          <i class="bi bi-credit-card"></i> Pay Now
        </button>
      </div>
    </div>
  </div>
</div>

<script>
$('#payNowBtn').click(function() {
    let poId = $('#modal-po-number').data('po-id');

    $('#confirmPaymentBtn').data('po-id', poId);

    $('#paymentModal').modal('show');
});
</script>

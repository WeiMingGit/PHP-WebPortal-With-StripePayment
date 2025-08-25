<div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="receiptModalLabel">
          <i class="bi bi-receipt"></i> Payment Receipt
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><strong>Purchase Invoice No:</strong> <span id="receipt-po-number"></span></p>
        <p><strong>Amount Paid:</strong> $<span id="receipt-amount"></span></p>
        <p><strong>Currency:</strong> <span id="receipt-currency"></span></p>
        <p><strong>Payment Status:</strong> <span id="receipt-status"></span></p>
        <p><strong>Payment Method:</strong> <span id="receipt-card-brand"></span></p>
        <p><strong>Card Last 4 Digits:</strong> <span id="receipt-card-last4"></span></p>
        <a id="receipt-url" href="#" target="_blank" class="btn btn-outline-primary w-100 d-none">
            View Official Stripe Receipt
        </a>
      </div>
    </div>
  </div>
</div>

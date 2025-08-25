<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="paymentModalLabel"><i class="bi bi-credit-card"></i> Make Payment</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="card-element"></div>
        <div id="card-errors" class="text-danger mt-2" role="alert"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success" id="confirmPaymentBtn">Pay Now</button>
      </div>
    </div>
  </div>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
var stripe = Stripe('<?= $this->config->item("stripe_publishable_key") ?>');
var elements = stripe.elements();
var card;

$('#paymentModal').on('shown.bs.modal', function() {
    if(!card) {
        card = elements.create('card');
        card.mount('#card-element');

        card.on('change', function(event) {
            $('#card-errors').text(event.error ? event.error.message : '');
        });
    }
});

$('#payNowBtn').click(function() {
    var poId = $('#modal-po-number').data('po-id');
    $('#confirmPaymentBtn').data('po-id', poId);

    var paymentModalEl = document.getElementById('paymentModal');
    var paymentModal = new bootstrap.Modal(paymentModalEl);
    paymentModal.show();
});

$('#confirmPaymentBtn').click(function() {
    var poId = $(this).data('po-id');

    $.ajax({
        url: '<?= base_url("stripe/create_payment_intent") ?>',
        method: 'POST',
        data: { po_id: poId },
        dataType: 'json',
        success: function(response) {
            if(response.client_secret) {
                stripe.confirmCardPayment(response.client_secret, {
                    payment_method: { card: card }
                }).then(function(result) {

                    let successModalHtml = `
                        <div class="modal fade" id="paymentSuccessModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                            <div class="modal-header bg-success text-white">
                                <h5 class="modal-title">Payment Successful</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p>Your payment has been successfully processed.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-success" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </div>
                        </div>
                    `;

                    $('body').append(successModalHtml);
                    let successModalEl = document.getElementById('paymentSuccessModal');
                    let successModal = new bootstrap.Modal(successModalEl);
                    successModal.show();

                    successModalEl.addEventListener('hidden.bs.modal', function () {
                        window.location.href = '<?= base_url("purchase_orders") ?>';
                    });
                });
            } else {
                alert('Failed to create payment.');
            }
        },
        error: function(xhr) {
            console.error(xhr.responseText);
            alert('Something went wrong while creating payment.');
        }
    });
});
</script>

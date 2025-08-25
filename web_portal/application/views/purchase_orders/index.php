<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Purchase Orders</h3>
    <a href="<?= base_url('purchase_orders/add') ?>" class="btn btn-primary">Create Purchase Order</a>
</div>

<?php if($this->session->flashdata('success')): ?>
    <div id="success-alert" class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<table id="purchaseOrdersTable" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>Purchase Invoice No</th>
            <th>Address</th>
            <th>No Of Items</th>
            <th>Created By?</th>
            <th>Grand Total</th>
            <th>Payment Status</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($purchase_orders as $purchase_order): ?>
        <tr>
            <td><?= $purchase_order->code ?></td>
            <td><?= $purchase_order->address ?></td>
            <td><?= $purchase_order->no_of_items ?></td>
            <td><?= $purchase_order->user ?></td>
            <td><?= $purchase_order->grand_total ?></td>
            <td><?= $purchase_order->payment_status ?></td>
            <td><?= $purchase_order->created_at ?></td>
            <td class="d-flex justify-content-around">
                <div class="text-center">
                    <a class="btn btn-sm btn-primary" title="View Invoice" onclick="showInvoice(<?= $purchase_order->id ?>)">
                        <i class="bi bi-file-earmark-text-fill"></i>
                    </a>
                    <div style="font-size: 0.75rem;">Invoice</div>
                </div>

                <?php if($purchase_order->payment_status !== 'Not Paid'): ?>
                <div class="text-center">
                    <a class="btn btn-sm btn-success" title="View Receipt" onclick="showReceipt(<?= $purchase_order->id ?>)">
                        <i class="bi bi-receipt"></i>
                    </a>
                    <div style="font-size: 0.75rem;">Receipt</div>
                </div>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


<script>
$(document).ready(function() {
    $('#purchaseOrdersTable').DataTable({
        "pageLength": 10,
        "lengthMenu": [5, 10, 20, 50],
        "order": [[0, "asc"]],
        "searching": true
    });

    setTimeout(function() {
        let alertBox = document.getElementById('success-alert');
        if (alertBox) {
            alertBox.style.transition = "opacity 0.5s ease";
            alertBox.style.opacity = "0";
            setTimeout(() => alertBox.remove(), 500);
        }
    }, 3000);
});

function showInvoice(po_id) {
    $.ajax({
        url: '<?= base_url("purchase_orders/get_summary_ajax") ?>/' + po_id,
        method: 'GET',
        dataType: 'json',
        success: function(po_summary) {
            $('#modal-po-number').text(po_summary.code).data('po-id', po_id);
            $('#modal-address').text(po_summary.address);
            $('#modal-remarks').text(po_summary.remarks || 'NA');
            $('#modal-items-count').text(po_summary.no_of_items);
            $('#modal-grand-total').text('$' + parseFloat(po_summary.grand_total).toFixed(2));
            if (po_summary.payment_status === 'Paid') {
                $('#payNowBtn').hide();
            } else {
                $('#payNowBtn').show();
            }

            let tbody = $('#modal-items-table tbody');
            tbody.empty();
            if (po_summary.items && po_summary.items.length) {
                po_summary.items.forEach(function(item, index){
                    tbody.append(`
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.product_code}</td>
                            <td>${item.product_name}</td>
                            <td>${item.description || '-'}</td>
                            <td class="text-end">${item.qty}</td>
                            <td class="text-end">$${parseFloat(item.price).toFixed(2)}</td>
                            <td class="text-end">$${parseFloat(item.sub_total).toFixed(2)}</td>
                        </tr>
                    `);
                });
            } else {
                tbody.append('<tr><td colspan="7" class="text-center">No items found</td></tr>');
            }

            var invoiceModal = new bootstrap.Modal(document.getElementById('invoiceModal'));
            invoiceModal.show();
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText);
            alert('Failed to fetch invoice details.');
        }
    });
}

function showReceipt(po_id) {
    $.ajax({
        url: '<?= base_url("stripe/view_receipt") ?>/' + po_id,
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                $('#receipt-po-number').text(response.po_number);
                $('#receipt-amount').text(response.amount);
                $('#receipt-currency').text(response.currency);
                $('#receipt-status').text(response.payment_status);
                $('#receipt-card-brand').text(response.card_brand);
                $('#receipt-card-last4').text(response.card_last4);

                if (response.receipt_url) {
                    $('#receipt-url').attr('href', response.receipt_url).removeClass('d-none');
                } else {
                    $('#receipt-url').addClass('d-none');
                }

                $('#receiptModal').modal('show');
            } else {
                alert(response.message || 'Unable to load receipt.');
            }
        },
        error: function() {
            alert('Error fetching receipt data.');
        }
    });
}


</script>

<?php if ($this->session->flashdata('new_po_id')): ?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        showInvoice(<?= $this->session->flashdata('new_po_id') ?>);
    });
</script>
<?php endif; ?>
<?php $this->load->view('purchase_orders/modal_invoice'); ?>
<?php $this->load->view('purchase_orders/checkout'); ?>
<?php $this->load->view('purchase_orders/receipt'); ?>
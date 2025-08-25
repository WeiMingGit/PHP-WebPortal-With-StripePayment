<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Payment Receipts</h3>
</div>

<table id="paymentReceiptsTable" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>Payment Intent ID</th>
            <th>Purchase Invoice No</th>
            <th>Amount</th>
            <th>Currency</th>
            <th>Status</th>
            <th>Receipt</th>
            <th>Created At</th>
        </tr>
    </thead>
</table>

<!-- Include Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- Include jQuery and DataTables JS & CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $('#paymentReceiptsTable').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: '<?= base_url("stripecontroller/get_all_receipts") ?>',
            type: 'GET',
            dataSrc: 'data'
        },
        columns: [
            { data: 'intent_id' },
            { data: 'purchase_order_no' },
            { data: 'amount' },
            { data: 'currency' },
            { data: 'status' },
            { 
                data: 'receipt_url',
                render: function(data) {
                    if (data) {
                        return `<a href="${data}" target="_blank" class="btn btn-sm btn-success">View Receipt</a>`;
                    }
                    return 'N/A';
                }
            },
            { data: 'created' }
        ]
    });
});
</script>

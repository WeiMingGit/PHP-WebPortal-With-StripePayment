

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Create Purchase Order</h3>
</div>

<style>
    #productsTable {
        table-layout: fixed; /* ensures column widths are respected */
        width: 100%;
    }

    #productsTable th:nth-child(2),
    #productsTable td:nth-child(2) {
        width: 300px;       /* set desired width for description */
        word-wrap: break-word;
        white-space: normal; /* allow wrapping */
    }

    #productsTable th:nth-child(3),
    #productsTable td:nth-child(3) {
        width: 400px;       /* set desired width for description */
        word-wrap: break-word;
        white-space: normal; /* allow wrapping */
    }

</style>

<form id="purchaseOrderForm" method="post" action="<?= base_url('purchase_orders/add') ?>">
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="address" class="form-label">Address</label>
            <textarea name="address" id="address" class="form-control" rows="3" required><?= isset($address) ? $address : '' ?></textarea>
        </div>
        <div class="col-md-6">
            <label for="remarks" class="form-label">Remarks</label>
            <textarea name="remarks" id="remarks" class="form-control" rows="3"><?= isset($remarks) ? $remarks : '' ?></textarea>
        </div>
    </div>

    <?php if(isset($error)): ?>
        <div id="error-qty-alert" class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <table id="productsTable" class="table table-bordered">
        <thead>
            <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Sub Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($products as $product): ?>
            <tr>
                <td><?= $product->code ?></td>
                <td><?= $product->name ?></td>
                <td><?= $product->description ?></td>
                <td><span class="price"><?= $product->price ?></span></td>
                <td>
                    <input type="number" min="0" class="form-control qty" name="products[<?= $product->id ?>][qty]" data-id="<?= $product->id ?>">
                    <input type="hidden" name="products[<?= $product->id ?>][price]" value="<?= $product->price ?>">
                    <input type="hidden" name="products[<?= $product->id ?>][code]" value="<?= $product->code ?>">
                    <input type="hidden" name="products[<?= $product->id ?>][name]" value="<?= $product->name ?>">
                    <input type="hidden" name="products[<?= $product->id ?>][description]" value="<?= $product->description ?>">
                </td>
                <td class="sub_total">0</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="text-end">
        <h5>Grand Total: $<span id="grandTotal">0</span></h5>
        <button type="submit" class="btn btn-primary">Create Purchase Order</button>
    </div>
</form>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    function updateTotals() {
        let grandTotal = 0;
        $('#productsTable tbody tr').each(function() {
            const qty = parseFloat($(this).find('.qty').val()) || 0;
            const price = parseFloat($(this).find('input[name*="[price]"]').val());
            const subTotal = qty * price;
            $(this).find('.sub_total').text(subTotal.toFixed(2));
            grandTotal += subTotal;
        });
        $('#grandTotal').text(grandTotal.toFixed(2));
    }

    $('.qty').on('input', function() {
        updateTotals();
    });

    setTimeout(function() {
        let alertBox = document.getElementById('error-qty-alert');
        if (alertBox) {
            alertBox.style.transition = "opacity 0.5s ease";
            alertBox.style.opacity = "0";
            setTimeout(() => alertBox.remove(), 500);
        }
    }, 3000);

});
</script>

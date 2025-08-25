<h3>Edit Product</h3>
<hr>

<?php if(validation_errors()): ?>
    <div class="alert alert-danger"><?= validation_errors() ?></div>
<?php endif; ?>

<form action="<?= base_url('products/edit/'.$product->id) ?>" method="post">
    <div class="mb-3">
        <label for="code" class="form-label">Code</label>
        <input type="text" name="code" id="code" class="form-control" value="<?= set_value('code', $product->code) ?>" required>
    </div>

    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" name="name" id="name" class="form-control" value="<?= set_value('name', $product->name) ?>" required>
    </div>

    <div class="mb-3">
        <label for="price" class="form-label">Price</label>
        <input type="decimal" name="price" id="price" class="form-control" value="<?= set_value('price', $product->price) ?>" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <input type="text" name="description" id="description" class="form-control" value="<?= set_value('description', $product->description) ?>">
    </div>

    <div class="mb-3">
        <label for="uom" class="form-label">UOM</label>
        <input type="text" name="uom" id="uom" class="form-control" value="<?= set_value('uom', $product->uom) ?>" required>
    </div>

    <button type="submit" class="btn btn-success">Update Product</button>
    <a href="<?= base_url('products') ?>" class="btn btn-secondary">Cancel</a>
</form>

<h3>Add New User</h3>
<hr>

<?php if(validation_errors()): ?>
    <div class="alert alert-danger"><?= validation_errors() ?></div>
<?php endif; ?>

<form action="<?= base_url('users/add') ?>" method="post">
    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" name="username" id="username" class="form-control" value="<?= set_value('username') ?>" required>
    </div>

    <div class="mb-3">
        <label for="role" class="form-label">Role</label>
        <select name="role" id="role" class="form-select">
            <option value="admin">Admin</option>
            <option value="user">User</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="display_name" class="form-label">Display Name</label>
        <input type="text" name="display_name" id="display_name" class="form-control" value="<?= set_value('display_name') ?>" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" name="email" id="email" class="form-control" value="<?= set_value('email') ?>">
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Create User</button>
    <a href="<?= base_url('users') ?>" class="btn btn-secondary">Cancel</a>
</form>

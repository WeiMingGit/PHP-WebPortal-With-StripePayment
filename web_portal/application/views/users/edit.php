<h3>Edit User</h3>
<hr>

<?php if(validation_errors()): ?>
    <div class="alert alert-danger"><?= validation_errors() ?></div>
<?php endif; ?>

<form action="<?= base_url('users/edit/'.$user->id) ?>" method="post">
    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" name="username" id="username" class="form-control" value="<?= set_value('username', $user->username) ?>" required>
    </div>

    <div class="mb-3">
        <label for="role" class="form-label">Role</label>
        <select name="role" id="role" class="form-select">
            <option value="admin" <?= set_value('role', isset($user->role) ? $user->role : '') == 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="user" <?= set_value('role', isset($user->role) ? $user->role : '') == 'user' ? 'selected' : '' ?>>User</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="display_name" class="form-label">Display Name</label>
        <input type="text" name="display_name" id="display_name" class="form-control" value="<?= set_value('display_name', $user->display_name) ?>" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" name="email" id="email" class="form-control" value="<?= set_value('email', $user->email) ?>">
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password (leave blank to keep current)</label>
        <input type="password" name="password" id="password" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">Update User</button>
    <a href="<?= base_url('users') ?>" class="btn btn-secondary">Cancel</a>
</form>

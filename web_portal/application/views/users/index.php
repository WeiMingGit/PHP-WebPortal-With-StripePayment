<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Users Management</h3>
    <a href="<?= base_url('users/add') ?>" class="btn btn-primary">Create User</a>
</div>

<?php if($this->session->flashdata('success')): ?>
    <div id="success-alert" class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<table id="usersTable" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>Username</th>
            <th>Role</th>
            <th>Display Name</th>
            <th>Email</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($users as $user): ?>
        <tr>
            <td><?= $user->username ?></td>
            <td><?= $user->role ?></td>
            <td><?= $user->display_name ?></td>
            <td><?= $user->email ?></td>
            <td><?= $user->created_at ?></td>
            <td>
                <a href="<?= base_url('users/edit/'.$user->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                    <i class="bi bi-pencil-fill"></i>
                </a>
                <?php if($this->session->userdata('user_id') != $user->id): ?>
                    <a class="btn btn-sm btn-danger" title="Delete" onclick="confirmDelete(<?= $user->id ?>)">
                        <i class="bi bi-trash-fill"></i>
                    </a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Include Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- Include jQuery and DataTables JS & CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {
    $('#usersTable').DataTable({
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





function confirmDelete(userId) {
    let deleteUserId = userId;

    let dialog = document.getElementById('deleteDialog');
    if (!dialog) {
        dialog = document.createElement('dialog');
        dialog.id = 'deleteDialog';
        dialog.className = 'p-4 rounded shadow bg-white';
        dialog.innerHTML = `
            <form method="dialog" class="text-center">
                <p class="mb-3 fs-5">Are you sure you want to delete this user?</p>
                <menu>
                    <button id="cancelBtn" class="btn btn-secondary me-2">Cancel</button>
                    <button id="confirmBtn" class="btn btn-danger">Delete</button>
                </menu>
            </form>
        `;
        document.body.appendChild(dialog);

        dialog.querySelector('#cancelBtn').addEventListener('click', () => {
            dialog.close();
        });

        dialog.querySelector('#confirmBtn').addEventListener('click', () => {
            window.location.href = '<?= base_url('users/delete/') ?>' + deleteUserId;
        });
    }

    dialog.showModal();
}

</script>

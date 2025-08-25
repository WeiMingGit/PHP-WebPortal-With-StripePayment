<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            color: white;
            padding-top: 1rem;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 0.5rem 1rem;
        }
        .sidebar a.active {
            background-color: #495057;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .content {
            padding: 2rem;
        }
    </style>
</head>
<body>
<?php $role = $this->session->userdata('role'); ?>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 sidebar">
            <h4 class="text-center">Dashboard</h4>
             <?php if($role === 'admin'): ?>
                <a href="<?= base_url('users') ?>" class="<?= ($this->uri->segment(1) == 'users') ? 'active' : '' ?>">Users</a>
                <a href="<?= base_url('products') ?>" class="<?= ($this->uri->segment(1) == 'products') ? 'active' : '' ?>">Products</a>
            <?php endif; ?>
            <a href="<?= base_url('purchase_orders') ?>" class="<?= ($this->uri->segment(1) == 'purchase_orders') ? 'active' : '' ?>">Purchase Orders</a>
            <a href="<?= base_url('payment_receipts') ?>" class="<?= ($this->uri->segment(1) == 'payment_receipts') ? 'active' : '' ?>">Payment Receipts</a>
            <hr>
            <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger w-100">Logout</a>
        </nav>

        <!-- Main content -->
        <main class="col-md-10 content">
            <h2>Welcome, <?= $this->session->userdata('display_name'); ?>!</h2>
            <p>You are logged in as <?= $this->session->userdata('username'); ?>.</p>

            <!-- Section content -->
            <?= isset($content) ? $content : '' ?>
        </main>
    </div>
</div>
</body>
</html>

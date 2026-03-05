<?php
require_once '../includes/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 260px; --primary: #2563eb; --dark: #0f172a; }
        body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; }
        #sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; background: var(--dark); color: white; padding-top: 20px; }
        #main-content { margin-left: var(--sidebar-width); padding: 40px; }
        .nav-link { color: #94a3b8; padding: 12px 25px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { color: white; background: rgba(255,255,255,0.05); }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
    </style>
</head>
<body>

    <aside id="sidebar">
        <div class="px-4 mb-4">
            <h4 class="fw-bold text-white mb-0">AdminPanel</h4>
            <small class="text-muted">Portfolio Management</small>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link" href="dashboard.php"><i class="fas fa-chart-line me-2"></i> Dashboard</a>
            <a class="nav-link" href="manage-projects.php"><i class="fas fa-folder me-2"></i> Manage Projects</a>
            <a class="nav-link" href="messages.php"><i class="fas fa-envelope me-2"></i> Messages</a>
            <a class="nav-link" href="profile.php"><i class="fas fa-user-gear me-2"></i> Settings</a>
            <hr class="mx-3 border-secondary">
            <a class="nav-link text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
        </nav>
    </aside>

    <main id="main-content">

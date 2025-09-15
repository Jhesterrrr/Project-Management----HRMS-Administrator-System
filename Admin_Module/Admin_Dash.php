<?php
session_start();
if (!isset($_SESSION['Employee_ID'])) {
    header('Location: Admin_Login.php');
    exit;
}
$Department = isset($_SESSION['Department']) ? $_SESSION['Department'] : 'Admin';
$Position = isset($_SESSION['Position']) ? $_SESSION['Position'] : 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="CSS_files/Admin_Dash.css">
</head>

<body>
    <header class="dash-header">
        <div class="brand">Welcome, <?php echo htmlspecialchars($Department . ' ' . $Position, ENT_QUOTES, 'UTF-8'); ?></div>
            <nav class="dash-nav">
            <a href="#overview">Overview</a>
            <a href="#users">Users</a>
            <a href="#settings">Settings</a>
            <a class="logout-btn" href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="dash-main">
        <section class="welcome-card">
            <h1><?php echo htmlspecialchars($Department, ENT_QUOTES, 'UTF-8'); ?> Dashboard</h1>
            <p>You are logged in as 
   <strong><?php echo htmlspecialchars($Department . ' ' . $Position, ENT_QUOTES, 'UTF-8'); ?></strong>.
</p>
        </section>

        <section class="grid">
            <div class="card" id="overview">
                <h2>Overview</h2>
                <p>Quick snapshot of system status and recent activity.</p>
            </div>
            <div class="card" id="users">
                <h2>Users</h2>
                <p>Manage accounts and roles.</p>
                <p><a href="User_Accounts.php" class="loginbutton" style="display:inline-block; padding:8px 14px; background:#2c3e50; color:#fff; border-radius:8px; text-decoration:none;">Open User Management</a></p>
            </div>
            <div class="card" id="settings">
                <h2>Settings</h2>
                <p>Update application preferences.</p>
            </div>
        </section>
    </main>

    <footer class="dash-footer">
        <span>© 2025 Admin Module</span>
    </footer>
</body>
</html>



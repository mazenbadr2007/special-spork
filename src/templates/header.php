<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>

<html> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Real Estate CRM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/dashboard.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/darkmode.css">
    <script>
        (function() {
            const theme = localStorage.getItem('theme');
            const lang = localStorage.getItem('language') || 'en'; 
            const htmlEl = document.documentElement;
            if (theme === 'dark') {
                htmlEl.classList.add('dark-mode');
            }
            htmlEl.lang = lang;
            htmlEl.dir = (lang === 'ar') ? 'rtl' : 'ltr';
        })();
    </script>
</head>
<body class="<?php echo $current_page === 'login.php' || $current_page === 'register.php' ? 'auth-page' : ''; ?>">
    <div class="page-wrapper">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h3 data-translate-key="my_crm">My CRM</h3>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li class="<?php echo ($current_page === 'home.php') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_URL; ?>/home.php"><i class="fa-solid fa-house-chimney fa-fw"></i> <span data-translate-key="home">Home</span></a>
                    </li>
                    <li class="<?php echo ($current_page === 'client_registration.php') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_URL; ?>/client_registration.php"><i class="fa-solid fa-address-card fa-fw"></i> <span data-translate-key="client_registration">Client Registration</span></a>
                    </li>
                     <li class="<?php echo ($current_page === 'clients_dashboard.php') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_URL; ?>/clients_dashboard.php"><i class="fa-solid fa-gauge-high fa-fw"></i> <span data-translate-key="client_dashboard">Client Dashboard</span></a>
                    </li>
                    <?php if (isset($_SESSION['is_manager']) && $_SESSION['is_manager'] === true): ?>
                    <li class="<?php echo ($current_page === 'manager_dashboard.php') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_URL; ?>/manager_dashboard.php"><i class="fa-solid fa-user-tie fa-fw"></i> <span data-translate-key="manager_dashboard">Manager Dashboard</span></a>
                    </li>
                    <?php endif; ?>
                     <li class="<?php echo ($current_page === 'follow_ups.php') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_URL; ?>/follow_ups.php"><i class="fa-solid fa-headset fa-fw"></i> <span data-translate-key="follow_ups">Follow-ups</span></a>
                    </li>
                    <li class="<?php echo ($current_page === 'charts.php') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_URL; ?>/charts.php"><i class="fa-solid fa-chart-pie fa-fw"></i> <span data-translate-key="charts">Charts</span></a>
                    </li>
                    <li class="<?php echo ($current_page === 'calendar.php') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_URL; ?>/calendar.php"><i class="fa-solid fa-calendar-days fa-fw"></i> <span data-translate-key="calendar">Calendar</span></a>
                    </li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <ul>
                    <li class="<?php echo ($current_page === 'settings.php') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_URL; ?>/settings.php"><i class="fa-solid fa-gear fa-fw"></i> <span data-translate-key="settings">Settings</span></a>
                    </li>
                    <li>
                        <a href="<?php echo BASE_URL; ?>/../src/actions/handle_logout.php"><i class="fa-solid fa-arrow-right-from-bracket fa-fw"></i> <span data-translate-key="logout">Logout</span></a>
                    </li>
                </ul>
            </div>
        </aside>
        <main class="main-content">
            <nav class="navbar navbar-expand-lg d-lg-none mobile-navbar">
                <div class="container-fluid">
                    <a class="navbar-brand" href="<?php echo BASE_URL; ?>/home.php" data-translate-key="my_crm">My CRM</a>
                    <button class="btn menu-toggle-btn" type="button" id="mobile-menu-toggle">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>
            </nav>
          
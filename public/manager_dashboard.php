<?php
//require_once __DIR__ . '/../src/auth/manager_check.php';
require_once __DIR__ . '/../src/config.php';

$employee_performance_query = "
    SELECT u.username, COUNT(c.id) as client_count
    FROM users u
    LEFT JOIN clients c ON u.id = c.user_id
    WHERE u.username != 'managercrm'
    GROUP BY u.username
    ORDER BY client_count DESC
";
$employee_result = $conn->query($employee_performance_query);
$employees = $employee_result->fetch_all(MYSQLI_ASSOC);

$latest_clients_query = "
    SELECT c.client_name, c.final_status, u.username as employee_name
    FROM clients c
    JOIN users u ON c.user_id = u.id
    ORDER BY c.created_at DESC
    LIMIT 5
";
$latest_clients_result = $conn->query($latest_clients_query);
$latest_clients = $latest_clients_result->fetch_all(MYSQLI_ASSOC);

$total_employees = $conn->query("SELECT COUNT(*) as count FROM users WHERE username != 'managercrm'")->fetch_assoc()['count'];
$total_clients = $conn->query("SELECT COUNT(*) as count FROM clients")->fetch_assoc()['count'];

require_once __DIR__ . '/../src/templates/header.php';
?>
<link rel="stylesheet" href="css/manager_dashboard.css">

<div class="container-fluid">
    <div class="page-header">
        <h1 class="page-title" data-translate-key="manager_dash_title">Manager Dashboard</h1>
        <p class="page-subtitle" data-translate-key="manager_dash_subtitle">An overview of your team's performance and system activity.</p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon icon-employees">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="stat-info">
                    <h5 class="stat-title" data-translate-key="total_employees">Total Employees</h5>
                    <p class="stat-number"><?php echo $total_employees; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon icon-clients">
                    <i class="fa-solid fa-handshake"></i>
                </div>
                <div class="stat-info">
                    <h5 class="stat-title" data-translate-key="total_clients">Total Clients</h5>
                    <p class="stat-number"><?php echo $total_clients; ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card data-card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0" data-translate-key="employee_performance">Employee Performance</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th data-translate-key="employee">Employee</th>
                                    <th class="text-center" data-translate-key="clients_added">Clients Added</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($employees)): ?>
                                    <tr><td colspan="2" class="text-center text-muted p-4">No employee data to show.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($employees as $employee): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($employee['username']); ?></td>
                                            <td class="text-center fs-5 fw-bold"><?php echo $employee['client_count']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card data-card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0" data-translate-key="recent_activity">Recent Activity</h5>
                </div>
                <?php if (empty($latest_clients)): ?>
                    <div class="card-body text-center text-muted p-4">No recent activity.</div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($latest_clients as $client): ?>
                            <li class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1"><?php echo htmlspecialchars($client['client_name']); ?></h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($client['final_status']); ?></small>
                                </div>
                                <small class="text-muted">Added by <?php echo htmlspecialchars($client['employee_name']); ?></small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../src/templates/footer.php';
?>
<?php
require_once __DIR__ . '/../src/auth/auth_check.php';
require_once __DIR__ . '/../src/config.php';

$user_id = $_SESSION['user_id'];
$is_manager = $_SESSION['is_manager'];
$where_clause = $is_manager ? "" : "WHERE user_id = " . $user_id;


$status_query = "SELECT final_status, COUNT(*) as count FROM clients $where_clause GROUP BY final_status";
$status_result = $conn->query($status_query);
$status_labels = [];
$status_data = [];
while ($row = $status_result->fetch_assoc()) {
    $status_labels[] = !empty($row['final_status']) ? $row['final_status'] : 'Pending';
    $status_data[] = $row['count'];
}


$monthly_query = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count FROM clients $where_clause GROUP BY month ORDER BY month ASC LIMIT 12";
$monthly_result = $conn->query($monthly_query);
$monthly_labels = [];
$monthly_data = [];
while ($row = $monthly_result->fetch_assoc()) {
    $monthly_labels[] = date("M Y", strtotime($row['month'] . "-01"));
    $monthly_data[] = $row['count'];
}


$location_query = "SELECT project_location, COUNT(*) as count FROM clients $where_clause GROUP BY project_location";
$location_result = $conn->query($location_query);
$location_labels = [];
$location_data = [];
while ($row = $location_result->fetch_assoc()) {
    $location_labels[] = $row['project_location'];
    $location_data[] = $row['count'];
}

require_once __DIR__ . '/../src/templates/header.php';
?>
<link rel="stylesheet" href="css/charts.css">

<div class="container-fluid">
    <div class="page-header">
        <h1 class="page-title" data-translate-key="charts_analytics_title">Charts & Analytics</h1>
        <p class="page-subtitle" data-translate-key="charts_analytics_subtitle">Visual insights into your client data.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="chart-container">
                <canvas id="clientsByStatusChart"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="chart-container">
                <canvas id="clientsByLocationChart"></canvas>
            </div>
        </div>
        <div class="col-12">
            <div class="chart-container">
                <canvas id="newClientsPerMonthChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
   
    const currentLang = localStorage.getItem('language') || 'en';

    
    const ctxStatus = document.getElementById('clientsByStatusChart');
    new Chart(ctxStatus, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($status_labels); ?>,
            datasets: [{ label: 'Clients', data: <?php echo json_encode($status_data); ?> }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { 
                    display: true, 
                    text: translations['chart_clients_by_status'][currentLang], 
                    font: { size: 18 } 
                }
            }
        }
    });

    
    const ctxLocation = document.getElementById('clientsByLocationChart');
    new Chart(ctxLocation, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($location_labels); ?>,
            datasets: [{ label: 'Clients', data: <?php echo json_encode($location_data); ?> }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { 
                    display: true, 
                    text: translations['chart_clients_by_location'][currentLang], 
                    font: { size: 18 } 
                }
            }
        }
    });

    
    const ctxMonthly = document.getElementById('newClientsPerMonthChart');
    new Chart(ctxMonthly, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($monthly_labels); ?>,
            datasets: [{
                label: 'New Clients',
                data: <?php echo json_encode($monthly_data); ?>,
                backgroundColor: 'rgba(180, 140, 66, 0.7)',
                borderColor: 'rgba(180, 140, 66, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } },
            plugins: {
                legend: { display: false },
                title: { 
                    display: true, 
                    text: translations['chart_new_clients_per_month'][currentLang], 
                    font: { size: 18 } 
                }
            }
        }
    });
});
</script>

<?php
require_once __DIR__ . '/../src/templates/footer.php';
?>
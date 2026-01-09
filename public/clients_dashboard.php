<?php
require_once __DIR__ . '/../src/auth/auth_check.php';
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/helpers.php'; 
$user_id = $_SESSION['user_id'];
$is_manager = $_SESSION['is_manager'];
if ($is_manager) {
    $sql = "SELECT c.*, u.username as employee_name FROM clients c JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC";
    $stmt = $conn->prepare($sql);
} else {
    $sql = "SELECT * FROM clients WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
}
$stmt->execute();
$result = $stmt->get_result();
$clients = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();


require_once __DIR__ . '/../src/templates/header.php';
?>
<link rel="stylesheet" href="css/client_dashboard.css">

<div class="container-fluid">
    <div class="page-header">
        <h1 class="page-title" data-translate-key="clients_dash_title">Clients Dashboard</h1>
        <p class="page-subtitle" data-translate-key="clients_dash_subtitle">View, update, and contact all your clients.</p>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
       
        <form class="d-flex" role="search" id="searchForm">
            <input class="form-control me-2" type="search" id="clientSearchInput" placeholder="Search by name or phone..." aria-label="Search" data-translate-key="search_placeholder">
            <button class="btn btn-outline-secondary" type="submit"><i class="fa-solid fa-search"></i></button>
        </form>
        <a href="client_registration.php" class="btn btn-primary btn-add-client">
            <i class="fa-solid fa-plus"></i><span class="d-none d-md-inline ms-2" data-translate-key="add_new_client">Add New Client</span>
        </a>
    </div>

    <div class="row g-4">
        <?php if (empty($clients)): ?>
            <div class="col-12 text-center p-5"><p class="text-muted" data-translate-key="no_clients_found">No clients found.</p></div>
        <?php else: ?>
            <?php foreach ($clients as $client): ?>
               
                <div class="col-12 col-md-6 col-xl-4 client-card-wrapper">
                    <div class="card client-card h-100">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                   
                                    <h5 class="card-title mb-0 client-name"><?php echo htmlspecialchars($client['client_name']); ?></h5>
                                    <small class="text-muted client-phone"><?php echo htmlspecialchars($client['phone_number']); ?></small>
                                </div>
                                <?php
                                    $status = $client['final_status'] ?? 'Follow-up';
                                    $badge_class = 'bg-secondary';
                                    if ($status == 'Interested') $badge_class = 'bg-success';
                                    if ($status == 'Follow-up') $badge_class = 'bg-warning text-dark';
                                    if ($status == 'Not Interested') $badge_class = 'bg-danger';
                                    if ($status == 'Contracted') $badge_class = 'bg-primary';
                                ?>
                                <div class="badge rounded-pill <?php echo $badge_class; ?> status-badge">
                                    <?php echo T($status); ?>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="client-data-section">
                                <h6 data-translate-key="project_details">Project Details</h6>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><strong data-translate-key="project_location">Location:</strong> <?php echo T($client['project_location']); ?></li>
                                    <li class="list-group-item"><strong data-translate-key="project_name">Project Name:</strong> <span><?php echo htmlspecialchars($client['project_name'] ?? 'N/A'); ?></span></li>
                                    <li class="list-group-item"><strong data-translate-key="unit_area">Unit Area:</strong> <span><?php echo htmlspecialchars($client['unit_area'] ?? 'N/A'); ?> m²</span></li>
                                    <li class="list-group-item"><strong data-translate-key="the_role">Role:</strong> <?php echo T($client['the_role']); ?></li>
                                    <li class="list-group-item"><strong data-translate-key="receiving">Receiving:</strong> <?php echo T($client['receiving']); ?></li>
                                </ul>
                            </div>
                            <div class="client-data-section">
                                <h6 data-translate-key="financials">Financials</h6>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><strong data-translate-key="unit_price">Unit Price:</strong> <span><?php echo number_format($client['unit_price'] ?? 0, 2); ?></span></li>
                                    <li class="list-group-item"><strong data-translate-key="down_payment">Down Payment:</strong> <span><?php echo number_format($client['down_payment'] ?? 0, 2); ?></span></li>
                                    <li class="list-group-item"><strong data-translate-key="installment">Installment:</strong> <?php echo T($client['installment']); ?></li>
                                    <li class="list-group-item"><strong data-translate-key="installment_amount">Amount:</strong> <span><?php echo number_format($client['installment_amount'] ?? 0, 2); ?></span></li>
                                </ul>
                            </div>
                            <div class="client-data-section">
                                <h6 data-translate-key="communication">Communication</h6>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><strong data-translate-key="visit">Visit Type:</strong> <?php echo T($client['visit']); ?></li>
                                    <li class="list-group-item"><strong data-translate-key="call_outcome">Call Outcome:</strong> <?php echo T($client['call_outcome']); ?></li>
                                    <li class="list-group-item"><strong data-translate-key="visit_outcome">Visit Outcome:</strong> <?php echo T($client['visit_outcome']); ?></li>
                                </ul>
                            </div>
                            <div class="client-data-section">
                                <h6 data-translate-key="calendar_event">Calendar Event</h6>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item"><strong data-translate-key="event_title_cal">Title:</strong> <span><?php echo htmlspecialchars($client['event_title'] ?? 'N/A'); ?></span></li>
                                    <li class="list-group-item"><strong data-translate-key="event_date">Date:</strong> <span><?php echo htmlspecialchars($client['event_date'] ?? 'N/A'); ?></span></li>
                                    <li class="list-group-item"><strong data-translate-key="event_time">Time:</strong> <span><?php echo htmlspecialchars($client['event_time'] ?? 'N/A'); ?></span></li>
                                </ul>
                            </div>
                            <div class="client-data-section">
                                <h6 data-translate-key="note">Note</h6>
                                <p class="client-note">
                                    <?php echo !empty($client['note']) ? nl2br(htmlspecialchars($client['note'])) : '<span class="text-muted">No notes added.</span>'; ?>
                                </p>
                            </div>
                            <?php if ($is_manager): ?>
                                <div class="client-data-section">
                                    <h6 data-translate-key="added_by">Added By</h6>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item"><span><?php echo htmlspecialchars($client['employee_name']); ?></span></li>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer">
                            <a href="client_registration.php?id=<?php echo $client['id']; ?>" class="btn btn-sm btn-update">
                                <i class="fa-solid fa-pen me-1"></i> <span data-translate-key="update_btn">Update</span>
                            </a>
                            <a href="https://wa.me/<?php echo htmlspecialchars($client['phone_number']); ?>" target="_blank" class="btn btn-sm btn-whatsapp">
                                <i class="fa-brands fa-whatsapp me-1"></i> <span data-translate-key="whatsapp_btn">WhatsApp</span>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
       
        <div id="no-results-message" class="col-12 text-center p-5" style="display: none;">
            <p class="text-muted fs-4" data-translate-key="no_clients_match_search">No clients match your search.</p>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('clientSearchInput');
    const searchForm = document.getElementById('searchForm');
    const clientCards = document.querySelectorAll('.client-card-wrapper');
    const noResultsMessage = document.getElementById('no-results-message');

  
    if (searchForm) {
        searchForm.addEventListener('submit', function (e) {
            e.preventDefault();
        });
    }

   
    if (searchInput && clientCards.length > 0) {
        
        searchInput.addEventListener('input', function () {
            const searchTerm = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;

        
            clientCards.forEach(function (card) {
                
                const clientName = card.querySelector('.client-name').textContent.toLowerCase();
                const clientPhone = card.querySelector('.client-phone').textContent.toLowerCase();

               
                if (clientName.includes(searchTerm) || clientPhone.includes(searchTerm)) {
                    card.style.display = ''; 
                    visibleCount++;
                } else {
                    card.style.display = 'none'; 
                }
            });
            
           
            if (noResultsMessage) {
                noResultsMessage.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        });
    }
});
</script>

<?php

require_once __DIR__ . '/../src/templates/footer.php';
?>
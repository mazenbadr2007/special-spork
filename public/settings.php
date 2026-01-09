<?php
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/auth/auth_check.php';
require_once __DIR__ . '/../src/templates/header.php';
?>


<link rel="stylesheet" href="css/settings.css">


<div class="container-fluid settings-container">
    <div class="page-header">
        <h1 class="page-title" data-translate-key="settings_title">Settings</h1>
        <p class="page-subtitle" data-translate-key="settings_subtitle">Manage your application preferences.</p>
    </div>

    <div class="card">
        <div class="card-body p-0">
            
            <div class="setting-item">
                <div class="info">
                    <h6 data-translate-key="display_settings_title">Display Settings</h6>
                    <p data-translate-key="dark_mode_desc">Switch to a darker theme to reduce eye strain, especially at night.</p>
                </div>
                <div class="action">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="darkModeToggle">
                    </div>
                </div>
            </div>

         
            <div class="setting-item">
                <div class="info">
                    <h6 data-translate-key="language_settings_title">Language Settings</h6>
                    <p data-translate-key="language_desc">Choose your preferred language for the application interface.</p>
                </div>
                <div class="action">
                    <div class="language-buttons btn-group">
                        <button class="btn btn-outline-primary" data-lang="en">
                            <i class="fa-solid fa-flag-usa me-2"></i> English
                        </button>
                        <button class="btn btn-outline-primary" data-lang="ar">
                            <i class="fa-solid fa-flag me-2"></i> العربية
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php

require_once __DIR__ . '/../src/templates/footer.php';
?>
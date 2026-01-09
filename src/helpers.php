<?php
function T($value_from_database) {
    if (empty($value_from_database)) {
        return 'N/A';
    }
    $translation_key = str_replace(' ', '_', $value_from_database);
    $translation_key = str_replace('-', '_', $translation_key);

    return "<span data-translate-key=\"" . htmlspecialchars($translation_key) . "\">" . htmlspecialchars($value_from_database) . "</span>";
}
<?php
// Script de aprovisionamiento de usuarios oficiales NAIBAF STUDIOS
if ($argc < 6) {
    echo "Uso: php provision_users.php <ruta-wp-load.php> <super_pass> <editor_user> <editor_email> <editor_pass>\n";
    exit(1);
}

$wp_load = $argv[1];
$super_pass = $argv[2];
$editor_user = $argv[3];
$editor_email = $argv[4];
$editor_pass = $argv[5];

if (!file_exists($wp_load)) {
    echo "Error: wp-load.php no encontrado en: $wp_load\n";
    exit(1);
}

define('WP_USE_THEMES', false);
require_once $wp_load;

// 1. SuperAdmin Universal
$super_user = 'naibaf_superadmin';
$super_email = 'fabbiandev@gmail.com';

$existing_super = get_user_by('login', $super_user);
if (!$existing_super) {
    // Si no existe por login, verificar por email
    $existing_by_email = get_user_by('email', $super_email);
    if ($existing_by_email) {
        wp_delete_user($existing_by_email->ID);
    }
    $uid = wp_create_user($super_user, $super_pass, $super_email);
    if (is_wp_error($uid)) {
        echo "Error al crear SuperAdmin: " . $uid->get_error_message() . "\n";
    } else {
        $u = new WP_User($uid);
        $u->set_role('administrator');
        echo "[OK] SuperAdmin creado: $super_user | Email: $super_email\n";
    }
} else {
    wp_set_password($super_pass, $existing_super->ID);
    wp_update_user([
        'ID' => $existing_super->ID,
        'user_email' => $super_email,
        'role' => 'administrator'
    ]);
    echo "[OK] SuperAdmin actualizado: $super_user | Email: $super_email\n";
}

// 2. Editor del Cliente (Dueño del Negocio)
$existing_editor = get_user_by('login', $editor_user);
if (!$existing_editor) {
    $uid = wp_create_user($editor_user, $editor_pass, $editor_email);
    if (is_wp_error($uid)) {
        echo "Error al crear Editor: " . $uid->get_error_message() . "\n";
    } else {
        $u = new WP_User($uid);
        $u->set_role('editor');
        echo "[OK] Editor creado: $editor_user | Email: $editor_email\n";
    }
} else {
    wp_set_password($editor_pass, $existing_editor->ID);
    wp_update_user([
        'ID' => $existing_editor->ID,
        'user_email' => $editor_email,
        'role' => 'editor'
    ]);
    echo "[OK] Editor actualizado: $editor_user | Email: $editor_email\n";
}

echo "[DONE] Aprovisionamiento completado con éxito.\n";

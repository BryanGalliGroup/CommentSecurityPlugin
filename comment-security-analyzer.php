<?php
/**
 * Plugin Name: Comment Security Analyzer
 * Description: Analisa comentários, calcula risco, detecta padrões, idioma, duplicidade e aplica moderação/spam.
 * Version: 0.3.0
 * Requires at least: 6.0
 * Requires PHP: 8.1
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;
define('CSA_VERSION', '0.3.0');
define('CSA_PLUGIN_FILE', __FILE__);
define('CSA_PLUGIN_DIR', plugin_dir_path(__FILE__));

require_once CSA_PLUGIN_DIR . 'includes/class-csa-settings.php';
require_once CSA_PLUGIN_DIR . 'includes/class-csa-analysis-result.php';
require_once CSA_PLUGIN_DIR . 'includes/class-csa-link-analyzer.php';
require_once CSA_PLUGIN_DIR . 'includes/class-csa-pattern-analyzer.php';
require_once CSA_PLUGIN_DIR . 'includes/class-csa-language-analyzer.php';
require_once CSA_PLUGIN_DIR . 'includes/class-csa-duplicate-analyzer.php';
require_once CSA_PLUGIN_DIR . 'includes/class-csa-rate-limit-analyzer.php';
require_once CSA_PLUGIN_DIR . 'includes/class-csa-comment-analyzer.php';
require_once CSA_PLUGIN_DIR . 'includes/class-csa-moderator.php';
require_once CSA_PLUGIN_DIR . 'admin/class-csa-admin.php';
require_once CSA_PLUGIN_DIR . 'includes/class-csa-plugin.php';

register_activation_hook(__FILE__, ['CSA_Settings', 'activate']);
register_uninstall_hook(__FILE__, 'csa_uninstall');
function csa_uninstall(): void {
    if (defined('WP_UNINSTALL_PLUGIN')) {
        delete_option(CSA_Settings::OPTION);
    }
}
(new CSA_Plugin())->register();

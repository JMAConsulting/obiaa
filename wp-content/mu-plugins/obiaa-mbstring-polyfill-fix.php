<?php
/**
 * Plugin Name: OBIAA Mbstring Polyfill Fix
 * Description: Loads CiviCRM's symfony/polyfill-mbstring class before the older copy bundled with Hide Admin Notices (v1.28, no mb_trim()), which breaks CiviCRM scheduled jobs on PHP < 8.4.
 */

defined('ABSPATH') || exit;

$obiaa_civicrm_mbstring = WP_PLUGIN_DIR . '/civicrm/civicrm/vendor/symfony/polyfill-mbstring/Mbstring.php';
if (!class_exists('Symfony\Polyfill\Mbstring\Mbstring', FALSE) && file_exists($obiaa_civicrm_mbstring)) {
  require_once $obiaa_civicrm_mbstring;
}
unset($obiaa_civicrm_mbstring);

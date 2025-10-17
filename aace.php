<?php

/*
 * Plugin Name: Brayne AI Autocontent for Elementor
 * Version: 1.1
 * Plugin URI: https://braynedigital.com
 * Description: An incredible plugin that automatically generates relevant, SEO-optimized content directly within Elementor.
 * Author: Isaac Ameyaw (Brayne Digital)
 * Author URI: https://braynedigital.com
 * Requires at least: 5.7
 * Tested up to: 6.5
 *
 * @package WordPress
 * @author Isaac Ameyaw (Brayne Digital)
 * @since 1.0.0
 */

if (!defined('ABSPATH'))
    exit;


global $jal_db_version;
$jal_db_version = "1.1";

require_once('includes/aace_core.php');
require_once('includes/aace_admin.php');

function aace_ElementorAutoContent() {
    $version = 1.1;
    $instance = aace_core::instance(__FILE__, $version);
    if (is_null($instance->menu)) {
        $instance->menu = aace_admin::instance($instance);
    }
    return $instance;
}


aace_ElementorAutoContent();

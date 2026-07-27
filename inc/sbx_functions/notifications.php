<?php

/**
 * SBX Starter Theme - Notification functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package SBX_Starter_Theme
 */


/**
 * Show PHP errors during development and hide during production
 */
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

if (getenv('APP_ENV') === 'development' && getenv('APP_DEBUG') === 'true')
{
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}

<?php

define('ENVIRONMENT', 'development');

$system_path = 'system';
$application_folder = 'application';

/*
|--------------------------------------------------------------------------
| Resolve system path
|--------------------------------------------------------------------------
*/
if (defined('STDIN'))
{
    chdir(dirname(__FILE__));
}

if (($temp = realpath($system_path)) !== FALSE)
{
    $system_path = $temp . DIRECTORY_SEPARATOR;
}
else
{
    exit('Your system folder path does not appear to be set correctly.');
}

define('BASEPATH', rtrim($system_path, '/\\') . DIRECTORY_SEPARATOR);
define('FCPATH', dirname(__FILE__) . DIRECTORY_SEPARATOR);
define('SYSDIR', basename(BASEPATH));

/*
|--------------------------------------------------------------------------
| Resolve application folder
|--------------------------------------------------------------------------
*/
if (is_dir($application_folder))
{
    define('APPPATH', $application_folder . DIRECTORY_SEPARATOR);
}
else
{
    $app_path = realpath($application_folder);
    if ($app_path === FALSE)
    {
        exit('Your application folder path does not appear to be set correctly.');
    }
    define('APPPATH', $app_path . DIRECTORY_SEPARATOR);
}

define('VIEWPATH', APPPATH . 'views' . DIRECTORY_SEPARATOR);

/*
|--------------------------------------------------------------------------
| Load CodeIgniter
|--------------------------------------------------------------------------
*/
require_once BASEPATH . 'core/CodeIgniter.php';

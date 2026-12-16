<?php
/**
 * Arikaim dev server init
 *
 * @link        http://www.arikaim.com
 * @copyright   Copyright (c) <info@arikaim.com>
 * @license     http://www.arikaim.com/license.html
 * 
*/

if (defined('ROOT_PATH') == false) {  
    define('ROOT_PATH',$_SERVER['DOCUMENT_ROOT']);
}

define('BASE_PATH','');

$url = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

if ($url !== '/' && file_exists(ROOT_PATH.'/'.$url)) {
    return false;
}

// set start time
define('APP_START_TIME',microtime(true));

include_once ROOT_PATH . "/vendor/autoload.php";

// load config file
$config = include_once ROOT_PATH . "/arikaim/config/config.php";

Arikaim\Core\Arikaim::run(1,$config);

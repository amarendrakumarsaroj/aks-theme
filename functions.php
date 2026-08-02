<?php

if(!defined('ABSPATH')){
    exit;
}

/*
|--------------------------------------------------------------------------
| Theme Bootstrap
|--------------------------------------------------------------------------
|
| Load the core files that prepare the theme.
| Each file has one responsibility.
|
*/

$includes = [
    'setup',
    'enqueue',
    'timber',
    'pods',
];

foreach($includes as $file){
    $path = get_template_directory()."/inc/{$file}.php";

    if (file_exists($path)) {
        require_once $path;
    }
}

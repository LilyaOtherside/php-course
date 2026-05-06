<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ERROR);

const BASE_DIR = __DIR__;

# include
//include BASE_DIR . '/functions/helpers.php';
//include BASE_DIR . '/functions/test.php';
# include_once
include_once BASE_DIR . '/functions/helpers.php';
include_once BASE_DIR . '/functions/hello.php';


# require
//require BASE_DIR . '/functions/helpers.php';
//require BASE_DIR . '/functions/test.php';
# require_once

$users = include BASE_DIR . '/data/users.php';

hello();
showMicroTime();

var_dump($users);

<?php
if (isset($_SERVER['REQUEST_URI']) && preg_match('#^/cmftcomplete(/|$)#', $_SERVER['REQUEST_URI'])) {
    $_SERVER['SCRIPT_NAME'] = '/cmftcomplete/index.php';
}
require __DIR__.'/../newcomfort/vendor/autoload.php';

$app = require_once __DIR__.'/../newcomfort/bootstrap/app.php';
$app->handleRequest(\Illuminate\Http\Request::capture());

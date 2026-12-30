<?php
require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/router.php';
require __DIR__ . '/../src/actions.php';

session_start();

$routes = require __DIR__ . '/../src/routes.php';

router($routes, $_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
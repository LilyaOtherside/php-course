<?php

$condition = $_GET['info'] ?? false;

if ($condition) {
    phpinfo();
}

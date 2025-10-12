<?php
require_once __DIR__ . '/../config/config.php';
Auth::logout();
Helpers::redirect('public/index.php');

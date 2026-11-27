<?php
require __DIR__ . '/../includes/bootstrap.php';

$_SESSION = [];
session_regenerate_id(true);
flash('info', 'You have been signed out of the admin panel.');
redirect('admin/login.php');

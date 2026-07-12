<?php
require_once 'config.php';
require_once 'functions.php';
session_destroy();
session_start();
flash('success', 'Logged out.');
redirect('index.php');
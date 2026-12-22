<?php
session_start();

// Sitio en español únicamente
$current_lang = 'es';
$_SESSION['lang'] = 'es';

// Load language file
require_once __DIR__ . '/../lang/es.php';

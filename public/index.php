<?php
// public/index.php - entry point
// ensure errors visible for development


require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../routes/posts.php';

$method = $_SERVER['REQUEST_METHOD'];
// Build endpoint relative to project public root
$scriptName = $_SERVER['SCRIPT_NAME']; // e.g. /blog-crud/public/index.php
$requestUri = $_SERVER['REQUEST_URI']; // e.g. /blog-crud/public/posts
$basePath = str_replace('\index.php', '', $scriptName);
$endpoint = substr($requestUri, strlen($basePath));
// Remove query string if present
$endpoint = explode('?', $endpoint, 2)[0];

handleRequest($method, $endpoint);

<?php
// routes/posts.php - simple router functions used by public/index.php
require_once __DIR__ . '/../controllers/PostController.php';

function handleRequest($method, $endpoint) {
    // normalize endpoint (remove querystring)
    $path = parse_url($endpoint, PHP_URL_PATH);
    $segments = array_values(array_filter(explode('/', $path)));
    $controller = new PostController();

    // expecting /posts or /posts/{id}
    if (!isset($segments[0]) || $segments[0] === '') {
        return json_response(['routes'=>['POST /posts','GET /posts','GET /posts/{id}','PUT /posts/{id}','DELETE /posts/{id}']], 200);
    }
    if ($segments[0] !== 'posts') {
        return json_response(['error'=>'Not found'], 404);
    }
    $id = $segments[1] ?? null;

    switch ($method) {
        case 'POST':
            if ($id !== null) return json_response(['error'=>'Not found'], 404);
            $body = json_decode(file_get_contents('php://input'), true) ?? $_POST;
            return $controller->create($body);
        case 'GET':
            if ($id === null) {
                return $controller->index($_GET);
            }
            return $controller->show($id);
        case 'PUT':
        case 'PATCH':
            $body = json_decode(file_get_contents('php://input'), true) ?? [];
            return $controller->update($id, $body);
        case 'DELETE':
            return $controller->delete($id);
        default:
            return json_response(['error'=>'Method not allowed'], 405);
    }
}

<?php
// controllers/PostController.php
require_once __DIR__ . '/../services/PostService.php';
require_once __DIR__ . '/../helpers/response.php';

class PostController {
    private PostService $service;
    public function __construct() { $this->service = new PostService(); }

    public function create(array $input): void {
        $required = ['title','content','author'];
        foreach ($required as $f) {
            if (!isset($input[$f]) || trim((string)$input[$f]) === '') {
                json_response(['error'=>"Missing or empty field: $f"], 400);
            }
        }
        $title = trim($input['title']);
        $content = trim($input['content']);
        $author = trim($input['author']);
        $id = $this->service->create($title, $content, $author);
        json_response(['message'=>'Post created','id'=>$id], 201);
    }

    public function index(array $query): void {
        $page = isset($query['page']) ? max(1,intval($query['page'])) : 1;
        $per = isset($query['per']) ? max(1,intval($query['per'])) : PAGINATION_PER_PAGE;
        $offset = ($page - 1) * $per;
        $total = $this->service->count_all();
        $data = $this->service->all($per, $offset);
        json_response(['total'=>$total,'page'=>$page,'per'=>$per,'data'=>$data]);
    }

    public function show($id): void {
        if (!is_numeric($id) || intval($id) <= 0) {
            json_response(['error'=>'Invalid ID'], 400);
        }
        $post = $this->service->find(intval($id));
        if (!$post) json_response(['error'=>'Post not found'], 404);
        json_response(['data'=>$post]);
    }

    public function update($id, array $input): void {
        if (!is_numeric($id) || intval($id) <= 0) json_response(['error'=>'Invalid ID'], 400);
        $required = ['title','content','author'];
        foreach ($required as $f) {
            if (!isset($input[$f]) || trim((string)$input[$f]) === '') {
                json_response(['error'=>"Missing or empty field: $f"], 400);
            }
        }
        $exists = $this->service->find(intval($id));
        if (!$exists) json_response(['error'=>'Post not found'], 404);
        $ok = $this->service->update(intval($id), trim($input['title']), trim($input['content']), trim($input['author']));
        if ($ok) json_response(['message'=>'Post updated']);
        json_response(['message'=>'No changes made'], 200);
    }

    public function delete($id): void {
        if (!is_numeric($id) || intval($id) <= 0) json_response(['error'=>'Invalid ID'], 400);
        $exists = $this->service->find(intval($id));
        if (!$exists) json_response(['error'=>'Post not found'], 404);
        $ok = $this->service->delete(intval($id));
        if ($ok) json_response(['message'=>'Post deleted']);
        json_response(['error'=>'Failed to delete'], 500);
    }
}

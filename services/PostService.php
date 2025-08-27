<?php
// services/PostService.php
require_once __DIR__ . '/../helpers/db.php';
class PostService {
    private PDO $pdo;
    public function __construct() { $this->pdo = db_conn(); }

    public function create(string $title, string $content, string $author): int {
        $stmt = $this->pdo->prepare('INSERT INTO posts (title, content, author) VALUES (:t, :c, :a)');
        $stmt->execute([':t'=>$title, ':c'=>$content, ':a'=>$author]);
        return intval($this->pdo->lastInsertId());
    }

    public function all(int $limit=10, int $offset=0): array {
        $stmt = $this->pdo->prepare('SELECT * FROM posts ORDER BY created_at DESC LIMIT :l OFFSET :o');
        $stmt->bindValue(':l', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':o', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = $this->pdo->prepare('SELECT * FROM posts WHERE id = :id');
        $stmt->execute([':id'=>$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function update(int $id, string $title, string $content, string $author): bool {
        $stmt = $this->pdo->prepare('UPDATE posts SET title = :t, content = :c, author = :a, updated_at = NOW() WHERE id = :id');
        $stmt->execute([':t'=>$title, ':c'=>$content, ':a'=>$author, ':id'=>$id]);
        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare('DELETE FROM posts WHERE id = :id');
        $stmt->execute([':id'=>$id]);
        return $stmt->rowCount() > 0;
    }

    public function count_all(): int {
        $stmt = $this->pdo->query('SELECT COUNT(*) as c FROM posts');
        $r = $stmt->fetch();
        return intval($r['c'] ?? 0);
    }
}

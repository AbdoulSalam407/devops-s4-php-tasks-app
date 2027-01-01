<?php

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $host     = getenv('DB_HOST')     ?: 'mysql';
        $port     = getenv('DB_PORT')     ?: '3306';
        $dbname   = getenv('DB_NAME')     ?: 'tasks_db';
        $user     = getenv('DB_USER')     ?: 'tasks_user';
        $password = getenv('DB_PASSWORD') ?: 'tasks_pass';

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

        $this->pdo = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);

        $this->initDatabase();
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getPdo(): PDO {
        return $this->pdo;
    }

    private function initDatabase(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS tasks (
                id          INT AUTO_INCREMENT PRIMARY KEY,
                title       VARCHAR(255) NOT NULL,
                description TEXT,
                status      ENUM('todo','in_progress','done') DEFAULT 'todo',
                priority    ENUM('low','medium','high') DEFAULT 'medium',
                created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ");
    }

    public function getAllTasks(): array {
        $stmt = $this->pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getTaskById(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createTask(string $title, string $description, string $status, string $priority): int {
        $stmt = $this->pdo->prepare("
            INSERT INTO tasks (title, description, status, priority)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$title, $description, $status, $priority]);
        return (int) $this->pdo->lastInsertId();
    }

    public function updateTask(int $id, string $title, string $description, string $status, string $priority): void {
        $stmt = $this->pdo->prepare("
            UPDATE tasks SET title=?, description=?, status=?, priority=?, updated_at=NOW()
            WHERE id=?
        ");
        $stmt->execute([$title, $description, $status, $priority, $id]);
    }

    public function deleteTask(int $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function getStats(): array {
        $stmt = $this->pdo->query("
            SELECT
                COUNT(*) as total,
                SUM(CASE WHEN status='todo' THEN 1 ELSE 0 END) as todo,
                SUM(CASE WHEN status='in_progress' THEN 1 ELSE 0 END) as in_progress,
                SUM(CASE WHEN status='done' THEN 1 ELSE 0 END) as done,
                SUM(CASE WHEN priority='high' THEN 1 ELSE 0 END) as `high_priority`
            FROM tasks
        ");
        return $stmt->fetch();
    }
}

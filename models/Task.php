
<?php

class Task
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // GET ALL TASKS
    public function getAll(int $userId, array $filters = []): array
    {
        $sql = "SELECT * FROM tasks WHERE user_id = ?";
        $params = [$userId];

        if (!empty($filters['status'])) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['priority'])) {
            $sql .= " AND priority = ?";
            $params[] = $filters['priority'];
        }

        $sql .= " ORDER BY created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // GET ONE TASK
    public function getOne(int $id, int $userId): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM tasks WHERE id = ? AND user_id = ?"
        );

        $stmt->execute([$id, $userId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // CREATE TASK
    public function create(int $userId, array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO tasks
            (user_id, title, description, priority, status, due_date)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        return $stmt->execute([
            $userId,
            trim($data['title']),
            $data['description'] ?? null,
            $data['priority'] ?? 'MEDIUM',
            $data['status'] ?? 'TODO',
            $data['due_date'] ?? null
        ]);
    }

    // UPDATE TASK
    public function update(int $id, int $userId, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE tasks SET
                title = :title,
                description = :description,
                priority = :priority,
                status = :status,
                due_date = :due_date
             WHERE id = :id AND user_id = :user_id"
        );

        $stmt->execute([
            ':title' => trim($data['title']),
            ':description' => $data['description'] ?? null,
            ':priority' => $data['priority'] ?? 'MEDIUM',
            ':status' => $data['status'] ?? 'TODO',
            ':due_date' => !empty($data['due_date'])
                ? $data['due_date']
                : null,
            ':id' => $id,
            ':user_id' => $userId
        ]);

        return $stmt->rowCount() > 0;
    }

    // DELETE TASK
    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM tasks WHERE id = ? AND user_id = ?"
        );

        $stmt->execute([$id, $userId]);

        return $stmt->rowCount() > 0;
    }

    // COMPLETE TASK
    public function complete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE tasks
             SET status = 'COMPLETED'
             WHERE id = ? AND user_id = ?"
        );

        $stmt->execute([$id, $userId]);

        return $stmt->rowCount() > 0;
    }
}

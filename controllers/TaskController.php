
<?php

require_once __DIR__ . '/../models/Task.php';

class TaskController
{
    private Task $task;

    public function __construct(PDO $db)
    {
        $this->task = new Task($db);
    }

    // GET ALL TASKS
    public function index(int $userId, array $filters = []): array
    {
        return [
            'success' => true,
            'data' => $this->task->getAll($userId, $filters)
        ];
    }

    // GET ONE TASK
    public function show(int $id, int $userId): array
    {
        $task = $this->task->getOne($id, $userId);

        if (!$task) {
            http_response_code(404);

            return [
                'success' => false,
                'message' => 'Task not found'
            ];
        }

        return [
            'success' => true,
            'data' => $task
        ];
    }

    // CREATE TASK
    public function store(int $userId, array $data): array
    {
        $title = trim($data['title'] ?? '');

        if ($title === '') {
            http_response_code(400);

            return [
                'success' => false,
                'message' => 'Task title is required'
            ];
        }

        $priority = $data['priority'] ?? 'MEDIUM';
        $status = $data['status'] ?? 'TODO';

        if (!in_array($priority, ['LOW', 'MEDIUM', 'HIGH'], true)) {
            http_response_code(400);

            return [
                'success' => false,
                'message' => 'Invalid priority'
            ];
        }

        if (!in_array($status, ['TODO', 'IN_PROGRESS', 'COMPLETED'], true)) {
            http_response_code(400);

            return [
                'success' => false,
                'message' => 'Invalid status'
            ];
        }

        $data['title'] = $title;
        $data['priority'] = $priority;
        $data['status'] = $status;

        if (!$this->task->create($userId, $data)) {
            http_response_code(500);

            return [
                'success' => false,
                'message' => 'Failed to create task'
            ];
        }

        http_response_code(201);

        return [
            'success' => true,
            'message' => 'Task created successfully'
        ];
    }

    // UPDATE TASK
    public function update(int $id, int $userId, array $data): array
    {
        $title = trim($data['title'] ?? '');

        if ($title === '') {
            http_response_code(400);

            return [
                'success' => false,
                'message' => 'Task title is required'
            ];
        }

        $priority = $data['priority'] ?? 'MEDIUM';
        $status = $data['status'] ?? 'TODO';

        if (!in_array($priority, ['LOW', 'MEDIUM', 'HIGH'], true)) {
            http_response_code(400);

            return [
                'success' => false,
                'message' => 'Invalid priority'
            ];
        }

        if (!in_array($status, ['TODO', 'IN_PROGRESS', 'COMPLETED'], true)) {
            http_response_code(400);

            return [
                'success' => false,
                'message' => 'Invalid status'
            ];
        }

        $existingTask = $this->task->getOne($id, $userId);

        if (!$existingTask) {
            http_response_code(404);

            return [
                'success' => false,
                'message' => 'Task not found'
            ];
        }

        $data['title'] = $title;
        $data['priority'] = $priority;
        $data['status'] = $status;

        if (!$this->task->update($id, $userId, $data)) {
            http_response_code(500);

            return [
                'success' => false,
                'message' => 'Failed to update task'
            ];
        }

        return [
            'success' => true,
            'message' => 'Task updated successfully'
        ];
    }

    // DELETE TASK
    public function destroy(int $id, int $userId): array
    {
        if (!$this->task->getOne($id, $userId)) {
            http_response_code(404);

            return [
                'success' => false,
                'message' => 'Task not found'
            ];
        }

        if (!$this->task->delete($id, $userId)) {
            http_response_code(500);

            return [
                'success' => false,
                'message' => 'Failed to delete task'
            ];
        }

        return [
            'success' => true,
            'message' => 'Task deleted successfully'
        ];
    }

    // COMPLETE TASK
    public function complete(int $id, int $userId): array
    {
        if (!$this->task->getOne($id, $userId)) {
            http_response_code(404);

            return [
                'success' => false,
                'message' => 'Task not found'
            ];
        }

        if (!$this->task->complete($id, $userId)) {
            http_response_code(500);

            return [
                'success' => false,
                'message' => 'Failed to complete task'
            ];
        }

        return [
            'success' => true,
            'message' => 'Task completed successfully'
        ];
    }
}

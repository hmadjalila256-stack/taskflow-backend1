
<?php

class AuthMiddleware
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function authenticate(): int
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

        if (!preg_match('/^Bearer\s+(.+)$/i', $header, $matches)) {
            http_response_code(401);
            throw new RuntimeException('Authorization token required');
        }

        $tokenHash = hash('sha256', trim($matches[1]));

        $stmt = $this->db->prepare(
            "SELECT user_id FROM api_tokens WHERE token_hash = ?"
        );

        $stmt->execute([$tokenHash]);

        $result = $stmt->fetch();

        if (!$result) {
            http_response_code(401);
            throw new RuntimeException('Invalid token');
        }

        return (int) $result['user_id'];
    }
}

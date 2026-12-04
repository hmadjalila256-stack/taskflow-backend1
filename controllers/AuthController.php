
<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private User $user;
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->user = new User($db);
    }

    // =========================
    // REGISTER
    // =========================
    public function register(array $data): array
    {
        $name = trim($data['full_name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        // Validation
        if (
            $name === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !is_string($password) ||
            strlen($password) < 8
        ) {
            http_response_code(400);

            return [
                'success' => false,
                'message' => 'Invalid data. Password must contain at least 8 characters.'
            ];
        }

        // Check if email already exists
        if ($this->user->findByEmail($email)) {
            http_response_code(409);

            return [
                'success' => false,
                'message' => 'Email already exists'
            ];
        }

        // Create user
        // Password is hashed inside User model
        $created = $this->user->create(
            $name,
            $email,
            $password
        );

        if (!$created) {
            http_response_code(500);

            return [
                'success' => false,
                'message' => 'Failed to create account'
            ];
        }

        http_response_code(201);

        return [
            'success' => true,
            'message' => 'Account created successfully'
        ];
    }

    // =========================
    // LOGIN
    // =========================
    public function login(array $data): array
    {
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        // Validation
        if (
            $email === '' ||
            !is_string($password) ||
            $password === ''
        ) {
            http_response_code(400);

            return [
                'success' => false,
                'message' => 'Email and password are required'
            ];
        }

        // Find user by email
        $user = $this->user->findByEmail($email);

        // Verify password
        if (
            !$user ||
            !isset($user['password']) ||
            !password_verify($password, $user['password'])
        ) {
            http_response_code(401);

            return [
                'success' => false,
                'message' => 'Invalid email or password'
            ];
        }

        try {
            // Generate secure token
            $token = bin2hex(random_bytes(32));

            // Hash token before storing it
            $tokenHash = hash('sha256', $token);

            // Save token in database
            $sql = "INSERT INTO api_tokens (user_id, token_hash)
                    VALUES (?, ?)";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                $user['id'],
                $tokenHash
            ]);

            // Return token to client
            return [
                'success' => true,
                'message' => 'Login successful',
                'token' => $token,
                'user' => [
                    'id' => $user['id'],
                    'full_name' => $user['full_name'],
                    'email' => $user['email']
                ]
            ];

        } catch (Throwable $e) {
            http_response_code(500);

            return [
                'success' => false,
                'message' => 'Unable to create authentication token'
            ];
        }
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout(int $userId, string $token): array
    {
        if ($token === '') {
            http_response_code(401);

            return [
                'success' => false,
                'message' => 'Token is required'
            ];
        }

        // Hash received token
        $tokenHash = hash('sha256', $token);

        // Delete token from database
        $sql = "DELETE FROM api_tokens
                WHERE user_id = ? AND token_hash = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $userId,
            $tokenHash
        ]);

        if ($stmt->rowCount() === 0) {
            http_response_code(401);

            return [
                'success' => false,
                'message' => 'Invalid token'
            ];
        }

        return [
            'success' => true,
            'message' => 'Logout successful'
        ];
    }
}

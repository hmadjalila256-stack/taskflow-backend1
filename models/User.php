
<?php

class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // FIND USER BY EMAIL
    public function findByEmail(string $email): array|false
    {
        $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // FIND USER BY ID
    public function findById(int $id): array|false
    {
        $sql = "SELECT id, full_name, email
                FROM users
                WHERE id = ?
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // CREATE NEW USER
    public function create(
        string $name,
        string $email,
        string $password
    ): bool {
        // Hash password before saving it
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (full_name, email, password)
                VALUES (?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $name,
            $email,
            $hash
        ]);
    }
}

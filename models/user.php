<?php
require_once __DIR__ . '/database.php';

class User
{
    public string $username;
    public string $password;
    public string $email;
    public int $user_type;

    public function __construct(string $username, string $password, string $email, int $user_type)
    {
        $this->username = trim($username);
        $this->password = $password;
        $this->email = trim($email);
        $this->user_type = $user_type;
    }

    public function signup(): bool
    {
        $db = getDb();

        // 1. Check if username or email already exists using a prepared statement
        $check = $db->prepare('SELECT 1 FROM users WHERE username = ? OR email = ? LIMIT 1');
        $check->bind_param('ss', $this->username, $this->email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            return false; // Username or email already taken
        }

        // 2. Hash the password and explicitly list columns in INSERT
        $hashedPassword = password_hash($this->password, PASSWORD_DEFAULT);

        $stmt = $db->prepare(
            'INSERT INTO users (username, password, email, user_type_id) VALUES (?, ?, ?, ?)'
        );
        $stmt->bind_param('sssi', $this->username, $hashedPassword, $this->email, $this->user_type);

        return $stmt->execute();
    }

    public static function signin(string $identifier, string $password): ?array
    {
        $db = getDb();
        $identifier = trim($identifier);

        $stmt = $db->prepare(
            'SELECT id, username, password, email, user_type_id, avatar FROM users WHERE username = ? OR email = ? LIMIT 1'
        );
        $stmt->bind_param('ss', $identifier, $identifier);
        $stmt->execute();

        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            return [
                'user_id' => (int) $user['id'],
                'username' => $user['username'],
                'role_id' => (int) $user['user_type_id'],
                'avatar' => $user['avatar'],
            ];
        }

        return null;
    }

    public static function updateAvatar(int $userId, string $avatarPath): bool
    {
        $db = getDb();
        $stmt = $db->prepare('UPDATE users SET avatar = ? WHERE id = ?');
        $stmt->bind_param('si', $avatarPath, $userId);

        return $stmt->execute();
    }
}
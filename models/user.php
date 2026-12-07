<?php
require_once __DIR__ . '/database.php';

/**
 * Represents a Metro Library user and manages account registration,
 * authentication, and profile updates.
 */

class User
{

    /** @var string Account username */
    public string $username;

    /** @var string Plaintext password prior to hashing */
    public string $password;

    /** @var string User email address */
    public string $email;

    /** @var int Role identifier (1 = Librarian, 2 = Member) */
    public int $user_type;

    /**
     * Initializes a new User instance with sanitized string fields.
     *
     * @param string $username  Chosen username.
     * @param string $password  Raw password to be hashed on signup.
     * @param string $email     User email address.
     * @param int    $user_type Role ID (1 for Librarian, 2 for Member).
     */
    public function __construct(string $username, string $password, string $email, int $user_type)
    {
        $this->username = trim($username);
        $this->password = $password;
        $this->email = trim($email);
        $this->user_type = $user_type;
    }

    /**
     * Registers the user in the database if the username and email are unique.
     *
     * @return bool True on successful account creation, false if username or email is already taken.
     */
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

    /**
     * Authenticates a user by username or email and verifies their password hash.
     *
     * @param string $identifier Username or email address entered at sign-in.
     * @param string $password   Plaintext password to verify.
     * @return array|null Associative array with user_id, username, role_id, and avatar on success; null on failure.
     */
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

    /**
     * Updates the stored profile avatar path for a given user.
     *
     * @param int    $userId     Unique user ID.
     * @param string $avatarPath Public relative path to the uploaded avatar image.
     * @return bool True if the update query succeeded, false otherwise.
     */
    public static function updateAvatar(int $userId, string $avatarPath): bool
    {
        $db = getDb();
        $stmt = $db->prepare('UPDATE users SET avatar = ? WHERE id = ?');
        $stmt->bind_param('si', $avatarPath, $userId);

        return $stmt->execute();
    }
}
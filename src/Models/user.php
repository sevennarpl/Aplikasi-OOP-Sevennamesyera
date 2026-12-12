
<?php

class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function login(string $username, string $password): bool
    {
        $query = $this->db->prepare(
            "SELECT * FROM user WHERE username = ? LIMIT 1"
        );

        $query->execute([$username]);
        $user = $query->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }

        unset($user['password']);

        session_regenerate_id(true);
        $_SESSION['user'] = $user;

        return true;
    }

    public function all(): array
    {
        return $this->db->query(
            "SELECT iduser, namauser, username, nohp, foto, role
             FROM user ORDER BY iduser DESC"
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $query = $this->db->prepare(
            "SELECT iduser, namauser, username, nohp, foto, role
             FROM user WHERE iduser = ?"
        );

        $query->execute([$id]);

        return $query->fetch() ?: null;
    }

    public function save(array $data, ?int $id = null): void
    {
        if ($id) {
            $sql = "UPDATE user
                    SET namauser = ?, username = ?, nohp = ?, role = ?";

            $values = [
                $data['namauser'],
                $data['username'],
                $data['nohp'] ?: null,
                $data['role']
            ];

            if (!empty($data['password'])) {
                $sql .= ", password = ?";
                $values[] = password_hash(
                    $data['password'],
                    PASSWORD_DEFAULT
                );
            }

            $sql .= " WHERE iduser = ?";
            $values[] = $id;

            $this->db->prepare($sql)->execute($values);
        } else {
            $sql = "INSERT INTO user
                    (namauser, username, password, nohp, role)
                    VALUES (?, ?, ?, ?, ?)";

            $this->db->prepare($sql)->execute([
                $data['namauser'],
                $data['username'],
                password_hash($data['password'], PASSWORD_DEFAULT),
                $data['nohp'] ?: null,
                $data['role']
            ]);
        }
    }

    public function updateProfile(
        int $id,
        array $data,
        ?string $foto = null
    ): void {
        $sql = "UPDATE user
                SET namauser = ?, username = ?, nohp = ?";

        $values = [
            $data['namauser'],
            $data['username'],
            $data['nohp'] ?: null
        ];

        if (!empty($data['password'])) {
            $sql .= ", password = ?";
            $values[] = password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            );
        }

        if ($foto !== null) {
            $sql .= ", foto = ?";
            $values[] = $foto;
        }

        $sql .= " WHERE iduser = ?";
        $values[] = $id;

        $this->db->prepare($sql)->execute($values);
    }

    public function delete(int $id): void
    {
        $query = $this->db->query(
            "SELECT COUNT(*) FROM user WHERE role = 'admin'"
        );

        $totalAdmin = (int) $query->fetchColumn();
        $user = $this->find($id);

        if (
            $user &&
            $user['role'] === 'admin' &&
            $totalAdmin <= 1
        ) {
            throw new Exception('Admin terakhir tidak boleh dihapus.');
        }

        $query = $this->db->prepare(
            "DELETE FROM user WHERE iduser = ?"
        );

        $query->execute([$id]);
    }
}

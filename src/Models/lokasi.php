
<?php

class Lokasi
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil semua lokasi
    public function all(): array
    {
        return $this->db->query(
            "SELECT * FROM lokasi ORDER BY namalokasi ASC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil lokasi berdasarkan ID
    public function find(int $id): ?array
    {
        $query = $this->db->prepare(
            "SELECT * FROM lokasi WHERE idlokasi = ? LIMIT 1"
        );

        $query->execute([$id]);

        return $query->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Menambah dan mengedit lokasi
    public function save(string $nama, ?int $id = null): void
    {
        if ($id) {
            $query = $this->db->prepare(
                "UPDATE lokasi SET namalokasi = ? WHERE idlokasi = ?"
            );

            $query->execute([$nama, $id]);
        } else {
            $query = $this->db->prepare(
                "INSERT INTO lokasi (namalokasi) VALUES (?)"
            );

            $query->execute([$nama]);
        }
    }

    // Menghapus lokasi
    public function delete(int $id): void
    {
        $query = $this->db->prepare(
            "DELETE FROM lokasi WHERE idlokasi = ?"
        );

        $query->execute([$id]);
    }
}

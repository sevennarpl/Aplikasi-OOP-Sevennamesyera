
<?php

class Kategori
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil semua kategori
    public function all(): array
    {
        return $this->db->query(
            "SELECT * FROM kategori ORDER BY namakategori ASC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil kategori berdasarkan ID
    public function find(int $id): ?array
    {
        $query = $this->db->prepare(
            "SELECT * FROM kategori WHERE idkategori = ? LIMIT 1"
        );

        $query->execute([$id]);

        return $query->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Menambah dan mengedit kategori
    public function save(string $nama, ?int $id = null): void
    {
        if ($id) {
            $query = $this->db->prepare(
                "UPDATE kategori SET namakategori = ? WHERE idkategori = ?"
            );

            $query->execute([$nama, $id]);
        } else {
            $query = $this->db->prepare(
                "INSERT INTO kategori (namakategori) VALUES (?)"
            );

            $query->execute([$nama]);
        }
    }

    // Menghapus kategori
    public function delete(int $id): void
    {
        $query = $this->db->prepare(
            "DELETE FROM kategori WHERE idkategori = ?"
        );

        $query->execute([$id]);
    }
}

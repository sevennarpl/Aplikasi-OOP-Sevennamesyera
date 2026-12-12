<?php

class Dokumentasi
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all(): array
    {
        $sql = "SELECT d.*, a.namaagenda
                FROM dokumentasi d
                INNER JOIN agenda a ON d.idagenda = a.idagenda
                ORDER BY d.tanggalupload DESC";

        return $this->db->query($sql)->fetchAll();
    }

    public function save(array $data, ?int $id = null): void
    {
        if ($id) {
            $sql = "UPDATE dokumentasi
                    SET idagenda = ?, jenis = ?, keterangan = ?
                    WHERE iddokumentasi = ?";

            $this->db->prepare($sql)->execute([
                $data['idagenda'],
                $data['jenis'],
                $data['keterangan'] ?: null,
                $id
            ]);
        } else {
            $sql = "INSERT INTO dokumentasi
                    (idagenda, jenis, namafile, keterangan)
                    VALUES (?, ?, ?, ?)";

            $this->db->prepare($sql)->execute([
                $data['idagenda'],
                $data['jenis'],
                $data['namafile'],
                $data['keterangan'] ?: null
            ]);
        }
    }

    public function delete(int $id): void
    {
        $query = $this->db->prepare(
            "DELETE FROM dokumentasi WHERE iddokumentasi = ?"
        );

        $query->execute([$id]);
    }
}
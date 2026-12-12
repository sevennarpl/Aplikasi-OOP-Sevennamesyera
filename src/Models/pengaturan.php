
<?php

class Pengaturan
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function get(): array
    {
        $query = $this->db->query(
            "SELECT * FROM pengaturan_aplikasi WHERE id = 1"
        );

        $data = $query->fetch();

        if (!$data) {
            $this->db->exec(
                "INSERT INTO pengaturan_aplikasi
                (id, nama_aplikasi, deskripsi, nama_organisasi)
                VALUES (1, 'OSIS SMART',
                'Sistem Informasi Manajemen Kegiatan OSIS', 'OSIS')"
            );

            return $this->get();
        }

        return $data;
    }

    public function update(array $data): void
    {
        $query = $this->db->prepare(
            "UPDATE pengaturan_aplikasi SET
                nama_aplikasi = ?,
                deskripsi = ?,
                nama_organisasi = ?,
                nama_sekolah = ?,
                email = ?,
                no_telepon = ?
            WHERE id = 1"
        );

        $query->execute([
            $data['nama_aplikasi'],
            $data['deskripsi'],
            $data['nama_organisasi'],
            $data['nama_sekolah'],
            $data['email'],
            $data['no_telepon']
        ]);
    }

    public function getTheme(int $iduser): string
    {
        $query = $this->db->prepare(
            "SELECT tema FROM preferensi_pengguna
             WHERE iduser = ?"
        );

        $query->execute([$iduser]);

        return $query->fetchColumn() ?: 'terang';
    }

    public function updateTheme(int $iduser, string $tema): void
    {
        $query = $this->db->prepare(
            "INSERT INTO preferensi_pengguna (iduser, tema)
             VALUES (?, ?)
             ON DUPLICATE KEY UPDATE tema = VALUES(tema)"
        );

        $query->execute([$iduser, $tema]);
    }
}

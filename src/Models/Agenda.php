
<?php

class Agenda
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil semua agenda beserta foto dokumentasi terbaru
    public function all(): array
    {
        $sql = "SELECT
                    a.*,
                    u.namauser,
                    k.namakategori,
                    l.namalokasi,
                    (
                        SELECT d.namafile
                        FROM dokumentasi d
                        WHERE d.idagenda = a.idagenda
                          AND d.jenis = 'foto'
                        ORDER BY d.tanggalupload DESC
                        LIMIT 1
                    ) AS fotodokumentasi
                FROM agenda a
                LEFT JOIN user u ON a.iduser = u.iduser
                LEFT JOIN kategori k ON a.idkategori = k.idkategori
                LEFT JOIN lokasi l ON a.idlokasi = l.idlokasi
                ORDER BY a.tanggalmulai DESC";

        return $this->db->query($sql)->fetchAll();
    }

    // Mengambil detail agenda beserta foto dokumentasi terbaru
    public function find(int $id): ?array
    {
        $sql = "SELECT
                    a.*,
                    u.namauser,
                    k.namakategori,
                    l.namalokasi,
                    (
                        SELECT d.namafile
                        FROM dokumentasi d
                        WHERE d.idagenda = a.idagenda
                          AND d.jenis = 'foto'
                        ORDER BY d.tanggalupload DESC
                        LIMIT 1
                    ) AS fotodokumentasi
                FROM agenda a
                LEFT JOIN user u ON a.iduser = u.iduser
                LEFT JOIN kategori k ON a.idkategori = k.idkategori
                LEFT JOIN lokasi l ON a.idlokasi = l.idlokasi
                WHERE a.idagenda = ?
                LIMIT 1";

        $query = $this->db->prepare($sql);
        $query->execute([$id]);

        return $query->fetch() ?: null;
    }

    // Menambah atau memperbarui agenda
    public function save(array $data, ?int $id = null): void
    {
        $values = [
            $data['iduser'],
            $data['idlokasi'],
            $data['idkategori'],
            $data['namaagenda'],
            $data['tanggalmulai'],
            $data['tanggalselesai'] ?: null,
            $data['waktumulai'] ?: null,
            $data['waktuselesai'] ?: null,
            $data['durasi'] ?: null,
            $data['keterangan'] ?: null,
            $data['status']
        ];

        if ($id !== null) {
            $values[] = $id;

            $sql = "UPDATE agenda SET
                        iduser = ?,
                        idlokasi = ?,
                        idkategori = ?,
                        namaagenda = ?,
                        tanggalmulai = ?,
                        tanggalselesai = ?,
                        waktumulai = ?,
                        waktuselesai = ?,
                        durasi = ?,
                        keterangan = ?,
                        status = ?
                    WHERE idagenda = ?";
        } else {
            $sql = "INSERT INTO agenda (
                        iduser,
                        idlokasi,
                        idkategori,
                        namaagenda,
                        tanggalmulai,
                        tanggalselesai,
                        waktumulai,
                        waktuselesai,
                        durasi,
                        keterangan,
                        status
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        }

        $this->db->prepare($sql)->execute($values);
    }

    // Menghapus agenda beserta dokumentasinya
    public function delete(int $id): void
    {
        $this->db->beginTransaction();

        try {
            $query = $this->db->prepare(
                "DELETE FROM dokumentasi WHERE idagenda = ?"
            );
            $query->execute([$id]);

            $query = $this->db->prepare(
                "DELETE FROM agenda WHERE idagenda = ?"
            );
            $query->execute([$id]);

            $this->db->commit();

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}

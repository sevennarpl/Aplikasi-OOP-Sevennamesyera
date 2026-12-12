
<?php

class Perlengkapan
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil agenda
    public function getAgenda(): array
    {
        $sql = "SELECT idagenda, namaagenda
                FROM agenda
                ORDER BY tanggalmulai DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil perlengkapan milik Petugas berdasarkan agenda
    public function getByPetugas(int $idPetugas, int $idAgenda): array
    {
        $sql = "SELECT *
                FROM perlengkapan_kegiatan
                WHERE idpetugas = :petugas
                AND idagenda = :agenda
                ORDER BY dibuat_pada DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':petugas' => $idPetugas,
            ':agenda' => $idAgenda
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Menambahkan perlengkapan
    public function tambah(array $data): bool
    {
        $sql = "INSERT INTO perlengkapan_kegiatan
                (idagenda, idpetugas, nama_perlengkapan,
                 jumlah, satuan, keterangan)
                VALUES
                (:agenda, :petugas, :nama,
                 :jumlah, :satuan, :keterangan)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':agenda' => $data['idagenda'],
            ':petugas' => $data['idpetugas'],
            ':nama' => $data['nama_perlengkapan'],
            ':jumlah' => $data['jumlah'],
            ':satuan' => $data['satuan'],
            ':keterangan' => $data['keterangan']
        ]);
    }

    // Menghitung jumlah status pemeriksaan
    public function hitungStatus(int $idPetugas): array
    {
        $sql = "SELECT
                    status_pemeriksaan,
                    COUNT(*) AS total
                FROM perlengkapan_kegiatan
                WHERE idpetugas = :petugas
                GROUP BY status_pemeriksaan";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':petugas' => $idPetugas]);

        $hasil = [
            'menunggu' => 0,
            'disetujui' => 0,
            'revisi' => 0
        ];

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $hasil[$row['status_pemeriksaan']] = (int) $row['total'];
        }

        return $hasil;
    }
}

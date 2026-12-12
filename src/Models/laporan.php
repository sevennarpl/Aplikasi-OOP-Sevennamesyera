<?php

class Laporan
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function rows(string $mulai, string $selesai): array
    {
        $sql = "SELECT
                    a.*,
                    u.namauser,
                    k.namakategori,
                    l.namalokasi
                FROM agenda a
                INNER JOIN user u ON a.iduser = u.iduser
                INNER JOIN kategori k ON a.idkategori = k.idkategori
                INNER JOIN lokasi l ON a.idlokasi = l.idlokasi
                WHERE a.tanggalmulai BETWEEN ? AND ?
                ORDER BY a.tanggalmulai ASC";

        $query = $this->db->prepare($sql);
        $query->execute([$mulai, $selesai]);

        return $query->fetchAll();
    }
}
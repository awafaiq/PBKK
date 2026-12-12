using System.Data;
using KrsMahasiswaApp.Models;
using Microsoft.Data.SqlClient;

namespace KrsMahasiswaApp.Data;

public class RepositoriKrs
{
    public IReadOnlyList<JenisTampilan> DaftarTampilan { get; } = new List<JenisTampilan>
    {
        new(
            "Data Mahasiswa",
            "JOIN Mahasiswa dan ProgramStudi",
            @"SELECT m.Nrp AS [NRP],
                     m.NamaLengkap AS [Nama],
                     CASE m.JenisKelamin WHEN 'L' THEN 'Laki-laki' ELSE 'Perempuan' END AS [Jenis Kelamin],
                     p.NamaProdi AS [Program Studi],
                     m.Email AS [Email],
                     FORMAT(m.TanggalLahir, 'dd MMM yyyy', 'id-ID') AS [Tanggal Lahir],
                     m.Angkatan AS [Angkatan]
              FROM Mahasiswa m
              JOIN ProgramStudi p ON p.ProdiId = m.ProdiId
              WHERE (@ProdiId = 0 OR m.ProdiId = @ProdiId)
                AND (m.Nrp LIKE @Cari OR m.NamaLengkap LIKE @Cari OR m.Email LIKE @Cari)
              ORDER BY m.Nrp"),

        new(
            "Kartu Rencana Studi (KRS)",
            "JOIN 4 tabel melalui view vw_DetailKrs",
            @"SELECT v.Nrp AS [NRP],
                     v.NamaLengkap AS [Nama],
                     v.NamaProdi AS [Program Studi],
                     v.KodeMk AS [Kode MK],
                     v.NamaMk AS [Mata Kuliah],
                     v.Sks AS [SKS],
                     v.Semester AS [Semester],
                     v.Status AS [Status],
                     FORMAT(v.WaktuDaftar, 'dd/MM/yyyy HH:mm') AS [Waktu Daftar]
              FROM vw_DetailKrs v
              WHERE (@ProdiId = 0 OR v.ProdiId = @ProdiId)
                AND (v.Nrp LIKE @Cari OR v.NamaLengkap LIKE @Cari OR v.NamaMk LIKE @Cari OR v.KodeMk LIKE @Cari)
              ORDER BY v.Nrp, v.KodeMk"),

        new(
            "Rekap SKS per Mahasiswa",
            "LEFT JOIN + GROUP BY + SUM, hanya KRS berstatus Aktif",
            @"SELECT m.Nrp AS [NRP],
                     m.NamaLengkap AS [Nama],
                     p.NamaProdi AS [Program Studi],
                     COUNT(k.KrsId) AS [Jumlah MK],
                     ISNULL(SUM(mk.Sks), 0) AS [Total SKS]
              FROM Mahasiswa m
              JOIN ProgramStudi p ON p.ProdiId = m.ProdiId
              LEFT JOIN Krs k ON k.MahasiswaId = m.MahasiswaId AND k.Status = 'Aktif'
              LEFT JOIN MataKuliah mk ON mk.MataKuliahId = k.MataKuliahId
              WHERE (@ProdiId = 0 OR m.ProdiId = @ProdiId)
                AND (m.Nrp LIKE @Cari OR m.NamaLengkap LIKE @Cari)
              GROUP BY m.Nrp, m.NamaLengkap, p.NamaProdi
              ORDER BY [Total SKS] DESC, m.Nrp"),

        new(
            "Peserta per Mata Kuliah",
            "LEFT JOIN + GROUP BY, termasuk mata kuliah tanpa peserta dan sisa kuota",
            @"SELECT mk.KodeMk AS [Kode MK],
                     mk.NamaMk AS [Mata Kuliah],
                     mk.Sks AS [SKS],
                     p.NamaProdi AS [Program Studi],
                     mk.Kuota AS [Kuota],
                     COUNT(k.KrsId) AS [Peserta],
                     mk.Kuota - COUNT(k.KrsId) AS [Sisa Kuota]
              FROM MataKuliah mk
              JOIN ProgramStudi p ON p.ProdiId = mk.ProdiId
              LEFT JOIN Krs k ON k.MataKuliahId = mk.MataKuliahId AND k.Status = 'Aktif'
              WHERE (@ProdiId = 0 OR mk.ProdiId = @ProdiId)
                AND (mk.KodeMk LIKE @Cari OR mk.NamaMk LIKE @Cari)
              GROUP BY mk.KodeMk, mk.NamaMk, mk.Sks, p.NamaProdi, mk.Kuota
              ORDER BY mk.KodeMk"),
    };

    public DataTable AmbilData(JenisTampilan tampilan, int prodiId, string kataKunci)
    {
        var tabel = new DataTable();

        using var conn = new SqlConnection(KoneksiDatabase.ConnectionString);
        using var cmd = new SqlCommand(tampilan.Sql, conn);
        cmd.Parameters.Add("@ProdiId", SqlDbType.Int).Value = prodiId;
        cmd.Parameters.Add("@Cari", SqlDbType.NVarChar, 120).Value = "%" + kataKunci.Trim() + "%";

        using var adapter = new SqlDataAdapter(cmd);
        adapter.Fill(tabel);

        return tabel;
    }

    public List<PilihanProdi> AmbilProgramStudi()
    {
        var hasil = new List<PilihanProdi> { new(0, "Semua Program Studi") };

        using var conn = new SqlConnection(KoneksiDatabase.ConnectionString);
        using var cmd = new SqlCommand("SELECT ProdiId, NamaProdi FROM ProgramStudi ORDER BY NamaProdi", conn);
        conn.Open();

        using var reader = cmd.ExecuteReader();
        while (reader.Read())
        {
            hasil.Add(new PilihanProdi(reader.GetInt32(0), reader.GetString(1)));
        }

        return hasil;
    }

    public Ringkasan AmbilRingkasan()
    {
        using var conn = new SqlConnection(KoneksiDatabase.ConnectionString);
        conn.Open();

        int Hitung(string sql)
        {
            using var cmd = new SqlCommand(sql, conn);
            return Convert.ToInt32(cmd.ExecuteScalar());
        }

        return new Ringkasan
        {
            JumlahMahasiswa = Hitung("SELECT COUNT(*) FROM Mahasiswa"),
            JumlahProdi = Hitung("SELECT COUNT(*) FROM ProgramStudi"),
            JumlahMataKuliah = Hitung("SELECT COUNT(*) FROM MataKuliah"),
            KrsAktif = Hitung("SELECT COUNT(*) FROM Krs WHERE Status = 'Aktif'"),
            TotalSksDiambil = Hitung(
                "SELECT ISNULL(SUM(CAST(mk.Sks AS INT)), 0) FROM Krs k JOIN MataKuliah mk ON mk.MataKuliahId = k.MataKuliahId WHERE k.Status = 'Aktif'"),
        };
    }
}

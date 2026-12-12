using System.Data;
using ManajemenMahasiswa.Models;
using Microsoft.Data.SqlClient;

namespace ManajemenMahasiswa.Data;

public class MahasiswaRepository
{
    private const string KolomSelect = "SELECT Id, Nim, Nama, Jurusan, Gender, Email FROM dbo.Mahasiswa";

    public List<Mahasiswa> Cari(string kataKunci)
    {
        kataKunci = kataKunci.Trim();
        if (kataKunci.Length == 0)
        {
            return Query(KolomSelect + " ORDER BY Nim", null);
        }

        return Query(
            KolomSelect + " WHERE Nim LIKE @k OR Nama LIKE @k OR Jurusan LIKE @k OR Email LIKE @k ORDER BY Nim",
            cmd => cmd.Parameters.Add("@k", SqlDbType.NVarChar, 120).Value = "%" + kataKunci + "%");
    }

    public bool NimSudahAda(string nim, int kecualiId)
    {
        using var conn = new SqlConnection(KoneksiDatabase.ConnectionString);
        using var cmd = new SqlCommand("SELECT COUNT(*) FROM dbo.Mahasiswa WHERE Nim = @Nim AND Id <> @Id", conn);
        cmd.Parameters.Add("@Nim", SqlDbType.VarChar, 20).Value = nim;
        cmd.Parameters.Add("@Id", SqlDbType.Int).Value = kecualiId;
        conn.Open();

        return Convert.ToInt32(cmd.ExecuteScalar()) > 0;
    }

    public void Tambah(Mahasiswa m)
    {
        Eksekusi(@"INSERT INTO dbo.Mahasiswa (Nim, Nama, Jurusan, Gender, Email)
                   VALUES (@Nim, @Nama, @Jurusan, @Gender, @Email)", m);
    }

    public void Ubah(Mahasiswa m)
    {
        Eksekusi(@"UPDATE dbo.Mahasiswa
                   SET Nim = @Nim, Nama = @Nama, Jurusan = @Jurusan, Gender = @Gender, Email = @Email
                   WHERE Id = @Id", m);
    }

    public void Hapus(int id)
    {
        using var conn = new SqlConnection(KoneksiDatabase.ConnectionString);
        using var cmd = new SqlCommand("DELETE FROM dbo.Mahasiswa WHERE Id = @Id", conn);
        cmd.Parameters.Add("@Id", SqlDbType.Int).Value = id;
        conn.Open();
        cmd.ExecuteNonQuery();
    }

    public RingkasanStatistik AmbilStatistik()
    {
        var hasil = new RingkasanStatistik();

        using var conn = new SqlConnection(KoneksiDatabase.ConnectionString);
        conn.Open();

        using (var cmd = new SqlCommand(@"
            SELECT COUNT(*),
                   SUM(CASE WHEN Gender = N'Laki-laki' THEN 1 ELSE 0 END),
                   SUM(CASE WHEN Gender = N'Perempuan' THEN 1 ELSE 0 END)
            FROM dbo.Mahasiswa", conn))
        using (var reader = cmd.ExecuteReader())
        {
            if (reader.Read())
            {
                hasil.Total = reader.GetInt32(0);
                hasil.LakiLaki = reader.IsDBNull(1) ? 0 : reader.GetInt32(1);
                hasil.Perempuan = reader.IsDBNull(2) ? 0 : reader.GetInt32(2);
            }
        }

        using (var cmd = new SqlCommand(@"
            SELECT Jurusan, COUNT(*) AS Jumlah
            FROM dbo.Mahasiswa
            GROUP BY Jurusan
            ORDER BY Jumlah DESC, Jurusan", conn))
        using (var reader = cmd.ExecuteReader())
        {
            while (reader.Read())
            {
                int jumlah = reader.GetInt32(1);
                hasil.PerJurusan.Add(new StatistikJurusan
                {
                    Jurusan = reader.GetString(0),
                    Jumlah = jumlah,
                    Persen = hasil.Total == 0 ? 0 : jumlah * 100.0 / hasil.Total,
                });
            }
        }

        return hasil;
    }

    private static List<Mahasiswa> Query(string sql, Action<SqlCommand>? isiParameter)
    {
        var hasil = new List<Mahasiswa>();

        using var conn = new SqlConnection(KoneksiDatabase.ConnectionString);
        using var cmd = new SqlCommand(sql, conn);
        isiParameter?.Invoke(cmd);
        conn.Open();

        using var reader = cmd.ExecuteReader();
        while (reader.Read())
        {
            hasil.Add(new Mahasiswa
            {
                Id = reader.GetInt32(0),
                Nim = reader.GetString(1),
                Nama = reader.GetString(2),
                Jurusan = reader.GetString(3),
                Gender = reader.GetString(4),
                Email = reader.GetString(5),
            });
        }

        return hasil;
    }

    private static void Eksekusi(string sql, Mahasiswa m)
    {
        using var conn = new SqlConnection(KoneksiDatabase.ConnectionString);
        using var cmd = new SqlCommand(sql, conn);
        cmd.Parameters.Add("@Id", SqlDbType.Int).Value = m.Id;
        cmd.Parameters.Add("@Nim", SqlDbType.VarChar, 20).Value = m.Nim;
        cmd.Parameters.Add("@Nama", SqlDbType.NVarChar, 100).Value = m.Nama;
        cmd.Parameters.Add("@Jurusan", SqlDbType.NVarChar, 100).Value = m.Jurusan;
        cmd.Parameters.Add("@Gender", SqlDbType.NVarChar, 20).Value = m.Gender;
        cmd.Parameters.Add("@Email", SqlDbType.NVarChar, 100).Value = m.Email;
        conn.Open();
        cmd.ExecuteNonQuery();
    }
}

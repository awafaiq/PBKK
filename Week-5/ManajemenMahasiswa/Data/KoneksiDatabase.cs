using Microsoft.Data.SqlClient;

namespace ManajemenMahasiswa.Data;

public static class KoneksiDatabase
{
    private const string Server = @"(localdb)\MSSQLLocalDB";
    private const string NamaDatabase = "DataMahasiswaDB";

    public static string ConnectionString =>
        $"Server={Server};Database={NamaDatabase};Integrated Security=True;TrustServerCertificate=True;";

    private static string MasterConnectionString =>
        $"Server={Server};Database=master;Integrated Security=True;TrustServerCertificate=True;";

    public static void Inisialisasi()
    {
        using (var conn = new SqlConnection(MasterConnectionString))
        {
            conn.Open();
            using var cmd = new SqlCommand(
                $"IF DB_ID('{NamaDatabase}') IS NULL CREATE DATABASE [{NamaDatabase}];", conn);
            cmd.ExecuteNonQuery();
        }

        using (var conn = new SqlConnection(ConnectionString))
        {
            conn.Open();

            using (var cmd = new SqlCommand(@"
                IF OBJECT_ID('dbo.Mahasiswa', 'U') IS NULL
                CREATE TABLE dbo.Mahasiswa (
                    Id         INT IDENTITY(1,1) PRIMARY KEY,
                    Nim        VARCHAR(20)   NOT NULL CONSTRAINT UQ_Mahasiswa_Nim UNIQUE,
                    Nama       NVARCHAR(100) NOT NULL,
                    Jurusan    NVARCHAR(100) NOT NULL,
                    Gender     NVARCHAR(20)  NOT NULL,
                    Email      NVARCHAR(100) NOT NULL,
                    DibuatPada DATETIME2(0)  NOT NULL CONSTRAINT DF_Mahasiswa_DibuatPada DEFAULT SYSDATETIME()
                );", conn))
            {
                cmd.ExecuteNonQuery();
            }

            using (var cmd = new SqlCommand(@"
                IF NOT EXISTS (SELECT 1 FROM dbo.Mahasiswa)
                INSERT INTO dbo.Mahasiswa (Nim, Nama, Jurusan, Gender, Email) VALUES
                ('5025241048', N'Candra Wijaya',   N'Teknik Informatika',  N'Laki-laki', 'candra@student.its.ac.id'),
                ('5025241037', N'Budi Santoso',    N'Teknik Informatika',  N'Laki-laki', 'budi@student.its.ac.id'),
                ('5026241021', N'Salsabila Putri', N'Sistem Informasi',    N'Perempuan', 'salsa@student.its.ac.id'),
                ('5027231015', N'Nadia Rahma',     N'Teknologi Informasi', N'Perempuan', 'nadia@student.its.ac.id'),
                ('5025231009', N'Rizky Pratama',   N'Sains Data',          N'Laki-laki', 'rizky@student.its.ac.id');", conn))
            {
                cmd.ExecuteNonQuery();
            }
        }
    }
}

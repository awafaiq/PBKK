namespace KrsMahasiswaApp.Data;

public static class KoneksiDatabase
{
    public const string NamaDatabase = "KrsMahasiswaDB";

    public const string ConnectionString =
        @"Server=(localdb)\MSSQLLocalDB;Database=KrsMahasiswaDB;Integrated Security=True;TrustServerCertificate=True;Connect Timeout=30;";
}

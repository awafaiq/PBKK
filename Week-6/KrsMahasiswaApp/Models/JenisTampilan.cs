namespace KrsMahasiswaApp.Models;

public class JenisTampilan
{
    public JenisTampilan(string nama, string keterangan, string sql)
    {
        Nama = nama;
        Keterangan = keterangan;
        Sql = sql;
    }

    public string Nama { get; }
    public string Keterangan { get; }
    public string Sql { get; }

    public override string ToString() => Nama;
}

namespace ManajemenMahasiswa.Models;

public class Mahasiswa
{
    public int Id { get; set; }
    public string Nim { get; set; } = "";
    public string Nama { get; set; } = "";
    public string Jurusan { get; set; } = "";
    public string Gender { get; set; } = "";
    public string Email { get; set; } = "";

    public string Angkatan => Nim.Length >= 6 ? "20" + Nim.Substring(4, 2) : "-";
}

namespace KrsMahasiswaApp.Models;

public class PilihanProdi
{
    public PilihanProdi(int prodiId, string namaProdi)
    {
        ProdiId = prodiId;
        NamaProdi = namaProdi;
    }

    public int ProdiId { get; }
    public string NamaProdi { get; }

    public override string ToString() => NamaProdi;
}

namespace ManajemenMahasiswa.Models;

public class RingkasanStatistik
{
    public int Total { get; set; }
    public int LakiLaki { get; set; }
    public int Perempuan { get; set; }
    public List<StatistikJurusan> PerJurusan { get; } = new();
}

public class StatistikJurusan
{
    public string Jurusan { get; set; } = "";
    public int Jumlah { get; set; }
    public double Persen { get; set; }
    public string Keterangan => $"{Jumlah} mhs · {Persen:0}%";
}

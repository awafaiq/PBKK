using System.Globalization;

namespace PendaftaranMahasiswa;

public class Mahasiswa
{
    public string Nim { get; set; } = "";
    public string Nama { get; set; } = "";
    public string Email { get; set; } = "";
    public string Prodi { get; set; } = "";
    public string JenisKelamin { get; set; } = "";
    public DateTime TanggalLahir { get; set; }
    public string Alamat { get; set; } = "";

    public string TanggalLahirTeks => TanggalLahir.ToString("dd MMM yyyy", new CultureInfo("id-ID"));

    public string Angkatan => Nim.Length >= 6 ? "20" + Nim.Substring(4, 2) : "-";

    public int Umur
    {
        get
        {
            DateTime hariIni = DateTime.Today;
            int umur = hariIni.Year - TanggalLahir.Year;
            if (TanggalLahir.Date > hariIni.AddYears(-umur))
                umur--;
            return umur;
        }
    }
}

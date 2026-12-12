using System.Collections.ObjectModel;
using System.Text.RegularExpressions;
using System.Windows.Input;
using ManajemenMahasiswa.Data;
using ManajemenMahasiswa.Layanan;
using ManajemenMahasiswa.Models;
using Microsoft.Data.SqlClient;

namespace ManajemenMahasiswa.ViewModels;

public class JendelaUtamaViewModel : ViewModelDasar
{
    private static readonly Regex PolaNim = new(@"^\d{5,20}$");
    private static readonly Regex PolaEmail = new(@"^[^@\s]+@[^@\s]+\.[^@\s]+$");

    private readonly MahasiswaRepository _repository;
    private readonly ILayananDialog _dialog;

    private int _idTerpilih;
    private string _nim = "";
    private string _nama = "";
    private string? _jurusan;
    private string? _gender;
    private string _email = "";
    private string _kataKunci = "";

    private string _errorNim = "";
    private string _errorNama = "";
    private string _errorJurusan = "";
    private string _errorGender = "";
    private string _errorEmail = "";

    private string _pesanStatus = "";
    private bool _statusBerhasil;

    private Mahasiswa? _mahasiswaTerpilih;
    private int _total;
    private int _jumlahLakiLaki;
    private int _jumlahPerempuan;

    public JendelaUtamaViewModel(MahasiswaRepository repository, ILayananDialog dialog)
    {
        _repository = repository;
        _dialog = dialog;

        TambahCommand = new PerintahRelay(Tambah, () => !ModeUbah);
        UbahCommand = new PerintahRelay(Ubah, () => ModeUbah);
        HapusCommand = new PerintahRelay(Hapus, () => ModeUbah);
        BatalCommand = new PerintahRelay(KosongkanForm);
        MuatUlangCommand = new PerintahRelay(MuatSemua);

        MuatSemua();
    }

    public ObservableCollection<Mahasiswa> DaftarMahasiswa { get; } = new();
    public ObservableCollection<StatistikJurusan> StatistikPerJurusan { get; } = new();

    public IReadOnlyList<string> PilihanJurusan { get; } = new[]
    {
        "Teknik Informatika",
        "Sistem Informasi",
        "Teknologi Informasi",
        "Sains Data",
        "Teknik Komputer",
    };

    public IReadOnlyList<string> PilihanGender { get; } = new[] { "Laki-laki", "Perempuan" };

    public ICommand TambahCommand { get; }
    public ICommand UbahCommand { get; }
    public ICommand HapusCommand { get; }
    public ICommand BatalCommand { get; }
    public ICommand MuatUlangCommand { get; }

    public string Nim
    {
        get => _nim;
        set { if (Atur(ref _nim, value)) ErrorNim = ""; }
    }

    public string Nama
    {
        get => _nama;
        set { if (Atur(ref _nama, value)) ErrorNama = ""; }
    }

    public string? Jurusan
    {
        get => _jurusan;
        set { if (Atur(ref _jurusan, value)) ErrorJurusan = ""; }
    }

    public string? Gender
    {
        get => _gender;
        set { if (Atur(ref _gender, value)) ErrorGender = ""; }
    }

    public string Email
    {
        get => _email;
        set { if (Atur(ref _email, value)) ErrorEmail = ""; }
    }

    public string ErrorNim { get => _errorNim; private set => Atur(ref _errorNim, value); }
    public string ErrorNama { get => _errorNama; private set => Atur(ref _errorNama, value); }
    public string ErrorJurusan { get => _errorJurusan; private set => Atur(ref _errorJurusan, value); }
    public string ErrorGender { get => _errorGender; private set => Atur(ref _errorGender, value); }
    public string ErrorEmail { get => _errorEmail; private set => Atur(ref _errorEmail, value); }

    public string KataKunci
    {
        get => _kataKunci;
        set
        {
            if (Atur(ref _kataKunci, value))
            {
                MuatDaftar();
            }
        }
    }

    public string PesanStatus { get => _pesanStatus; private set => Atur(ref _pesanStatus, value); }
    public bool StatusBerhasil { get => _statusBerhasil; private set => Atur(ref _statusBerhasil, value); }

    public int Total { get => _total; private set => Atur(ref _total, value); }
    public int JumlahLakiLaki { get => _jumlahLakiLaki; private set => Atur(ref _jumlahLakiLaki, value); }
    public int JumlahPerempuan { get => _jumlahPerempuan; private set => Atur(ref _jumlahPerempuan, value); }

    public string InfoDaftar => KataKunci.Trim().Length > 0
        ? $"Menampilkan {DaftarMahasiswa.Count} dari {Total} mahasiswa"
        : $"{DaftarMahasiswa.Count} mahasiswa tersimpan";

    public bool ModeUbah => _idTerpilih > 0;

    public string JudulForm => ModeUbah ? "Ubah Data Mahasiswa" : "Tambah Mahasiswa";

    public string SubjudulForm => ModeUbah
        ? "Pilih Ubah untuk menyimpan perubahan, atau Batal untuk kembali."
        : "Isi semua kolom, lalu pilih Tambah.";

    public Mahasiswa? MahasiswaTerpilih
    {
        get => _mahasiswaTerpilih;
        set
        {
            if (!Atur(ref _mahasiswaTerpilih, value) || value == null)
            {
                return;
            }

            _idTerpilih = value.Id;
            Nim = value.Nim;
            Nama = value.Nama;
            Jurusan = value.Jurusan;
            Gender = value.Gender;
            Email = value.Email;
            HapusSemuaError();
            PesanStatus = "";
            BeriTahuModeForm();
        }
    }

    private void Tambah()
    {
        if (!Validasi())
        {
            return;
        }

        var baru = AmbilDariForm();
        Jalankan(() => _repository.Tambah(baru), $"{baru.Nama} berhasil ditambahkan.");
    }

    private void Ubah()
    {
        if (!ModeUbah || !Validasi())
        {
            return;
        }

        var data = AmbilDariForm();
        data.Id = _idTerpilih;
        Jalankan(() => _repository.Ubah(data), $"Data {data.Nama} berhasil diperbarui.");
    }

    private void Hapus()
    {
        if (!ModeUbah)
        {
            return;
        }

        if (!_dialog.Konfirmasi($"Hapus data {Nama} ({Nim})?\nData yang dihapus tidak dapat dikembalikan.", "Konfirmasi Hapus"))
        {
            return;
        }

        string nama = Nama;
        int id = _idTerpilih;
        Jalankan(() => _repository.Hapus(id), $"Data {nama} berhasil dihapus.");
    }

    private void Jalankan(Action aksi, string pesanBerhasil)
    {
        try
        {
            aksi();
            KosongkanForm();
            MuatSemua();
            TampilkanStatus(pesanBerhasil, true);
        }
        catch (SqlException ex) when (ex.Number is 2627 or 2601)
        {
            ErrorNim = "NIM sudah terdaftar.";
            TampilkanStatus("NIM sudah digunakan mahasiswa lain.", false);
        }
        catch (SqlException ex)
        {
            TampilkanStatus("Gagal menyimpan ke database: " + ex.Message, false);
        }
    }

    private bool Validasi()
    {
        HapusSemuaError();

        string nim = Nim.Trim();
        string email = Email.Trim();

        if (nim.Length == 0)
        {
            ErrorNim = "NIM wajib diisi.";
        }
        else if (!PolaNim.IsMatch(nim))
        {
            ErrorNim = "NIM harus berupa angka, minimal 5 digit.";
        }
        else
        {
            try
            {
                if (_repository.NimSudahAda(nim, _idTerpilih))
                {
                    ErrorNim = "NIM sudah terdaftar.";
                }
            }
            catch (SqlException ex)
            {
                TampilkanStatus("Gagal memeriksa NIM: " + ex.Message, false);
                return false;
            }
        }

        if (Nama.Trim().Length == 0)
        {
            ErrorNama = "Nama wajib diisi.";
        }
        else if (Nama.Trim().Length < 3)
        {
            ErrorNama = "Nama minimal 3 karakter.";
        }

        if (string.IsNullOrEmpty(Jurusan))
        {
            ErrorJurusan = "Pilih jurusan.";
        }

        if (string.IsNullOrEmpty(Gender))
        {
            ErrorGender = "Pilih jenis kelamin.";
        }

        if (email.Length == 0)
        {
            ErrorEmail = "Email wajib diisi.";
        }
        else if (!PolaEmail.IsMatch(email))
        {
            ErrorEmail = "Format email tidak valid, contoh: nama@student.its.ac.id";
        }

        bool valid = ErrorNim.Length == 0 && ErrorNama.Length == 0 && ErrorJurusan.Length == 0
                     && ErrorGender.Length == 0 && ErrorEmail.Length == 0;

        if (!valid)
        {
            TampilkanStatus("Periksa kembali kolom yang ditandai.", false);
        }

        return valid;
    }

    private Mahasiswa AmbilDariForm() => new()
    {
        Nim = Nim.Trim(),
        Nama = Nama.Trim(),
        Jurusan = Jurusan ?? "",
        Gender = Gender ?? "",
        Email = Email.Trim(),
    };

    private void KosongkanForm()
    {
        _idTerpilih = 0;
        _mahasiswaTerpilih = null;
        BeriTahu(nameof(MahasiswaTerpilih));

        Nim = "";
        Nama = "";
        Jurusan = null;
        Gender = null;
        Email = "";
        HapusSemuaError();
        PesanStatus = "";
        BeriTahuModeForm();
    }

    private void MuatSemua()
    {
        MuatStatistik();
        MuatDaftar();
    }

    private void MuatDaftar()
    {
        try
        {
            DaftarMahasiswa.Clear();
            foreach (var m in _repository.Cari(KataKunci))
            {
                DaftarMahasiswa.Add(m);
            }
        }
        catch (SqlException ex)
        {
            TampilkanStatus("Gagal memuat data: " + ex.Message, false);
        }

        BeriTahu(nameof(InfoDaftar));
    }

    private void MuatStatistik()
    {
        try
        {
            var statistik = _repository.AmbilStatistik();
            Total = statistik.Total;
            JumlahLakiLaki = statistik.LakiLaki;
            JumlahPerempuan = statistik.Perempuan;

            StatistikPerJurusan.Clear();
            foreach (var item in statistik.PerJurusan)
            {
                StatistikPerJurusan.Add(item);
            }
        }
        catch (SqlException ex)
        {
            TampilkanStatus("Gagal memuat statistik: " + ex.Message, false);
        }
    }

    private void HapusSemuaError()
    {
        ErrorNim = "";
        ErrorNama = "";
        ErrorJurusan = "";
        ErrorGender = "";
        ErrorEmail = "";
    }

    private void TampilkanStatus(string pesan, bool berhasil)
    {
        StatusBerhasil = berhasil;
        PesanStatus = pesan;
    }

    private void BeriTahuModeForm()
    {
        BeriTahu(nameof(ModeUbah));
        BeriTahu(nameof(JudulForm));
        BeriTahu(nameof(SubjudulForm));
        CommandManager.InvalidateRequerySuggested();
    }
}

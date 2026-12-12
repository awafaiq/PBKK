using System.Collections.ObjectModel;
using System.Data;
using System.Windows.Input;
using KrsMahasiswaApp.Data;
using KrsMahasiswaApp.Models;
using Microsoft.Data.SqlClient;

namespace KrsMahasiswaApp.ViewModels;

public class JendelaUtamaViewModel : ViewModelDasar
{
    private readonly RepositoriKrs _repositori;
    private bool _siap;

    private JenisTampilan _tampilanTerpilih;
    private PilihanProdi? _prodiTerpilih;
    private string _kataKunci = "";
    private DataView? _data;

    private int _jumlahMahasiswa;
    private int _jumlahProdi;
    private int _jumlahMataKuliah;
    private int _krsAktif;
    private int _totalSks;

    private string _pesanStatus = "";
    private bool _statusError;

    public JendelaUtamaViewModel(RepositoriKrs repositori)
    {
        _repositori = repositori;
        DaftarTampilan = repositori.DaftarTampilan;
        _tampilanTerpilih = DaftarTampilan[0];
        MuatUlangCommand = new PerintahRelay(MuatUlang);

        MuatUlang();
    }

    public IReadOnlyList<JenisTampilan> DaftarTampilan { get; }
    public ObservableCollection<PilihanProdi> DaftarProdi { get; } = new();
    public ICommand MuatUlangCommand { get; }

    public JenisTampilan TampilanTerpilih
    {
        get => _tampilanTerpilih;
        set
        {
            if (value != null && Atur(ref _tampilanTerpilih, value))
            {
                BeriTahu(nameof(KeteranganTampilan));
                MuatData();
            }
        }
    }

    public string KeteranganTampilan => TampilanTerpilih.Keterangan;

    public PilihanProdi? ProdiTerpilih
    {
        get => _prodiTerpilih;
        set
        {
            if (Atur(ref _prodiTerpilih, value))
            {
                MuatData();
            }
        }
    }

    public string KataKunci
    {
        get => _kataKunci;
        set
        {
            if (Atur(ref _kataKunci, value))
            {
                MuatData();
            }
        }
    }

    public DataView? Data { get => _data; private set => Atur(ref _data, value); }

    public int JumlahMahasiswa { get => _jumlahMahasiswa; private set => Atur(ref _jumlahMahasiswa, value); }
    public int JumlahProdi { get => _jumlahProdi; private set => Atur(ref _jumlahProdi, value); }
    public int JumlahMataKuliah { get => _jumlahMataKuliah; private set => Atur(ref _jumlahMataKuliah, value); }
    public int KrsAktif { get => _krsAktif; private set => Atur(ref _krsAktif, value); }
    public int TotalSks { get => _totalSks; private set => Atur(ref _totalSks, value); }

    public string PesanStatus { get => _pesanStatus; private set => Atur(ref _pesanStatus, value); }
    public bool StatusError { get => _statusError; private set => Atur(ref _statusError, value); }

    private void MuatUlang()
    {
        _siap = false;

        try
        {
            int prodiSebelumnya = ProdiTerpilih?.ProdiId ?? 0;

            DaftarProdi.Clear();
            foreach (var prodi in _repositori.AmbilProgramStudi())
            {
                DaftarProdi.Add(prodi);
            }

            ProdiTerpilih = DaftarProdi.FirstOrDefault(p => p.ProdiId == prodiSebelumnya) ?? DaftarProdi.FirstOrDefault();

            var ringkasan = _repositori.AmbilRingkasan();
            JumlahMahasiswa = ringkasan.JumlahMahasiswa;
            JumlahProdi = ringkasan.JumlahProdi;
            JumlahMataKuliah = ringkasan.JumlahMataKuliah;
            KrsAktif = ringkasan.KrsAktif;
            TotalSks = ringkasan.TotalSksDiambil;
        }
        catch (Exception ex)
        {
            TampilkanError(ex);
            return;
        }
        finally
        {
            _siap = true;
        }

        MuatData();
    }

    private void MuatData()
    {
        if (!_siap)
        {
            return;
        }

        try
        {
            var tabel = _repositori.AmbilData(TampilanTerpilih, ProdiTerpilih?.ProdiId ?? 0, KataKunci);
            Data = tabel.DefaultView;
            StatusError = false;
            PesanStatus = $"{tabel.Rows.Count} baris · {TampilanTerpilih.Nama} · dimuat {DateTime.Now:HH:mm:ss}";
        }
        catch (Exception ex)
        {
            TampilkanError(ex);
        }
    }

    private void TampilkanError(Exception ex)
    {
        Data = null;
        StatusError = true;
        PesanStatus = ex is SqlException { Number: 4060 }
            ? $"Database {KoneksiDatabase.NamaDatabase} belum ada. Jalankan skrip di folder database terlebih dahulu."
            : "Gagal terhubung ke database: " + ex.Message;
    }
}

using System.Collections.ObjectModel;
using System.ComponentModel;
using System.Text.RegularExpressions;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Data;
using System.Windows.Input;
using System.Windows.Media;

namespace PendaftaranMahasiswa;

public partial class JendelaPendaftaran : Window
{
    private readonly ObservableCollection<Mahasiswa> _daftarMahasiswa = new();

    private readonly ICollectionView _tampilanTabel;

    private readonly Dictionary<Control, TextBlock> _labelError;

    private static readonly Regex PolaNim = new(@"^\d{10}$");
    private static readonly Regex PolaEmail = new(@"^[^@\s]+@[^@\s]+\.[^@\s]+$");

    private static readonly SolidColorBrush LatarSukses = new(Color.FromRgb(0xEC, 0xFD, 0xF3));
    private static readonly SolidColorBrush TeksSukses = new(Color.FromRgb(0x15, 0x80, 0x3D));
    private static readonly SolidColorBrush LatarGagal = new(Color.FromRgb(0xFE, 0xF2, 0xF2));
    private static readonly SolidColorBrush TeksGagal = new(Color.FromRgb(0xB9, 0x1C, 0x1C));

    public JendelaPendaftaran()
    {
        InitializeComponent();

        _tampilanTabel = CollectionViewSource.GetDefaultView(_daftarMahasiswa);
        _tampilanTabel.Filter = SaringData;
        dgMahasiswa.ItemsSource = _tampilanTabel;

        dpTanggalLahir.DisplayDateEnd = DateTime.Today;

        _labelError = new Dictionary<Control, TextBlock>
        {
            [txtNim] = errNim,
            [txtNama] = errNama,
            [rbLaki] = errJenisKelamin,
            [dpTanggalLahir] = errTanggalLahir,
            [cmbProdi] = errProdi,
            [txtEmail] = errEmail,
            [txtAlamat] = errAlamat,
            [chkSetuju] = errSetuju,
        };
        PasangPenghapusError();

        IsiDataContoh();
        PerbaruiRingkasan();
    }

    private void BtnDaftar_Click(object sender, RoutedEventArgs e)
    {
        if (!ValidasiForm())
        {
            TampilkanStatus("Periksa kembali kolom yang ditandai merah.", berhasil: false);
            return;
        }

        var baru = new Mahasiswa
        {
            Nim = txtNim.Text.Trim(),
            Nama = txtNama.Text.Trim(),
            JenisKelamin = rbLaki.IsChecked == true ? "Laki-laki" : "Perempuan",
            TanggalLahir = dpTanggalLahir.SelectedDate!.Value,
            Prodi = ((ComboBoxItem)cmbProdi.SelectedItem).Content?.ToString() ?? "",
            Email = txtEmail.Text.Trim(),
            Alamat = txtAlamat.Text.Trim(),
        };
        _daftarMahasiswa.Add(baru);

        txtCari.Clear();
        dgMahasiswa.SelectedItem = baru;
        dgMahasiswa.ScrollIntoView(baru);

        KosongkanForm();
        PerbaruiRingkasan();
        TampilkanStatus($"✓ {baru.Nama} berhasil didaftarkan.", berhasil: true);
    }

    private void BtnReset_Click(object sender, RoutedEventArgs e)
    {
        KosongkanForm();
        kotakStatus.Visibility = Visibility.Collapsed;
    }

    private void BtnHapus_Click(object sender, RoutedEventArgs e)
    {
        if (dgMahasiswa.SelectedItem is not Mahasiswa terpilih)
            return;

        MessageBoxResult jawaban = MessageBox.Show(
            $"Hapus data {terpilih.Nama} ({terpilih.Nim})?\nData yang dihapus tidak bisa dikembalikan.",
            "Konfirmasi Hapus",
            MessageBoxButton.YesNo,
            MessageBoxImage.Warning);

        if (jawaban == MessageBoxResult.Yes)
        {
            _daftarMahasiswa.Remove(terpilih);
            PerbaruiRingkasan();
        }
    }

    private bool ValidasiForm()
    {
        HapusSemuaError();

        string nim = txtNim.Text.Trim();
        string nama = txtNama.Text.Trim();
        string email = txtEmail.Text.Trim();
        string alamat = txtAlamat.Text.Trim();
        DateTime? tanggalLahir = dpTanggalLahir.SelectedDate;

        if (nim.Length == 0)
            TandaiError(txtNim, "NIM wajib diisi.");
        else if (!PolaNim.IsMatch(nim))
            TandaiError(txtNim, "NIM harus terdiri dari 10 digit angka.");
        else if (_daftarMahasiswa.Any(m => m.Nim == nim))
            TandaiError(txtNim, $"NIM {nim} sudah terdaftar.");

        if (nama.Length == 0)
            TandaiError(txtNama, "Nama lengkap wajib diisi.");
        else if (nama.Length < 3)
            TandaiError(txtNama, "Nama minimal 3 karakter.");

        if (rbLaki.IsChecked != true && rbPerempuan.IsChecked != true)
            TandaiError(rbLaki, "Pilih jenis kelamin.");

        if (tanggalLahir == null)
            TandaiError(dpTanggalLahir, "Tanggal lahir wajib diisi.");
        else if (tanggalLahir.Value.Date > DateTime.Today)
            TandaiError(dpTanggalLahir, "Tanggal lahir tidak boleh di masa depan.");
        else if (tanggalLahir.Value.Date > DateTime.Today.AddYears(-15))
            TandaiError(dpTanggalLahir, "Umur minimal 15 tahun.");

        if (cmbProdi.SelectedItem == null)
            TandaiError(cmbProdi, "Pilih program studi.");

        if (email.Length == 0)
            TandaiError(txtEmail, "Email wajib diisi.");
        else if (!PolaEmail.IsMatch(email))
            TandaiError(txtEmail, "Format email tidak valid, contoh: nama@student.its.ac.id");

        if (alamat.Length == 0)
            TandaiError(txtAlamat, "Alamat wajib diisi.");

        if (chkSetuju.IsChecked != true)
            TandaiError(chkSetuju, "Centang pernyataan ini terlebih dahulu.");

        Control? pertamaSalah = _labelError.FirstOrDefault(p => p.Value.Visibility == Visibility.Visible).Key;
        pertamaSalah?.Focus();
        return pertamaSalah == null;
    }

    private void TandaiError(Control input, string pesan)
    {
        TextBlock label = _labelError[input];
        label.Text = pesan;
        label.Visibility = Visibility.Visible;
        input.Tag = "error";
    }

    private void HapusError(Control input)
    {
        _labelError[input].Visibility = Visibility.Collapsed;
        input.Tag = null;
    }

    private void HapusSemuaError()
    {
        foreach (Control input in _labelError.Keys)
            HapusError(input);
    }

    private void PasangPenghapusError()
    {
        txtNim.TextChanged += (_, _) => HapusError(txtNim);
        txtNama.TextChanged += (_, _) => HapusError(txtNama);
        txtEmail.TextChanged += (_, _) => HapusError(txtEmail);
        txtAlamat.TextChanged += (_, _) => HapusError(txtAlamat);
        rbLaki.Checked += (_, _) => HapusError(rbLaki);
        rbPerempuan.Checked += (_, _) => HapusError(rbLaki);
        dpTanggalLahir.SelectedDateChanged += (_, _) => HapusError(dpTanggalLahir);
        cmbProdi.SelectionChanged += (_, _) => HapusError(cmbProdi);
        chkSetuju.Checked += (_, _) => HapusError(chkSetuju);
    }

    private void TxtNim_PreviewTextInput(object sender, TextCompositionEventArgs e)
    {
        e.Handled = !e.Text.All(char.IsDigit);
    }

    private bool SaringData(object item)
    {
        string kataKunci = txtCari.Text.Trim();
        if (kataKunci.Length == 0 || item is not Mahasiswa m)
            return true;

        return m.Nim.Contains(kataKunci, StringComparison.OrdinalIgnoreCase)
            || m.Nama.Contains(kataKunci, StringComparison.OrdinalIgnoreCase)
            || m.Prodi.Contains(kataKunci, StringComparison.OrdinalIgnoreCase);
    }

    private void TxtCari_TextChanged(object sender, TextChangedEventArgs e)
    {
        if (_tampilanTabel == null) return;
        _tampilanTabel.Refresh();
        PerbaruiRingkasan();
    }

    private void DgMahasiswa_SelectionChanged(object sender, SelectionChangedEventArgs e)
    {
        btnHapus.IsEnabled = dgMahasiswa.SelectedItem is Mahasiswa;
    }

    private void PerbaruiRingkasan()
    {
        int total = _daftarMahasiswa.Count;
        int tampil = _tampilanTabel.Cast<object>().Count();

        txtTotal.Text = $"{total} mahasiswa terdaftar";

        txtInfoTabel.Text = txtCari.Text.Trim().Length > 0
            ? $"Menampilkan {tampil} dari {total} data"
            : "Pilih baris untuk melihat detail";

        if (total == 0)
        {
            txtKosong.Text = "Belum ada data.\nIsi formulir di samping untuk mendaftarkan mahasiswa.";
            txtKosong.Visibility = Visibility.Visible;
        }
        else if (tampil == 0)
        {
            txtKosong.Text = "Tidak ada data yang cocok dengan pencarian.";
            txtKosong.Visibility = Visibility.Visible;
        }
        else
        {
            txtKosong.Visibility = Visibility.Collapsed;
        }
    }

    private void KosongkanForm()
    {
        txtNim.Clear();
        txtNama.Clear();
        rbLaki.IsChecked = false;
        rbPerempuan.IsChecked = false;
        dpTanggalLahir.SelectedDate = null;
        cmbProdi.SelectedIndex = -1;
        txtEmail.Clear();
        txtAlamat.Clear();
        chkSetuju.IsChecked = false;
        HapusSemuaError();
        txtNim.Focus();
    }

    private void TampilkanStatus(string pesan, bool berhasil)
    {
        txtStatus.Text = pesan;
        txtStatus.Foreground = berhasil ? TeksSukses : TeksGagal;
        kotakStatus.Background = berhasil ? LatarSukses : LatarGagal;
        kotakStatus.Visibility = Visibility.Visible;
    }

    private void IsiDataContoh()
    {
        _daftarMahasiswa.Add(new Mahasiswa
        {
            Nim = "5025241048", Nama = "Candra Wijaya", JenisKelamin = "Laki-laki",
            TanggalLahir = new DateTime(2006, 3, 14), Prodi = "Teknik Informatika",
            Email = "candra@student.its.ac.id", Alamat = "Jl. Keputih Tegal No. 12, Surabaya",
        });
        _daftarMahasiswa.Add(new Mahasiswa
        {
            Nim = "5026241021", Nama = "Salsabila Putri", JenisKelamin = "Perempuan",
            TanggalLahir = new DateTime(2005, 11, 2), Prodi = "Sistem Informasi",
            Email = "salsa@student.its.ac.id", Alamat = "Jl. Mulyosari No. 45, Surabaya",
        });
    }
}

using System.Windows;
using ManajemenMahasiswa.Data;
using ManajemenMahasiswa.Views;

namespace ManajemenMahasiswa;

public partial class App : Application
{
    protected override void OnStartup(StartupEventArgs e)
    {
        base.OnStartup(e);

        try
        {
            KoneksiDatabase.Inisialisasi();
        }
        catch (Exception ex)
        {
            MessageBox.Show(
                "Gagal terhubung ke SQL Server.\n\n" +
                "Pastikan SQL Server LocalDB sudah terpasang, lalu coba lagi.\n\n" +
                "Detail: " + ex.Message,
                "Koneksi Database",
                MessageBoxButton.OK,
                MessageBoxImage.Error);
            Shutdown();
            return;
        }

        var jendela = new JendelaUtama();
        MainWindow = jendela;
        jendela.Show();
    }
}

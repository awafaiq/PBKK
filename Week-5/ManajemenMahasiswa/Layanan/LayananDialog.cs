using System.Windows;

namespace ManajemenMahasiswa.Layanan;

public class LayananDialog : ILayananDialog
{
    public bool Konfirmasi(string pesan, string judul)
    {
        return MessageBox.Show(pesan, judul, MessageBoxButton.YesNo, MessageBoxImage.Warning) == MessageBoxResult.Yes;
    }
}

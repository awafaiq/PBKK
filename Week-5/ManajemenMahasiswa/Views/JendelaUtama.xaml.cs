using System.Windows;
using ManajemenMahasiswa.Data;
using ManajemenMahasiswa.Layanan;
using ManajemenMahasiswa.ViewModels;

namespace ManajemenMahasiswa.Views;

public partial class JendelaUtama : Window
{
    public JendelaUtama()
    {
        InitializeComponent();
        DataContext = new JendelaUtamaViewModel(new MahasiswaRepository(), new LayananDialog());
    }
}

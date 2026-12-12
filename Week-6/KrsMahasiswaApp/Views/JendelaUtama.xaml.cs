using System.Windows;
using KrsMahasiswaApp.Data;
using KrsMahasiswaApp.ViewModels;

namespace KrsMahasiswaApp.Views;

public partial class JendelaUtama : Window
{
    public JendelaUtama()
    {
        InitializeComponent();
        DataContext = new JendelaUtamaViewModel(new RepositoriKrs());
    }
}

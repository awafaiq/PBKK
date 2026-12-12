using System.ComponentModel;
using System.Runtime.CompilerServices;

namespace ManajemenMahasiswa.ViewModels;

public abstract class ViewModelDasar : INotifyPropertyChanged
{
    public event PropertyChangedEventHandler? PropertyChanged;

    protected void BeriTahu([CallerMemberName] string? namaProperti = null)
    {
        PropertyChanged?.Invoke(this, new PropertyChangedEventArgs(namaProperti));
    }

    protected bool Atur<T>(ref T field, T nilai, [CallerMemberName] string? namaProperti = null)
    {
        if (EqualityComparer<T>.Default.Equals(field, nilai))
        {
            return false;
        }

        field = nilai;
        BeriTahu(namaProperti);
        return true;
    }
}

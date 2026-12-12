using System.Windows.Input;

namespace ManajemenMahasiswa.ViewModels;

public class PerintahRelay : ICommand
{
    private readonly Action _jalankan;
    private readonly Func<bool>? _bolehJalan;

    public PerintahRelay(Action jalankan, Func<bool>? bolehJalan = null)
    {
        _jalankan = jalankan;
        _bolehJalan = bolehJalan;
    }

    public event EventHandler? CanExecuteChanged
    {
        add => CommandManager.RequerySuggested += value;
        remove => CommandManager.RequerySuggested -= value;
    }

    public bool CanExecute(object? parameter) => _bolehJalan == null || _bolehJalan();

    public void Execute(object? parameter) => _jalankan();
}

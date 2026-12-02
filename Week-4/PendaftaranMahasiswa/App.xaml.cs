using System.Globalization;
using System.Windows;
using System.Windows.Markup;

namespace PendaftaranMahasiswa;

public partial class App : Application
{
    protected override void OnStartup(StartupEventArgs e)
    {
        var indonesia = new CultureInfo("id-ID");
        CultureInfo.DefaultThreadCurrentCulture = indonesia;
        CultureInfo.DefaultThreadCurrentUICulture = indonesia;
        FrameworkElement.LanguageProperty.OverrideMetadata(
            typeof(FrameworkElement),
            new FrameworkPropertyMetadata(XmlLanguage.GetLanguage(indonesia.IetfLanguageTag)));

        base.OnStartup(e);
    }
}

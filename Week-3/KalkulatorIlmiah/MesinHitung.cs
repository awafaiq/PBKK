using System.Globalization;

namespace KalkulatorIlmiah;
public class KesalahanHitung : Exception
{
    public KesalahanHitung(string pesan) : base(pesan) { }
}

public class MesinHitung
{
    private static readonly string[] DaftarFungsi = { "sin", "cos", "tan", "ln", "log", "√" };
    private string _teks = "";
    private int _posisi;
    public bool ModeDerajat { get; set; } = true;
    public double Hitung(string ekspresi)
    {
        if (string.IsNullOrWhiteSpace(ekspresi))
            throw new KesalahanHitung("Ekspresi kosong");

        int kurungBuka = ekspresi.Count(c => c == '(');
        int kurungTutup = ekspresi.Count(c => c == ')');

        if (kurungTutup > kurungBuka)
            throw new KesalahanHitung("Kurung tidak seimbang");

        _teks = ekspresi.Replace(" ", "") + new string(')', kurungBuka - kurungTutup);
        _posisi = 0;

        double hasil = BacaPenjumlahan();

        if (_posisi < _teks.Length)
            throw new KesalahanHitung("Ekspresi tidak valid");
        if (double.IsNaN(hasil) || double.IsInfinity(hasil))
            throw new KesalahanHitung("Hasil di luar jangkauan");
        hasil = Math.Round(hasil, 10);
        return hasil == 0 ? 0 : hasil;
    }

    private double BacaPenjumlahan()
    {
        double nilai = BacaPerkalian();
        while (_posisi < _teks.Length)
        {
            char c = _teks[_posisi];
            if (c == '+') { _posisi++; nilai += BacaPerkalian(); }
            else if (c == '−' || c == '-') { _posisi++; nilai -= BacaPerkalian(); }
            else break;
        }
        return nilai;
    }

    private double BacaPerkalian()
    {
        double nilai = BacaNegatif();
        while (_posisi < _teks.Length)
        {
            char c = _teks[_posisi];
            if (c == '×' || c == '*')
            {
                _posisi++;
                nilai *= BacaNegatif();
            }
            else if (c == '÷' || c == '/')
            {
                _posisi++;
                double pembagi = BacaNegatif();
                if (pembagi == 0)
                    throw new KesalahanHitung("Tidak bisa dibagi nol");
                nilai /= pembagi;
            }
            else if (c == '(' || c == 'π' || char.IsLetter(c) || c == '√')
            {
                nilai *= BacaNegatif();
            }
            else break;
        }
        return nilai;
    }

    private double BacaNegatif()
    {
        if (_posisi < _teks.Length && (_teks[_posisi] == '−' || _teks[_posisi] == '-'))
        {
            _posisi++;
            return -BacaNegatif();
        }
        return BacaPangkat();
    }

    private double BacaPangkat()
    {
        double basis = BacaPersen();
        if (_posisi < _teks.Length && _teks[_posisi] == '^')
        {
            _posisi++;
            return Math.Pow(basis, BacaNegatif());
        }
        return basis;
    }

    private double BacaPersen()
    {
        double nilai = BacaNilai();
        while (_posisi < _teks.Length && _teks[_posisi] == '%')
        {
            _posisi++;
            nilai /= 100;
        }
        return nilai;
    }
    private double BacaNilai()
    {
        if (_posisi >= _teks.Length)
            throw new KesalahanHitung("Ekspresi belum lengkap");

        char c = _teks[_posisi];

        if (char.IsDigit(c) || c == '.')
            return BacaAngka();

        if (c == 'π')
        {
            _posisi++;
            return Math.PI;
        }

        if (c == '(')
        {
            _posisi++;
            double isi = BacaPenjumlahan();
            HarusAda(')');
            return isi;
        }

        foreach (string fungsi in DaftarFungsi)
        {
            if (string.CompareOrdinal(_teks, _posisi, fungsi, 0, fungsi.Length) == 0)
            {
                _posisi += fungsi.Length;
                HarusAda('(');
                double argumen = BacaPenjumlahan();
                HarusAda(')');
                return TerapkanFungsi(fungsi, argumen);
            }
        }

        throw new KesalahanHitung("Ekspresi tidak valid");
    }

    private double BacaAngka()
    {
        int awal = _posisi;
        while (_posisi < _teks.Length && (char.IsDigit(_teks[_posisi]) || _teks[_posisi] == '.'))
            _posisi++;

        if (_posisi + 1 < _teks.Length && _teks[_posisi] == 'E')
        {
            int cadangan = _posisi;
            _posisi++;
            if (_teks[_posisi] == '+' || _teks[_posisi] == '-' || _teks[_posisi] == '−')
                _posisi++;
            if (_posisi < _teks.Length && char.IsDigit(_teks[_posisi]))
            {
                while (_posisi < _teks.Length && char.IsDigit(_teks[_posisi]))
                    _posisi++;
            }
            else
            {
                _posisi = cadangan;
            }
        }

        string potongan = _teks.Substring(awal, _posisi - awal).Replace('−', '-');
        if (!double.TryParse(potongan, NumberStyles.Float, CultureInfo.InvariantCulture, out double angka))
            throw new KesalahanHitung("Angka tidak valid");
        return angka;
    }

    private double TerapkanFungsi(string fungsi, double x)
    {
        double sudut = ModeDerajat ? x * Math.PI / 180.0 : x;

        switch (fungsi)
        {
            case "sin":
                return Math.Sin(sudut);
            case "cos":
                return Math.Cos(sudut);
            case "tan":
                if (Math.Abs(Math.Cos(sudut)) < 1e-12)
                    throw new KesalahanHitung("tan tidak terdefinisi");
                return Math.Tan(sudut);
            case "ln":
                if (x <= 0) throw new KesalahanHitung("ln butuh bilangan > 0");
                return Math.Log(x);
            case "log":
                if (x <= 0) throw new KesalahanHitung("log butuh bilangan > 0");
                return Math.Log10(x);
            case "√":
                if (x < 0) throw new KesalahanHitung("Akar bilangan negatif");
                return Math.Sqrt(x);
            default:
                throw new KesalahanHitung("Fungsi tidak dikenal");
        }
    }

    private void HarusAda(char karakter)
    {
        if (_posisi >= _teks.Length || _teks[_posisi] != karakter)
            throw new KesalahanHitung("Ekspresi tidak valid");
        _posisi++;
    }
    public static string Format(double angka)
    {
        double mutlak = Math.Abs(angka);
        if (mutlak != 0 && (mutlak >= 1e15 || mutlak < 1e-9))
            return angka.ToString("0.######E+0", CultureInfo.InvariantCulture);
        return angka.ToString("0.##########", CultureInfo.InvariantCulture);
    }
}

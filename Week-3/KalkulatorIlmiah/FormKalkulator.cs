namespace KalkulatorIlmiah;

public partial class FormKalkulator : Form
{
    private static readonly Color WarnaLatar = Color.FromArgb(244, 245, 247);
    private static readonly Color WarnaKartu = Color.White;
    private static readonly Color WarnaTeks = Color.FromArgb(31, 41, 55);
    private static readonly Color WarnaTeksRedup = Color.FromArgb(107, 114, 128);
    private static readonly Color WarnaPratinjau = Color.FromArgb(156, 163, 175);
    private static readonly Color WarnaOperator = Color.FromArgb(236, 238, 245);
    private static readonly Color WarnaAksen = Color.FromArgb(79, 70, 229);
    private static readonly Color WarnaAksenMuda = Color.FromArgb(224, 231, 255);
    private static readonly Color WarnaMerah = Color.FromArgb(220, 38, 38);
    private static readonly Color WarnaPilihRiwayat = Color.FromArgb(243, 244, 246);

    private readonly Font _fontTombol = new("Segoe UI", 14F);
    private readonly Font _fontTombolKecil = new("Segoe UI", 10.5F);
    private readonly Font _fontEkspresi = new("Segoe UI", 12F);
    private readonly Font _fontHasil = new("Segoe UI Semibold", 28F);
    private readonly Font _fontPesanError = new("Segoe UI", 15F);
    private readonly Font _fontRiwayatKecil = new("Segoe UI", 9F);
    private readonly Font _fontRiwayatBesar = new("Segoe UI Semibold", 12F);

    private Label lblEkspresi = null!;
    private Label lblHasil = null!;
    private Label lblRiwayatKosong = null!;
    private ListBox lstRiwayat = null!;
    private Button btnMode = null!;

    private readonly MesinHitung _mesin = new();
    private string _ekspresi = "";
    private bool _baruSelesai;
    private double _hasilTerakhir;

    private const string Operator = "+−×÷^";

    public FormKalkulator()
    {
        InitializeComponent();
        SiapkanTampilan();
        PerbaruiTampilan();
    }

    private void SiapkanTampilan()
    {
        SuspendLayout();

        BackColor = WarnaLatar;
        Padding = new Padding(12);
        StartPosition = FormStartPosition.CenterScreen;
        MinimumSize = new Size(600, 540);
        KeyPreview = true;
        KeyPress += FormKalkulator_KeyPress;

        var tataUtama = new TableLayoutPanel
        {
            Dock = DockStyle.Fill,
            ColumnCount = 2,
            RowCount = 1,
        };
        tataUtama.ColumnStyles.Add(new ColumnStyle(SizeType.Percent, 66F));
        tataUtama.ColumnStyles.Add(new ColumnStyle(SizeType.Percent, 34F));
        tataUtama.RowStyles.Add(new RowStyle(SizeType.Percent, 100F));

        tataUtama.Controls.Add(BuatKolomKalkulator(), 0, 0);
        tataUtama.Controls.Add(BuatPanelRiwayat(), 1, 0);

        Controls.Add(tataUtama);
        ResumeLayout(true);
    }

    private Control BuatKolomKalkulator()
    {
        var kolom = new TableLayoutPanel
        {
            Dock = DockStyle.Fill,
            ColumnCount = 1,
            RowCount = 3,
            Margin = new Padding(0, 0, 6, 0),
        };
        kolom.ColumnStyles.Add(new ColumnStyle(SizeType.Percent, 100F));
        kolom.RowStyles.Add(new RowStyle(SizeType.Percent, 24F));
        kolom.RowStyles.Add(new RowStyle(SizeType.Percent, 25F));
        kolom.RowStyles.Add(new RowStyle(SizeType.Percent, 51F));

        kolom.Controls.Add(BuatLayar(), 0, 0);
        kolom.Controls.Add(BuatTombolIlmiah(), 0, 1);
        kolom.Controls.Add(BuatKeypad(), 0, 2);
        return kolom;
    }
    private Control BuatLayar()
    {
        var layar = new Panel
        {
            Dock = DockStyle.Fill,
            BackColor = WarnaKartu,
            Padding = new Padding(16, 10, 16, 8),
            Margin = new Padding(3, 0, 3, 8),
        };

        lblEkspresi = new Label
        {
            Dock = DockStyle.Fill,
            Font = _fontEkspresi,
            ForeColor = WarnaTeksRedup,
            TextAlign = ContentAlignment.BottomRight,
        };

        lblHasil = new Label
        {
            Dock = DockStyle.Bottom,
            Height = 58,
            Font = _fontHasil,
            ForeColor = WarnaTeks,
            TextAlign = ContentAlignment.MiddleRight,
            AutoEllipsis = true,
            Text = "0",
        };

        layar.Controls.Add(lblHasil);
        layar.Controls.Add(lblEkspresi);
        lblEkspresi.BringToFront();
        return layar;
    }
    private Control BuatTombolIlmiah()
    {
        var grid = BuatGrid(4, 3);
        grid.Margin = new Padding(0, 0, 0, 6);

        btnMode = BuatTombol("DEG", _fontTombolKecil, WarnaAksenMuda, WarnaAksen);
        btnMode.Click += (_, _) => GantiMode();

        TambahTombolIlmiah(grid, "sin", () => TambahFungsi("sin("));
        TambahTombolIlmiah(grid, "cos", () => TambahFungsi("cos("));
        TambahTombolIlmiah(grid, "tan", () => TambahFungsi("tan("));
        grid.Controls.Add(btnMode);

        TambahTombolIlmiah(grid, "ln", () => TambahFungsi("ln("));
        TambahTombolIlmiah(grid, "log", () => TambahFungsi("log("));
        TambahTombolIlmiah(grid, "√x", () => TambahFungsi("√("));
        TambahTombolIlmiah(grid, "x²", TambahKuadrat);

        TambahTombolIlmiah(grid, "xʸ", () => TambahOperator("^"));
        TambahTombolIlmiah(grid, "π", TambahPi);
        TambahTombolIlmiah(grid, "(", () => TambahFungsi("("));
        TambahTombolIlmiah(grid, ")", TambahKurungTutup);

        return grid;
    }
    private Control BuatKeypad()
    {
        var grid = BuatGrid(4, 5);

        TambahTombolOperator(grid, "C", Bersihkan, WarnaMerah);
        TambahTombolOperator(grid, "⌫", Hapus);
        TambahTombolOperator(grid, "%", TambahPersen);
        TambahTombolOperator(grid, "÷", () => TambahOperator("÷"));

        foreach (string baris in new[] { "789×", "456−", "123+" })
        {
            for (int i = 0; i < 3; i++)
                TambahTombolAngka(grid, baris[i].ToString());
            string op = baris[3].ToString();
            TambahTombolOperator(grid, op, () => TambahOperator(op));
        }

        TambahTombolAngka(grid, "0");
        TambahTombolAngka(grid, ".");

        var btnSamaDengan = BuatTombol("=", _fontTombol, WarnaAksen, Color.White);
        btnSamaDengan.FlatAppearance.MouseOverBackColor = Color.FromArgb(67, 56, 202);
        btnSamaDengan.FlatAppearance.MouseDownBackColor = Color.FromArgb(55, 48, 163);
        btnSamaDengan.Click += (_, _) => SamaDengan();
        grid.Controls.Add(btnSamaDengan);
        grid.SetColumnSpan(btnSamaDengan, 2);

        return grid;
    }
    private Control BuatPanelRiwayat()
    {
        var panel = new Panel
        {
            Dock = DockStyle.Fill,
            BackColor = WarnaKartu,
            Padding = new Padding(12, 10, 12, 10),
            Margin = new Padding(6, 0, 3, 0),
        };

        var kepala = new Panel { 
            Dock = DockStyle.Top, Height = 32
        };
        var lblJudul = new Label
        {
            Text = "Riwayat",
            Dock = DockStyle.Fill,
            Font = new Font("Segoe UI Semibold", 11F),
            ForeColor = WarnaTeks,
            TextAlign = ContentAlignment.MiddleLeft,
        };
        var btnHapusRiwayat = BuatTombol("Hapus", _fontRiwayatKecil, WarnaKartu, WarnaTeksRedup);
        btnHapusRiwayat.Dock = DockStyle.Right;
        btnHapusRiwayat.Width = 60;
        btnHapusRiwayat.Margin = Padding.Empty;
        btnHapusRiwayat.Click += (_, _) => HapusRiwayat();
        kepala.Controls.Add(lblJudul);
        kepala.Controls.Add(btnHapusRiwayat);
        lblJudul.BringToFront();

        lblRiwayatKosong = new Label
        {
            Text = "Belum ada perhitungan.",
            Dock = DockStyle.Top,
            Height = 30,
            Font = _fontRiwayatKecil,
            ForeColor = WarnaPratinjau,
            TextAlign = ContentAlignment.MiddleLeft,
        };

        var lblPetunjuk = new Label
        {
            Text = "Klik dua kali untuk memakai hasil",
            Dock = DockStyle.Bottom,
            Height = 22,
            Font = _fontRiwayatKecil,
            ForeColor = WarnaPratinjau,
            TextAlign = ContentAlignment.MiddleCenter,
        };

        lstRiwayat = new ListBox
        {
            Dock = DockStyle.Fill,
            BorderStyle = BorderStyle.None,
            DrawMode = DrawMode.OwnerDrawFixed,
            IntegralHeight = false,
            BackColor = WarnaKartu,
        };
        lstRiwayat.ItemHeight = Math.Min(255, _fontRiwayatKecil.Height + _fontRiwayatBesar.Height + 14);
        lstRiwayat.DrawItem += LstRiwayat_DrawItem;
        lstRiwayat.DoubleClick += (_, _) => PakaiHasilRiwayat();

        panel.Controls.Add(lstRiwayat);
        panel.Controls.Add(lblPetunjuk);
        panel.Controls.Add(lblRiwayatKosong);
        panel.Controls.Add(kepala);
        lstRiwayat.BringToFront();
        return panel;
    }

    private static TableLayoutPanel BuatGrid(int kolom, int baris)
    {
        var grid = new TableLayoutPanel
        {
            Dock = DockStyle.Fill,
            ColumnCount = kolom,
            RowCount = baris,
            Margin = Padding.Empty,
        };
        for (int i = 0; i < kolom; i++)
            grid.ColumnStyles.Add(new ColumnStyle(SizeType.Percent, 100F / kolom));
        for (int i = 0; i < baris; i++)
            grid.RowStyles.Add(new RowStyle(SizeType.Percent, 100F / baris));
        return grid;
    }

    private static Button BuatTombol(string teks, Font font, Color latar, Color warnaTeks)
    {
        var tombol = new TombolDatar
        {
            Text = teks,
            Font = font,
            BackColor = latar,
            ForeColor = warnaTeks,
        };
        tombol.FlatAppearance.MouseOverBackColor = Gelapkan(latar, 0.05);
        tombol.FlatAppearance.MouseDownBackColor = Gelapkan(latar, 0.12);
        return tombol;
    }

    private void TambahTombolAngka(TableLayoutPanel grid, string angka)
    {
        var tombol = BuatTombol(angka, _fontTombol, WarnaKartu, WarnaTeks);
        tombol.Click += (_, _) => TambahAngka(angka);
        grid.Controls.Add(tombol);
    }

    private void TambahTombolOperator(TableLayoutPanel grid, string teks, Action aksi, Color? warnaTeks = null)
    {
        var tombol = BuatTombol(teks, _fontTombol, WarnaOperator, warnaTeks ?? WarnaAksen);
        tombol.Click += (_, _) => aksi();
        grid.Controls.Add(tombol);
    }

    private void TambahTombolIlmiah(TableLayoutPanel grid, string teks, Action aksi)
    {
        var tombol = BuatTombol(teks, _fontTombolKecil, WarnaLatar, WarnaTeks);
        tombol.FlatAppearance.MouseOverBackColor = Color.FromArgb(229, 231, 235);
        tombol.Click += (_, _) => aksi();
        grid.Controls.Add(tombol);
    }

    private static Color Gelapkan(Color warna, double kadar)
    {
        int Ubah(int c) => (int)Math.Max(0, c - 255 * kadar);
        return Color.FromArgb(warna.A, Ubah(warna.R), Ubah(warna.G), Ubah(warna.B));
    }

    private char KarakterTerakhir => _ekspresi.Length > 0 ? _ekspresi[^1] : '\0';

    private void MulaiBaruJikaSelesai()
    {
        if (_baruSelesai)
        {
            _ekspresi = "";
            _baruSelesai = false;
        }
    }

    private void LanjutkanDariHasil()
    {
        if (_baruSelesai)
        {
            _ekspresi = MesinHitung.Format(_hasilTerakhir).Replace('-', '−');
            _baruSelesai = false;
        }
    }

    private void TambahAngka(string angka)
    {
        MulaiBaruJikaSelesai();

        if (angka == ".")
        {
            int awalAngka = _ekspresi.Length;
            while (awalAngka > 0 && (char.IsDigit(_ekspresi[awalAngka - 1]) || _ekspresi[awalAngka - 1] == '.'))
                awalAngka--;
            string angkaSekarang = _ekspresi[awalAngka..];
            if (angkaSekarang.Contains('.'))
                return;
            if (angkaSekarang.Length == 0)
                angka = "0.";
        }

        _ekspresi += angka;
        PerbaruiTampilan();
    }

    private void TambahOperator(string op)
    {
        LanjutkanDariHasil();

        if (_ekspresi.Length == 0)
        {
            _ekspresi = op == "−" ? "−" : "0" + op;
        }
        else if (Operator.Contains(KarakterTerakhir))
        {
            if (op == "−" && "×÷^".Contains(KarakterTerakhir))
                _ekspresi += op;
            else if (_ekspresi.Length > 1)
                _ekspresi = _ekspresi[..^1] + op;
        }
        else if (KarakterTerakhir == '(')
        {
            if (op == "−")
                _ekspresi += op;
        }
        else
        {
            _ekspresi += op;
        }

        PerbaruiTampilan();
    }

    private void TambahFungsi(string fungsi)
    {
        MulaiBaruJikaSelesai();
        _ekspresi += fungsi;
        PerbaruiTampilan();
    }

    private void TambahPi()
    {
        MulaiBaruJikaSelesai();
        _ekspresi += "π";
        PerbaruiTampilan();
    }

    private bool BolehDiikutiPostfix()
    {
        char c = KarakterTerakhir;
        return char.IsDigit(c) || c == ')' || c == 'π' || c == '%' || c == '.';
    }

    private void TambahKuadrat()
    {
        LanjutkanDariHasil();
        if (!BolehDiikutiPostfix()) return;
        _ekspresi += "^2";
        PerbaruiTampilan();
    }

    private void TambahPersen()
    {
        LanjutkanDariHasil();
        if (!BolehDiikutiPostfix()) return;
        _ekspresi += "%";
        PerbaruiTampilan();
    }

    private void TambahKurungTutup()
    {
        int buka = _ekspresi.Count(c => c == '(');
        int tutup = _ekspresi.Count(c => c == ')');
        if (_baruSelesai || buka <= tutup || !BolehDiikutiPostfix()) return;
        _ekspresi += ")";
        PerbaruiTampilan();
    }

    private void Hapus()
    {
        if (_baruSelesai)
        {
            Bersihkan();
            return;
        }
        if (_ekspresi.Length == 0) return;

        foreach (string fungsi in new[] { "sin(", "cos(", "tan(", "log(", "ln(", "√(" })
        {
            if (_ekspresi.EndsWith(fungsi, StringComparison.Ordinal))
            {
                _ekspresi = _ekspresi[..^fungsi.Length];
                PerbaruiTampilan();
                return;
            }
        }

        _ekspresi = _ekspresi[..^1];
        PerbaruiTampilan();
    }

    private void Bersihkan()
    {
        _ekspresi = "";
        _baruSelesai = false;
        PerbaruiTampilan();
    }

    private void SamaDengan()
    {
        if (_baruSelesai || _ekspresi.Length == 0) return;

        try
        {
            double hasil = _mesin.Hitung(_ekspresi);
            string teksHasil = MesinHitung.Format(hasil);

            lstRiwayat.Items.Insert(0, $"{_ekspresi} = {teksHasil}");
            lblRiwayatKosong.Visible = false;

            lblEkspresi.Text = PotongEkspresi(_ekspresi) + " =";
            TampilkanHasil(teksHasil, WarnaTeks);

            _hasilTerakhir = hasil;
            _baruSelesai = true;
        }
        catch (KesalahanHitung ex)
        {
            lblHasil.Font = _fontPesanError;
            lblHasil.ForeColor = WarnaMerah;
            lblHasil.Text = ex.Message;
        }
    }

    private void GantiMode()
    {
        _mesin.ModeDerajat = !_mesin.ModeDerajat;
        btnMode.Text = _mesin.ModeDerajat ? "DEG" : "RAD";
        if (!_baruSelesai)
            PerbaruiTampilan();
    }
    private void PerbaruiTampilan()
    {
        lblEkspresi.Text = PotongEkspresi(_ekspresi);

        if (_ekspresi.Length == 0)
        {
            TampilkanHasil("0", WarnaTeks);
            return;
        }

        try
        {
            TampilkanHasil(MesinHitung.Format(_mesin.Hitung(_ekspresi)), WarnaPratinjau);
        }
        catch (KesalahanHitung)
        {
            if (lblHasil.ForeColor == WarnaMerah)
                TampilkanHasil("", WarnaPratinjau);
        }
    }

    private void TampilkanHasil(string teks, Color warna)
    {
        lblHasil.Font = _fontHasil;
        lblHasil.ForeColor = warna;
        lblHasil.Text = teks;
    }

    private static string PotongEkspresi(string ekspresi)
    {
        const int Maks = 30;
        return ekspresi.Length > Maks ? "…" + ekspresi[^Maks..] : ekspresi;
    }
    private void LstRiwayat_DrawItem(object? sender, DrawItemEventArgs e)
    {
        if (e.Index < 0) return;

        string teks = lstRiwayat.Items[e.Index].ToString() ?? "";
        int pemisah = teks.LastIndexOf(" = ", StringComparison.Ordinal);
        string ekspresi = pemisah >= 0 ? teks[..pemisah] + " =" : teks;
        string hasil = pemisah >= 0 ? teks[(pemisah + 3)..] : "";

        bool terpilih = (e.State & DrawItemState.Selected) != 0;
        using (var latar = new SolidBrush(terpilih ? WarnaPilihRiwayat : WarnaKartu))
            e.Graphics.FillRectangle(latar, e.Bounds);

        var area = Rectangle.Inflate(e.Bounds, -4, -5);
        int setengah = area.Height / 2;
        var atas = new Rectangle(area.X, area.Y, area.Width, setengah);
        var bawah = new Rectangle(area.X, area.Y + setengah, area.Width, area.Height - setengah);
        const TextFormatFlags rataKanan = TextFormatFlags.Right | TextFormatFlags.VerticalCenter | TextFormatFlags.EndEllipsis;

        TextRenderer.DrawText(e.Graphics, ekspresi, _fontRiwayatKecil, atas, WarnaTeksRedup, rataKanan);
        TextRenderer.DrawText(e.Graphics, hasil, _fontRiwayatBesar, bawah, WarnaTeks, rataKanan);
    }

    private void PakaiHasilRiwayat()
    {
        if (lstRiwayat.SelectedItem is not string item) return;
        int pemisah = item.LastIndexOf(" = ", StringComparison.Ordinal);
        if (pemisah < 0) return;

        string hasil = item[(pemisah + 3)..].Replace('-', '−');
        if (_baruSelesai || Operator.Contains(KarakterTerakhir) || _ekspresi.Length == 0 || KarakterTerakhir == '(')
        {
            if (_baruSelesai) _ekspresi = "";
            _baruSelesai = false;
            _ekspresi += hasil;
            PerbaruiTampilan();
        }
    }

    private void HapusRiwayat()
    {
        lstRiwayat.Items.Clear();
        lblRiwayatKosong.Visible = true;
    }
    protected override bool ProcessCmdKey(ref Message msg, Keys keyData)
    {
        switch (keyData)
        {
            case Keys.Enter:
                SamaDengan();
                return true;
            case Keys.Back:
                Hapus();
                return true;
            case Keys.Escape:
            case Keys.Delete:
                Bersihkan();
                return true;
        }
        return base.ProcessCmdKey(ref msg, keyData);
    }

    private void FormKalkulator_KeyPress(object? sender, KeyPressEventArgs e)
    {
        char c = e.KeyChar;
        e.Handled = true;

        if (char.IsDigit(c)) TambahAngka(c.ToString());
        else if (c == '.' || c == ',') TambahAngka(".");
        else if (c == '+') TambahOperator("+");
        else if (c == '-') TambahOperator("−");
        else if (c == '*' || c == 'x') TambahOperator("×");
        else if (c == '/') TambahOperator("÷");
        else if (c == '^') TambahOperator("^");
        else if (c == '%') TambahPersen();
        else if (c == '(') TambahFungsi("(");
        else if (c == ')') TambahKurungTutup();
        else if (c == 'p') TambahPi();
        else if (c == '=') SamaDengan();
        else e.Handled = false;
    }
}
internal class TombolDatar : Button
{
    public TombolDatar()
    {
        SetStyle(ControlStyles.Selectable, false);
        FlatStyle = FlatStyle.Flat;
        FlatAppearance.BorderSize = 0;
        UseVisualStyleBackColor = false;
        Dock = DockStyle.Fill;
        Margin = new Padding(3);
        Cursor = Cursors.Hand;
    }
}

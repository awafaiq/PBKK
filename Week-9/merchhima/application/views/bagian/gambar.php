<div class="gambar" style="--warna: <?= html_escape($warna) ?>">
    <svg viewBox="0 0 120 120" aria-hidden="true">
        <?php if ($jenis === 'kaos'): ?>
            <path d="M38 22 L52 16 Q60 24 68 16 L82 22 L100 38 L88 50 L82 44 L82 102 L38 102 L38 44 L32 50 L20 38 Z" class="isi"/>
            <path d="M52 16 Q60 26 68 16" class="garis"/>
        <?php elseif ($jenis === 'hoodie'): ?>
            <path d="M40 26 Q60 6 80 26 L100 42 L90 56 L84 50 L84 104 L36 104 L36 50 L30 56 L20 42 Z" class="isi"/>
            <path d="M48 28 Q60 40 72 28" class="garis"/><path d="M60 40 V104" class="garis"/>
        <?php elseif ($jenis === 'totebag'): ?>
            <path d="M42 40 Q42 18 60 18 Q78 18 78 40" class="garis tebal"/>
            <rect x="28" y="38" width="64" height="66" rx="6" class="isi"/>
        <?php elseif ($jenis === 'lanyard'): ?>
            <path d="M40 14 L56 70 M80 14 L64 70" class="garis tebal"/>
            <rect x="44" y="70" width="32" height="40" rx="5" class="isi"/>
        <?php elseif ($jenis === 'stiker'): ?>
            <circle cx="46" cy="50" r="26" class="isi"/><rect x="58" y="58" width="40" height="40" rx="10" class="isi-muda"/>
        <?php else: ?>
            <path d="M24 74 Q24 34 60 34 Q96 34 96 74 Z" class="isi"/><rect x="18" y="72" width="84" height="10" rx="5" class="isi-muda"/>
        <?php endif; ?>
    </svg>
</div>

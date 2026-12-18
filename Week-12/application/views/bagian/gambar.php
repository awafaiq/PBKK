<?php $warna = isset($p) ? $p->warna : '#7c3aed'; $jenis = isset($p) ? $p->kategori : $jenis; ?>
<?php if (isset($p) && ! empty($p->foto)): ?>
<div class="gambar gambar-foto"><img src="<?= base_url('uploads/produk/'.$p->foto) ?>" alt="<?= html_escape($p->nama) ?>"></div>
<?php else: ?>
<div class="gambar gambar-<?= $jenis ?>" style="--warna: <?= $warna ?>">
    <svg viewBox="0 0 120 120" aria-hidden="true">
        <?php if ($jenis === 'figure'): ?>
            <ellipse cx="60" cy="102" rx="30" ry="7" class="isi-lembut"/>
            <rect x="44" y="58" width="32" height="40" rx="12" class="isi"/>
            <circle cx="60" cy="40" r="22" class="isi"/>
            <circle cx="52" cy="40" r="3" class="mata"/>
            <circle cx="68" cy="40" r="3" class="mata"/>
            <path d="M38 30 L60 8 L82 30 Z" class="isi-tua"/>
        <?php elseif ($jenis === 'akrilik'): ?>
            <rect x="34" y="14" width="52" height="76" rx="10" class="isi-lembut"/>
            <path d="M60 30 l6 13 14 2 -10 10 2 14 -12 -7 -12 7 2 -14 -10 -10 14 -2 z" class="isi"/>
            <rect x="26" y="92" width="68" height="12" rx="6" class="isi-tua"/>
        <?php elseif ($jenis === 'gantungan'): ?>
            <circle cx="60" cy="22" r="11" class="garis"/>
            <path d="M60 33 V48" class="garis"/>
            <path d="M34 82 C34 58 86 58 86 82 C86 98 34 98 34 82 Z" class="isi"/>
            <circle cx="50" cy="78" r="3.5" class="mata"/>
            <circle cx="70" cy="78" r="3.5" class="mata"/>
        <?php elseif ($jenis === 'boneka'): ?>
            <ellipse cx="42" cy="32" rx="9" ry="20" class="isi-tua"/>
            <ellipse cx="78" cy="32" rx="9" ry="20" class="isi-tua"/>
            <ellipse cx="60" cy="72" rx="36" ry="32" class="isi"/>
            <circle cx="48" cy="68" r="3.5" class="mata"/>
            <circle cx="72" cy="68" r="3.5" class="mata"/>
            <ellipse cx="60" cy="80" rx="6" ry="4" class="isi-lembut"/>
        <?php elseif ($jenis === 'kertas'): ?>
            <rect x="24" y="14" width="72" height="92" rx="6" class="isi-lembut"/>
            <circle cx="76" cy="38" r="9" class="isi-tua"/>
            <path d="M24 94 L52 56 L70 78 L80 66 L96 88 V100 a6 6 0 0 1 -6 6 H30 a6 6 0 0 1 -6 -6 Z" class="isi"/>
        <?php else: ?>
            <circle cx="44" cy="48" r="24" class="isi"/>
            <circle cx="78" cy="74" r="22" class="isi-tua"/>
            <circle cx="44" cy="48" r="10" class="isi-lembut"/>
            <circle cx="78" cy="74" r="9" class="isi-lembut"/>
        <?php endif; ?>
    </svg>
</div>
<?php endif; ?>

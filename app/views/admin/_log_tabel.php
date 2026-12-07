<div class="tabel-scroll">
    <table class="tabel">
        <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Detail</th></tr></thead>
        <tbody>
        <?php if (!$log): ?>
            <tr><td colspan="4" class="kosong">Belum ada aktivitas.</td></tr>
        <?php endif; ?>
        <?php foreach ($log as $g): ?>
            <tr>
                <td class="redup nowrap"><?= tgl($g['waktu']) ?> · <?= date('H:i', strtotime($g['waktu'])) ?></td>
                <td class="nowrap">
                    <?php if ($g['nama']): ?>
                        <b><?= e($g['nama']) ?></b> <span class="label-peran peran-<?= e($g['role']) ?>"><?= e(strtoupper($g['role'])) ?></span>
                    <?php else: ?>
                        <span class="redup">Tamu</span>
                    <?php endif; ?>
                </td>
                <td class="nowrap"><span class="label-aksi"><?= e($g['aksi']) ?></span></td>
                <td class="redup"><?= e($g['detail'] ?: '-') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

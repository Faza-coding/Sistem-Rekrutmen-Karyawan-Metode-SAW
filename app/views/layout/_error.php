<?php if (!empty($error)): ?>
    <div class="alert alert-error">
        <?php if (is_array($error)): ?>
            <ul><?php foreach ($error as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        <?php else: ?>
            <?= e($error) ?>
        <?php endif; ?>
    </div>
<?php endif; ?>

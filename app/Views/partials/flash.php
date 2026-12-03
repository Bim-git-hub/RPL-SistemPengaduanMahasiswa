<?php
$flashError = session()->getFlashdata('error');
$flashMessage = session()->getFlashdata('message');
$flashInfo = session()->getFlashdata('info');
$flashErrors = session()->getFlashdata('errors') ?? [];
?>
<?php if ($flashError): ?>
    <div class="alert alert--error" role="alert"><strong><?= esc($flashError) ?></strong></div>
<?php endif; ?>
<?php if ($flashErrors !== []): ?>
    <div class="alert alert--error" role="alert">
        <div>
            <strong>Periksa kembali isian berikut:</strong>
            <ul>
                <?php foreach ($flashErrors as $message): ?>
                    <li><?= esc($message) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>
<?php if ($flashMessage): ?>
    <div class="alert alert--ok" role="status"><strong><?= esc($flashMessage) ?></strong></div>
<?php endif; ?>
<?php if ($flashInfo): ?>
    <div class="alert alert--info" role="status"><?= esc($flashInfo) ?></div>
<?php endif; ?>

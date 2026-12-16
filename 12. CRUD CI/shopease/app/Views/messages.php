<?php if ($message = session()->getFlashdata('success')): ?>
<div class="alert alert-success" role="status"><?= esc($message) ?></div>
<?php endif ?>
<?php if ($message = session()->getFlashdata('error')): ?>
<div class="alert alert-danger" role="alert"><?= esc($message) ?></div>
<?php endif ?>
<?php if ($messages = session()->getFlashdata('errors')): ?>
<div class="alert alert-danger" role="alert"><strong>Periksa kembali data akunmu.</strong><ul class="mb-0 mt-2"><?php foreach ($messages as $field => $message): ?><li><a href="#<?= esc($field, 'attr') ?>"><?= esc($message) ?></a></li><?php endforeach ?></ul></div>
<?php endif ?>

<?php
if (!function_exists('layout_start')) {
    require_once __DIR__ . '/../includes/layout.php';
}
layout_start('Acesso negado');
?>
<div class="cardx">
    <div class="cardx-body text-center py-5">
        <div class="display-4 mb-2">🔒</div>
        <h1 class="h4">Acesso negado</h1>
        <p class="text-muted">Seu perfil não possui permissão para acessar esta área.</p>
        <a class="btn btn-brand" href="<?= url('dashboard.php') ?>">Voltar ao painel</a>
    </div>
</div>
<?php layout_end(); ?>

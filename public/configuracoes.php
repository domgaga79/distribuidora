<?php
require_once __DIR__ . '/../includes/layout.php';
require_role(['admin']);
if(method_post()){verify_csrf();foreach(['empresa_nome','empresa_telefone','empresa_endereco','empresa_cnpj','impressao_rodape'] as $k){set_setting_value($k,trim($_POST[$k]??''));}flash('success','Configurações salvas.');redirect('configuracoes.php');}
layout_start('Configurações');page_header('Configurações','Dados da empresa e informações usadas na impressão.');
?>
<div class="cardx" style="max-width:760px"><div class="cardx-body"><form method="post"><?= csrf_field() ?><label class="form-label">Nome da empresa</label><input class="form-control mb-2" name="empresa_nome" value="<?= e(setting('empresa_nome','Distribuidora Express')) ?>"><label class="form-label">Telefone/WhatsApp</label><input class="form-control mb-2" name="empresa_telefone" value="<?= e(setting('empresa_telefone','')) ?>"><label class="form-label">Endereço</label><input class="form-control mb-2" name="empresa_endereco" value="<?= e(setting('empresa_endereco','')) ?>"><label class="form-label">CNPJ</label><input class="form-control mb-2" name="empresa_cnpj" value="<?= e(setting('empresa_cnpj','')) ?>"><label class="form-label">Rodapé de impressão</label><input class="form-control mb-3" name="impressao_rodape" value="<?= e(setting('impressao_rodape','Obrigado pela preferência!')) ?>"><button class="btn btn-brand">Salvar configurações</button></form></div></div>
<?php layout_end(); ?>

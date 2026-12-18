<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    $base = rtrim(APP_BASE, '/');
    $path = ltrim($path, '/');
    return $base . ($path !== '' ? '/' . $path : '');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function money(float|int|string|null $value): string
{
    return 'R$ ' . number_format((float)$value, 2, ',', '.');
}

function decimal_br_to_float(string|float|int|null $value): float
{
    if (is_float($value) || is_int($value)) {
        return (float)$value;
    }
    $value = trim((string)$value);
    if ($value === '') {
        return 0.0;
    }
    $value = str_replace(['R$', ' ', '.'], '', $value);
    $value = str_replace(',', '.', $value);
    return (float)$value;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function render_flash(): void
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    foreach ($items as $item) {
        $type = $item['type'] === 'error' ? 'danger' : $item['type'];
        echo '<div class="alert alert-' . e($type) . ' alert-dismissible fade show shadow-sm" role="alert">';
        echo e($item['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>';
        echo '</div>';
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Token de segurança inválido. Volte e tente novamente.');
    }
}

function method_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

function setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            $rows = db()->query('SELECT chave, valor FROM configuracoes')->fetchAll();
            foreach ($rows as $row) {
                $cache[$row['chave']] = $row['valor'];
            }
        } catch (Throwable $e) {
            $cache = [];
        }
    }
    return $cache[$key] ?? $default;
}

function set_setting_value(string $key, string $value): void
{
    db()->prepare('INSERT INTO configuracoes (chave, valor) VALUES (?, ?) ON DUPLICATE KEY UPDATE valor = VALUES(valor)')
        ->execute([$key, $value]);
}

function log_action(string $acao, ?string $alvo = null, ?int $alvo_id = null): void
{
    try {
        $userId = $_SESSION['user']['id'] ?? null;
        db()->prepare('INSERT INTO logs (usuario_id, acao, alvo, alvo_id, ip, user_agent) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([
                $userId,
                $acao,
                $alvo,
                $alvo_id,
                $_SERVER['REMOTE_ADDR'] ?? null,
                substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 250),
            ]);
    } catch (Throwable $e) {
        // Log nunca deve quebrar a operação principal.
    }
}

function current_open_cash(?int $usuarioId = null): ?array
{
    $pdo = db();
    if ($usuarioId) {
        $stmt = $pdo->prepare('SELECT * FROM caixas WHERE status = "aberto" AND usuario_abertura_id = ? ORDER BY id DESC LIMIT 1');
        $stmt->execute([$usuarioId]);
    } else {
        $stmt = $pdo->query('SELECT * FROM caixas WHERE status = "aberto" ORDER BY id DESC LIMIT 1');
    }
    $cash = $stmt->fetch();
    return $cash ?: null;
}

function require_cash_open(): array
{
    $cash = current_open_cash();
    if (!$cash) {
        flash('warning', 'Abra o caixa antes de registrar vendas ou recebimentos.');
        redirect('caixa.php');
    }
    return $cash;
}

function table_count(string $table, string $where = '1=1'): int
{
    $sql = "SELECT COUNT(*) FROM {$table} WHERE {$where}";
    return (int)db()->query($sql)->fetchColumn();
}

function fetch_options(string $sql, array $params = []): array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function status_badge(string $status): string
{
    $map = [
        'rascunho' => 'secondary',
        'pendente' => 'warning',
        'separando' => 'info',
        'saiu_para_entrega' => 'primary',
        'entregue' => 'success',
        'pago' => 'success',
        'cancelado' => 'danger',
        'aberta' => 'warning',
        'parcial' => 'info',
        'quitada' => 'success',
        'aberto' => 'success',
        'fechado' => 'secondary',
    ];
    $class = $map[$status] ?? 'secondary';
    return '<span class="badge text-bg-' . $class . '">' . e(str_replace('_', ' ', mb_strtoupper($status))) . '</span>';
}

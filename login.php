<?php
$erro = '';
$emailSalvo = $_COOKIE['lembrar_email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $lembrar = isset($_POST['lembrar']);

    $usuario = verificarLogin($email, $senha);
    if ($usuario) {
        $_SESSION['usuario'] = $usuario;

        if ($lembrar) {
            setcookie('lembrar_email', $email, time() + (86400 * 30), "/");
        } else {
            if (isset($_COOKIE['lembrar_email'])) {
                setcookie('lembrar_email', '', time() - 3600, "/");
            }
        }

        header('Location: index.php');
        exit;
    } else {
        $erro = 'E-mail ou senha inválidos.';
    }
}
?>
<h2>Login</h2>
<?php if ($erro): ?>
    <p style="color:red;"><?= $erro ?></p>
<?php endif; ?>
<form method="post">
    <label>E-mail:
        <input type="email" name="email" value="<?= htmlspecialchars($emailSalvo) ?>" required>
    </label><br>
    <label>Senha: <input type="password" name="senha" required></label><br>
    <label>
        <input type="checkbox" name="lembrar"> Lembrar meu e-mail
    </label><br>
    <button type="submit">Entrar</button>
</form>
<p>Use admin@lacosetretas.com / admin (admin) ou cliente@email.com / cliente (cliente)</p>
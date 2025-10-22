<?php
session_start();
if (isset($_SESSION['user'])) {
    header('Location: feed.php');
    exit;
}
$error = '';
$success_message = '';
if (isset($_GET['success'])) { $success_message = "Cadastro realizado com sucesso! Faça o login."; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "E-mail e senha são obrigatórios.";
    } else {
        if (!file_exists('users.json')) { file_put_contents('users.json', '[]'); }
        $users = json_decode(file_get_contents('users.json'), true);
        $user_found = null;
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                $user_found = $user;
                break;
            }
        }
        if ($user_found && password_verify($password, $user_found['password'])) {
            $_SESSION['user'] = ['name' => $user_found['name'], 'username' => $user_found['username']];
            header('Location: feed.php');
            exit;
        } else {
            $error = "E-mail ou senha inválidos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sua Rede Social</title>
    <link rel="stylesheet" href="assets/css/estilo-autenticacao.css">
</head>
<body>
    <div class="container-auth">
        <h1>Entrar na sua Conta</h1>
        <?php if ($error): ?><p class="error-message"><?php echo $error; ?></p><?php endif; ?>
        <?php if ($success_message): ?><p class="success-message"><?php echo $success_message; ?></p><?php endif; ?>
        <form method="POST" action="index.php">
            <div class="grupo-form"><label for="email">E-mail</label><input type="email" id="email" name="email" required></div>
            <div class="grupo-form"><label for="password">Senha</label><input type="password" id="password" name="password" required></div>
            <button type="submit" class="btn-principal">Entrar</button>
        </form>
        <div class="link-alternativo">Não tem uma conta? <a href="cadastro.php">Cadastre-se</a></div>
    </div>
</body>
</html>
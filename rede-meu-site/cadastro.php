<?php
session_start();
if (isset($_SESSION['user'])) {
    header('Location: feed.php');
    exit;
}
$name = ''; $username = ''; $email = ''; $birthdate = ''; $gender = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $birthdate = $_POST['birthdate'] ?? '';
    $gender = $_POST['gender'] ?? '';

    if (empty($name) || empty($username) || empty($email) || empty($password) || empty($birthdate) || empty($gender)) { $errors[] = "Todos os campos são obrigatórios."; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = "O formato do e-mail é inválido."; }
    if (strlen($password) < 6 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) { $errors[] = "A senha deve ter no mínimo 6 caracteres, uma maiúscula e um número."; }
    if ($password !== $password_confirm) { $errors[] = "As senhas não coincidem."; }
    if (!in_array($gender, ['feminino', 'masculino', 'outro'])) { $errors[] = "Gênero inválido."; }

    if (empty($errors)) {
        if (!file_exists('users.json')) { file_put_contents('users.json', '[]'); }
        $users = json_decode(file_get_contents('users.json'), true);
        foreach ($users as $user) {
            if ($user['email'] === $email) { $errors[] = "Este e-mail já está em uso."; }
            if ($user['username'] === $username) { $errors[] = "Este nome de usuário já está em uso."; }
        }
        if (empty($errors)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $users[] = ['name' => $name, 'username' => $username, 'email' => $email, 'password' => $hashed_password, 'birthdate' => $birthdate, 'gender' => $gender];
            file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
            header('Location: index.php?success=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Sua Rede Social</title>
    <link rel="stylesheet" href="assets/css/estilo-autenticacao.css">
</head>
<body>
    <div class="container-auth">
        <h1>Crie sua Conta</h1>
        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $error): ?><p><?php echo $error; ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form method="POST" action="cadastro.php">
            <div class="grupo-form"><label for="name">Nome completo</label><input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($name); ?>"></div>
            <div class="grupo-form"><label for="username">Nome de usuário</label><input type="text" id="username" name="username" required value="<?php echo htmlspecialchars($username); ?>"></div>
            <div class="grupo-form"><label for="email">E-mail</label><input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($email); ?>"></div>
            <div class="grupo-form"><label for="password">Senha</label><input type="password" id="password" name="password" required></div>
            <div class="grupo-form"><label for="password_confirm">Confirme a Senha</label><input type="password" id="password_confirm" name="password_confirm" required></div>
            <div class="grupo-form"><label for="birthdate">Data de Nascimento</label><input type="date" id="birthdate" name="birthdate" required value="<?php echo htmlspecialchars($birthdate); ?>"></div>
            <div class="grupo-form"><label for="gender">Gênero</label><select id="gender" name="gender" required><option value="">Selecione...</option><option value="feminino" <?php echo ($gender === 'feminino') ? 'selected' : ''; ?>>Feminino</option><option value="masculino" <?php echo ($gender === 'masculino') ? 'selected' : ''; ?>>Masculino</option><option value="outro" <?php echo ($gender === 'outro') ? 'selected' : ''; ?>>Outro</option></select></div>
            <button type="submit" class="btn-principal">Cadastrar</button>
        </form>
        <div class="link-alternativo">Já tem uma conta? <a href="index.php">Faça login</a></div>
    </div>
</body>
</html>
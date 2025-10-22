<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
$user_name = $_SESSION['user']['name'];
$user_username = $_SESSION['user']['username'];

if (!file_exists('posts.json')) { file_put_contents('posts.json', '[]'); }
$posts = json_decode(file_get_contents('posts.json'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['novoPost'])) {
        $post_content = trim($_POST['novoPost']);
        if (!empty($post_content)) {
            $new_post = ['id' => uniqid(), 'author_name' => $user_name, 'author_username' => $user_username, 'content' => $post_content, 'likes' => 0];
            array_unshift($posts, $new_post);
        }
    } elseif (isset($_POST['curtir'])) {
        $post_id_to_like = $_POST['post_id'];
        foreach ($posts as &$post) {
            if ($post['id'] === $post_id_to_like) { $post['likes']++; break; }
        }
    }
    file_put_contents('posts.json', json_encode($posts, JSON_PRETTY_PRINT));
    header('Location: feed.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feed - Sua Rede Social</title>
    <link rel="stylesheet" href="assets/css/estilo-feed.css">
    <!-- ✅ LINK DOS ÍCONES (ESSENCIAL) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="sidebar">
        <ul>
            <li><a href="#"><i class="fas fa-home"></i></a></li>
            <li><a href="#"><i class="fas fa-search"></i></a></li>
            <li><a href="#" class="btn-new-post"><i class="fas fa-plus"></i></a></li>
            <li><a href="logout.php" title="Sair"><i class="fas fa-sign-out-alt"></i></a></li>
        </ul>
    </div>
    <div class="feed-container">
        <div class="profile-header">
            <div class="profile-info">
                <img class="avatar" src="assets/imgs/perfil.jpg" alt="Avatar">
                <div>
                    <h2><?php echo htmlspecialchars($user_name); ?></h2>
                    <span class="handle">@<?php echo htmlspecialchars($user_username); ?></span>
                </div>
            </div>
            <a href="logout.php" class="btn-edit-profile">Sair</a>
        </div>
        <form class="new-post-form" method="POST" action="feed.php">
            <textarea name="novoPost" placeholder="Quais são as novidades?"></textarea>
            <button class="btn-post" type="submit">Postar</button>
        </form>
        <hr>
        <?php if (empty($posts)): ?>
            <p style="text-align: center; padding: 20px;">Ainda não há posts. Seja o primeiro a postar!</p>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <div class="post">
                    <div class="post-header">
                        <img class="avatar avatar-small" src="assets/imgs/perfil.jpg" alt="Avatar do autor">
                        <div>
                            <span class="author-name"><?php echo htmlspecialchars($post['author_name']); ?></span>
                            <span class="handle">@<?php echo htmlspecialchars($post['author_username']); ?></span>
                        </div>
                    </div>
                    <div class="post-body"><p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p></div>
                    <div class="post-footer">
                        <form method="POST" action="feed.php" style="display:inline;"><input type="hidden" name="post_id" value="<?php echo $post['id']; ?>"><button type="submit" name="curtir" class="like-button"><i class="far fa-heart"></i> <?php echo $post['likes']; ?></button></form>
                        <span><i class="far fa-comment"></i> 0</span>
                    </div>
                </div>
                <hr>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
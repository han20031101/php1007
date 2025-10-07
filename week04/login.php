<?php include('header.php'); ?>
<?php
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// 五組帳號、密碼、姓名、身分（關聯式陣列）
$users = [
  "root"  => ["password" => "password", "name" => "管理員", "role" => "teacher"],
  "user1" => ["password" => "pw1", "name" => "小明",   "role" => "student"],
  "user2" => ["password" => "pw2", "name" => "小華",   "role" => "student"],
  "user3" => ["password" => "pw3", "name" => "小美",   "role" => "student"],
  "user4" => ["password" => "pw4", "name" => "小強",   "role" => "student"],
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $account = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $redirect_post = $_POST['redirect'] ?? $redirect;
    if (isset($users[$account]) && $users[$account]['password'] === $password) {
        $_SESSION['account'] = $account;
        $_SESSION['name'] = $users[$account]['name'];
        $_SESSION['role'] = $users[$account]['role'];
        header('Location: ' . $redirect_post);
        exit;
    } else {
        header('Location: login.php?msg=' . urlencode('帳號或密碼錯誤') . '&redirect=' . urlencode($redirect_post));
        exit;
    }
} else {
    $msg = $_GET['msg'] ?? '';
?>
<!-- 固定導覽列遮擋內容的問題 -->
<div style="margin-top: 120px;"></div>
<div class="container" style="max-width: 400px; margin-top: 40px; margin-bottom: 40px;">
    <div class="card p-4 ">
        <h3 class="text-center mb-4">登入</h3>
        <form method="post" action="login.php">
            <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
            <div class="mb-3">
                <label for="username" class="form-label">帳號</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">密碼</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">登入</button>
        </form>
        <?php if ($msg): ?>
            <div class="alert alert-danger mt-3" role="alert">
                <?= htmlspecialchars($msg) ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php }
?>
<?php include('footer.php'); ?>

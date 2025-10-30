<?php
session_start();
$pageTitle = 'Login';

include 'includes/auth-functions.php';

$loginError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $result = loginUser($username, $password);
    
    if ($result['success']) {
        $_SESSION['authUser'] = $result['username'];
        header('Location: index.php');
        exit;
    } else {
        $loginError = $result['error'];
    }
}

include 'includes/head.php';
?>

    <div class="container login">
        <h2>Login</h2>
        <?php if ($loginError): ?>
            <div style="color: red; margin-bottom: 15px; text-align: center;">
                <?php echo htmlspecialchars($loginError); ?>
            </div>
        <?php endif; ?>
        <form id="loginForm" method="POST">
            <div class="input-group">
                <i class="bi bi-person-fill"></i>
                <input type="text" placeholder="Username" name="username" required>
            </div>
            <div class="input-group">
                <i class="bi bi-lock-fill"></i>
                <input type="password" placeholder="Password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <br><a href="register.php">Register here</a></p>
    </div>

    <script>
      $(function () {
        var validator = $('#loginForm').validate({
          rules: {
            username: { required: true },
            password: { required: true }
          },
          messages: {
            username: { required: 'Username is required.' },
            password: { required: 'Password is required.' }
          },
          errorElement: 'label',
          errorClass: 'error',
          errorPlacement: function (error, element) {
            var group = element.closest('.input-group');
            error.insertBefore(group);
          },
          highlight: function (element) {
            $(element).closest('.input-group').removeClass('valid').addClass('invalid');
          },
          unhighlight: function (element) {
            $(element).closest('.input-group').removeClass('invalid').addClass('valid');
          }
        });
      });
    </script>



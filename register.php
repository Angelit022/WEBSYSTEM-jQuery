<?php
include 'includes/auth-functions.php';

$pageTitle = 'Register';
$registerMessage = '';
$registerError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'] ?? '';
  $email = $_POST['email'] ?? '';
  $phone = $_POST['phone'] ?? '';
  $password = $_POST['password'] ?? '';
  $confirm_password = $_POST['confirm_password'] ?? '';
  
  if ($password !== $confirm_password) {
    $registerError = 'Passwords do not match.';
  } else {
    $result = registerUser($username, $email, $phone, $password);
    if ($result['success']) {
      $registerMessage = 'Registration successful! Redirecting to login...';
      echo '<script>setTimeout(function() { window.location.href = "login.php"; }, 2000);</script>';
    } else {
      $registerError = $result['error'];
    }
  }
}

include 'includes/head.php';
?>

<div class="container register">
  <h2>Register</h2>
  <?php if ($registerMessage): ?>
    <div style="color: #28a745; margin-bottom: 15px; font-weight: bold;">
      <?php echo htmlspecialchars($registerMessage); ?>
    </div>
  <?php endif; ?>
  <?php if ($registerError): ?>
    <div style="color: #dc3545; margin-bottom: 15px; font-weight: bold;">
      <?php echo htmlspecialchars($registerError); ?>
    </div>
  <?php endif; ?>
  <form id="registerForm" method="POST">
    <div class="input-group">
      <i class="bi bi-person-plus-fill"></i>
      <input type="text" placeholder="Create Username" name="username" required>
    </div>
    <div class="input-group">
      <i class="bi bi-envelope-fill"></i>
      <input type="email" placeholder="Email" name="email" required>
    </div>
    <div class="input-group">
      <i class="bi bi-phone-fill"></i>
      <input type="text" placeholder="Phone" name="phone" required>
    </div>
    <div class="input-group">
      <i class="bi bi-lock-fill"></i>
      <input type="password" placeholder="Create Password" name="password" required>
    </div>
    <div class="input-group">
      <i class="bi bi-lock-fill"></i>
      <input type="password" placeholder="Confirm Password" name="confirm_password" required>
    </div>
    <button type="submit">Register</button>
  </form>
  <p>Already have an account? <br><a href="login.php">Login here</a></p>
</div>

<script>
  $(function () {
    $.validator.addMethod('nameLetters', function (value, element) {
      if (this.optional(element)) return true;
      return /^[A-Za-z ]+$/.test(value.trim());
    }, 'Name can contain letters and spaces only.');

    $.validator.addMethod('strictEmail', function (value, element) {
      if (this.optional(element)) return true;
      return /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/.test(value);
    }, 'Please enter a valid email address.');

    $.validator.addMethod('numbersOnly', function (value, element) {
      if (this.optional(element)) return true;
      return /^\d+$/.test(value);
    }, 'Phone must contain digits only.');

    $.validator.addMethod('strongPassword', function (value, element) {
      if (this.optional(element)) return true;
      const hasLetter = /[A-Za-z]/.test(value);
      const hasNumber = /\d/.test(value);
      return value.length >= 6 && hasLetter && hasNumber;
    }, 'Password must be at least 6 characters and include letters and numbers.');

    $('#registerForm').validate({
      rules: {
        username: { required: true, minlength: 3, nameLetters: true },
        email: { required: true, strictEmail: true },
        phone: { required: true, numbersOnly: true, minlength: 10, maxlength: 15 },
        password: { required: true, strongPassword: true },
        confirm_password: { required: true, equalTo: '[name="password"]' }
      },
      messages: {
        username: {
          required: 'Name is required.',
          minlength: 'Name must be at least 3 characters.',
          nameLetters: 'Name can contain letters and spaces only.'
        },
        email: {
          required: 'Email is required.',
          strictEmail: 'Please enter a valid email address.'
        },
        phone: {
          required: 'Phone number is required.',
          numbersOnly: 'Phone must contain digits only.',
          minlength: 'Phone must be at least 10 digits.',
          maxlength: 'Phone must be at most 15 digits.'
        },
        password: {
          required: 'Password is required.'
        },
        confirm_password: {
          required: 'Please confirm your password.',
          equalTo: 'Passwords do not match.'
        }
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

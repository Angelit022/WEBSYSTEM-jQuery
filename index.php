<?php
session_start();

if (!isset($_SESSION['authUser'])) {
  header('Location: login.php');
  exit;
}

$authUser = $_SESSION['authUser'];
if (!preg_match('/^[A-Za-z ]{3,}$/', $authUser)) {
  session_destroy();
  header('Location: login.php');
  exit;
}

$pageTitle = 'Strawhat Pirate';

include 'includes/head.php';
?>

<?php include 'includes/navigation.php'; ?>

<?php include 'includes/main-content.php'; ?>

<?php include 'includes/footer.php'; ?>

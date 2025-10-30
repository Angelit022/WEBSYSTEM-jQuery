<?php

function getUsersFile() {
  return __DIR__ . '/../users.json';
}

function loadUsers() {
  $file = getUsersFile();
  if (!file_exists($file)) {
    return [];
  }
  $json = file_get_contents($file);
  return json_decode($json, true) ?? [];
}

function saveUsers($users) {
  $file = getUsersFile();
  file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

function userExists($username) {
  $users = loadUsers();
  return isset($users[$username]);
}

function validateUsername($username) {
  return preg_match('/^[A-Za-z ]{3,}$/', trim($username));
}

function validateEmail($email) {
  return preg_match('/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/', $email);
}

function validatePhone($phone) {
  return preg_match('/^\d{10,15}$/', $phone);
}

function validatePassword($password) {
  $hasLetter = preg_match('/[A-Za-z]/', $password);
  $hasNumber = preg_match('/\d/', $password);
  return strlen($password) >= 6 && $hasLetter && $hasNumber;
}

function registerUser($username, $email, $phone, $password) {
  $username = trim($username);
  
  if (!validateUsername($username)) {
    return ['success' => false, 'error' => 'Username must be at least 3 characters and contain letters only.'];
  }
  
  if (!validateEmail($email)) {
    return ['success' => false, 'error' => 'Invalid email address.'];
  }
  
  if (!validatePhone($phone)) {
    return ['success' => false, 'error' => 'Phone must be 10-15 digits.'];
  }
  
  if (!validatePassword($password)) {
    return ['success' => false, 'error' => 'Password must be at least 6 characters with letters and numbers.'];
  }
  
  if (userExists($username)) {
    return ['success' => false, 'error' => 'Username already exists.'];
  }
  
  $users = loadUsers();
  $users[$username] = [
    'password' => $password,
    'email' => $email,
    'phone' => $phone
  ];
  saveUsers($users);
  
  return ['success' => true, 'message' => 'Registration successful!'];
}

function loginUser($username, $password) {
  $username = trim($username);
  $users = loadUsers();
  
  if (!isset($users[$username])) {
    return ['success' => false, 'error' => 'Invalid username or password.'];
  }
  
  if ($users[$username]['password'] !== $password) {
    return ['success' => false, 'error' => 'Invalid username or password.'];
  }
  
  return ['success' => true, 'username' => $username];
}
?>

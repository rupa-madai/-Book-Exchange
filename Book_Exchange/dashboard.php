<?php
require_once 'config.php';
require_once 'functions.php';
if (!is_logged_in()) redirect('index.php');

$user = get_user($_SESSION['user_id']);
$page = $_GET['page'] ?? 'profile';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Dashboard - Book Xchange</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-body">
<header class="dash-top">
  <div class="brand small"><span class="brand-name">Book Xchange</span></div>
  <div class="btn-group">
    <a href="dashboard.php?page=view_books" class="btn btn-secondary">Browse Books</a>
    <a href="#" class="btn btn-danger logout-confirm">Logout</a>
  </div>
</header>

<div class="dash-wrap">
  <aside class="dash-sidebar">
    <div class="profile-card">
      <img src="<?= $user['profile_pic'] ? 'uploads/' . esc($user['profile_pic']) : 'assets/img/avatar.png' ?>" alt="profile" class="avatar">
      <a href="dashboard.php?page=profile" class="profile-name">
        <?= esc($user['firstname'].' '.($user['middlename']? $user['middlename'].' ' : '').$user['lastname']) ?>
      </a>
    </div>
    <nav class="dash-nav">
      <a href="dashboard.php?page=profile" class="<?= $page==='profile'?'active':'' ?>">Edit Profile</a>
      <a href="dashboard.php?page=add_book" class="<?= $page==='add_book'?'active':'' ?>">Add Book</a>
      <a href="dashboard.php?page=my_books" class="<?= $page==='my_books'?'active':'' ?>">My Books</a>
      <a href="dashboard.php?page=view_books" class="<?= $page==='view_books'?'active':'' ?>">View Books</a>
      <a href="dashboard.php?page=my_requests" class="<?= $page==='my_requests'?'active':'' ?>">My Requests</a>
      <a href="dashboard.php?page=get_requests" class="<?= $page==='get_requests'?'active':'' ?>">Get Requests</a>
      <a href="#" class="logout-confirm">Logout</a>
    </nav>
  </aside>

  <main class="dash-main">
    <?php
      if (!empty($_SESSION['error'])) { echo '<div class="alert alert-error" id="dash-flash">'.esc($_SESSION['error']).'</div>'; unset($_SESSION['error']); }
      if (!empty($_SESSION['success'])) { echo '<div class="alert alert-success" id="dash-flash">'.esc($_SESSION['success']).'</div>'; unset($_SESSION['success']); }
      switch ($page) {
        case 'profile':      include __DIR__ . '/pages/profile.php'; break;
        case 'add_book':     include __DIR__ . '/pages/add_book.php'; break;
        case 'my_books':     include __DIR__ . '/pages/my_books.php'; break;
        case 'edit_book':    include __DIR__ . '/pages/edit_book.php'; break;
        case 'view_books':   include __DIR__ . '/pages/view_books.php'; break;
        case 'my_requests':  include __DIR__ . '/pages/my_requests.php'; break;
        case 'get_requests': include __DIR__ . '/pages/get_requests.php'; break;
        default:             include __DIR__ . '/pages/profile.php'; break;
      }
    ?>
  </main>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
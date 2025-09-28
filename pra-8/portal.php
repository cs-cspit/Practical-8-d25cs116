<head>
    <style>
      .login-box {
  background: #fff;
  padding: 20px;
  max-width: 350px;
  margin: 50px auto;
  border: 1px solid #ddd;
  border-radius: 6px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.login-box h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #333;
}

.login-box input,
.login-box button {
  width: 100%;
  padding: 10px;
  margin-top: 10px;
  box-sizing: border-box;
}

.login-box button {
  background: #007bff;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.login-box button:hover {
  background: #0056b3;
}

  body {
    font-family: sans-serif;
    background: #f5f5f5;
    padding: 20px;
  }

  form {
    background: #fff;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    max-width: 400px;
    margin-bottom: 20px;
  }

  input, button {
    padding: 8px;
    margin-top: 8px;
    margin-bottom: 12px;
    width: 100%;
    box-sizing: border-box;
  }

  button {
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
  }

  button:hover {
    background-color: #0056b3;
  }

  .event {
    background: #fff;
    padding: 10px;
    border-left: 4px solid #007bff;
    margin-bottom: 10px;
  }

  .logout {
    float: right;
    text-decoration: none;
    color: #fff;
    background: #dc3545;
    padding: 5px 10px;
    border-radius: 4px;
  }

  hr {
    border: none;
    height: 1px;
    background: #ccc;
    margin: 20px 0;
  }
</style>
</head>

<?php
session_start();
$conn = mysqli_connect("localhost","root","","portal_db");
if(!$conn){ die("DB failed"); }

// ---------- LOGIN ----------
if(isset($_POST['login'])){
  $u=$_POST['username']; $p=$_POST['password'];
  $q=mysqli_query($conn,"SELECT * FROM users WHERE username='$u' AND password='$p'");
  if(mysqli_num_rows($q)==1){ $_SESSION['user']=$u; }
  else{ echo "Wrong login!<br>"; }
}

// ---------- ADD EVENT ----------
if(isset($_POST['addevent'])){
  $t=$_POST['title']; $d=$_POST['date']; $u=$_SESSION['user'];
  mysqli_query($conn,"INSERT INTO events(title,event_date,created_by) VALUES('$t','$d','$u')");
  echo "Event added!<br>";
}
?>

<?php if(!isset($_SESSION['user'])){ ?>
<!-- Login Form -->
<div class="login-box">
  <h2>Login</h2>
  <form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>
  </form>
</div>


<?php } else { ?>
  
<!-- Dashboard -->
<h2>Welcome <?php echo $_SESSION['user']; ?></h2>
<a href="logout.php">Logout</a>
<hr>

<!-- Add Event Form -->
<h3>Add Event</h3>
<form method="post">
  Title: <input type="text" name="title"><br><br>
  Date: <input type="date" name="date"><br><br>
  <button name="addevent">Save Event</button>
</form>

<hr>

<!-- Show Events -->
<h3>All Events</h3>
<?php
$r=mysqli_query($conn,"SELECT * FROM events ORDER BY event_date DESC");
while($row=mysqli_fetch_assoc($r)){
  echo "<b>".$row['title']."</b> (".$row['event_date'].") by ".$row['created_by']."<br><hr>";
}
?>

<?php } ?>

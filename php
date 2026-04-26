#0.test.php
<?php 
phpinfo();
?>


#2.login.html 
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>登入</title>
</head>
<body>
<h2>登入系統</h2>
<form method="post" action="10.login.php">
帳號：<input type="text" name="id"><br>
密碼：<input type="password" name="pwd"><br><br>
<input type="submit" value="登入">
<input type="reset" value="清除">
</form>
</body>
</html>

 #10.login.php
<?php
session_start();

$id = $_POST["id"];
$pwd = $_POST["pwd"];

if ($id == "" || $pwd == "") {
    echo "帳號或密碼不可空白";
    echo "<meta http-equiv='refresh' content='2;url=2.login.html'>";
    exit();
}

$conn = mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");

$sql = "SELECT * FROM user WHERE id='$id' AND pwd='$pwd'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $_SESSION["id"] = $id;
    echo "登入成功";
    echo "<meta http-equiv='refresh' content='2;url=11.bulletin.php'>";
} else {
    echo "帳號/密碼錯誤";
    echo "<meta http-equiv='refresh' content='2;url=2.login.html'>";
}
?>

11.bulletin.php
<?php
session_start();

if (!isset($_SESSION["id"])) {
    echo "請先登入";
    echo "<meta http-equiv='refresh' content='2;url=2.login.html'>";
    exit();
}

echo "歡迎, " . $_SESSION["id"] . "
[<a href='12.logout.php'>登出</a>] 
[<a href='18.user.php'>管理使用者</a>] 
[<a href='22.bulletin_add_form.php'>新增佈告</a>]<br><br>";

$conn = mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");
$result = mysqli_query($conn, "SELECT * FROM bulletin");

echo "<table border='1'>
<tr>
<td>操作</td><td>ID</td><td>類別</td><td>標題</td><td>內容</td><td>時間</td>
</tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
    <td>
    <a href='26.bulletin_edit_form.php?bid={$row['bid']}'>修改</a>
    <a href='28.bulletin_delete.php?bid={$row['bid']}'>刪除</a>
    </td>
    <td>{$row['bid']}</td>
    <td>{$row['type']}</td>
    <td>{$row['title']}</td>
    <td>{$row['content']}</td>
    <td>{$row['time']}</td>
    </tr>";
}

echo "</table>";
?>

#12.logout.php 
<?php
session_start();
session_destroy();

echo "登出成功";
echo "<meta http-equiv='refresh' content='2;url=2.login.html'>";
?>

#18.user.php
<?php
session_start();

if (!isset($_SESSION["id"])) {
    echo "請先登入";
    echo "<meta http-equiv='refresh' content='2;url=2.login.html'>";
    exit();
}

echo "<h2>使用者管理</h2>
[<a href='14.user_add_form.php'>新增使用者</a>] 
[<a href='11.bulletin.php'>回佈告欄</a>]<br><br>";

$conn = mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");
$result = mysqli_query($conn, "SELECT * FROM user");

echo "<table border='1'>
<tr><td>帳號</td><td>密碼</td></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['pwd']}</td>
    </tr>";
}

echo "</table>";
?>






#14.user_add_form.php
<h2>新增使用者</h2>
<form method="post" action="15.user_add.php">
帳號：<input type="text" name="id"><br>
密碼：<input type="password" name="pwd"><br><br>
<input type="submit" value="新增">
</form>


#15.user_add.php
<?php
session_start();

if (!isset($_SESSION["id"])) {
    echo "請先登入";
    exit();
}

$id = $_POST["id"];
$pwd = $_POST["pwd"];

if ($id == "" || $pwd == "") {
    echo "不可空白";
    exit();
}

$conn = mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");

$sql = "INSERT INTO user (id, pwd) VALUES ('$id', '$pwd')";
mysqli_query($conn, $sql);

echo "新增成功";
echo "<meta http-equiv='refresh' content='2;url=18.user.php'>";
?>

#22.bulletin_add_form.php
<h2>新增佈告</h2>
<form method="post" action="23.bulletin_add.php">
類別：<input type="text" name="type"><br>
標題：<input type="text" name="title"><br>
內容：<textarea name="content"></textarea><br><br>
<input type="submit" value="新增">
</form>

#23.bulletin_add.php
<?php
session_start();

if (!isset($_SESSION["id"])) {
    echo "請先登入";
    exit();
}

$type = $_POST["type"];
$title = $_POST["title"];
$content = $_POST["content"];

if ($title == "" || $content == "") {
    echo "請填寫完整";
    exit();
}

$conn = mysqli_connect("120.105.96.90", "immust", "immustimmust", "immust");

$sql = "INSERT INTO bulletin (type, title, content, time) 
VALUES ('$type', '$title', '$content', NOW())";

mysqli_query($conn, $sql);

echo "新增成功";
echo "<meta http-equiv='refresh' content='2;url=11.bulletin.php'>";
?>

#update code

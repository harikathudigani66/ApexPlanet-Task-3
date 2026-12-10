<?php
include 'db.php';

// POST ADD CHEYADAM
if(isset($_POST['add'])){
  $title = $_POST['title'];
  $content = $_POST['content'];
  $conn->query("INSERT INTO posts (title, content) VALUES ('$title', '$content')");
}

// SEARCH LOGIC
$search = $_GET['search'] ?? '';
$where = "";
if($search != ''){
  $where = "WHERE title LIKE '%$search%' OR content LIKE '%$search%'";
}

// PAGINATION - Oka page ki 5 posts
$limit = 5;
$page = $_GET['page'] ?? 1;
$start = ($page - 1) * $limit;

$result = $conn->query("SELECT * FROM posts $where ORDER BY id DESC LIMIT $start, $limit");
?>

<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
<h1>My Blog - Task 3</h1>

<form method="POST">
  <input type="text" name="title" placeholder="Post Title" required>
  <textarea name="content" placeholder="Post Content"></textarea>
  <button type="submit" name="add">Add Post</button>
</form>

<form method="GET">
  <input type="text" name="search" placeholder="Search posts..." value="<?php echo $search; ?>">
  <button>Search</button>
</form>

<?php while($row = $result->fetch_assoc()){ ?>
  <div class="post-box">
    <h3><?php echo $row['title']; ?></h3>
    <p><?php echo $row['content']; ?></p>
  </div>
<?php } ?>

<a href="?page=1&search=<?php echo $search; ?>">1</a>
<a href="?page=2&search=<?php echo $search; ?>">2</a>
<a href="?page=3&search=<?php echo $search; ?>">3</a>

</body>
</html>
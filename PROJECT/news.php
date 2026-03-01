<?php
include("config/db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Latest Updates | PJ FACTS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

</head>
<body>


<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
<div class="container">
<a class="navbar-brand" href="index.php">PJ FACTS</a>
</div>
</nav>

<div class="container mt-5 pt-5">

<h2 class="section-title text-center mb-4">Latest Updates</h2>

<div class="row">

<?php
$result = $conn->query("SELECT * FROM news ORDER BY created_at DESC");

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
?>

<div class="col-md-4 mb-4">
<div class="card h-100">

<img src="uploads/<?php echo $row['image']; ?>" class="card-img-top" alt="News Image">

<div class="card-body">
<h5 class="card-title"><?php echo $row['title']; ?></h5>
<p class="card-text">
<?php echo substr($row['content'], 0, 120); ?>...
</p>
<a href="single-news.php?id=<?php echo $row['id']; ?>" class="btn btn-gold btn-sm">
Read More
</a>
</div>

</div>
</div>

<?php
    }
} else {
    echo "<p class='text-center'>No news available.</p>";
}
?>

</div>
</div>

<footer class="text-center mt-5 p-4 bg-dark text-white">
© 2026 PJ FACTS | Uganda
</footer>

</body>
</html>
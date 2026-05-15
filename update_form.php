<?php
include 'db.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM game WHERE id_game = $id");
$data = mysqli_fetch_assoc($query);

// dropdown data
$platforms = mysqli_query($conn, "SELECT * FROM platform");
$developers = mysqli_query($conn, "SELECT * FROM developer");
$categories = mysqli_query($conn, "SELECT * FROM category");
?>

<h2>Edit Game</h2>

<form action="update.php" method="POST" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $data['id_game'] ?>">

Name:
<input type="text" name="name" value="<?= $data['name_game'] ?>"><br><br>

Price:
<input type="number" name="price" value="<?= $data['price'] ?>"><br><br>

Platform:
<select name="platform">
<?php while($p = mysqli_fetch_assoc($platforms)): ?>
<option value="<?= $p['id_platform'] ?>"
<?= $p['id_platform'] == $data['id_platform'] ? 'selected' : '' ?>>
<?= $p['name_platform'] ?>
</option>
<?php endwhile; ?>
</select><br><br>

Developer:
<select name="developer">
<?php while($d = mysqli_fetch_assoc($developers)): ?>
<option value="<?= $d['id_developer'] ?>"
<?= $d['id_developer'] == $data['id_developer'] ? 'selected' : '' ?>>
<?= $d['name_developer'] ?>
</option>
<?php endwhile; ?>
</select><br><br>

Category:
<select name="category">
<?php while($c = mysqli_fetch_assoc($categories)): ?>
<option value="<?= $c['id_category'] ?>"
<?= $c['id_category'] == $data['id_category'] ? 'selected' : '' ?>>
<?= $c['name_category'] ?>
</option>
<?php endwhile; ?>
</select><br><br>

New Image:
<input type="file" name="image"><br><br>

<button type="submit">Update</button>
</form>
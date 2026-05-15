<?php
include 'db.php';

$platforms = mysqli_query($conn, "SELECT * FROM platform");
$developers = mysqli_query($conn, "SELECT * FROM developer");
$categories = mysqli_query($conn, "SELECT * FROM category");
?>

<h2>Add Game</h2>

<form action="create.php" method="POST" enctype="multipart/form-data">

Name:
<input type="text" name="name" required><br><br>

Price:
<input type="number" name="price" required><br><br>

Platform:
<select name="platform">
<?php while($p = mysqli_fetch_assoc($platforms)): ?>
<option value="<?= $p['id_platform'] ?>"><?= $p['name_platform'] ?></option>
<?php endwhile; ?>
</select><br><br>

Developer:
<select name="developer">
<?php while($d = mysqli_fetch_assoc($developers)): ?>
<option value="<?= $d['id_developer'] ?>"><?= $d['name_developer'] ?></option>
<?php endwhile; ?>
</select><br><br>

Category:
<select name="category">
<?php while($c = mysqli_fetch_assoc($categories)): ?>
<option value="<?= $c['id_category'] ?>"><?= $c['name_category'] ?></option>
<?php endwhile; ?>
</select><br><br>

Image:
<input type="file" name="image"><br><br>

<button type="submit">Save</button>

</form>
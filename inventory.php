<?php
include 'db.php';

$sql = "SELECT g.*, 
        p.name_platform, 
        d.name_developer, 
        c.name_category
FROM game g
JOIN platform p ON g.id_platform = p.id_platform
JOIN developer d ON g.id_developer = d.id_developer
JOIN category c ON g.id_category = c.id_category";

$result = mysqli_query($conn, $sql);
?>

<h1>Game Inventory</h1>

<a href="create_form.php">Add Game</a>

<hr>

<?php while($row = mysqli_fetch_assoc($result)): ?>

<h3><?= $row['name_game'] ?></h3>

<p>
Price: $<?= $row['price'] ?><br>
Platform: <?= $row['name_platform'] ?><br>
Developer: <?= $row['name_developer'] ?><br>
Category: <?= $row['name_category'] ?>
</p>

<img src="data:image/jpeg;base64,<?= base64_encode($row['image']) ?>" width="150"><br>

<a href="update_form.php?id=<?= $row['id_game'] ?>">Edit</a>

<a href="delete.php?id=<?= $row['id_game'] ?>"
onclick="return confirm('Are you sure you want to delete this game?')">
Delete
</a>

<?php endwhile; ?>
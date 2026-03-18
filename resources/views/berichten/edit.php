<!doctype html>
<html lang="nl">

<head>
    <title>Prikbord / Aanpassen</title>
    <?php require_once '../resources/views/components/head.php'; ?>
</head>

<body>

<?php require_once '../resources/views/components/header.php'; ?>

<div class="container">
    <h1>Aanpassen bericht</h1>

    <?php
    $id = $_GET['id'];

    require_once '../config/conn.php';

    $query = "SELECT * FROM berichten WHERE id = :id";
    $statement = $conn->prepare($query);
    $statement->execute([':id' => $id]);
    $bericht = $statement->fetch(PDO::FETCH_ASSOC);
    ?>

    <!-- EDIT -->
    <form action="process.php" method="POST">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <input type="text" name="title" value="<?php echo $bericht['title']; ?>">
        <br><br>

        <textarea name="content"><?php echo $bericht['content']; ?></textarea>
        <br><br>

        <input type="submit" value="Opslaan">
    </form>


</div>

</body>
</html>
<!-- ERWAN LEMOULT -->


<?php

$error = [
    'nom' => '',
    'prenom' => '',
    'email' => '',
    'age' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? ' ';
    $prenom = $_POST['prenom'] ?? ' ';
    $email = $_POST['email'] ?? ' ';
    $age = $_POST['age'] ?? ' ';
    $conditions = $_POST['conditions'] ?? ' ';
    var_dump($_POST);

    if (empty($nom)) {
        $error['nom'] = "<span style='color:red'>Le nom est requis.</span><br>";
    } else if ($nom < 2) {
        $error['nom'] = "<span style='color:red'>Le nom ne peut pas être inférieur à 2 caractères.</span><br>";
    } else if ($nom > 50) {
        $error['nom'] = "<span style='color:red'>Le nom ne peut pas dépasser 50 caractères.</span><br>";
    }

    if (empty($prenom)) {
        $error['prenom'] = "<span style='color:red'>Le prénom est requis.</span><br>";
    } else if ($prenom < 2) {
        $error['prenom'] = "<span style='color:red'>Le prénom ne peut pas être inférieur à 2 caractères.</span><br>";
    } else if ($prenom > 50) {
        $error['prenom'] = "<span style='color:red'>Le prénom ne peut pas dépasser 50 caractères.</span><br>";
    }

    if (empty($email)) {
        $error['email'] = "<span style='color:red'>L'email est requis.</span><br>";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error['email'] = "<span style='color:red'>L'email est incorrect.</span><br>";
    }

    if (empty($age)) {
        $error['age'] = "<span style='color:red'>L'âge est requis.</span><br>";
    } else if ($age < 16) {
        $error['age'] = "<span style='color:red'>Vous devez avoir au moins 16 ans pour vous inscrire.</span><br>";
    }

    if ($conditions !== 'ok') {
        $error['conditions'] = "<span style='color:red'>Vous devez accepter les conditions générales pour vous inscrire.</span><br>";
    }




    if (!empty($prenom) && !empty($nom) && !empty($email) && !empty($age) && $conditions === 'ok') {

        $message = "<p>Inscription réussie ! Bienvenue</p>";

        $prenom = "";
        $nom = "";
        $email = "";
        $age = "";
        $conditions = "";
    } else {
        $message = "";
    }
}


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <p><?php echo $message ?? ''; ?></p>
    <form action="" method="post">
        <label for="name">Nom : </label>
        <input type="text" name="nom" id="nom" value="<?php echo htmlspecialchars($nom); ?>"><?php echo $error['nom'] ?>
        <br>
        <label for="name">Prénom : </label>
        <input type="text" name="prenom" id="prenom" value="<?php echo htmlspecialchars($prenom); ?>"><?php echo $error['prenom'] ?>
        <br>
        <label for="name">Email : </label>
        <input type="text" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>"><?php echo $error['email'] ?>
        <br>
        <label for="name">Âge : </label>
        <input type="number" name="age" id="age" value="<?php echo htmlspecialchars($age); ?>"><?php echo $error['age'] ?>
        <br>
        <label for="name">Accepter les conditions générales : </label>
        <input type="checkbox" name="conditions" id="conditions" value="ok"><?php echo $error['conditions'] ?>
        <br>
        <label for="name">Envoyer</label>
        <input type="submit" value="Envoyer">
    </form>
</body>

</html>
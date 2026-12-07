<?php
$conn = mysqli_connect("localhost", "root", "", "wypozyczalniaa");

if(isset($_POST['rezerwuj'])) {

$id = $_POST['id'];
$imie = $_POST['imie'];
$nazwisko = $_POST['nazwisko'];
$email = $_POST['email'];
$telefon = $_POST['telefon'];
$od = $_POST['od'];
$do = $_POST['do'];

$auto = mysqli_query($conn, "SELECT * FROM auta WHERE id=$id");
$a = mysqli_fetch_assoc($auto);

$dni = (strtotime($do) - strtotime($od)) / 86400;

if($dni <= 0 || $od < date('Y-m-d')) {
echo "Zła data!";
}
else {

$sprawdz = mysqli_query($conn, "SELECT * FROM rezerwacje
WHERE auto_id=$id AND od<'$do' AND do>'$od'");

if(mysqli_num_rows($sprawdz) > 0) {
echo "Samochód jest zajęty!";
}
else {

$koszt = $dni * $a['cena'];

mysqli_query($conn, "INSERT INTO rezerwacje
VALUES (NULL, '$id', '$imie', '$nazwisko', '$email',
'$telefon', '$od', '$do', '$koszt')");

echo "Rezerwacja udana! Koszt: $koszt zł";

}
}
}

?>

<h1>Wypożyczalnia samochodów</h1>

<a href="lista_rezerwacji.php">Lista rezerwacji</a>

<h2>Nasze samochody</h2>

<?php

$wynik = mysqli_query($conn, "SELECT * FROM auta");

while($a = mysqli_fetch_assoc($wynik)) {

echo "<h3>".$a['marka']." ".$a['model']."</h3>";
echo "Cena: ".$a['cena']." zł za dzień";
echo "<br>";
echo "<a href='index.php?id=".$a['id']."'>Zarezerwuj</a>";
echo "<hr>";

}

if(isset($_GET['id'])) {

$id = $_GET['id'];

?>

<h2>Formularz rezerwacji</h2>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $id; ?>">

Imię:
<input type="text" name="imie" required><br>

Nazwisko:
<input type="text" name="nazwisko" required><br>

Email:
<input type="email" name="email" required><br>

Telefon:
<input type="text" name="telefon" required><br>

Data od:
<input type="date" name="od" required><br>

Data do:
<input type="date" name="do" required><br>

<button name="rezerwuj">Zarezerwuj</button>

</form>

<?php } ?>
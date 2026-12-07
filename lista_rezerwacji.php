<?php

$conn = mysqli_connect("localhost", "root", "", "wypozyczalniaa");

$wynik = mysqli_query($conn, "SELECT * FROM rezerwacje");

?>

<h1>Lista rezerwacji</h1>

<a href="index.php">Powrót</a>

<table border="1">

<tr>
<th>Imię</th>
<th>Nazwisko</th>
<th>Email</th>
<th>Telefon</th>
<th>Data od</th>
<th>Data do</th>
<th>Koszt</th>
</tr>

<?php

while($r = mysqli_fetch_assoc($wynik)) {

echo "<tr>";

echo "<td>".$r['imie']."</td>";
echo "<td>".$r['nazwisko']."</td>";
echo "<td>".$r['email']."</td>";
echo "<td>".$r['telefon']."</td>";
echo "<td>".$r['od']."</td>";
echo "<td>".$r['do']."</td>";
echo "<td>".$r['koszt']." zł</td>";

echo "</tr>";

}

?>

</table>
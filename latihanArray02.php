<?php

$siswa = array(
    array("id" => 1, "nis" => "18496", "nama" => "regista"),
    array("id" => 2, "nis" => "18476", "nama" => "aidha")
);

echo "<table border='1' cellpadding='10' cellspacing='0'>";
echo "<tr>
        <th>ID</th>
        <th>NIS</th>
        <th>Nama</th>
      </tr>";

foreach ($siswa as $data) {
    echo "<tr>";
    echo "<td>" . $data["id"] . "</td>";
    echo "<td>" . $data["nis"] . "</td>";
    echo "<td>" . $data["nama"] . "</td>";
    echo "</tr>";
}

echo "</table>";


?>

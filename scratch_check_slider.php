<?php
$conn = @mysqli_connect('localhost', 'root', '', 'u826608559_venusp');
if (!$conn) {
    die("DB_CONN_ERROR: " . mysqli_connect_error());
}
$res = mysqli_query($conn, "SELECT id, title, subtitle, image, status FROM slider");
$data = array();
while ($row = mysqli_fetch_assoc($res)) {
    $data[] = $row;
}
echo json_encode($data);

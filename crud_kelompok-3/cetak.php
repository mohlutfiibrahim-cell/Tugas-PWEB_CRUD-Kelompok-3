<?php
include 'cek_login.php';
require 'vendor/autoload.php';
include 'koneksi.php';

use Dompdf\Dompdf;

$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY id ASC");

$html = '<h3>Daftar Data Mahasiswa</h3>';
$html .= '<table border="1" cellpadding="5" cellspacing="0" width="100%">
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Email</th>
            </tr>';

$no = 1;
while ($d = mysqli_fetch_assoc($query)) {
    $html .= '<tr>
                <td>' . $no++ . '</td>
                <td>' . htmlspecialchars($d['nim']) . '</td>
                <td>' . htmlspecialchars($d['nama']) . '</td>
                <td>' . htmlspecialchars($d['jurusan']) . '</td>
                <td>' . htmlspecialchars($d['email']) . '</td>
              </tr>';
}
$html .= '</table>';

$pdf = new Dompdf();
$pdf->loadHtml($html);
$pdf->setPaper('A4', 'portrait');
$pdf->render();
$pdf->stream('data-mahasiswa.pdf', ['Attachment' => true]);
?>
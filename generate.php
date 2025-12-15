<?php

require 'vendor/autoload.php';
use PhpOffice\PhpWord\TemplateProcessor;

// Load template
$template = new TemplateProcessor('template/template.docx');

// Ambil input form
$status     = $_POST['status'];
$layanan    = $_POST['layanan'] ?? [];

function box($cond) {
    return $cond ? "■" : "□";
}

// Status pelanggan
$template->setValue('kotakbaru', box($status == "baru"));
$template->setValue('kotaklama', box($status == "lama"));

// Informasi wakil & PJ
$template->setValue('namawakil', $_POST['namawakil']);
$template->setValue('namapenanggungjawab', $_POST['namapenanggungjawab']);
$template->setValue('emailpenanggungjawab', $_POST['emailpenanggungjawab']);
$template->setValue('nomorpenanggungjawab', $_POST['nomorpenanggungjawab']);

// Jenis layanan
$template->setValue('kotaklayanan1', box(in_array("1", $layanan)));
$template->setValue('kotaklayanan2', box(in_array("2", $layanan)));
$template->setValue('kotaklayanan3', box(in_array("3", $layanan)));
$template->setValue('kotaklayanan4', box(in_array("4", $layanan)));

// Detil layanan
$template->setValue('paketlayanan', $_POST['paketlayanan']);
$template->setValue('type', $_POST['type']);
$template->setValue('jumlah', $_POST['jumlah']);
$template->setValue('tenor', $_POST['tenor']);
$template->setValue('cicilan', $_POST['cicilan']);
$template->setValue('total', $_POST['total']);

// Tanda tangan
$template->setValue('namattd', $_POST['namattd']);
$template->setValue('jabatan', $_POST['jabatan']);
$template->setValue('tanggalttd', $_POST['tanggalttd']);

// Save file dengan nama unik
$fileName = "hasil_" . time() . ".docx";
$template->saveAs($fileName);

// Download otomatis
header("Content-Disposition: attachment; filename=$fileName");
header("Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document");
readfile($fileName);

// Hapus setelah download
unlink($fileName);
exit;
?>

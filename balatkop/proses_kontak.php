<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengambil data dari form
    $nama = htmlspecialchars($_POST['nama']);
    $koperasi = htmlspecialchars($_POST['koperasi']);
    $telepon = htmlspecialchars($_POST['telepon']);
    $email = htmlspecialchars($_POST['email']);
    $jenis = htmlspecialchars($_POST['jenis']);
    $pesan = htmlspecialchars($_POST['pesan']);

    // Pengaturan Email
    $email_tujuan = "emailresmi@depok.go.id"; // Ganti dengan email resmi
    $subject = "Pengajuan Baru: " . $jenis . " dari " . $nama;
    
    $body = "Anda menerima pengajuan baru dari website BALATKOP:\n\n".
            "Nama: $nama\n".
            "Koperasi/UMKM: $koperasi\n".
            "Telepon: $telepon\n".
            "Email: $email\n".
            "Jenis Pengajuan: $jenis\n\n".
            "Pesan/Detail:\n$pesan\n";

    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";

    // Kirim email
    if (mail($email_tujuan, $subject, $body, $headers)) {
        echo "<script>alert('Pengajuan berhasil dikirim!'); window.location.href='kontak.html';</script>";
    } else {
        echo "<script>alert('Gagal mengirim pengajuan. Coba lagi nanti.'); window.location.href='kontak.html';</script>";
    }
}
?>
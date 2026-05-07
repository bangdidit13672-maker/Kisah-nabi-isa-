<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Ambil data dari form
    $nama = strip_tags(trim($_SERVER["nama"]));
    $email_user = filter_var(trim($_POST["email_pengirim"]), FILTER_SANITIZE_EMAIL);
    $pesan_user = htmlspecialchars($_POST["pesan"]);

    // 2. Pengaturan Email Tujuan (Gmail Anda)
    $tujuan = "Bang.didit13673@gmail.com";
    $subjek = "Pesan Baru dari Website Kisah Yesus/Isa";

    // 3. Menyusun isi email
    $isi_email = "Anda menerima pesan baru dari website.\n\n";
    $isi_email .= "Nama: $nama\n";
    $isi_email .= "Email Pengirim: $email_user\n\n";
    $isi_email .= "Pesan:\n$pesan_user\n";

    // 4. Header Email
    $headers = "From: webmaster@domainanda.com" . "\r\n" .
               "Reply-To: $email_user" . "\r\n" .
               "X-Mailer: PHP/" . phpversion();

    // 5. Proses Pengiriman
    if (mail($tujuan, $subjek, $isi_email, $headers)) {
        echo "<script>alert('Pesan berhasil terkirim ke Gmail Bang Didit!'); window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Gagal mengirim pesan. Coba lagi nanti.'); window.history.back();</script>";
    }
} else {
    header("Location: index.html");
}
?>

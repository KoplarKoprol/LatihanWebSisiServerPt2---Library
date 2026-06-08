 <?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Nama dan email wajib diisi dengan format yang benar.';
    echo '<p style="color:red;">' . htmlspecialchars($error) . '</p>';
    echo '<p><a href="index.php">Kembali ke formulir</a></p>';
    exit;
}

$configFile = __DIR__ . '/config.php';
$useSmtp = false;
$config = [];
if (file_exists($configFile)) {
    $config = require $configFile;
    $useSmtp = !empty($config['smtp_host']) && !empty($config['smtp_username']) && !empty($config['smtp_password']);
}

if ($useSmtp) {
    require_once __DIR__ . '/vendor/autoload.php';

    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $config['smtp_host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['smtp_username'];
        $mail->Password = $config['smtp_password'];
        $mail->SMTPSecure = $config['smtp_secure'] ?? 'tls';
        $mail->Port = $config['smtp_port'] ?? 587;
        $mail->CharSet = 'UTF-8';

        $mail->setFrom($config['from_email'] ?? $config['smtp_username'], $config['from_name'] ?? 'Web Registration');
        $mail->addAddress($email, $name);

        $mail->Subject = 'Konfirmasi Pendaftaran';
        $mail->Body = "Halo $name,\n\nTerima kasih telah melakukan pendaftaran. Kami telah menerima data Anda dan email ini merupakan konfirmasi pendaftaran.\n\nSalam,\nTim Web";
        $mail->AltBody = $mail->Body;

        if ($mail->send()) {
            echo '<p>Email konfirmasi berhasil dikirim ke <strong>' . htmlspecialchars($email) . '</strong>.</p>';
            echo '<p><a href="index.php">Kembali ke formulir</a></p>';
            exit;
        }

        echo '<p style="color:red;">Gagal mengirim email. Silakan coba lagi.</p>';
        echo '<p><a href="index.php">Kembali ke formulir</a></p>';
        exit;
    } catch (\PHPMailer\PHPMailer\Exception $e) {
        echo '<p style="color:red;">Mailer Error: ' . htmlspecialchars($mail->ErrorInfo) . '</p>';
        echo '<p><a href="index.php">Kembali ke formulir</a></p>';
        exit;
    }
}

$logFile = __DIR__ . '/local_emails.log';
$timestamp = date('Y-m-d H:i:s');
$entry = sprintf("[%s] To: %s <%s>\nSubject: Konfirmasi Pendaftaran\nMessage: Halo %s, Terima kasih telah melakukan pendaftaran. Kami telah menerima data Anda dan email ini merupakan konfirmasi pendaftaran.\n---\n", $timestamp, $name, $email, $name);
file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);

echo '<h2>Konfirmasi lokal berhasil</h2>';
echo '<p>Data pendaftaran untuk <strong>' . htmlspecialchars($name) . '</strong> telah diproses secara lokal.</p>';
echo '<p>Preview email disimpan di <strong>local_emails.log</strong>.</p>';
echo '<p><a href="index.php">Kembali ke formulir</a></p>';

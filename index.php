<?php

require 'vendor/autoload.php';

use Carbon\Carbon;
use PHPMailer\PHPMailer\PHPMailer;

echo "<h1>Hello From Docker!</h1>";
echo "<p>PHP Version : " . PHP_VERSION . "</p>";

$date = Carbon::now()->subMinutes(5);
echo "<p>Last book entry :". $date->diffForHumans() ."</p>";

// echo $undefinedVariable->name;

// $count = @file_get_contents('./data/visits.txt') + 1;
// file_put_contents('./data/visits.txt', $count);
$client = new Predis\Client([
    'scheme' => 'tcp',
    'host'   => 'redis',
    'port'   => 6379,
]);
$count = $client->incr('visits');
echo "visits : $count";


// $mail = new PHPMailer(true);

// try {
//     //Server settings                    
//     $mail->isSMTP();                                        
//     $mail->Host       = getenv('SMTP_HOST');                   
//     $mail->SMTPAuth   = true;                              
//     $mail->Username   = getenv('SMTP_USERNAME');               
//     $mail->Password   = getenv('SMTP_PASSWORD');                              
//     $mail->Port       = getenv('SMTP_PORT');              

//     //Recipients
//     $mail->setFrom('from@docker.com', 'Mailer');
//     $mail->addAddress('joe@docker.net', 'Joe User');     //Add a recipient

//     //Content
//     $mail->isHTML(true);                                  //Set email format to HTML
//     $mail->Subject = 'Here is the subject';
//     $mail->Body    = 'This is the HTML message body <b>in bold!</b>';
//     $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

//     $mail->send();
//     echo 'Message has been sent';
// } catch (Exception $e) {
//     echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
// }

$pdo = new PDO(
    'mysql:host=mysql;dbname=guestbook;charset=utf8mb4',
    'root',
    'rootpassword'
);

$pdo->exec("
    CREATE TABLE IF NOT EXISTS visits (
        id INT AUTO_INCREMENT PRIMARY KEY,
        visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

$pdo->exec("INSERT INTO visits () VALUES ()");

$count = $pdo->query("SELECT COUNT(*) FROM visits")->fetchColumn();

echo "<h2>MySQL Visits: $count</h2>";
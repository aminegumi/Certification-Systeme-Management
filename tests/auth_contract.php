<?php
require __DIR__.'/../newconnection.php';
require __DIR__.'/../auth_lookup.php';
function check($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
}
$c = new connection();
$c->selectDatabase('courserax');
$db = $c->conn;
// Temporary tables only: test fixtures cannot overwrite the historical schema.
$db->query('CREATE TEMPORARY TABLE admin (id_admin INT PRIMARY KEY, emailAdmin VARCHAR(254), firstnameAdmin VARCHAR(50), lastnameAdmin VARCHAR(50), passwordAdmin VARCHAR(255))');
$db->query('CREATE TEMPORARY TABLE Student (id_student INT PRIMARY KEY, email VARCHAR(254))');
$db->query('CREATE TEMPORARY TABLE teacher (id_teacher INT PRIMARY KEY, email VARCHAR(254))');
$email='admin@example.invalid';
$hash=password_hash('synthetic-password', PASSWORD_DEFAULT);
$stmt=$db->prepare("INSERT INTO admin VALUES (1, ?, 'Synthetic','Admin', ?)");
$stmt->bind_param('ss',$email,$hash);
$stmt->execute();
$stmt->close();
$db->query("INSERT INTO Student VALUES (1,'student@example.invalid')");
$db->query("INSERT INTO teacher VALUES (1,'teacher@example.invalid')");
check(verifyAdminAccount($db,$email,'synthetic-password')['id_admin']===1,'Valid admin');
check(!isset(verifyAdminAccount($db,$email,'synthetic-password')['passwordAdmin']),'No password returned');
check(verifyAdminAccount($db,$email,'wrong')===null,'Wrong password');
check(verifyAdminAccount($db,"' OR 1=1 -- ",'synthetic-password')===null,'Injection rejected');
check(lookupAccount($db,'student','student@example.invalid')['id_student']===1,'Student lookup');
check(lookupAccount($db,'teacher','teacher@example.invalid')['id_teacher']===1,'Teacher lookup');
check(lookupAccount($db,'student',"' OR 1=1 -- ")===null,'Student injection rejected');
try { lookupAccount($db,'untrusted','x'); throw new RuntimeException('Unexpected role accepted'); }
catch (InvalidArgumentException $expected) {}
echo "8 authentication checks passed\n";

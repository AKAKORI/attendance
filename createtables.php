<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path. "/attendanceapp/database/database.php";

function clearTable($dbo,$tabName) {
    $c = "DELETE FROM $tabName";
    $s=$dbo->conn->prepare($c);
    try { $s->execute(); } catch(PDOException $oo) { }
}

$dbo=new Database();

// --- 1. TABLES (Check and Create) ---
$tables = [
    "student_details" => "id int auto_increment primary key, roll_no varchar(20) unique, name varchar(50)",
    "course_details" => "id int auto_increment primary key, code varchar(20) unique, title varchar(50), credit int",
    "faculty_details" => "id int auto_increment primary key, user_name varchar(20) unique, name varchar(100), password varchar(50)",
    "session_details" => "id int auto_increment primary key, year int, term varchar(50), unique (year,term)",
    "course_registration" => "student_id int, course_id int, session_id int, primary key (student_id,course_id,session_id)",
    "course_allotment" => "faculty_id int, course_id int, session_id int, primary key (faculty_id,course_id,session_id)",
    "attendance_details" => "faculty_id int, course_id int, session_id int, student_id int, on_date date, status varchar(10), primary key (faculty_id,course_id,session_id,student_id,on_date)"
];

foreach($tables as $name => $sql) {
    $dbo->conn->exec("CREATE TABLE IF NOT EXISTS $name ($sql)");
}

// --- 2. CORE DATA (Students, Faculty, Courses) ---
$dbo->conn->query("INSERT IGNORE INTO student_details (id,roll_no,name) VALUES (1,'16520055','ROMAN JAKE LOPEZ'), (2,'21156780','ROMAN JAMES LOPEZ'), (3,'18054600','CHRISTIAN IAN MANGABON'), (4,'29067819','DAVE ORBEGOSO'), (5,'11105690','SHAWN NABUA')");
$dbo->conn->query("INSERT IGNORE INTO faculty_details (id,user_name,password,name) VALUES (1,'JJ','123','JOSE JHED GODINEZ'), (2,'TD','123','TEST DUMMY')");
$dbo->conn->query("INSERT IGNORE INTO session_details (id,year,term) VALUES (1, 2026,'FIRST SEMESTER'), (2, 2026,'SECOND SEMESTER')");
$dbo->conn->query("INSERT IGNORE INTO course_details (id,title,code,credit) VALUES (1, 'NETWORKS','CPE414',2), (2, 'EMERGING','CPE422',3), (3, 'ENCHANCEMENT','CPEEC2',3), (4, 'ELECTIVE 3','CPEFREL3',3), (5, 'MANAGEMENT','BES107A',2), (6, 'SAD','CPE425',2)");

// --- 3. REGISTRATION (Enrollment) ---
clearTable($dbo,"course_registration");

// We build the SQL string safely first
$reg_sql = "INSERT IGNORE INTO course_registration (student_id, course_id, session_id) VALUES 
(1,4,1), (2,4,1), (3,4,1), (4,4,1), (5,4,1),
(1,5,1), (2,5,1), (3,5,1), (4,5,1), (5,5,1),
(1,1,1), (2,1,1), (3,1,1),
(1,3,1), (2,3,1), (3,3,1), (4,3,1), (5,3,1),

(1,6,2), (2,6,2), (3,6,2), (4,6,2), (5,6,2),
(4,2,2), (5,2,2)";

$dbo->conn->query($reg_sql);

// --- 4. ALLOTMENT (Teacher Access) ---
clearTable($dbo,"course_allotment");

$allot_sql = "INSERT IGNORE INTO course_allotment (faculty_id, course_id, session_id) VALUES 
(1,1,1), (1,4,1), (1,5,1), (1,3,1),
(1,2,2), (1,6,2)";

$dbo->conn->query($allot_sql);

echo "<br><b style='color:green;'>SUCCESS: All tables remade and populated!</b>";
?>
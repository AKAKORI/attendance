<?php
$path=$_SERVER['DOCUMENT_ROOT'];
require_once $path. "/attendanceapp/database/database.php";
function clearTable($dbo,$tabName)
{
    $c = "DELETE FROM $tabName";
    $s=$dbo->conn->prepare($c);
    try{
    $s->execute([":tabname"=>$tabName]);
    }
    catch(PDOException $oo)
    {

    }
}
$dbo=new Database();
$c="create table student_details
(
    id int auto_increment primary key,
    roll_no varchar(20) unique,
    name varchar(50)
)";
$s=$dbo->conn->prepare($c);
try{
$s->execute();
echo("<br>student_details created");
}
catch(PDOException $o)
{
echo("<br>student_details not created");
}

$c="create table course_details
(
    id int auto_increment primary key,
    code varchar(20) unique,
    title varchar(50),
    credit int
)";
$s=$dbo->conn->prepare($c);
try{
$s->execute();
echo("<br>course_details created");
}
catch(PDOException $o)
{
echo("<br>course_details not created");
}

$c="create table faculty_details
(
    id int auto_increment primary key,
    user_name varchar(20) unique,
    name varchar(100),
    password varchar(50),
    role varchar(20) default 'teacher'
)";
$s=$dbo->conn->prepare($c);
try{
$s->execute();
echo("<br>faculty_details created");
}
catch(PDOException $o)
{
echo("<br>faculty_details not created");
}

$c="create table session_details
(
    id int auto_increment primary key,
    year int,
    term varchar(50),
    unique (year,term)
)";
$s=$dbo->conn->prepare($c);
try{
$s->execute();
echo("<br>session_details created");
}
catch(PDOException $o)
{
echo("<br>session_details not created");
}

$c="create table course_registration
(
    student_id int,
    course_id int,
    session_id int,
    primary key (student_id,course_id,session_id)
)";
$s=$dbo->conn->prepare($c);
try{
$s->execute();
echo("<br>course_registration created");
}
catch(PDOException $o)
{
echo("<br>course_registration not created");
}

$c="create table course_allotment 
(
    faculty_id int,
    course_id int,
    session_id int,
    primary key (faculty_id,course_id,session_id)
)";
$s=$dbo->conn->prepare($c);
try{
$s->execute();
echo("<br>course_allotment created");
}
catch(PDOException $o)
{
echo("<br>course_allotment not created");
}

$c="create table attendance_details
(
    faculty_id int,
    course_id int,
    session_id int,
    student_id int,
    on_date date,
    status varchar(10),
    primary key (faculty_id,course_id,session_id,student_id,on_date)
)";
$s=$dbo->conn->prepare($c);
try{
$s->execute();
echo("<br>attendance_details created");
}
catch(PDOException $o)
{
echo("<br>attendance_details not created");
}

//-----------------------------------------CONTENT DETAILS-------------------------------------//

$c="INSERT INTO student_details
(id,roll_no,name)
VALUES
(1,'16520055','ROMAN JAKE LOPEZ'),
(2,'21156780','ROMAN JAMES LOPEZ'),
(3,'18054600','CHRISTIAN IAN MANGABON'),
(4,'29067819','DAVE ORBEGOSO'),
(5,'11105690','SHAWN NABUA')";

$s=$dbo->conn->prepare($c);
try{
    $s->execute();
}
catch(PDOException $o)
{
    echo("<br>duplicate entry");
}

$c="INSERT INTO faculty_details
(id,user_name,password,name)
VALUES
(1,'JJ','123','JOSE JHED GODINEZ'),
(2,'TD','123','TEST DUMMY'),
(3,'TD2','123','TEST DUMMY2')";


$s=$dbo->conn->prepare($c);
try{
    $s->execute();
}
catch(PDOException $o)
{
    echo("<br>duplicate entry");
}

$c="INSERT INTO session_details
(id,year,term)
VALUES
(1, '2026','FIRST SEMESTER'),
(2, '2026','SECOND SEMESTER')";

$s=$dbo->conn->prepare($c);
try{
    $s->execute();
}
catch(PDOException $o)
{
    echo("<br>duplicate entry");
}

$c="INSERT INTO course_details
(id,title,code,credit)
VALUES
(1, 'COMPUTER NETWORKS & SECURITY','CPE414-15628',2),
(2, 'EMERGING TECHNOLOGIES IN CPE','CPE422LEC-18762',3),
(3, 'ENCHANCEMENT COURSE 2','CPEEC2LAB-18796',3),
(4, 'COGNATE/ELECTIVE 3','CPEFREL3LEC-18804',3),
(5, 'ENGINEERING MANAGEMENT','BES107ALEC-18820',2),
(6, 'SYSTEMS ANALYSIS AND DESIGN','CPE425LEC-23879',2)";


$s=$dbo->conn->prepare($c);
try{
    $s->execute();
}
catch(PDOException $o)
{
    echo("<br>duplicate entry");
}
//if any record is there in the table delete them
clearTable($dbo,"course_registration");
// Example: Manually putting all 5 students into Course 4
$dbo->conn->query("INSERT INTO course_registration (student_id, course_id, session_id) VALUES 
(1,4,1), (2,4,1), (3,4,1), (4,4,1), (5,4,1)");
$c="INSERT INTO course_registration
(student_id,course_id,session_id)
VALUES
(:sid,:cid,:sessid)";
$s=$dbo->conn->prepare($c); 
//iterate over all the teachers
//each of them should choose max 2 of random courses, from 1 to 6

for($i=1;$i<=5;$i++)
    {
        for($j=0;$j<3;$j++)
            {
                $cid=rand(1,6);
                //insert the selected course into course_registration table for
                //session 1 and student_id $i
                try{
                    $s->execute([":sid"=>$i,":cid"=>$cid,":sessid"=>1]);

                }
                catch(PDOException $pe)
                {

                }

                //repeat for session 2
                $cid=rand(1,6);
                //insert the selected course into course_registration table for
                //session 2 and student_id $i
                try{
                    $s->execute([":sid"=>$i,":cid"=>$cid,":sessid"=>2]);

                }
                catch(PDOException $pe)
                {

                }


            }
    }


    //if any record is there in the table delete them
clearTable($dbo,"course_allotment");
$c="INSERT INTO course_allotment
(faculty_id,course_id,session_id)
VALUES
(:fid,:cid,:sessid)";
$s=$dbo->conn->prepare($c); 
//iterate over all the teachers
//each of them should choose max 2 of random courses, from 1 to 6

for($i=1;$i<=3;$i++)
    {
        for($j=0;$j<2;$j++)
            {
                $cid=rand(1,6);
                //insert the selected course into course_allotment table for
                //session 1 and fac_id $i
                try{
                    $s->execute([":fid"=>$i,":cid"=>$cid,":sessid"=>1]);

                }
                catch(PDOException $pe)
                {

                }

                //repeat for session 2
                $cid=rand(1,6);
                //insert the selected course into course_registration table for
                //session 2 and student_id $i
                try{
                    $s->execute([":fid"=>$i,":cid"=>$cid,":sessid"=>2]);

                }
                catch(PDOException $pe)
                {

                }


            }
    }
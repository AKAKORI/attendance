
/*$.ajax({
        url:"ajaxhandler/attendanceAJAX.php",
        type:"POST",
        dataType:"json",
        data:{},
        beforeSend:function(e)
        {

        },
        success:function(e)
        {

        },
        error:function(e)
        {

        },
        
    });
*/
// 1. Helper to build the Session Dropdown HTML
function getSessionHTML(rv) {
    let x = `<option value="-1">SELECT ONE</option>`;
    for (let i = 0; i < rv.length; i++) {
        let cs = rv[i];
        x += `<option value="${cs['id']}">${cs['year']} ${cs['term']}</option>`;
    }
    return x;
}

// 2. Load Sessions from Database on Page Load
function loadSession() {
    $.ajax({
        url: "ajaxhandler/attendanceAJAX.php",
        type: "POST",
        dataType: "json",
        data: { action: "getSession" },
        success: function(rv) {
            let x = getSessionHTML(rv);
            $("#ddlclass").html(x);
        },
        error: function() { alert("OOPS! Could not load sessions."); }
    });
}

// 3. Helper to build the Course Card HTML
function getCourseCardHTML(classlist) {
    let x = ``;
    for (let i = 0; i < classlist.length; i++) {
        let cc = classlist[i];
        // Fixed: using 'cc' consistently and added data-code for your alert
        x += `<div class="classcard" data-classobject='${JSON.stringify(cc)}'>${cc['code']}</div>`;
    }
    return x;
}

// 4. Fetch Courses for the selected Faculty and Session
function fetchFacultyCourses(facid, sessionid) {
    $.ajax({
        url: "ajaxhandler/attendanceAJAX.php",
        type: "POST",
        dataType: "json",
        data: { facid: facid, sessionid: sessionid, action: "getFacultyCourses" },
        success: function(rv) {
            let x = getCourseCardHTML(rv);
            $("#classlistarea").html(x);
        },
        error: function() { alert("Error fetching courses!"); }
    });
}

function getClassdetailsAreaHTML(classobject) {
    let dobj=new Date();
    let ondate=`2026-02-01`;
    let year=dobj.getFullYear();//xxxx format
    let month=dobj.getMonth()+1;//returns 0-11
    if(month<10)
    {
        month="0"+month;//its a string now
    }
    let day=dobj.getDate();//1-31
    if(day<10)
    {
        day="0"+day;//its a string now
    }
    ondate=year+"-"+month+"-"+day;
    //alert(ondate);
    let x = `<div class="classdetails"> 
                <div class="code-area">${classobject['code']}</div>
                <div class="title-area">${classobject['title']}</div>
                <div class="ondate-area">
                    <input type="date" value='${ondate}' id='dtpondate'>
                </div>
            </div>`
    return x;
}

function getStudentListHTML(studentList)
{
    let x=`<div class="studentlist">
    <label>STUDENT LIST</label>
    </div>`;
let i=0;
for(i=0;i<studentList.length;i++)
{
    let cs=studentList[i];
    let checkedState=``;
    let rowcolor='absentcolor';
    if(cs['isPresent']=='YES')
    {
        checkedState=`checked`;
        rowcolor='presentcolor'
    }
    //different color for check and unchecked rows
    x=x+`<div class="studentdetails ${rowcolor}" id="student${cs['id']}">
        <div class="slno-area">${(i+1)}</div>
        <div class="rollno-area">${cs['roll_no']}</div>
        <div class="name-area">${cs['name']}</div>
        <div class="checkbox-area" data-studentid='${cs['id']}'>
            <input type="checkbox" class="cbpresent" data-studentid='${cs['id']}' ${checkedState}>

        </div>
    </div>`;
}
    x=x+ `<div class="reportsection">
                <button id="btnReport">REPORT</button>
            </div>`;
    return x;
}

function fetchStudentList(sessionid,classid,facid,ondate)
{
    //to make an ajax call and get data from DB
    $.ajax({
        url:"ajaxhandler/attendanceAJAX.php",
        type:"POST",
        dataType:"json",
        data:{facid:facid,ondate:ondate,sessionid:sessionid,classid:classid,action:"getStudentList"},
        beforeSend:function(e)
        {

        },
        success:function(rv)
        {
            //alert(JSON.stringify(rv))
            //get the studentlist HTML
            let x=getStudentListHTML(rv);
            $("#studentlistarea").html(x);
        },
        error:function(e)
        {
            alert("OOPS!");
        },
        
    });
}
function saveAttendance(studentid,courseid,facultyid,sessionid,ondate,ispresent)
{
    // make an ajax call and save the attendance of the attendance ind DB   
    $.ajax({
        url:"ajaxhandler/attendanceAJAX.php",
        type:"POST",
        dataType:"json",
        data:{studentid:studentid,courseid:courseid,facultyid:facultyid,sessionid:sessionid,ondate:ondate,ispresent:ispresent,action:"saveattendance"},
        beforeSend:function(e)
        {

        },
        success:function(rv)
        {
        //alert(JSON.stringify(rv));
        if(ispresent=="YES")
        {
            $("#student"+studentid).removeClass('absentcolor');
            $("#student"+studentid).addClass('presentcolor');
        }
        else{
            $("#student"+studentid).removeClass('presentcolor');
             $("#student"+studentid).addClass('absentcolor');
        }
        },
        error:function(e)
        {
            alert("OOPS!");
        },
        
    });
}
function downloadCSV(sessionid,classid,facid)
{
    //make ajax call to fetch from server
    $.ajax({
        url:"ajaxhandler/attendanceAJAX.php",
        type:"POST",
        dataType:"json",
        data:{sessionid:sessionid,classid:classid,facid:facid,action:"downloadReport"},
        beforeSend:function(e)
        {

        },
        success:function(rv)
        {
            //alert(JSON.stringify(rv));
            //download file
           window.location.href = rv.filename;
             
            
        },
        error:function(e)
        {
            alert("OOPS!");
        },
        
    });
}
// 5. Main Document Ready Event Listeners
$(function() {
    // Logout Logic
    $(document).on("click", "#btnLogout", function() {
        $.ajax({
            url: "ajaxhandler/logoutAjax.php",
            type: "POST",
            dataType: "json",
            data: { id: 1 },
            success: function() { document.location.replace("login.php"); },
            error: function() { alert("Logout failed!"); }
        });
    });

    // Load sessions initially
    loadSession();

    // When a Session is selected
    $(document).on("change", "#ddlclass", function() {
        $("#classlistarea").html(``);
        $("#classdetailsarea").html(``);
        $("#studentlistarea").html(``);
        let si = $("#ddlclass").val();
        if (si != -1) {
            let sessionid=si;
            let facid = $("#hiddenFacId").val();
            fetchFacultyCourses(facid, si);
        }
    });

    // When a Course Card is clicked
    $(document).on("click", ".classcard", function() {
        let classobject = $(this).data('classobject');
        $("#hiddenSelectedCourseID").val(classobject['id']);
        //alert(JSON.stringify(classobject));
        let x=getClassdetailsAreaHTML(classobject);
        $("#classdetailsarea").html(x);
        //fill the student list for session and course
        let sessionid=$("#ddlclass").val();
        let classid=classobject['id'];
        let facid=$("#hiddenFacId").val();
        let ondate=$("#dtpondate").val();
        if(sessionid!=-1)
        {
            //here to fetch the student list along with the attendance on current date.
            fetchStudentList(sessionid,classid,facid,ondate);
        }
        

    });
    $(document).on("click",".cbpresent",function(e){
        //say get the check state
        let ispresent=this.checked;
        if(ispresent)
        {
            ispresent="YES";
        }
        else{
            ispresent="NO";
        }
        //alert(ispresent);

        //if we want to save attendance we need to know
        //studentid=??, ispresent,courseid,facultyid,sessionid
        //date
        let studentid=$(this).data('studentid');
        let courseid=$("#hiddenSelectedCourseID").val();
        let facultyid= $("#hiddenFacId").val();
        let sessionid=$("#ddlclass").val();
        let ondate=$("#dtpondate").val();
        //alert(studentid+" "+courseid+" "+facultyid+" "+sessionid+" "+ondate);
        saveAttendance(studentid,courseid,facultyid,sessionid,ondate,ispresent);
    });       
    $(document).on("change","#dtpondate", function(e){
        //alert($("#dtpondate").val());
        let sessionid=$("#ddlclass").val();
        let classid=$("#hiddenSelectedCourseID").val();
        let facid=$("#hiddenFacId").val();
        let ondate=$("#dtpondate").val();
        if(sessionid!=-1)
        {
            //here to fetch the student list along with the attendance on current date.
            fetchStudentList(sessionid,classid,facid,ondate);
        }
    });
    $(document).on("click","#btnReport",function(){
        alert("CLICKED");  
        //This sends the session course 'Faculty' to the server
        //and get a csv filename in return
        //the server will create the csv file which will contain
        //the report
        let sessionid=$("#ddlclass").val();
        let classid=$("#hiddenSelectedCourseID").val();
        let facid=$("#hiddenFacId").val();
        downloadCSV(sessionid,classid,facid);
    })
});
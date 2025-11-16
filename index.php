<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- <link rel="stylesheet" href="indexStyles.css"> -->
    <link rel="stylesheet" href="index-reset.css">
    <link rel="stylesheet" href="index-styles.css">
    <script src="swapClass.js"></script>
</head>
<body>
 <nav id="top">
        <ul>
            <li><a href="index.html">Home</a></li>
        </ul>
    </nav>
    <nav id="header">
    <header class="header">
        <a href="https://www.anokatech.edu" target="logoImage">
      <img src="ATClogo.png" alt="Anoka Tech" id="logoImage" />
      </a>
    </header>
    </nav>
<form id="Advising" method="post">
        <fieldset id="Advising">
            <legend>Advising </legend> 
            <label for="starID">StarID</label><br>
            <input type="text" id="starID" name="starID" required><br>
            <input type="button" value="Submit" id="Submit" onclick="Classbox()">
        </fieldset>
        <div id="classboxContainer"></div>
</form>
    <table id="SelectedCourseTable">
        <tr>
            <th class="tableHeader">Current Courses</th>
            
        </tr>
        <tr>
            <th>Course ID</td>
            <th> Course Name</td>
            <th> Credits</td>
            <th></td>
        </tr>
    </table>

<?php
$servername = "localhost";
$username = "root"; 
$password = "";

$dbname = "capstoneadvising";
// Create connection
$conn = new mysqli($servername, $username,
                     $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// sql that defines what data to retrieve
$sql = "SELECT CourseID, CourseName, Credits FROM course";

// send the query and put the result in $result
$result = $conn->query($sql);


//checks if theres data returned and puts it in a table
if ($result->num_rows > 0) {
    $output =  "<table id='AvailableCourseTable'>";
    $output .= "<tr id='trACT'><th>Course ID</th><th>Course Name</th><th>Credits</th></tr>";

    //grabs each row as an array and places it in a table row
    while( $row = $result->fetch_assoc() ) {
        $output .= "<tr id='".$row["CourseID"]."'>";
        $output .= "<td>".$row["CourseID"]."</td>";
        $output .= "<td>".$row["CourseName"]."</td>";
        $output .= "<td>".$row["Credits"]."</td>";
        $output .= "<td><button onclick='swapCourse(".$row["CourseID"].")'>Swap</button></td>";
        $output .= "</tr>";
    }
    $output .= "</table>";
    echo $output;
}else{  
    echo "0 results";
}   
?>



</body></html>

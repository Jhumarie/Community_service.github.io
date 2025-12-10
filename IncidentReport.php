<?php
    include 'database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="homePage.css">
    <link rel="stylesheet" href="incidentReport.css">
    <title>Incident Report</title>
</head>
<body>
    
    <section>
        <nav id="navigation-bar">
            <h1 id="close-btn">X</h1>
            <div class="logo">
                <img src="/image/social-services.png" alt="img" height="200px" width="200px">
            </div>
            <div class="nav-links">
                <ul>
                    <li><img src="/image/home (1).png" alt="img"><a href="homePage.php">Home</a></li>

                    <li><img src="/image/marketing.png" alt="img"><a href="announcement.php">Announcements</a></li>

                    <li><img src="/image/danger.png" alt="img"><a href="IncidentReport.php">Incident Reporting</a></li>

                    <li><img src="/image/file.png" alt="img"><a href="serviceReq.php">Service Requests</a></li>
                    
                </ul>
            </div>
        </nav>
        <div class="container-section">
            <div class="header">
                <img id="burger-menu" class="burger-menu" src="image/menu (2).png" alt="IMG" height="40">
                <h1>Community Service Platform</h1>
                <a href="logout.php">LOG OUT</a>
            </div>
            <div class="container-body">
                <div class="container-head">
                    <img src="/image/danger.png" alt="IMG" height="43px" width="43px">
                    <h2>Incident Report</h2>
                </div>
                <div class="container-content">
                    <div class="form-btn">
                        <button id="incidentBtn">POST INCIDENT REPORT</button>
                    </div>

                    <?php
                        if(isset($_POST["submitReport"])){
                            $title = $_POST["title"];
                            $reported_by = $_POST["reportedBy"];
                            $dateOfIncident = $_POST["dateOfIncident"];
                            $location = $_POST["location"]; 

                            if(empty($title) || empty($reported_by) || empty($dateOfIncident) || empty($location)){
                                echo "<script>alert('All fields are required!');</script>";
                            }
                            else{
                                echo "<script>alert('Incident Report Submitted Successfully!');</script>";
                            }

                            $sql = "INSERT INTO incident_report (title, reported_by, date_of_incident, location) VALUES ('$title', '$reported_by', '$dateOfIncident', '$location')";
                            try{
                                mysqli_query($conn, $sql);
                            }   
                            catch(mysqli_sql_exception $e){
                                echo "";
                            }
                        };
                    ?>

                    <div id="incidentForm" class="incident-form">
                            <form class="incidentInput" action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
                                <label>Title:</label>
                                <input id="title" type="text" name="title" placeholder="Enter your incident title:" required><br>

                                <label>Reported By:</label>
                                <input id="reportedBy" type="text" placeholder="Enter your name:" name="reportedBy"><br>

                                <label>Date of Incident:</label>
                                <input id="dateOfIncident" type="date" placeholder="Enter the date:" name="dateOfIncident" required><br>

                                <label>Location:</label>
                                <input id="location" type="text" placeholder="Enter the location:" name="location" required><br>

                                <input class="submitReportBtn" name="submitReport" type="submit" value="Submit Report">
                            </form>
                        </div>
                </div>
                <div class="display-input">
                    <h3>Submitted Incident Reports</h3>
                    <table class="incidentTable">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Reported By</th>
                                <th>Date of Incident</th>
                                <th>Location</th>
                                <th colspan="2">Action</th>
                            </tr>   
                        </thead>
                        <tbody class="incidentBody">
                                
                            <?php
                                $sql = "SELECT * FROM incident_report";
                                $result = mysqli_query($conn, $sql);
                                if($result){
                                    while($row = mysqli_fetch_assoc($result)){
                                        $id = $row['id'];
                                        $titles = $row['title'];
                                        $reportedBy = $row['reported_by'];
                                        $dateOfIncident = $row['date_of_incident'];
                                        $location = $row['location'];

                                        echo '
                                            <tr>   
                                                <td>'.$titles.'</td>
                                                <td>'.$reportedBy.'</td>
                                                <td>'.$dateOfIncident.'</td>
                                                <td>'.$location.'</td>
                                                <td><button class="deleteid"><a href="adminDelete.php?deleteid='.$id.'">Delete</a></button></td>
                                            </tr>
                                        ';
                                    }
                                }
                            ?>

                            <!-- <tr>   
                                <td>Sample Incident</td>
                                <td>John Doe</td>
                                <td>2024-06-15</td>
                                <td>Community Center</td>
                                <td>This is a sample description of the incident that occurred at the community center.</td>
                                <td><button class="deleteBtn">Delete</button></td>
                            </tr> -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>     
    </section>

</body>
<script src="incident.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="adminHome.js"></script>
</html>
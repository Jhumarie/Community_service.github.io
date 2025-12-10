<?php
    include ("database.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="serviceReq.css">
    <link rel="stylesheet" href="homePage.css">
    <title>Service Request</title>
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
                <div class="container-header">
                    <img src="/image/file.png" alt="IMG" height="41px" width="41px">
                    <h2>SERVICE REQUEST</h2>
                </div>

                <div class="container-content">
                    <div class="form-btn">
                        <button id="serviceReqBtn">CREATE SERVICE REQUEST</button>
                    </div>

                    <?php
                        if(isset($_POST['submitRequest'])){
                            $serviceReqTitle = $_POST['serviceReqTitle'];
                            $reportedBy = $_POST['reportedBy'];
                            $requestDate = $_POST['requestDate'];
                            $location = $_POST['location'];
                            $category = $_POST['category'];

                            if(empty($serviceReqTitle) || empty($reportedBy) || empty($requestDate) || empty($location) || empty($category)){
                                echo "<div class='error'>All fields are required</div>";
                            }
                            else{
                                echo "<script>alert('Incident Report Submitted Successfully!');</script>";
                            }

                            $sql = "INSERT INTO service_request(req_title, reported_by, date_submitted, category, location)
                                    VALUES ('$serviceReqTitle', '$reportedBy', '$requestDate', '$location', '$category')";
                                try{
                                    mysqli_query($conn, $sql); 
                                }
                                catch(mysqli_sql_exception $e){
                                    echo "";
                                }
                        }
                    ?>


                    <div id="serviceReqForm" class="serviceReq-form">
                            <form class="incidentInput" action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
                                <label>Servive Request Title:</label>
                                <input id="serviceReqTitle" type="text" name="serviceReqTitle" placeholder="Enter your request title:" required><br>

                                <label>Reported By:</label>
                                <input id="reportedBy" type="text" placeholder="Enter your name:" name="reportedBy"><br>

                                <label>Date Submitted:</label>
                                <input id="requestDate" type="date" placeholder="Enter the date:" name="requestDate" required><br>

                                <label>Location:</label>
                                <input id="location" type="text" placeholder="Enter the location:" name="location" required><br>

                                <label>Category:</label>
                                <input id="category" type="text" placeholder="Enter the category:" name="category" required><br>

                                <input class="submitReqBtn" name="submitRequest" type="submit" value="Submit Report">
                            </form>
                    </div>
                </div>
                <div class="display-input">
                    <h3>Submitted Incident Reports</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Reported By</th>
                                <th>Date of Request</th>
                                <th>Location</th>
                                <th>Category</th>
                                <th colspan="2">Action</th>
                            </tr>   
                        </thead>
                        <tbody>
                                
                            <?php
                                $sql = "SELECT * FROM service_request";
                                $result = mysqli_query($conn, $sql);
                                if($result){
                                    while($row = mysqli_fetch_assoc($result)){
                                        $id = $row['id'];
                                        $serviceReqTitle = $row['req_title'];
                                        $reportedBy = $row['reported_by'];
                                        $requestDate = $row['date_submitted'];
                                        $location = $row['location'];
                                        $category = $row['category'];

                                        echo '
                                            <tr>   
                                                <td>'.$serviceReqTitle.'</td>
                                                <td>'.$reportedBy.'</td>
                                                <td>'.$requestDate.'</td>
                                                <td>'.$location.'</td>
                                                <td>'.$category.'</td>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="serviceReq.js"></script>
<script src="adminHome.js"></script>
</html>
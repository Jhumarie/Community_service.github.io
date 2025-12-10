<?php
    include "database.php";
?>

<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="announcement.css">
    <link rel="stylesheet" href="homePage.css">
    <title>Announcements</title>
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
                    <li><img src="/image/home (1).png" alt="img"><a href="adminHomePage.php">Admin</a></li>

                    <li><img src="/image/marketing.png" alt="img"><a href="adminAnnouncePage.php">Announcements</a></li>

                    <li><img src="/image/danger.png" alt="img"><a href="adminIncidentView.php">View Incident Reporting</a></li>

                    <li><img src="/image/file.png" alt="img"><a href="adminServiceReq.php">View Service Requests</a></li>
                    
                </ul>
            </div>
        </nav>
        
        <div class="container-section">
            <div class="header">
                <img id="burger-menu" class="burger-menu" src="image/menu (2).png" alt="IMG" height="40">
                <h1>ADMIN - Community Service Platform</h1>
                <a href="logout.php">LOG OUT</a>
            </div>

        <?php
            if(isset($_POST["postAnnouncement"])){  
                $annoucement = $_POST["announcement"];
                $setDate = $_POST["setDate"];
                $setTime = $_POST["setTime"];

                if(empty($annoucement) || empty($setData) || empty($setTime)){
                    echo "<script>alert('Announcement Posted Successfully!');</script>";
                } else {
                    echo "<script>alert('Announcement Posted Successfully!');</script>";
                }

                $sql = "INSERT INTO announcement (announcement, scheduleDate, scheduleTime)
                        VALUES ('$annoucement', '$setDate', '$setTime')";
                try{
                    mysqli_query($conn, $sql);
                }catch(mysqli_sql_exception $e){
                    echo "";
                }
            }
        ?>

            <div class="announcement-container"> 
                <div class="announcement-body">
                    <div class="announcement-header">
                        <img src="/image/marketing.png" alt="IMG" height="43px" width="43px">
                        <h2>Announcements</h2>
                    </div>
                    <div class="announcement-input">
                        <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">

                            <div class="announcement-create">
                                <label>Create Announcement:</label>
                                <textarea name="announcement" rows="1" cols="35" placeholder="Type your announcement here..." required></textarea>
                            </div>
                            
                            <div class="announcement-create">
                                <label>Schedule Date:</label>
                                <input type="date" name="setDate" placeholder="MM/DD/YYYY" required>
                            </div>

                            <div class="announcement-create">
                                <label>Set Time:</label>    
                                <input type="text" name="setTime" placeholder="0:00AM - 0:00PM" required>
                            </div>
                            
                            <input class="submit-Btn" type="submit" value="Post Announcement" name="postAnnouncement">
                        </form>
                    </div>

                    <div class="announcement-display">
                        <h2>Posted Announcement</h2>
                        <div class="display-body">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Announcement</th>
                                        <th>Scheduled Date</th>
                                        <th>Set Time</th>
                                        <th colspan="2">Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                        $sql = "SELECT * FROM announcement";
                                        $result = mysqli_query($conn, $sql);
                                        if($result){
                                            while($row = mysqli_fetch_assoc($result)){
                                                $id = $row['id'];
                                                $announcement = $row['announcement'];
                                                $scheduleDate = $row['scheduleDate'];
                                                $scheduleTime = $row['scheduleTime'];
                                                
                                                echo "<tr>
                                                        <td>$id</td>
                                                        <td>$announcement</td>
                                                        <td>$scheduleDate</td>
                                                        <td>$scheduleTime</td>
                                                        <td><a href='delete.php?deleteid=$id'><button class='delete-Btn'>Delete</button></a></td>
                                                      </tr>"; 
                                            }
                                        }
                                    ?>

                                    <!-- <tr>
                                        <td>1</td>
                                        <td>Community Clean-Up Drive this Saturday!</td>
                                        <td>28/11/2025</td>
                                        <td>9:00AM - 11:00PM</td>
                                        <td><button>Delete</button></td>
                                    </tr> -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>     
    </section>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="adminHome.js"></script>
</html>
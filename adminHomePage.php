<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="adminHomePage.css">
    <title>Admin</title>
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
            <div class="container-body">
                <div class="body-title">
                    <h2>WELCOME ADMIN</h2>
                </div>
                <div class="notification-display">
                    <div class="notification-box">
                        <p>New Incident Report</p>
                        <div class="incident-display">
                            <img src="/image/danger.png" alt="img" height="43">
                            <h1>Streetlight not working near......</h1>
                            <a href="adminIncidentView.php">View</a>
                        </div>
                    </div>
                    <div class="notification-box">
                        <p>New Service Request</p>
                        <div class="incident-display">
                            <img src="/image/file.png" alt="img" height="43">
                            <h1>Streetlight repair on lakeside......</h1>
                            <a href="adminServiceReq.php">View</a>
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
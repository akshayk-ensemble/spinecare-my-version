<?php
$options = $db->options(array("title"));
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title><?php echo $options->title?> - Maintainance</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="author" content="Newd Interactive">
        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous"/>
        <link rel="shortcut icon" href="assests/images/favicon.png"/>
    </head>
    <body>
        <div  class="d-flex flex-column justify-content-center align-items-center" style="height: 100vh">
            <div class="mb-5">
                <center><img src="assests/images/logo.png" /></center>
            </div>
            <h1>We are offline</h1>
            <div class="d-flex justify-content-center">
                <p class="text-muted w-75 text-center">
                    Unfortunatly the website for a bit of Maintainance right now. We will be online as soon as possible. Please check again later. Thank you!
                </p>
            </div>
        </div>
        <!-- Optional JavaScript -->
        <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    </body>
</html>
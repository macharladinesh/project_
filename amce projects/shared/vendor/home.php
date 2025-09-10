
<?php

include "authguard.php";
include "menus.html";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #f0f0f0; /* Light ash background color */
        }
    </style>
</head>

<body>

    <div class="d-flex justify-content-center align-items-center vh-100">
        <form action="upload.php" method="POST" enctype="multipart/form-data" class="w-50 bg-light p-4">

            <h3 class="text-center text-dark">Upload products...</h3>

            <input class="form-control mt-3" type="text" name="name" placeholder="Product name">

            <input class="form-control mt-2" type="text" name="price" placeholder="Product price">

            <textarea class="form-control mt-2" name="detail" cols="30" rows="5" placeholder="Product description"></textarea>

            <input class="form-control mt-2" type="file" name="pdtimg" accept="image/*">

            <div class="text-center mt-3">
                <button class="btn btn-primary">Add product</button>
            </div>
            
        </form>
    </div>

</body>
</html>

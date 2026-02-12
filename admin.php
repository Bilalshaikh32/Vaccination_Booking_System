<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        
        .input-style {
            padding: 10px;
            border: 2px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            color: #555;
            outline: none;
        }

        .input-style:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        #label {
            margin-left: 10px;
            margin-top: 20px;
            margin-bottom: 20px;
        }
    </style>
    <title>Document</title>
</head>
<body> 
        <form method="GET" action="admin.php">
            <label for="user_id" id="label">Enter User ID:</label>
            <input placeholder="Enter text here" class="input-style" type="text" name="user_id" id="user_id" value="<?php echo isset($_GET['user_id']) ? $_GET['user_id'] : ''; ?>">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>

        <table class="table mt-4">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Username</th>
                    <th scope="col">Email</th>
                    <th scope="col">Delete</th>
                    <th scope="col">Update</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include('config.php');

                
                if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
                    $user_id = $_GET['user_id'];
                    $select = "SELECT * FROM `users` WHERE id='$user_id'";
                } else {
                    $select = "SELECT * FROM `users`";
                }

                $runselect = mysqli_query($conn, $select);

                while ($fetch = mysqli_fetch_array($runselect)) { ?>
                    <tr>
                        <td><?php echo $fetch[0] ?></td>
                        <td><?php echo $fetch[1] ?></td>
                        <td><?php echo $fetch[3] ?></td>
                        <td><a href="delete_user.php?id=<?php echo $fetch[0] ?>" class="btn btn-danger">Delete</a></td>
                        <td><a href="edit_user.php?id=<?php echo $fetch[0] ?>" class="btn btn-primary">Update</a></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>
</html>

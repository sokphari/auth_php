        <?php
        // session_start();
        include("../connection.php");
        include("../MoveFile/moveFile.php");
        function GetUser()
        {   
            $email = $_SESSION['is_login'];
            global $con;
            $select = "SELECT `id`,`username` FROM `users` WHERE `email` = '$email'";
            $res = $con->query($select);
            return $res;
        }
        function GetProfile()
        {
            $res = GetUser();
            if ($res->num_rows > 0) {
                $user = $res->fetch_assoc();
            }
        }
        function GetAllProduct()
        {
            global $con;
            $selectProduct = "SELECT p.*, u.profile 
            FROM product p 
            JOIN users u ON p.admin_id = u.id 
            WHERE p.status = 1
            ";
            $res = $con->query($selectProduct);
            while ($row = $res->fetch_assoc()) {
            }
        }
        if (isset($_POST['BtnSubmit'])) {
            session_start();
            include("connection.php");

            $name = htmlspecialchars($_POST['name']);
            $price = $_POST['price'];
            $qty = $_POST['qty'];
            $cate = htmlspecialchars($_POST['category']);
            $image = Movefile('image'); // assuming this function exists and returns filename
            $des = htmlspecialchars($_POST['description']);

            $userData = GetUser()->fetch_assoc();
            $admin_id = $userData['id'];

            $sql = "INSERT INTO product (name, price, qty, category, image, description, admin_id) 
                    VALUES ('$name', '$price', '$qty', '$cate', '$image', '$des', '$admin_id')";

            if ($con->query($sql)) {
                echo "✅ Product added successfully!";
            } else {
                echo "❌ Error: " . $con->error;
            }
        }

        ?>
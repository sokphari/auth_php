<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- style bootstrap  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
    <style>
        .form{
            width: 450px; 
            height: 350px;
            margin: 200px auto;
            border-radius: 5px;
        }
    </style>
<body>
    <!-- Form Login Required  -->
     <div class="container">
        <div class="form shadow py-5 px-5">
            <h3 class="text-center">Form Login</h3>
            <form action="" method="post">
               <div class="my-4 form-group">
                   <input class="form-control" type="email" name="email" id="">
               </div>
               <div class="my-4 form-group">
                   <input class="form-control" type="password" name="password" id="">
               </div>
               <h6 class="text-center my-4">Don't Have Account? <a href="Register.php">Register</a></h6>
               <div>
                   <button type="submit" class="btn bg-info text-white fw-bold form-control" name="submitLogin">Login</button>
               </div>
            </form>
        </div>
     </div>
</body>
</html>
<?php

include "db.php";

if($_SERVER["REQUEST_METHOD"]==="POST"){

    $fname=$_POST["fname"];
    $email=$_POST["email"];
    $uname=$_POST["uname"];
    $pass=$_POST["password"];
   

    if(empty($fname) || empty($email) || empty($uname) ){
       echo "<script> alert ('All fields are required') </script>";
    }
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        echo "<script> alert ('Enter valid Email') </script>";
    }
    else{

        $pass=password_hash($pass,PASSWORD_DEFAULT);

        $sql=$conn->prepare("insert into userr(fname,email,username,password) values (?,?,?,?)");

        $sql->bind_param("ssss",$fname,$email,$uname,$pass);

        if($sql->execute()){
            header("Location:login.php");

        }
    }
}


?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <h3 class="text-center my-4 py-4">Register With Us...</h3>
            <div
                class="container col-5 py-5 my-5 bordered shadow rounded"
            >
                <form method="POST">
                  <div class="mb-3">
                    <label for="" class="form-label">Full Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="fname"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                   
                  </div>
                  <div class="mb-3">
                    <label for="" class="form-label">Email</label>
                    <input
                        type="text"
                        class="form-control"
                        name="email"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                
                  </div>
                  <div class="mb-3">
                    <label for="" class="form-label">Username</label>
                    <input
                        type="text"
                        class="form-control"
                        name="uname"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                  
                  </div>
                  <div class="mb-3">
                    <label for="" class="form-label">Password</label>
                    <input
                        type="text"
                        class="form-control"
                        name="password"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                  
                  </div>
                  <button
                    type="submit"
                    class="btn btn-primary"
                  >
                    Submit
                  </button>
                  

                </form>
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>

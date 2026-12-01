<?php
include "db.php";

if(isset($_GET["id"])){
    $id=$_GET["id"];

    $sql=$conn->prepare("select * from project where id=?");
    $sql->bind_param("i",$id);
    $sql->execute();
    $user=$sql->get_result()->fetch_assoc();
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
   $project_name=$_POST["project_name"];
    $project_description=$_POST["project_description"];
    $status=$_POST["status"];
    $start_date=$_POST["start_date"];
    $end_date=$_POST["end_date"];

    $sql=$conn->prepare("update project set project_name=?,project_description=?,status=?,start_date=?,end_date=? where id=?");

    $sql->bind_param("sssssi",$project_name,$project_description,$status,$start_date,$end_date,$id);

    if($sql->execute()){
        header("Location:home.php");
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
            <h3 class="text-center my-5">Edit Data</h3>
            <div
                class="container col-5 my-4 border rounded shadow"
            >
                <form method="POST">
                    <div class="mb-3">
                        <label for="" class="form-label">Project Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="project_name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $user["project_name"] ?>"
                        />
                    
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Project Description</label>
                        <input
                            type="text"
                            class="form-control"
                            name="project_description"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                              value="<?= $user["project_description"] ?>"
                        />
                       
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Status</label>
                        <select
                            class="form-select form-select-lg"
                            name="status"
                            id=""
                           
                        >
                            <option selected>Select one</option>
                            <option value="Pending" <?= ($user["status"]=="Pending") ? "selected" : "" ?>>Pending</option>
                            <option value="In-Progress" <?= ($user["status"]=="In-progress") ? "selected" : "" ?>>In-Progress</option>
                            <option value="Completed" <?= ($user["status"]=="Completed") ? "selected" : "" ?>>Completed</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Start Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="start_date"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $user["start_date"] ?>"
                        />
                      
                    </div>
                    
                        <div class="mb-3">
                        <label for="" class="form-label">End Date</label>
                        <input
                            type="date"
                            class="form-control"
                            name="end_date"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $user["end_date"] ?>"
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

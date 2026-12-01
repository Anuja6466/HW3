<?php
include "db.php";
$result=$conn->query("select * from project");
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $project_name=$_POST["project_name"];
    $project_description=$_POST["project_description"];
    $status=$_POST["status"];
    $start_date=$_POST["start_date"];
    $end_date=$_POST["end_date"];
    
    $sql=$conn->prepare("insert into project(project_name,project_description,status,start_date,end_date) values (?,?,?,?,?)");
    $sql->bind_param("sssss",$project_name, $project_description,$status, $start_date,$end_date);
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
           <nav
            class="navbar navbar-expand-sm navbar-light bg-light"
           >
            <div class="container">
                <a class="navbar-brand" href="#">Project MANAGEMENT MODULE </a>
                <button
                    class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId"
                    aria-controls="collapsibleNavId"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" aria-current="page"
                                ><h3>Hello  <?= $_SESSION["uname"] ?> !!!</h3>
                                <span class="visually-hidden">(current)</span></a
                            >
                        </li>   
                    </ul>
                    <form class="d-flex my-2 my-lg-0" action="logout.php">

                        <button
                            class="btn btn-outline-success my-2 my-sm-0"
                            type="submit"
                        >
                           Logout
                        </button>
                    </form>
                </div>
            </div>
           </nav>
           
        </header>
        <main>
           <h3 class="text-center my-5">Insert Data</h3>
            <div
                class="container col-5 my-5 py-5 border rounded shadow"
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
                            <option value="Pending">Pending</option>
                            <option value="In-progress">In-progress</option>
                            <option value="Completed">Completed</option>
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
            <h3 class="text-center my-5">Employee Dashboard</h3>
            <div
                class="container my-5  py-4 border shadow rounded"
            >
               <div
                class="table-responsive"
               >
                <table
                    class="table table-primary"
                >
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Project Name</th>
                            <th scope="col">Project Description</th>
                            <th scope="col">Status</th>
                            <th scope="col">Start Date</th>
                            <th scope="col">End Date</th>
                            <th scope="col">Action</th>
                             <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row=$result->fetch_assoc()){?>
                        <tr class="">
                            <td><?= $row["id"] ?></td>
                            <td><?= $row["project_name"] ?></td>
                            <td><?= $row["project_description"] ?></td>
                             <td><?= $row["status"] ?></td>
                            <td><?= $row["start_date"] ?></td>
                            <td><?= $row["end_date"] ?></td>
                            <td><a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="edit.php?id=<?= $row["id"] ?>"
                                role="button"
                                >Edit</a
                            >
                            </td>
                            <td>
                            <a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="delete.php?id=<?= $row["id"] ?>"
                                role="button"
                                >Delete</a
                            >
                          </td>
                        </tr>
                       <?php } ?>
                    </tbody>
                </table>
               </div>
               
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


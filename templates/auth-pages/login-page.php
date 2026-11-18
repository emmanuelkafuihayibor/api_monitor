<?php 
require_once(__DIR__.'/includes/header.php'); 
require_once(__DIR__.'/../../src/Core/CSRF.php');



?>




<div class="row container-fluid">
     <div class="col-sm-4"></div>
     <div class="col-sm-4">
        <div class="card mt-5" style="box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 10px;">
        <div class="card-header">
            <h3>Login | API Monitoring System</h3>
        </div>
        <div class="card-body">

           <?php if(isset($_SESSION['errors']['general'])){ ?>
                     <div class="alert alert-danger text-sm">
                         <?= $_SESSION['errors']['general'] ?>
                         <?php unset($_SESSION['errors']['general']); ?>
                     </div>
                     <?php } ?>

            <form class="form mt-3" method="POST" action="/process/login">
                <?= CSRF::csrfField() ?>
                <div class="form-group mt-3">
                    <label for="username">Username</label>
                    <?php if(isset($_SESSION['errors']['username'])){ ?>
                     <div class="text-sm text-danger">
                         <?= $_SESSION['errors']['username'] ?>
                     </div>
                     <?php } ?>
                    <input type="text" name="username" class="form-control" id="username" placeholder="Enter username">
                </div>
                <div class="form-group mt-3">
                    <label for="password">Password</label>
                    <?php if(isset($_SESSION['errors']['password'])){ ?>
                     <div class="text-sm text-danger">
                         <?= $_SESSION['errors']['password'] ?>
                     </div>
                     <?php } ?>
                    <input type="password" name="password" class="form-control" id="password" placeholder="Enter password">
                </div>

                <div class="row">
                       <div class="col-sm-6">
                <button type="submit" class="btn btn-outline-primary mt-3">Login</button>

                       </div>

                       <div class="col-sm-6">
                <a href="/view-public-status" class="btn btn-outline-success mt-3">View Public Service Status</a>
                       </div>
                </div>
            </form>
        </div>
    </div>
     </div>
     <div class="col-sm-4"></div>
</div>



<?php require_once(__DIR__.'/includes/footer.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LoginPage</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-secondary">
    

  <div class="container mt-5">
    <div class="row">
      <div class="col-md-6  m-auto  shadow border  font-monospace p-3 bg-light border-dark mt-5">



        <form action="login1.php" method="POST" >


          <div class="mb-3">
            <p class="text-center fs-3 fw-bold text-black">Login</p>

          </div>



          <div class="mb-3">
            <label class="form-label"> Name:</label>
            <input type="text" name="username" class="form-control" placeholder="Entre Username">

          </div>

          <div class="mb-3">
            <label class="form-label">Password:</label>
            <input type="password" name="userpassword" class="form-control" placeholder="Entre Password">

          </div>

          <button type="submit" name="submit" class="bg-warning fs-4 fw-bold my-3 form-control">Login</button>


        </form>


      </div>
    </div>
  </div>


</body>
</html>
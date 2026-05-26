<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>

<body class="bg-light">

  <div class="container mt-5">
    <div class="row">
      <div class="col-md-6 m-auto border bg-white border-danger mt-3">

        <form action="megainsert.php" method="POST" enctype="multipart/form-data">

          <div class="mb-3">
            <p class="text-center fs-3 fw-bold text-black">Product Details:</p>
          </div>

          <div class="mb-3">
            <label class="form-label">Item Name:</label>
            <input type="text" name="pname" class="form-control" placeholder="Enter Here">
          </div>

          <!-- NEW: Book Description Field -->
          <div class="mb-3">
            <label class="form-label">Book Description:</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Enter book description, author name, edition, details..."></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Item Price:</label>
            <input type="text" name="price" class="form-control" placeholder="Enter Here">
          </div>

          <div class="mb-3">
            <label class="form-label">Add Product Image:</label>
            <input type="file" name="pimg" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Select page Category</label>
            <select class="form-select" name="pages">
              <option value="computer_science">Computer Science</option>
              <option value="islamic_books">Islamic Books</option>
              <option value="fiction">Fiction</option>
              <option value="academic">Academic</option>
              <option value="childrens">Children's Books</option>
              <option value="bestsellers">Best Sellers</option>
              <option value="new_arrivals">New Arrivals</option>
            </select>
          </div>

          <button name="submit" class="bg-warning fs-4 fw-bold my-3 form-control">Upload</button>

        </form>

      </div>
    </div>
  </div>

  <!--fetch data -->
  <div class="container">
    <div class="row">
      <div class="col-md-10 m-auto">

        <table class="table table-hover table-bordered border-dark my-5 shadow">
          <thead class="text-white fs-5 font-monospace text-center">
            <th class="bg-warning">Id</th>
            <th class="bg-warning">Name</th>
            <th class="bg-warning">Description</th>
            <th class="bg-warning">Price</th>
            <th class="bg-warning">Image</th>
            <th class="bg-warning">Category</th>
            <th class="bg-warning">Delete</th>
          </thead>

          <tbody>
            <?php
            include 'config.php';
            $Record = mysqli_query($con, "SELECT * FROM `ecommerce`");

            while ($row = mysqli_fetch_array($Record)) {
              echo "
              <tr>
                <td>$row[id]</td>
                <td>$row[pname]</td>
                <td>" . (strlen($row['description']) > 50 ? substr($row['description'], 0, 50) . '...' : $row['description']) . "</td>
                <td>$row[price]</td>
                <td><img src='upload/$row[pimg]' height='90px' width='200px'></td>
                <td>$row[pages]</td>
                <td><a href='delete_product.php?id=$row[id]' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this product?\")'>Delete</a></td>
              </tr>
              ";
            }
            ?>
          </tbody>

        </table>
      </div>
    </div>
  </div>

</body>

</html>
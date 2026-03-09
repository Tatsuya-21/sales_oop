<?php
    session_start();

    require '../classes/Product.php';
    
    $product_obj = new Product;
    $all_products = $product_obj->getAllProduct();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap 5.3.8 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="../assets/css/style.css">
  <title>Dashboard</title>
</head>
<body>
    <?php
        include "main-nav.php";
    ?>
    <main class="row justify-content-center gx-0">
        <div class="col-8">
            <div class="row align-items-center mb-3"> <!-- align-items-center -->
                <div class="col">
                    <h2 class=" fw-bold text-start">Product LIST</h2>
                </div>
                <div class="col text-end">
                    <a href="add-product.php" class="text-info">
                        <i class="fa-solid fa-plus fa-3x"></i> <!-- fa-3x -->
                    </a>
                </div>
            </div>
            

            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th><!-- <th>for action button</th> --></th>
                        <th><!-- <th>for Buy Product button</th> --></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        while ($product = $all_products->fetch_assoc())
                            {
                    ?>
                    <tr>
                        <td><?= $product['id'] ?></td>
                        <td><?= $product['product_name'] ?></td>
                        <td><?= $product['price'] ?></td>
                        <td><?= $product['quantity'] ?></td>
                        <td>
                                <a href="edit-product.php?id=<?= $product['id'] ?>" class="btn btn-outline-warning" title="Edit">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </a>
                                <a href="delete-product.php?id=<?= $product['id'] ?>" class="btn btn-outline-danger" title="Delete">
                                    <i class="fa-regular fa-trash-can"></i>
                                </a>
                        </td>
                        <td>
                                <a href="buy-product.php" class="btn btn-outline-success" title="Add">
                                    <i class="fa-solid fa-cash-register"></i>
                                </a>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>


  <!-- Bootstrap 5.3.8 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
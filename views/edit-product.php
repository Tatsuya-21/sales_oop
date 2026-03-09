<?php
    session_start();
    require_once "../classes/Product.php";
    if (isset($_GET['id'])) {

        $id = $_GET['id'];
        $product_obj = new Product;
        $product = $product_obj->getProduct($id);

    } else {

        header('location: dashboard.php');
        exit;
    } 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap 5.3.8 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <title>Add Product</title>
</head>
<body>
    <?php
    include "main-nav.php";
    ?>
    <main class="container">
        <div class="row justify-content-center">
            <div class="col-5">
                <h1 class="mb-3 text-warning text-center"><i class="fa-solid fa-box"></i>Edit Product</h1>

                <form action="../actions/edit-product.php?id=<?= $id ?>" method="post">
                    <div class="mb-3">
                        <label for="product_name" class="form-label small">Product Name</label>
                        <input type="text" name="product_name" id="product_name" class="form-control" max="50" value="<?= $product['product_name'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label small">Price</label>
                        <div class="input-group">
                            <div class="input-group-text">$</div>
                            <input type="number" name="price" id="price" class="form-control" value="<?= $product['price'] ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label small">Quantity</label>
                        <input type="number" name="quantity" id="quantity" class="form-control" value="<?= $product['quantity'] ?>" required>
                    </div>

                    <button type="submit" class="btn btn-warning fw-bold px-5 w-100" name="btn_edit">
                        Edit
                    </button>
                </form>
            </div>
        </div>
    </main>


  <!-- Bootstrap 5.3.8 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
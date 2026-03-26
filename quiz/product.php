<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
              body {
  margin: 0;
  font-family: Arial, Helvetica, sans-serif;
  background: #f5f5f5;
  color: #111;
}

/* Header */
header {
  background: #00ff66;
  color: #fff;
  padding: 12px 20px;
}

/* Page title */
h2 {
  text-align: center;
  margin: 22px 0;
  font-weight: 600;
}

/* Grid and cards */
.prod-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 18px;
  max-width: 1100px;
  margin: 0 auto 40px;
  padding: 0 12px;
}

.prod-card {
  background: #ffffff;
  border-radius: 10px;
  padding: 14px;
  display: flex;
  flex-direction: column;
  align-items: center;
  box-shadow: 0 6px 18px rgba(0,0,0,0.06);
}

/* Image */
.img-holder {
  height: 160px;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  border-radius: 8px;
  background: #fff;
}
.img-holder img {
  max-height: 140px;
  object-fit: contain;
}

/* Content */
.card-content {
  text-align: center;
  margin-top: 8px;
  width: 100%;
}
.card-content h3 {
  margin: 6px 0;
  font-size: 16px;
}
.price {
  color: #569000;
  font-weight: 700;
}
.stocks {
  color: #6b6b6b;
  font-size: 13px;
}

/* Buttons */
.btn-grp {
  width: 100%;
  margin-top: 12px;
  text-align: center;
}
.buy-now {
  background: transparent;
  color: #569000;
  border: 2px solid #569000;
  padding: 8px 18px;
  border-radius: 999px;
  cursor: pointer;
}
.buy-now:hover {
  background: #a5d859;
  color: #fff;
}

/* Modal tweaks */
.modal-content {
  border-radius: 12px;
}
.confirm-btn {
  background: #a5d859;
  color: #fff;
  border: none;
  padding: 10px;
  border-radius: 999px;
  width: 100%;
  font-weight: 700;
}

/* Total amount */
#modalTotalAmount {
  color: #e55353;
  font-weight: 700;
}

/* Small screens */
@media (max-width: 420px) {
  .img-holder { height: 140px; }
  .prod-card { padding: 12px; }
  .card-content h3 { font-size: 15px; }
}
    </style>
    </head>

    <body>

    <header>
        <h1></h1>
    </header>

    <div class="container my-4">
    <h2>Products</h2>

    <?php
    include 'db.php';
    $sql = "SELECT * FROM products WHERE qty > 0";
    $result = $conn->query($sql);
    ?>

    <div class="prod-grid">
    <?php
    if($result->num_rows > 0){
        while($product = $result->fetch_assoc()){
    ?>
    <div class="prod-card">

        <div class="img-holder">
            <img src="images/<?php echo $product['img']; ?>" alt="Product">
        </div>

        <div class="card-content">
            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
            <div class="price">₱<?php echo number_format($product['price'],2); ?></div>
            <div class="stocks">Stocks: <?php echo $product['qty']; ?></div>
        </div>

        <div class="btn-grp">
            <button class="buy-now"
            onclick="openBuyNow(
            <?php echo $product['product_id']; ?>,
            '<?php echo addslashes($product['name']); ?>',
            <?php echo $product['price']; ?>,
            <?php echo $product['qty']; ?>,
            '<?php echo $product['img']; ?>'
            )">
            Buy Now
            </button>
        </div>

    </div>
    <?php
        }
    }else{
        echo "<p>No products available.</p>";
    }
    $conn->close();
    ?>
    </div>
    </div>


    <div class="modal fade" id="buyNowModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

    <div class="modal-header">
    <h5 class="modal-title">Purchase Product</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body text-center">
    <form method="POST" action="purchase.php">

    <input type="hidden" name="product_id" id="modalProductId">

    <img id="modalProductImage" class="img-fluid mb-3"
    style="max-height:200px;object-fit:contain;">

    <p><strong>Product:</strong> <span id="modalProductName"></span></p>
    <p><strong>Price:</strong> ₱<span id="modalProductPrice"></span></p>
    <p><strong>Available Stocks:</strong> <span id="modalProductStocks"></span></p>

    <div class="mb-3 text-start">
    <label>Quantity</label>
    <input type="number" name="quantity" id="modalQuantity"
    class="form-control" value="1" min="1" oninput="updateTotal()">

    <label class="mt-2">Name</label>
    <input type="text" name="client_name" class="form-control" required>

    <label class="mt-2">Contact</label>
    <input type="tel" name="client_contact"
    class="form-control" maxlength="11" required>

    <p class="mt-3">
    <strong>Total Amount:</strong>
    ₱<span id="modalTotalAmount">0.00</span>
    </p>
    </div>

    <button type="submit" class="confirm-btn">Confirm Purchase</button>
    </form>
    </div>

    </div>
    </div>
    </div>

    <script>
    let currentPrice = 0;
    let maxStocks = 0;

    function openBuyNow(id,name,price,stocks,image){
    currentPrice = price;
    maxStocks = stocks;

    document.getElementById("modalProductId").value=id;
    document.getElementById("modalProductName").innerText=name;
    document.getElementById("modalProductPrice").innerText=price.toFixed(2);
    document.getElementById("modalProductStocks").innerText=stocks;
    document.getElementById("modalProductImage").src="images/"+image;

    let qty=document.getElementById("modalQuantity");
    qty.value=1;
    qty.max=stocks;

    updateTotal();

    new bootstrap.Modal(document.getElementById("buyNowModal")).show();
    }

    function updateTotal(){
    let qty=document.getElementById("modalQuantity").value;

    if(qty>maxStocks) qty=maxStocks;
    if(qty<1 || isNaN(qty)) qty=1;

    document.getElementById("modalQuantity").value=qty;
    document.getElementById("modalTotalAmount").innerText=
    (currentPrice*qty).toFixed(2);
    }
    </script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
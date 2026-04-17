<?php
require_once "config.php";
include "header.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    echo "<div style='text-align:center; padding:50px;'>
            <h2>Товар не найден</h2>
            <a href='index.php'>Вернуться на главную</a>
          </div>";
    include "footer.php";
    exit;
}
?>

<div class="product-page">
    
    <div class="back-column">
        <a href="index.php" class="btn-back">← Назад</a>
    </div>

   
    <div class="tovar-img-page">
        <img src="./<?php echo $product['img'] ?: 'Shrek.gif'; ?>" alt="Product Image">
    </div>

    
    <div class="tovar-info-page">
        <h1><?php echo $product['name']; ?></h1>
        
        <div class="price-box">
            <?php echo number_format($product['price'], 0, '', ' '); ?> руб.
        </div>

        <div class="description">
            <p><?php echo $product['description']; ?></p>
        </div>

        <button id="buyBtn" class="btn-buy">Купить сейчас</button>
    </div>
</div>

<?php include "footer.php"; ?>

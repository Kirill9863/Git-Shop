<?php

require_once "config.php";


include "header.php";
?>

<section class="popular">
    <h3>Популярные товары</h3>

    <div class="tovar-list">
        <?php
        
        $sql = "SELECT * FROM products";
        $result = mysqli_query($conn, $sql);

        
        if (mysqli_num_rows($result) > 0) {
            
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="tovar-card">
                    <div class="tovar-img">
                        
                        <img src="./Shrek.gif" width="300px">
                    </div>
                    <div class="tovar-info">
                        
                        <p><?php echo $row['name']; ?></p>
                        
                        <p>Цена: <?php echo $row['price']; ?> руб.</p>
                        <a href="./product.php?id=<?php echo $row['id']; ?>">Подробнее</a>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p style='text-align:center; width:100%;'>Товаров пока нет.</p>";
        }
        ?>
    </div>
</section>

<?php

include "footer.php";
?>
<?php
require_once "../config.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">   
    <title>Admin</title>
</head>

<body>
    <main>
        <section class="catalog-tovar">
            <h3>Каталог товаров</h3>
            <div class="tovar-list"></div>
            <?php foreach ($products as $product): ?>

                <div class="tovar-card">
                    <div class="tovar-img">
                        <img src=".<?php echo $product['img'] ?>"> 
                    </div>
                    <div class="tovar-info">
                        <p><?php echo $product['name'] ?></p>
                        <p class="tovar-price"><?php echo $product['price'] ?></p>
                        <a href="delete.php?id=<?php echo $product['id']; ?>"
                            onclick="return confirm('Удалить товар?');">
                            Удалить
                        </a>

                    </div>
                </div>

            <?php endforeach ?>
            </div>
        </section>
    </main>

</body>

</html>
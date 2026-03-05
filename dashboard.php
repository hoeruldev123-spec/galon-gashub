<?php
include('db_connection.php');

// Fetch products and orders from the database
$products_query = "SELECT * FROM products";
$products_result = mysqli_query($conn, $products_query);

$orders_query = "SELECT * FROM orders ORDER BY order_date DESC";
$orders_result = mysqli_query($conn, $orders_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjualan Galon & Gas</title>
    <link rel="stylesheet" href="style-login.css">
</head>
<body>
    <div class="container">
        <h2>Dashboard Penjualan Galon & Gas</h2>

        <!-- Display Products -->
        <h3>Produk Tersedia</h3>
        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Jenis Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($products_result)) { ?>
                    <tr>
                        <td><?php echo $row['product_name']; ?></td>
                        <td><?php echo $row['product_type']; ?></td>
                        <td>Rp <?php echo number_format($row['price'], 2); ?></td>
                        <td><?php echo $row['stock_quantity']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Display Orders -->
        <h3>Pesanan Terbaru</h3>
        <table>
            <thead>
                <tr>
                    <th>ID Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = mysqli_fetch_assoc($orders_result)) { ?>
                    <tr>
                        <td><?php echo $order['order_id']; ?></td>
                        <td><?php echo $order['customer_id']; ?></td>
                        <td><?php echo $order['order_date']; ?></td>
                        <td>Rp <?php echo number_format($order['total_amount'], 2); ?></td>
                        <td><?php echo $order['status']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <a href="logout.php" class="logout-btn">Logout</a>

    </div>
    

</body>
</html>

<?php
require "includes/header.php";
require "functions/functions.php";
require "dao/DeviceDAO.php";

$dao = new DeviceDAO();
$devices = $dao->getAll();

?>

<!-- Main -->
<main class="container my-5">
        <h3 class="mt-4 mb-3">Thiết bị</h3>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Mã thiết bị</th>
                    <th>Tên</th>
                    <th>Loại</th>
                    <th>Hãng</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Trạng thái</th>
                    <th>Vị trí</th>
                    <th>Ảnh</th>
                    <th>Mô tả</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($devices as $key => $device) {?>
                    <tr>
                        <td><?php echo $device->deviceId; ?></td>
                        <td><?php echo $device->deviceName; ?></td>
                        <td><?php echo $device->category; ?></td>
                        <td><?php echo $device->brand; ?></td>
                        <td><?php echo number_format($device->price); ?> VND</td>
                        <td><?php echo $device->quantity; ?></td>
                        <td><?php echo $device->status; ?></td>
                        <td><?php echo $device->location; ?></td>
                        <td><img src="images/<?php echo $device->image; ?>" alt="<?php echo $device->deviceName; ?>" width="100"></td>
                        <td><?php echo $device->description; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>
<?php 
require "includes/footer.php";
?>
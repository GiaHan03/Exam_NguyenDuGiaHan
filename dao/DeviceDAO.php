<?php
require "models/Device.php";

class DeviceDAO
{
    function getAll()
    {
    $list = [
        new Device("DEV001", "Laptop Dell", "Computer", "Dell", 1500000, 10, "Available", "Warehouse A", "laptop_dell.jpg", "High-performance laptop for gaming and productivity."),
        new Device("DEV002", "Smartphone iPhone", "Mobile", "Apple", 9990000, 20, "Available", "Warehouse B", "smartphone_iphone.jpg", "Latest model smartphone with advanced features."),
        new Device("DEV003", "Tablet Samsung", "Mobile", "Samsung", 59900, 15, "Available", "Warehouse C", "tablet_samsung.jpg", "Portable tablet with large display and long battery life."),
        new Device("DEV004", "Monitor LG", "Computer", "LG", 29900, 25, "Available", "Warehouse A", "monitor_lg.jpg", "High-resolution monitor for professional use."),
        new Device("DEV005", "Keyboard Logitech", "Computer", "Logitech", 7900, 30, "Available", "Warehouse B", "keyboard_logitech.jpg", "Ergonomic keyboard with multimedia keys."),
        new Device("DEV006", "Mouse Microsoft", "Computer", "Microsoft", 2900, 40, "Available", "Warehouse C", "mouse_microsoft.jpg", "Ergonomic mouse for comfortable use."),
        new Device("DEV007", "Headphones Sony", "Audio", "Sony", 19900, 20, "Available", "Warehouse A", "headphones_sony.jpg", "High-quality headphones for immersive audio experience."),
        new Device("DEV008", "Smartwatch Fitbit", "Wearable", "Fitbit", 14900, 15, "Available", "Warehouse B", "smartwatch_fitbit.jpg", "Fitness-focused smartwatch with heart rate monitoring."),
        new Device("DEV009", "Camera Canon", "Photography", "Canon", 89900, 10, "Available", "Warehouse C", "camera_canon.jpg", "Professional DSLR camera for photography enthusiasts."),
        new Device("DEV010", "Printer HP", "Office Equipment", "HP", 249000, 20, "Available", "Warehouse A", "printer_hp.jpg", "Reliable printer for home and office use.")
    ];
    return $list;
    }
    function findById($deviceId)
    {
        foreach ($this->getAll() as $device) {
            if ($device->deviceId === $deviceId) {
                return $device;
            }
        }
        return null;
    }
    function search($keyword)
    {
        $re = [];
        foreach ($this->getAll() as $device) {
            if (stripos($device->deviceName, $keyword) !== false || stripos($device->category, $keyword) !== false || stripos($device->brand, $keyword) !== false) {
                $re[] = $device;
            }
        }
        return $re;
    }
}
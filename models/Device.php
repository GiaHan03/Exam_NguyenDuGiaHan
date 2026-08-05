<?php
class Device
{
    //Properties
    public string $deviceId;
    public string $deviceName;
    public string $category;
    public string $brand;
    public float $price;
    public float $quantity;
    public string $status;
    public string $location;
    public string $image;
    public string $description;
    //Constructor
    public function __construct(
        string $deviceId,
        string $deviceName,
        string $category,
        string $brand,
        float $price,
        float $quantity,
        string $status,
        string $location,
        string $image,
        string $description
    ){
        $this->deviceId = $deviceId;
        $this->deviceName = $deviceName;
        $this->category = $category;
        $this->brand = $brand;
        $this->price = $price;
        $this->quantity = $quantity;
        $this->status = $status;
        $this->location = $location;
        $this->image = $image;
        $this->description = $description;
    }

public function showInfo(): void
{
    echo"
    <tr>
        <td>{$this->deviceId}</td>
        <td>{$this->deviceName}</td>
        <td>{$this->category}</td>
        <td>{$this->brand}</td>
        <td>{$this->price}</td>
        <td>{$this->quantity}</td>
        <td>{$this->status}</td>
        <td>{$this->location}</td>
        <td>{$this->image}</td>
        <td>{$this->description}</td>
    </tr>
    ";
} 
}
?>
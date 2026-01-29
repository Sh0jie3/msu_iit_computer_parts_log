<?php
header('Content-Type: application/json');

$item_types = [
    "Laptops",
    "Chargers",
    "External Hard Drives",
    "USB Flash Drives",
    "Headphones",
    "Webcams",
    "Keyboards",
    "Mice",
    "Monitors",
    "Docking Stations",
    "Power Cables",
    "Laptop Stands",
    "Cooling Pads",
    "Projectors",
    "Microphones",
    "Adapters",
    "Mouse Pads",
    "HDMI Cables",
    "Ethernet Cables",
    "Speakers",
    "External Batteries",
];

echo json_encode($item_types);
?>
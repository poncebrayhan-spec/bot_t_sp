<?php

$token = "8330062892:AAHQ6M1GiunJTGZEoXQ8v_e0v5nxHDK-4n4";
$website = "https://api.telegram.org/bot".$token;

$update = file_get_contents("php://input");
$update = json_decode($update, true);

if (!isset($update["message"])) {
    exit;
}

$chatId = $update["message"]["chat"]["id"];
$message = isset($update["message"]["text"]) ? strtolower($update["message"]["text"]) : "";

$respuesta = "";

/* =========================
   COMANDO START
========================= */
if ($message == "/start") {

    $respuesta = "Bienvenido al Bot del Supermercado 🛒\n\nSelecciona un producto del menú o escribe el nombre del producto.";

    $keyboard = [
        "keyboard" => [
            ["Carne", "Leche"],
            ["Pan", "Bebidas"],
            ["Detergente"]
        ],
        "resize_keyboard" => true,
        "one_time_keyboard" => false
    ];

    $replyMarkup = json_encode($keyboard);

    file_get_contents($website."/sendMessage?chat_id=".$chatId.
        "&text=".urlencode($respuesta).
        "&reply_markup=".$replyMarkup);

    exit;
}

/* =========================
   LISTA DE PRODUCTOS
========================= */

$pasillos = [
    "carne" => 1,
    "queso" => 1,
    "jamon" => 1,
    "leche" => 2,
    "yogurth" => 2,
    "cereal" => 2,
    "bebidas" => 3,
    "jugos" => 3,
    "pan" => 4,
    "pasteles" => 4,
    "tortas" => 4,
    "detergente" => 5,
    "lavaloza" => 5
];

$respuesta = "No entiendo tu pregunta. Usa el menú o escribe un producto válido.";

foreach ($pasillos as $producto => $numeroPasillo) {
    if (strpos($message, strtolower($producto)) !== false) {
        $respuesta = "El producto se encuentra en el Pasillo ".$numeroPasillo.".";
        break;
    }
}

file_get_contents($website."/sendMessage?chat_id=".$chatId.
    "&text=".urlencode($respuesta));

?>
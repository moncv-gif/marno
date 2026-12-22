<?php
$generic_reviews = [
    ["user" => "Carlos M.", "comment" => "Excelente producto, llegó super rápido.", "rating" => 5],
    ["user" => "Ana G.", "comment" => "Muy buena calidad, justo lo que esperaba.", "rating" => 5],
    ["user" => "Luis R.", "comment" => "Funciona perfecto, recomendado 100%.", "rating" => 4],
    ["user" => "Sofía L.", "comment" => "El precio es inmejorable para la calidad que ofrece.", "rating" => 5],
    ["user" => "Jorge P.", "comment" => "Todo bien, aunque la caja venía un poco golpeada, el producto intacto.", "rating" => 4],
    ["user" => "María T.", "comment" => "Me encantó, definitivamente volveré a comprar aquí.", "rating" => 5],
    ["user" => "David S.", "comment" => "Buen rendimiento, cumple con lo especificado.", "rating" => 4],
    ["user" => "Elena V.", "comment" => "Increíble servicio al cliente, me ayudaron con todas mis dudas.", "rating" => 5],
    ["user" => "Pedro A.", "comment" => "Es la segunda vez que compro y todo excelente.", "rating" => 5],
    ["user" => "Lucía F.", "comment" => "Buena relación calidad-precio.", "rating" => 4]
];

function get_random_reviews($reviews, $count = 3)
{
    $keys = array_rand($reviews, $count);
    $result = [];
    foreach ($keys as $key) {
        $result[] = $reviews[$key];
    }
    return $result;
}

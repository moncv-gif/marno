<?php
$generic_reviews = [
    ["user" => "Carlos M.", "comment" => "Excellent product, arrived super fast.", "rating" => 5],
    ["user" => "Ana G.", "comment" => "Very good quality, just what I expected.", "rating" => 5],
    ["user" => "Luis R.", "comment" => "Works perfectly, 100% recommended.", "rating" => 4],
    ["user" => "Sofia L.", "comment" => "The price is unbeatable for the quality it offers.", "rating" => 5],
    ["user" => "George P.", "comment" => "All good, although the box came a bit dented, the product intact.", "rating" => 4],
    ["user" => "Maria T.", "comment" => "I loved it, I will definitely buy here again.", "rating" => 5],
    ["user" => "David S.", "comment" => "Good performance, meets specifications.", "rating" => 4],
    ["user" => "Elena V.", "comment" => "Incredible customer service, they helped me with all my doubts.", "rating" => 5],
    ["user" => "Peter A.", "comment" => "It's the second time I buy and everything is excellent.", "rating" => 5],
    ["user" => "Lucy F.", "comment" => "Good value for money.", "rating" => 4]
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

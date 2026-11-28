<?php
include 'session.php';
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $items = $_POST["search"] ?? [];
    $budget = $_POST["budget"] ?? 0;
    $single = $_POST["singleProduct"] ?? "DISABLED"; // Checkbox: value="ENABLED"

    // Retain submitted values
    $_SESSION['form_data'] = [
        'budget' => $_POST['budget'] ?? 0,
        'search' => $_POST['search'] ?? [''],
        'singleProduct' => isset($_POST['singleProduct'])
    ];

    for ($i = 0; $i < count($items); $i++) {
        trim($items[$i]);
    }

    $placeholders = implode(',', array_fill(0, count($items), '?')); // Dynamic placeholder generator (if array count = 2, $placeholders = "?,?")

    $sql = "SELECT p.*, b.brand_name, pl.platform_name, pt.product_type

            FROM products p

            JOIN brands b ON b.brand_id = p.brand_id
            JOIN platforms pl ON pl.platform_id = p.platform_id
            JOIN product_types pt ON pt.product_type_id = p.product_type_id

            WHERE pt.product_type IN ($placeholders)";

    $stmt = $conn->prepare($sql);
    $stmt->execute($items);

    $result = $stmt->get_result();

    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }

    // Check if item filter is enabled
    if ($single === "ENABLED") {
        $filteredItems = filterItems($items);
    } else {
        $filteredItems = $items;
    }

    $_SESSION['selectedItems'] = knapsack($filteredItems, $budget);
    $_SESSION['selectedTypes'] = filterItems($_SESSION['selectedItems']);
    $_SESSION['totalPrice'] = totalPrice($_SESSION['selectedItems']);

    header("Location: index.php");
    exit;
}


function knapsack(array $items, int $capacity): array {
    $n = count($items);

    // DP table
    $dp = array_fill(0, $n + 1, array_fill(0, $capacity + 1, 0));

    // Build table
    for ($i = 1; $i <= $n; $i++) {
        $weight = $items[$i-1]['product_price'];
        $value  = $items[$i-1]['product_score'];

        for ($w = 0; $w <= $capacity; $w++) {
            if ($weight <= $w) {
                $dp[$i][$w] = max(
                    $value + $dp[$i-1][$w - $weight],
                    $dp[$i-1][$w]
                );
            } else {
                $dp[$i][$w] = $dp[$i-1][$w];
            }
        }
    }

    // Backtrack to find selected items
    $selected = [];
    $w = $capacity;

    for ($i = $n; $i > 0; $i--) {
        if ($dp[$i][$w] != $dp[$i-1][$w]) {
            $selected[] = $items[$i-1];
            $w -= $items[$i-1]['product_price'];
        }
    }

    return $selected;
}

function totalPrice(array $items): int {
    $total = 0;

    foreach ($items as $item) {
        $total += $item['product_price'];
    }

    return $total;
}

function filterItems(array $items): array {
    $best = [];

    foreach ($items as $item) {
        $type = $item['product_type'];

        if (
            !isset($best[$type]) ||
            $item['product_score'] > $best[$type]['product_score']
        ) {
            $best[$type] = $item;
        }
    }

    return array_values($best);
}
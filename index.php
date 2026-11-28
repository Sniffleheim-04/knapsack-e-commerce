<?php 
    include 'session.php';
    include 'db_connection.php';

    $formData = $_SESSION['form_data'] ?? [];

    $budget = $formData['budget'] ?? '';
    $searchTerms = $formData['search'] ?? [''];
    $singleProduct = $formData['singleProduct'] ?? false;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snapsack</title>

    <link rel="stylesheet" href="resources/bootstrap.min.css">
    <link rel="stylesheet" href="resources/dataTables.dataTables.css">
    
</head>

<body>

    <form action="process.php" method="POST">

        <div id="search-fields">

            <!-- Budget -->
            <div class="budget-field">
                <input type="number" id="budget-field" inputmode="decimal" name="budget" placeholder="Enter your budget" value="<?= htmlspecialchars($budget) ?>" required>
                <button type="button" onclick="resetField(this)">Reset</button>
            </div>

            <!-- Search fields -->
            <?php foreach ($searchTerms as $term): ?>
                <div class="search-field">
                    <input type="text" name="search[]" placeholder="Enter a search term" value="<?= htmlspecialchars($term) ?>" required>
                    <button type="button" onclick="removeField(this)">Remove</button>
                </div>
            <?php endforeach; ?>

        </div>

        <div id="options-field">

            <input type="checkbox" name="singleProduct" value="ENABLED" <?= $singleProduct ? 'checked' : '' ?>>
            <label>One item per product type</label>
            <button type="button" onclick="addField()">Add Item</button>

            <button type="button" onclick="window.location.href='clear_input.php'">Clear Input</button>
            <button type="submit">Submit</button>

        </div>

    </form>
    <script src="fields.js"></script>


<div>
    <?php if (!empty($_SESSION['totalPrice'])): ?>
        <input type="hidden" name="total_price" value="<?= htmlspecialchars((string) $_SESSION['totalPrice']) ?>">

        <h3 class="mb-3">
            Selected (Optimal)
            <span class="badge bg-warning text-dark">
                ₱<?= number_format($_SESSION['totalPrice'], 2) ?>
            </span>
        </h3>
    <?php else: ?>
        <h3 class="mb-3">Selected (Optimal)</h3>
    <?php endif; ?>

    <?php if (!empty($_SESSION['selectedTypes'])): ?>
        <div class="mb-3">
            Available Types:

            <?php foreach ($_SESSION['selectedTypes'] as $item): ?>
                <span class="badge bg-primary">
                    <?= htmlspecialchars($item['product_type']) ?>
                </span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="selected-scroll">

        <?php if (empty($_SESSION['selectedItems'])): ?>

            <div class="alert alert-warning">
                No valid combination found.<br>
                Check if the product names are spelled correctly.
            </div>

        <?php else: ?>

            <?php foreach ($_SESSION['selectedItems'] as $item): ?>

                <?php
                    $rating = (float) $item['product_star_rating'];

                    $ratingClass = match (true) {
                        $rating > 4 => 'bg-success',
                        $rating > 3 => 'bg-warning',
                        default => 'bg-danger'
                    };
                ?>

                <div class="product-card border rounded p-3 mb-3">

                    <input type="hidden" name="saved_items[]" value="<?= htmlspecialchars((string) $item['product_id']) ?>">

                    <h5>
                        <a href="platform_redirect.php">
                            <?= htmlspecialchars($item['product_name']) ?>
                        </a>
                    </h5>

                    <p>
                        <strong>Type:</strong>
                        <?= htmlspecialchars($item['product_type']) ?>
                    </p>

                    <p>
                        <strong>Brand:</strong>
                        <?= htmlspecialchars($item['brand_name']) ?>
                    </p>

                    <p>
                        <strong>Price:</strong>
                        ₱<?= number_format($item['product_price'], 2) ?>
                    </p>

                    <p>
                        <strong>Score:</strong>
                        <span class="badge bg-success">
                            <?= number_format($item['product_score'], 0) ?>
                        </span>

                        <span class="badge <?= $ratingClass ?>">
                            <?= htmlspecialchars((string) $item['product_star_rating']) ?>★
                        </span>

                        <span class="badge <?= $ratingClass ?>">
                            <?= number_format($item['product_reviews']) ?>
                        </span>
                    </p>

                    <p>
                        <strong>Platform:</strong>
                        <?= htmlspecialchars($item['platform_name']) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>
</div>


<?php include 'scripts.php' ?>
</body>
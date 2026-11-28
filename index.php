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


<body class="bg-light">

<main class="container py-5">

    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 class="fw-bold text-dark">SNAPSACK</h1>
        <p class="text-secondary">
            Best combination of products within your budget with a snap.
        </p>
    </div>

    <div class="row g-4">

        <!-- LEFT: Search Configuration -->
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-1">Search Products</h4>
                    <p class="text-secondary small mb-4">
                        Configure your shopping preferences.
                    </p>

                    <form action="process.php" method="POST">

                        <!-- Budget -->
                        <label class="form-label fw-semibold">
                            Shopping Budget
                        </label>

                        <div class="input-group mb-4">
                            <span class="input-group-text bg-light fw-bold">
                                ₱
                            </span>

                            <input
                                type="number"
                                id="budget-field"
                                inputmode="decimal"
                                name="budget"
                                class="form-control"
                                placeholder="Enter your budget"
                                value="<?= htmlspecialchars($budget) ?>"
                                min="1"
                                step="0.01"
                                required
                            >

                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                onclick="resetField(this)"
                            >
                                Reset
                            </button>
                        </div>

                        <!-- Search Tags -->
                        <label class="form-label fw-semibold">
                            Product Categories / Keywords
                        </label>

                        <p class="text-secondary small">
                            Add the products you want to search for.
                        </p>

                        <div id="search-fields">

                            <?php foreach ($searchTerms as $term): ?>
                                <div class="search-field input-group mb-2">

                                    <span class="input-group-text bg-light">
                                        <span class="text-secondary">#</span>
                                    </span>

                                    <input
                                        type="text"
                                        name="search[]"
                                        class="form-control"
                                        placeholder="e.g. SSD"
                                        value="<?= htmlspecialchars($term) ?>"
                                        required
                                    >

                                    <button
                                        type="button"
                                        class="btn btn-outline-danger"
                                        onclick="removeField(this)"
                                    >
                                        Remove
                                    </button>

                                </div>
                            <?php endforeach; ?>

                        </div>

                        <button
                            type="button"
                            class="btn btn-outline-primary w-100 mt-2 mb-4"
                            onclick="addField()"
                        >
                            + Add Another Item
                        </button>

                        <hr class="text-secondary">

                        <!-- Preferences -->
                        <div class="form-check form-switch mb-4">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                role="switch"
                                id="singleProduct"
                                name="singleProduct"
                                value="ENABLED"
                                <?= $singleProduct ? 'checked' : '' ?>
                            >

                            <label
                                class="form-check-label fw-semibold"
                                for="singleProduct"
                            >
                                One item per product type
                            </label>

                            <div class="form-text">
                                Prevents selecting multiple products
                                belonging to the same type.
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="d-grid gap-2">

                            <button
                                type="submit"
                                class="btn btn-primary btn-lg fw-semibold"
                            >
                                Find Optimal Products
                            </button>

                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                onclick="window.location.href='clear_input.php'"
                            >
                                Clear Input
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>


        <!-- RIGHT: Recommendations -->
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">

                    <!-- Results Header -->
                    <div class="d-flex flex-wrap justify-content-between
                                align-items-center gap-3 mb-4">

                        <div>
                            <h4 class="fw-bold mb-1">
                                Optimal Recommendations
                            </h4>

                            <p class="text-secondary small mb-0">
                                Your best product combination based on your budget.
                            </p>
                        </div>

                        <?php if (!empty($_SESSION['totalPrice'])): ?>

                            <div class="text-end">
                                <small class="text-secondary d-block">
                                    Total Selected Price
                                </small>

                                <h3 class="fw-bold text-success mb-0">
                                    ₱<?= number_format($_SESSION['totalPrice'], 2) ?>
                                </h3>
                            </div>

                        <?php endif; ?>

                    </div>

                    <!-- Available Types -->
                    <?php if (!empty($_SESSION['selectedTypes'])): ?>

                        <div class="mb-4">

                            <small class="text-secondary fw-semibold">
                                SELECTED PRODUCT TYPES
                            </small>

                            <div class="d-flex flex-wrap gap-2 mt-2">

                                <?php foreach ($_SESSION['selectedTypes'] as $item): ?>

                                    <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">
                                        <?= htmlspecialchars($item['product_type']) ?>
                                    </span>

                                <?php endforeach; ?>

                            </div>

                        </div>

                    <?php endif; ?>

                    <hr class="text-secondary">

                    <!-- Product Recommendations -->
                    <div class="selected-scroll">

                        <?php if (empty($_SESSION['selectedItems'])): ?>

                            <div class="text-center py-5">

                                <h5 class="fw-semibold text-secondary">
                                    No Recommendations Yet
                                </h5>

                                <p class="text-secondary small mb-0">
                                    No valid combination found.
                                    Check your budget and search keywords,
                                    then try again.
                                </p>

                            </div>

                        <?php else: ?>

                            <div class="row g-3">

                                <?php foreach ($_SESSION['selectedItems'] as $item): ?>

                                    <?php
                                        $rating = (float) $item['product_star_rating'];

                                        $ratingClass = match (true) {
                                            $rating > 4 => 'bg-success',
                                            $rating > 3 => 'bg-warning text-dark',
                                            default => 'bg-danger'
                                        };
                                    ?>

                                    <div class="col-md-6">

                                        <div class="card h-100 border rounded-3 product-card">

                                            <div class="card-body p-3">

                                                <div class="d-flex justify-content-between
                                                            align-items-start mb-3">

                                                    <span class="badge bg-primary-subtle text-primary">
                                                        <?= htmlspecialchars($item['product_type']) ?>
                                                    </span>

                                                    <span class="badge bg-success">
                                                        Score:
                                                        <?= number_format($item['product_score'], 0) ?>
                                                    </span>

                                                </div>

                                                <h5 class="fw-bold mb-1">
                                                    <a
                                                        href="platform_redirect.php"
                                                        class="text-decoration-none text-dark"
                                                    >
                                                        <?= htmlspecialchars($item['product_name']) ?>
                                                    </a>
                                                </h5>

                                                <p class="text-secondary small mb-3">
                                                    <?= htmlspecialchars($item['brand_name']) ?>
                                                </p>

                                                <h4 class="fw-bold text-primary mb-3">
                                                    ₱<?= number_format($item['product_price'], 2) ?>
                                                </h4>

                                                <div class="d-flex flex-wrap gap-2 mb-3">

                                                    <span class="badge <?= $ratingClass ?>">
                                                        <?= htmlspecialchars((string) $item['product_star_rating']) ?> ★
                                                    </span>

                                                    <span class="badge bg-light text-dark border">
                                                        <?= number_format($item['product_reviews']) ?>
                                                        Reviews
                                                    </span>

                                                </div>

                                                <hr>

                                                <div class="d-flex justify-content-between
                                                            align-items-center">

                                                    <small class="text-secondary">
                                                        Platform
                                                    </small>

                                                    <span class="fw-semibold small">
                                                        <?= htmlspecialchars($item['platform_name']) ?>
                                                    </span>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>
            </div>

        </div>

    </div>

</main>

<script src="fields.js"></script>

<?php include 'scripts.php'; ?>

</body>

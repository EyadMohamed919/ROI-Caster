<?php
$roi = null;
$yield = null;
$monthly_flow = null;
$annual_profit = null;
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $price = filter_input(INPUT_POST, 'property-price', FILTER_VALIDATE_FLOAT);
    $rent = filter_input(INPUT_POST, 'monthly-rent', FILTER_VALIDATE_FLOAT);
    $expenses = filter_input(INPUT_POST, 'monthly-expenses', FILTER_VALIDATE_FLOAT);
    $investment = filter_input(INPUT_POST, 'total-investment', FILTER_VALIDATE_FLOAT);

    if ($price && $investment > 0) {
        $monthly_flow = $rent - $expenses;
        $annual_profit = $monthly_flow * 12;
        $yield = ($annual_profit / $price) * 100;
        $roi = ($annual_profit / $investment) * 100;
    } else {
        $message = "Invalid input values.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>ROI Caster | Real Estate Profit Calculator</title>
    
</head>
<body>

<div class="bg-visual">
    <div class="blob"></div>
</div>

<div class="main-layout">
    <div class="calc-card">
        <h1>ROI Caster</h1>
        <form action="" method="POST">
            <div class="form-group">
                <label for="property-price">Purchase Price ($)</label>
                <input type="number" step="any" name="property-price" id="property-price" required>
            </div>
            <div class="form-group">
                <label for="total-investment">Initial Investment ($)</label>
                <input type="number" step="any" name="total-investment" id="total-investment" required>
            </div>
            <div class="form-group">
                <label for="monthly-rent">Monthly Rent ($)</label>
                <input type="number" step="any" name="monthly-rent" id="monthly-rent" required>
            </div>
            <div class="form-group">
                <label for="monthly-expenses">Monthly Expenses ($)</label>
                <input type="number" step="any" name="monthly-expenses" id="monthly-expenses" required>
            </div>
            <button type="submit" class="action-btn">Analyze Property</button>
        </form>

        <?php if ($roi !== null): ?>
            <div class="result-container">
                <div class="stat-row">
                    <span>Monthly Cash Flow</span>
                    <span class="stat-value">$<?php echo number_format($monthly_flow, 2); ?></span>
                </div>
                <div class="stat-row">
                    <span>Net Annual ROI</span>
                    <span class="stat-value"><?php echo number_format($roi, 2); ?>%</span>
                </div>
                <div class="stat-row">
                    <span>Gross Yield</span>
                    <span class="stat-value"><?php echo number_format($yield, 2); ?>%</span>
                </div>
            </div>
            <div class="ad-slot">Advertisement Space</div>
        <?php endif; ?>
    </div>

    <div class="info-section">
        <div class="info-box">
            <h3>Understand Your Yield</h3>
            <p>Rental yield measures the annual return on a property investment. A good yield is typically between 5% and 8% in the 2026 market.</p>
        </div>
        <div class="info-box">
            <h3>Cash-on-Cash Return</h3>
            <p>Unlike yield, ROI calculates profit based specifically on the cash you physically invested (down payment), not the total property value.</p>
        </div>
        <div class="info-box">
            <h3>2026 Strategy</h3>
            <p>Factor in a 10% vacancy rate and maintenance buffer to ensure your investment stays profitable through market shifts.</p>
        </div>
        <div class="ad-slot">Vertical Sidebar Ad Space</div>
    </div>
</div>

</body>
</html>
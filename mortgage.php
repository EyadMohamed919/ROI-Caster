<?php
$monthly_payment = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $p = filter_input(INPUT_POST, 'loan-amount', FILTER_VALIDATE_FLOAT);
    $i = filter_input(INPUT_POST, 'interest-rate', FILTER_VALIDATE_FLOAT) / 100 / 12;
    $n = filter_input(INPUT_POST, 'loan-term', FILTER_VALIDATE_INT) * 12;

    if ($p && $i && $n) {
        $monthly_payment = $p * ($i * pow(1 + $i, $n)) / (pow(1 + $i, $n) - 1);
    }
}
include 'header.php';
?>

<div class="main-layout">
    <div class="calc-card">
        <h1>Mortgage Calc</h1>
        <form method="POST">
            <div class="form-group">
                <label for="loan-amount">Loan Amount ($)</label>
                <input type="number" name="loan-amount" id="loan-amount" required>
            </div>
            <div class="form-group">
                <label for="interest-rate">Interest Rate (%)</label>
                <input type="number" step="0.01" name="interest-rate" id="interest-rate" required>
            </div>
            <div class="form-group">
                <label for="loan-term">Term (Years)</label>
                <input type="number" name="loan-term" id="loan-term" required>
            </div>
            <button type="submit" class="action-btn">Calculate Payment</button>
        </form>

        <?php if ($monthly_payment): ?>
            <div class="result-container">
                <div class="stat-row">
                    <span>Monthly Payment</span>
                    <span class="stat-value">$<?php echo number_format($monthly_payment, 2); ?></span>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
$id = intval($_GET['id'] ?? 0);
$l = $pdo->prepare("SELECT l.*, c.name as customer_name FROM loans l JOIN customers c ON c.id=l.customer_id WHERE l.id=?");
$l->execute([$id]);
$l = $l->fetch();
if (!$l) die("Loan not found");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amt = max(0, floatval($_POST['amount']));
    $pdo->prepare("INSERT INTO loan_repayments (loan_id, due_date, amount, paid, paid_at) VALUES (?,?,?,?,NOW())")->execute([$id, date('Y-m-d'), $amt, 1]);
    // Close loan if fully repaid (simple heuristic, real EMI calc omitted)
    $paid = $pdo->prepare("SELECT COALESCE(SUM(amount),0) s FROM loan_repayments WHERE loan_id=? AND paid=1");
    $paid->execute([$id]);
    $sum = (float)$paid->fetch()['s'];
    if ($sum >= (float)$l['amount']) {
        $pdo->prepare("UPDATE loans SET status='closed' WHERE id=?")->execute([$id]);
    }
    header("Location: list.php");
    exit;
}

$rep = $pdo->prepare("SELECT * FROM loan_repayments WHERE loan_id=? ORDER BY id DESC");
$rep->execute([$id]);
$reps = $rep->fetchAll();
$paid_total = 0;
foreach ($reps as $r) {
    $paid_total += (float)$r['amount'];
}
$remaining = max(0, (float)$l['amount'] - $paid_total);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Repayment | Premium Banking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #0a0a0a;
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated Background */
        .background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(0, 0, 0, 0.85), rgba(0, 0, 0, 0.9)),
                url('https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') no-repeat center center fixed;
            background-size: cover;
            z-index: -2;
        }

        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 15s infinite linear;
        }

        @keyframes float {
            0% {
                transform: translateY(0) translateX(0) rotate(0deg);
                opacity: 0.2;
            }

            50% {
                transform: translateY(-100px) translateX(100px) rotate(180deg);
                opacity: 0.5;
            }

            100% {
                transform: translateY(0) translateX(0) rotate(360deg);
                opacity: 0.2;
            }
        }

        /* Header Styles */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            background: rgba(10, 10, 10, 0.7);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 700;
            color: #fff;
        }

        .logo i {
            color: #4cc9f0;
        }

        .back-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(-5px);
        }

        /* Main Container */
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Glass Card Styles */
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            padding: 30px;
            margin-bottom: 30px;
            transition: transform 0.5s ease, box-shadow 0.5s ease;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s forwards;
        }

        .glass-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .page-title h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
            background: linear-gradient(90deg, #4cc9f0, #4361ee);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .page-title p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 16px;
        }

        /* Loan Status */
        .loan-status {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status-approved {
            background: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .status-closed {
            background: rgba(108, 117, 125, 0.2);
            color: #6c757d;
            border: 1px solid rgba(108, 117, 125, 0.3);
        }

        /* Loan Summary */
        .loan-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            text-align: center;
        }

        .summary-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-5px);
        }

        .summary-card h3 {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .summary-card .value {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .summary-card .principal {
            color: #4cc9f0;
        }

        .summary-card .remaining {
            color: #ff6b6b;
        }

        .summary-card .paid {
            color: #51cf66;
        }

        .summary-card .interest {
            color: #ffd43b;
        }

        /* Progress Bar */
        .progress-container {
            margin: 25px 0;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
        }

        .progress-bar {
            height: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 5px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #4cc9f0, #4361ee);
            border-radius: 5px;
            transition: width 1.5s ease-in-out;
            position: relative;
            overflow: hidden;
        }

        .progress-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% {
                left: -100%;
            }

            100% {
                left: 100%;
            }
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
            opacity: 0;
            transform: translateX(-20px);
            animation: slideInRight 0.6s forwards;
        }

        @keyframes slideInRight {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-input {
            width: 100%;
            padding: 15px 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #fff;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #4cc9f0;
            box-shadow: 0 0 0 2px rgba(76, 201, 240, 0.2);
            background: rgba(255, 255, 255, 0.08);
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #4cc9f0, #4361ee);
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 700;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-top: 20px;
            opacity: 0;
            animation: fadeIn 0.8s forwards 0.8s;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(76, 201, 240, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        /* Table Styles */
        .table-container {
            overflow-x: auto;
            border-radius: 12px;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: rgba(255, 255, 255, 0.05);
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.8);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td {
            padding: 18px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        tr {
            transition: all 0.3s ease;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: scale(1.01);
        }

        /* Payment Animation */
        .payment-success {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0);
            background: rgba(40, 167, 69, 0.9);
            color: white;
            padding: 30px 50px;
            border-radius: 15px;
            font-size: 24px;
            font-weight: 700;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            transition: transform 0.5s ease;
        }

        .payment-success.show {
            transform: translate(-50%, -50%) scale(1);
        }

        /* Animations for elements */
        .delay-1 {
            animation-delay: 0.2s;
        }

        .delay-2 {
            animation-delay: 0.4s;
        }

        .delay-3 {
            animation-delay: 0.6s;
        }

        .delay-4 {
            animation-delay: 0.8s;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 30px;
            margin-top: 50px;
            color: rgba(255, 255, 255, 0.5);
            font-size: 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .container {
                padding: 0 15px;
            }

            .glass-card {
                padding: 25px;
            }

            .page-title h2 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>
    <!-- Animated Background -->
    <div class="background"></div>
    <div class="particles" id="particles"></div>

    <!-- Payment Success Animation -->
    <div class="payment-success" id="paymentSuccess">
        <i class="fas fa-check-circle"></i>
        Payment Successful!
    </div>

    <!-- Header -->
    <header class="header">
        <div class="logo">
            <i class="fas fa-university"></i>
            <span>Premium Banking</span>
        </div>
        <a href="list.php" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Loans
        </a>
    </header>

    <!-- Main Content -->
    <div class="container">
        <!-- Loan Details -->
        <div class="glass-card">
            <div class="page-header">
                <div class="page-title">
                    <h2>Loan Repayment #<?php echo $l['id']; ?></h2>
                    <p><?php echo htmlspecialchars($l['customer_name']); ?></p>
                </div>
                <div class="loan-status">
                    <span class="status-badge status-<?php echo $l['status']; ?>">
                        <?php echo ucfirst($l['status']); ?>
                    </span>
                </div>
            </div>

            <!-- Loan Summary -->
            <div class="loan-summary">
                <div class="summary-card delay-1">
                    <h3>Principal Amount</h3>
                    <div class="value principal">$<?php echo number_format($l['amount'], 2); ?></div>
                </div>
                <div class="summary-card delay-2">
                    <h3>Remaining Balance</h3>
                    <div class="value remaining">$<?php echo number_format($remaining, 2); ?></div>
                </div>
                <div class="summary-card delay-3">
                    <h3>Amount Paid</h3>
                    <div class="value paid">$<?php echo number_format($paid_total, 2); ?></div>
                </div>
                <div class="summary-card delay-4">
                    <h3>Interest Rate</h3>
                    <div class="value interest"><?php echo $l['interest_rate']; ?>%</div>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="progress-container">
                <div class="progress-label">
                    <span>Repayment Progress</span>
                    <span><?php echo number_format(($paid_total / $l['amount']) * 100, 1); ?>%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" id="progressFill"
                        style="width: <?php echo ($paid_total / $l['amount']) * 100; ?>%"></div>
                </div>
            </div>
        </div>

        <!-- Payment Form -->
        <div class="glass-card delay-2">
            <h3
                style="font-size: 22px; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                Make a Payment</h3>

            <form method="post" id="paymentForm">
                <div class="form-group delay-1">
                    <label class="form-label">Payment Amount ($)</label>
                    <input class="form-input" name="amount" type="number" step="0.01" min="0.01"
                        max="<?php echo $remaining; ?>" placeholder="Enter payment amount" required id="paymentAmount">
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-money-bill-wave"></i>
                    Process Payment
                </button>
            </form>
        </div>

        <!-- Payment History -->
        <div class="glass-card delay-3">
            <h3
                style="font-size: 22px; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                Payment History</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reps as $r): ?>
                            <tr>
                                <td>#<?php echo $r['id']; ?></td>
                                <td><?php echo $r['paid_at']; ?></td>
                                <td>$<?php echo number_format($r['amount'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2023 Premium Banking. All rights reserved.</p>
    </footer>

    <script>
        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 30;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');

                // Random size and position
                const size = Math.random() * 100 + 10;
                const posX = Math.random() * 100;
                const posY = Math.random() * 100;

                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.left = `${posX}%`;
                particle.style.top = `${posY}%`;

                // Random animation duration and delay
                const duration = Math.random() * 20 + 10;
                const delay = Math.random() * 5;

                particle.style.animationDuration = `${duration}s`;
                particle.style.animationDelay = `${delay}s`;

                particlesContainer.appendChild(particle);
            }
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();

            // Add payment form submission animation
            document.getElementById('paymentForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const submitBtn = document.querySelector('.submit-btn');
                const paymentAmount = document.getElementById('paymentAmount').value;

                // Show processing state
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing Payment...';
                submitBtn.style.opacity = '0.7';
                submitBtn.disabled = true;

                // Simulate payment processing
                setTimeout(() => {
                    // Show success animation
                    const successMsg = document.getElementById('paymentSuccess');
                    successMsg.classList.add('show');

                    // Hide success message after delay
                    setTimeout(() => {
                        successMsg.classList.remove('show');

                        // Actually submit the form
                        document.getElementById('paymentForm').submit();
                    }, 2000);
                }, 1500);
            });

            // Add hover effect for cards
            document.querySelectorAll('.glass-card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px)';
                    this.style.boxShadow = '0 15px 40px rgba(0, 0, 0, 0.4)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.3)';
                });
            });

            // Animate progress bar on load
            const progressFill = document.getElementById('progressFill');
            const progressWidth = progressFill.style.width;
            progressFill.style.width = '0%';

            setTimeout(() => {
                progressFill.style.width = progressWidth;
            }, 500);
        });
    </script>
</body>

</html>
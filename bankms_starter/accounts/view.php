<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
$id = intval($_GET['id'] ?? 0);
$a = $pdo->prepare("SELECT a.*, c.name as customer_name FROM accounts a JOIN customers c ON c.id=a.customer_id WHERE a.id=?");
$a->execute([$id]);
$a = $a->fetch();
if (!$a) {
    die("Not found");
}
$tx = $pdo->prepare("SELECT * FROM transactions WHERE account_id=? ORDER BY id DESC");
$tx->execute([$id]);
$txs = $tx->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Details | Premium Banking</title>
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
                url('https://images.unsplash.com/photo-1601597111158-2fceff292cdc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') no-repeat center center fixed;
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

        /* Account Header */
        .account-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .account-title h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
            background: linear-gradient(90deg, #4cc9f0, #4361ee);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .account-title p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 16px;
        }

        .account-status {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status-active {
            background: rgba(76, 201, 240, 0.2);
            color: #4cc9f0;
            border: 1px solid rgba(76, 201, 240, 0.3);
        }

        .status-closed {
            background: rgba(239, 71, 111, 0.2);
            color: #ef476f;
            border: 1px solid rgba(239, 71, 111, 0.3);
        }

        /* Account Summary */
        .account-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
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

        .summary-card .balance {
            font-size: 32px;
            background: linear-gradient(90deg, #4cc9f0, #4361ee);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 24px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-deposit {
            background: linear-gradient(135deg, #4cc9f0, #4361ee);
            color: white;
        }

        .btn-withdraw {
            background: linear-gradient(135deg, #f72585, #b5179e);
            color: white;
        }

        .btn-transfer {
            background: linear-gradient(135deg, #f48c06, #dc2f02);
            color: white;
        }

        .btn-close {
            background: linear-gradient(135deg, #ef476f, #ff595e);
            color: white;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }

        /* Transactions Table */
        .transactions-card h3 {
            font-size: 22px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .table-container {
            overflow-x: auto;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.8);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        td {
            padding: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        tr {
            transition: all 0.3s ease;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: scale(1.01);
        }

        .tx-type {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .tx-deposit {
            background: rgba(76, 201, 240, 0.2);
            color: #4cc9f0;
        }

        .tx-withdraw {
            background: rgba(239, 71, 111, 0.2);
            color: #ef476f;
        }

        .tx-transfer_in {
            background: rgba(72, 199, 142, 0.2);
            color: #48c78e;
        }

        .tx-transfer_out {
            background: rgba(255, 183, 3, 0.2);
            color: #ffb703;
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }

            .account-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .action-buttons {
                justify-content: center;
            }

            .btn {
                flex: 1;
                min-width: 150px;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <!-- Animated Background -->
    <div class="background"></div>
    <div class="particles" id="particles"></div>

    <!-- Header -->
    <header class="header">
        <div class="logo">
            <i class="fas fa-university"></i>
            <span>Premium Banking</span>
        </div>
        <a href="../accounts/list.php" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to List
        </a>
    </header>

    <!-- Main Content -->
    <div class="container">
        <!-- Account Header -->
        <div class="glass-card">
            <div class="account-header">
                <div class="account-title">
                    <h2>Account <?php echo htmlspecialchars($a['account_number']); ?></h2>
                    <p><?php echo htmlspecialchars($a['customer_name']); ?></p>
                </div>
                <div class="account-status">
                    <span class="status-badge status-active"><?php echo ucfirst($a['status']); ?></span>
                </div>
            </div>

            <!-- Account Summary -->
            <div class="account-summary">
                <div class="summary-card delay-1">
                    <h3>Account Type</h3>
                    <div class="value"><?php echo ucfirst(str_replace('_', ' ', $a['type'])); ?></div>
                </div>
                <div class="summary-card delay-2">
                    <h3>Current Balance</h3>
                    <div class="value balance">$<?php echo number_format($a['balance'], 2); ?></div>
                </div>
                <div class="summary-card delay-3">
                    <h3>Account Status</h3>
                    <div class="value"><?php echo ucfirst($a['status']); ?></div>
                </div>
                <div class="summary-card delay-4">
                    <h3>Member Since</h3>
                    <div class="value"><?php echo date('M Y', strtotime($a['created_at'])); ?></div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a class="btn btn-deposit" href="deposit.php?id=<?php echo $a['id']; ?>">
                    <i class="fas fa-plus-circle"></i>
                    Deposit
                </a>
                <a class="btn btn-withdraw" href="withdraw.php?id=<?php echo $a['id']; ?>">
                    <i class="fas fa-minus-circle"></i>
                    Withdraw
                </a>
                <a class="btn btn-transfer" href="transfer.php?id=<?php echo $a['id']; ?>">
                    <i class="fas fa-exchange-alt"></i>
                    Transfer
                </a>
                <?php if ($a['status'] === 'active'): ?>
                    <a class="btn btn-close" href="close.php?id=<?php echo $a['id']; ?>" data-confirm="Close this account?">
                        <i class="fas fa-times-circle"></i>
                        Close Account
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Transactions -->
        <div class="glass-card transactions-card delay-2">
            <h3>Transaction History</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Note</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($txs as $t): ?>
                            <tr>
                                <td><?php echo $t['id']; ?></td>
                                <td>
                                    <span class="tx-type tx-<?php echo $t['type']; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $t['type'])); ?>
                                    </span>
                                </td>
                                <td>$<?php echo number_format($t['amount'], 2); ?></td>
                                <td><?php echo htmlspecialchars($t['note']); ?></td>
                                <td><?php echo $t['created_at']; ?></td>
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

        // Initialize particles on load
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();

            // Add confirmation for close account
            document.querySelectorAll('[data-confirm]').forEach(link => {
                link.addEventListener('click', e => {
                    if (!confirm(link.getAttribute('data-confirm'))) {
                        e.preventDefault();
                    }
                });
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
        });
    </script>
</body>

</html>
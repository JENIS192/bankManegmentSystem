<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
$q = trim($_GET['q'] ?? '');
if ($q) {
  $stmt = $pdo->prepare("SELECT t.*, a.account_number FROM transactions t JOIN accounts a ON a.id=t.account_id WHERE a.account_number LIKE ? ORDER BY t.id DESC");
  $stmt->execute(['%' . $q . '%']);
  $txs = $stmt->fetchAll();
} else {
  $txs = $pdo->query("SELECT t.*, a.account_number FROM transactions t JOIN accounts a ON a.id=t.account_id ORDER BY t.id DESC")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History | Premium Banking</title>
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
        max-width: 1400px;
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
        align-items: center;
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

    /* Stats Cards */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 15px;
        padding: 20px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
        text-align: center;
    }

    .stat-card:hover {
        background: rgba(255, 255, 255, 0.08);
        transform: translateY(-5px);
    }

    .stat-card h3 {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .stat-card .value {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-card .total {
        color: #4cc9f0;
    }

    .stat-card .deposits {
        color: #28a745;
    }

    .stat-card .withdrawals {
        color: #e74c3c;
    }

    .stat-card .transfers {
        color: #ffc107;
    }

    /* Search Container */
    .search-container {
        display: flex;
        gap: 15px;
        margin-bottom: 25px;
        opacity: 0;
        animation: fadeIn 0.8s forwards 0.4s;
    }

    @keyframes fadeIn {
        to {
            opacity: 1;
        }
    }

    .search-input {
        flex: 1;
        padding: 15px 20px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        color: #fff;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #4cc9f0;
        box-shadow: 0 0 0 2px rgba(76, 201, 240, 0.2);
        background: rgba(255, 255, 255, 0.08);
    }

    .search-input::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    .search-btn {
        padding: 0 30px;
        background: linear-gradient(135deg, #4cc9f0, #4361ee);
        border: none;
        border-radius: 12px;
        color: white;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .search-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .search-btn:hover::before {
        left: 100%;
    }

    .search-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(76, 201, 240, 0.4);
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
        opacity: 0;
        transform: translateX(20px);
        animation: slideInRight 0.5s forwards;
    }

    @keyframes slideInRight {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    tr:hover {
        background: rgba(255, 255, 255, 0.05);
        transform: scale(1.01);
    }

    /* Transaction Type Badges */
    .tx-type {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .tx-deposit {
        background: rgba(40, 167, 69, 0.2);
        color: #28a745;
        border: 1px solid rgba(40, 167, 69, 0.3);
    }

    .tx-withdraw {
        background: rgba(220, 53, 69, 0.2);
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.3);
    }

    .tx-transferin {
        background: rgba(23, 162, 184, 0.2);
        color: #17a2b8;
        border: 1px solid rgba(23, 162, 184, 0.3);
    }

    .tx-transferout {
        background: rgba(255, 193, 7, 0.2);
        color: #ffc107;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }

    /* Amount Styling */
    .amount {
        font-weight: 700;
        font-family: 'Courier New', monospace;
        font-size: 16px;
    }

    .amount-positive {
        color: #28a745;
    }

    .amount-negative {
        color: #dc3545;
    }

    /* Account Number */
    .account-number {
        font-family: 'Courier New', monospace;
        color: #4cc9f0;
        font-weight: 600;
    }

    /* Date Styling */
    .date {
        white-space: nowrap;
        color: rgba(255, 255, 255, 0.7);
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 30px;
    }

    .pagination-btn {
        padding: 10px 18px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        color: rgba(255, 255, 255, 0.7);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .pagination-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
    }

    .pagination-btn.active {
        background: linear-gradient(135deg, #4cc9f0, #4361ee);
        color: white;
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
    @media (max-width: 1024px) {
        .table-container {
            overflow-x: auto;
        }

        table {
            min-width: 900px;
        }
    }

    @media (max-width: 768px) {
        .header {
            padding: 15px 20px;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .search-container {
            flex-direction: column;
        }

        .search-btn {
            padding: 15px;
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

    <!-- Header -->
    <header class="header">
        <div class="logo">
            <i class="fas fa-university"></i>
            <span>Premium Banking</span>
        </div>
        <a href="../dashboard.php" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Dashboard
        </a>
    </header>

    <!-- Main Content -->
    <div class="container">
        <!-- Page Header -->
        <div class="glass-card">
            <div class="page-header">
                <div class="page-title">
                    <h2>Transaction History</h2>
                    <p>View all financial transactions across accounts</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-container">
                <div class="stat-card delay-1">
                    <h3>Total Transactions</h3>
                    <div class="value total"><?php echo count($txs); ?></div>
                    <p>All time</p>
                </div>
                <div class="stat-card delay-2">
                    <h3>Total Deposits</h3>
                    <div class="value deposits"><?php echo count(array_filter($txs, function ($t) {
                                        return $t['type'] === 'deposit';
                                      })); ?></div>
                    <p>Funds added</p>
                </div>
                <div class="stat-card delay-3">
                    <h3>Total Withdrawals</h3>
                    <div class="value withdrawals"><?php echo count(array_filter($txs, function ($t) {
                                            return $t['type'] === 'withdraw';
                                          })); ?></div>
                    <p>Funds removed</p>
                </div>
                <div class="stat-card delay-4">
                    <h3>Total Transfers</h3>
                    <div class="value transfers"><?php echo count(array_filter($txs, function ($t) {
                                          return strpos($t['type'], 'transfer') !== false;
                                        })); ?></div>
                    <p>Between accounts</p>
                </div>
            </div>
        </div>

        <!-- Search and Table -->
        <div class="glass-card delay-2">
            <!-- Search Form -->
            <form method="get" id="searchForm">
                <div class="search-container">
                    <input type="text" name="q" class="search-input" placeholder="Search by account number..."
                        value="<?php echo htmlspecialchars($q); ?>">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search"></i>
                        Search
                    </button>
                </div>
            </form>

            <!-- Transactions Table -->
            <h3
                style="font-size: 22px; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                All Transactions</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Account</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Note</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($txs as $index => $t): ?>
                        <tr style="animation-delay: <?php echo $index * 0.05; ?>s">
                            <td>#<?php echo $t['id']; ?></td>
                            <td class="account-number"><?php echo htmlspecialchars($t['account_number']); ?></td>
                            <td>
                                <span class="tx-type tx-<?php echo str_replace('_', '', $t['type']); ?>">
                                    <?php echo str_replace('_', ' ', $t['type']); ?>
                                </span>
                            </td>
                            <td
                                class="amount <?php echo ($t['type'] === 'deposit' || $t['type'] === 'transfer_in') ? 'amount-positive' : 'amount-negative'; ?>">
                                <?php echo ($t['type'] === 'deposit' || $t['type'] === 'transfer_in') ? '+' : '-'; ?><?php echo number_format($t['amount'], 2); ?>
                            </td>
                            <td><?php echo htmlspecialchars($t['note']); ?></td>
                            <td class="date"><?php echo $t['created_at']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                <button class="pagination-btn active">1</button>
                <button class="pagination-btn">2</button>
                <button class="pagination-btn">3</button>
                <button class="pagination-btn">
                    <i class="fas fa-chevron-right"></i>
                </button>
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

        // Add search form submission animation
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            const searchBtn = document.querySelector('.search-btn');
            searchBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Searching...';

            // Allow form to submit normally
            setTimeout(() => {
                searchBtn.innerHTML = '<i class="fas fa-search"></i> Search';
            }, 1000);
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

        // Add pagination button interactions
        document.querySelectorAll('.pagination-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.pagination-btn').forEach(b => {
                    b.classList.remove('active');
                });
                this.classList.add('active');
            });
        });

        // Add real-time search functionality
        const searchInput = document.querySelector('.search-input');
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const accountNumber = row.querySelector('.account-number').textContent
                    .toLowerCase();
                if (accountNumber.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
    </script>
</body>

</html>
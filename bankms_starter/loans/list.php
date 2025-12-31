<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
$loans = $pdo->query("SELECT l.*, c.name as customer_name FROM loans l JOIN customers c ON c.id=l.customer_id ORDER BY l.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loans Management | Premium Banking</title>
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
            url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1911&q=80') no-repeat center center fixed;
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

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 15px;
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

    .btn-primary {
        background: linear-gradient(135deg, #4cc9f0, #4361ee);
        color: white;
    }

    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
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

    /* Status Badges */
    .status-badge {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .status-applied {
        background: rgba(255, 193, 7, 0.2);
        color: #ffc107;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }

    .status-approved {
        background: rgba(40, 167, 69, 0.2);
        color: #28a745;
        border: 1px solid rgba(40, 167, 69, 0.3);
    }

    .status-rejected {
        background: rgba(220, 53, 69, 0.2);
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.3);
    }

    .status-closed {
        background: rgba(108, 117, 125, 0.2);
        color: #6c757d;
        border: 1px solid rgba(108, 117, 125, 0.3);
    }

    /* Action Buttons in Table */
    .action-cell {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-small {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        font-size: 12px;
        transition: all 0.3s ease;
    }

    .btn-approve {
        background: rgba(40, 167, 69, 0.2);
        color: #28a745;
        border: 1px solid rgba(40, 167, 69, 0.3);
    }

    .btn-reject {
        background: rgba(220, 53, 69, 0.2);
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.3);
    }

    .btn-repay {
        background: rgba(23, 162, 184, 0.2);
        color: #17a2b8;
        border: 1px solid rgba(23, 162, 184, 0.3);
    }

    .btn-small:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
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

        .action-buttons {
            width: 100%;
            justify-content: center;
        }

        .btn {
            flex: 1;
            min-width: 150px;
            justify-content: center;
        }

        .action-cell {
            flex-direction: column;
        }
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
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-card .total {
        color: #4cc9f0;
    }

    .stat-card .approved {
        color: #28a745;
    }

    .stat-card .pending {
        color: #ffc107;
    }

    .stat-card .rejected {
        color: #dc3545;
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
                    <h2>Loan Management</h2>
                    <p>Review and manage all loan applications</p>
                </div>
                <div class="action-buttons">
                    <a class="btn btn-primary" href="new.php">
                        <i class="fas fa-plus-circle"></i>
                        Apply for Loan
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-container">
                <div class="stat-card delay-1">
                    <h3>Total Loans</h3>
                    <div class="value total"><?php echo count($loans); ?></div>
                    <p>All time</p>
                </div>
                <div class="stat-card delay-2">
                    <h3>Approved</h3>
                    <div class="value approved"><?php echo count(array_filter($loans, function ($l) {
                                                    return $l['status'] === 'approved';
                                                })); ?></div>
                    <p>Active loans</p>
                </div>
                <div class="stat-card delay-3">
                    <h3>Pending</h3>
                    <div class="value pending"><?php echo count(array_filter($loans, function ($l) {
                                                    return $l['status'] === 'applied';
                                                })); ?></div>
                    <p>Awaiting review</p>
                </div>
                <div class="stat-card delay-4">
                    <h3>Rejected</h3>
                    <div class="value rejected"><?php echo count(array_filter($loans, function ($l) {
                                                    return $l['status'] === 'rejected';
                                                })); ?></div>
                    <p>Not approved</p>
                </div>
            </div>
        </div>

        <!-- Loans Table -->
        <div class="glass-card delay-2">
            <h3
                style="font-size: 22px; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                All Loan Applications</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Rate</th>
                            <th>Term</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($loans as $l): ?>
                        <tr>
                            <td>#<?php echo $l['id']; ?></td>
                            <td><?php echo htmlspecialchars($l['customer_name']); ?></td>
                            <td>$<?php echo number_format($l['amount'], 2); ?></td>
                            <td><?php echo $l['interest_rate']; ?>%</td>
                            <td><?php echo $l['term_months']; ?> months</td>
                            <td>
                                <span class="status-badge status-<?php echo $l['status']; ?>">
                                    <?php echo ucfirst($l['status']); ?>
                                </span>
                            </td>
                            <td class="action-cell">
                                <?php if ($l['status'] === 'applied'): ?>
                                <a class="btn-small btn-approve"
                                    href="approve.php?id=<?php echo $l['id']; ?>&action=approve">
                                    <i class="fas fa-check"></i>
                                    Approve
                                </a>
                                <a class="btn-small btn-reject"
                                    href="approve.php?id=<?php echo $l['id']; ?>&action=reject">
                                    <i class="fas fa-times"></i>
                                    Reject
                                </a>
                                <?php endif; ?>
                                <?php if ($l['status'] === 'approved'): ?>
                                <a class="btn-small btn-repay" href="repay.php?id=<?php echo $l['id']; ?>">
                                    <i class="fas fa-money-bill-wave"></i>
                                    Repay
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 Premium Banking. All rights reserved.</p>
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

        // Add confirmation for actions
        document.querySelectorAll('.btn-reject').forEach(link => {
            link.addEventListener('click', e => {
                if (!confirm('Are you sure you want to reject this loan application?')) {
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

        // Add animation to table rows
        document.querySelectorAll('tbody tr').forEach((row, index) => {
            row.style.animationDelay = `${0.1 * index}s`;
            row.style.opacity = '0';
            row.style.transform = 'translateX(20px)';
            row.style.animation = `fadeInRight 0.5s forwards ${0.1 * index}s`;
        });

        // Add keyframes for row animation
        const style = document.createElement('style');
        style.textContent = `
        @keyframes fadeInRight {
          to {
            opacity: 1;
            transform: translateX(0);
          }
        }
      `;
        document.head.appendChild(style);
    });
    </script>
</body>

</html>
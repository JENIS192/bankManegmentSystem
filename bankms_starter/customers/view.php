<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
$id = intval($_GET['id'] ?? 0);
$c = $pdo->prepare("SELECT * FROM customers WHERE id=?");
$c->execute([$id]);
$c = $c->fetch();
if (!$c) {
  die("Not found");
}
$acc = $pdo->prepare("SELECT * FROM accounts WHERE customer_id=? ORDER BY id DESC");
$acc->execute([$id]);
$accounts = $acc->fetchAll();
$loans = $pdo->prepare("SELECT * FROM loans WHERE customer_id=? ORDER BY id DESC");
$loans->execute([$id]);
$loans = $loans->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Details | Premium Banking</title>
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

    /* Customer Header */
    .customer-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 30px;
      padding-bottom: 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .customer-info {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .customer-avatar {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: linear-gradient(135deg, #4cc9f0, #4361ee);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 32px;
      font-weight: 700;
      color: white;
      box-shadow: 0 8px 25px rgba(76, 201, 240, 0.3);
    }

    .customer-details h2 {
      font-size: 32px;
      font-weight: 700;
      margin-bottom: 5px;
      background: linear-gradient(90deg, #4cc9f0, #4361ee);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .customer-details p {
      color: rgba(255, 255, 255, 0.7);
      font-size: 16px;
    }

    .customer-actions {
      display: flex;
      gap: 15px;
    }

    /* Action Buttons */
    .btn {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 12px 20px;
      border-radius: 10px;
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

    .btn-secondary {
      background: rgba(255, 255, 255, 0.1);
      color: rgba(255, 255, 255, 0.9);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    }

    /* Stats Grid */
    .stats-grid {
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

    .stat-card .total-accounts {
      color: #4cc9f0;
    }

    .stat-card .total-balance {
      color: #28a745;
    }

    .stat-card .active-loans {
      color: #ffc107;
    }

    .stat-card .kyc-status {
      color: #e74c3c;
    }

    /* Content Grid */
    .content-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 25px;
    }

    .section-card {
      background: rgba(255, 255, 255, 0.05);
      border-radius: 15px;
      padding: 25px;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .section-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .section-header h3 {
      font-size: 20px;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.9);
    }

    .section-actions {
      display: flex;
      gap: 10px;
    }

    .btn-small {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 15px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      color: rgba(255, 255, 255, 0.9);
      font-size: 12px;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .btn-small:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: translateY(-2px);
    }

    /* Table Styles */
    .table-container {
      overflow-x: auto;
      border-radius: 10px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th {
      background: rgba(255, 255, 255, 0.05);
      padding: 15px 12px;
      text-align: left;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.8);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    td {
      padding: 15px 12px;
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

    /* Status Badges */
    .status-badge {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 20px;
      font-weight: 600;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .status-pending {
      background: rgba(243, 156, 18, 0.2);
      color: #f39c12;
      border: 1px solid rgba(243, 156, 18, 0.3);
    }

    .status-verified {
      background: rgba(39, 174, 96, 0.2);
      color: #27ae60;
      border: 1px solid rgba(39, 174, 96, 0.3);
    }

    .status-rejected {
      background: rgba(231, 76, 60, 0.2);
      color: #e74c3c;
      border: 1px solid rgba(231, 76, 60, 0.3);
    }

    .status-active {
      background: rgba(52, 152, 219, 0.2);
      color: #3498db;
      border: 1px solid rgba(52, 152, 219, 0.3);
    }

    .status-closed {
      background: rgba(149, 165, 166, 0.2);
      color: #95a5a6;
      border: 1px solid rgba(149, 165, 166, 0.3);
    }

    /* Account Link */
    .account-link {
      color: #4cc9f0;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .account-link:hover {
      color: #fff;
      text-shadow: 0 0 10px rgba(76, 201, 240, 0.5);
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
      .content-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 768px) {
      .header {
        padding: 15px 20px;
      }

      .customer-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }

      .customer-actions {
        width: 100%;
        justify-content: center;
      }

      .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      }

      .container {
        padding: 0 15px;
      }

      .glass-card {
        padding: 25px;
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
      <span>Banking</span>
    </div>
    <a href="../customers/list.php" class="back-btn">
      <i class="fas fa-arrow-left"></i>
      Back to List
    </a>
  </header>

  <!-- Main Content -->
  <div class="container">
    <!-- Customer Header -->
    <div class="glass-card">
      <div class="customer-header">
        <div class="customer-info">
          <div class="customer-avatar">
            <?php echo strtoupper(substr($c['name'], 0, 1)); ?>
          </div>
          <div class="customer-details">
            <h2><?php echo htmlspecialchars($c['name']); ?></h2>
            <p>Customer #<?php echo $c['id']; ?> • Member since
              <?php echo date('M Y', strtotime($c['created_at'])); ?></p>
          </div>
        </div>
        <div class="customer-actions">
          <a href="edit.php?id=<?php echo $c['id']; ?>" class="btn btn-secondary">
            <i class="fas fa-edit"></i>
            Edit Profile
          </a>
          <a href="#" class="btn btn-primary">
            <i class="fas fa-envelope"></i>
            Send Message
          </a>
        </div>
      </div>

      <!-- Stats Grid -->
      <div class="stats-grid">
        <div class="stat-card delay-1">
          <h3>Total Accounts</h3>
          <div class="value total-accounts"><?php echo count($accounts); ?></div>
          <p>Active accounts</p>
        </div>
        <div class="stat-card delay-2">
          <h3>Total Balance</h3>
          <div class="value total-balance">
            $<?php
              $totalBalance = 0;
              foreach ($accounts as $a) {
                $totalBalance += $a['balance'];
              }
              echo number_format($totalBalance, 2);
              ?>
          </div>
          <p>Across all accounts</p>
        </div>
        <div class="stat-card delay-3">
          <h3>Active Loans</h3>
          <div class="value active-loans">
            <?php
            $activeLoans = 0;
            foreach ($loans as $l) {
              if ($l['status'] === 'approved') $activeLoans++;
            }
            echo $activeLoans;
            ?>
          </div>
          <p>Currently active</p>
        </div>
        <div class="stat-card delay-4">
          <h3>KYC Status</h3>
          <div class="value kyc-status">
            <span class="status-badge status-<?php echo $c['kyc_status']; ?>">
              <?php echo ucfirst($c['kyc_status']); ?>
            </span>
          </div>
          <p>Verification status</p>
        </div>
      </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
      <!-- Customer Details -->
      <div class="glass-card delay-1">
        <div class="section-card">
          <div class="section-header">
            <h3>Contact Information</h3>
          </div>
          <div class="contact-details">
            <div style="margin-bottom: 15px;">
              <div style="font-size: 14px; color: rgba(255, 255, 255, 0.7); margin-bottom: 5px;">Email
              </div>
              <div style="font-size: 16px; color: #fff;">
                <i class="fas fa-envelope" style="margin-right: 10px; color: #4cc9f0;"></i>
                <?php echo htmlspecialchars($c['email']); ?>
              </div>
            </div>
            <div style="margin-bottom: 15px;">
              <div style="font-size: 14px; color: rgba(255, 255, 255, 0.7); margin-bottom: 5px;">Phone
              </div>
              <div style="font-size: 16px; color: #fff;">
                <i class="fas fa-phone" style="margin-right: 10px; color: #4cc9f0;"></i>
                <?php echo htmlspecialchars($c['phone']); ?>
              </div>
            </div>
            <div>
              <div style="font-size: 14px; color: rgba(255, 255, 255, 0.7); margin-bottom: 5px;">Address
              </div>
              <div style="font-size: 16px; color: #fff;">
                <i class="fas fa-map-marker-alt" style="margin-right: 10px; color: #4cc9f0;"></i>
                <?php echo nl2br(htmlspecialchars($c['address'])); ?>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Accounts Section -->
      <div class="glass-card delay-2">
        <div class="section-card">
          <div class="section-header">
            <h3>Bank Accounts</h3>
            <div class="section-actions">
              <a href="../accounts/new.php?customer_id=<?php echo $c['id']; ?>" class="btn-small">
                <i class="fas fa-plus"></i>
                New Account
              </a>
            </div>
          </div>
          <div class="table-container">
            <table>
              <thead>
                <tr>
                  <th>Account Number</th>
                  <th>Type</th>
                  <th>Balance</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($accounts as $index => $a): ?>
                  <tr style="animation-delay: <?php echo $index * 0.1; ?>s">
                    <td>
                      <a href="../accounts/view.php?id=<?php echo $a['id']; ?>" class="account-link">
                        <?php echo htmlspecialchars($a['account_number']); ?>
                      </a>
                    </td>
                    <td><?php echo ucfirst(str_replace('_', ' ', $a['type'])); ?></td>
                    <td>$<?php echo number_format($a['balance'], 2); ?></td>
                    <td>
                      <span class="status-badge status-<?php echo $a['status']; ?>">
                        <?php echo ucfirst($a['status']); ?>
                      </span>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Loans Section -->
      <div class="glass-card delay-3">
        <div class="section-card">
          <div class="section-header">
            <h3>Loan Applications</h3>
            <div class="section-actions">
              <a href="../loans/new.php?customer_id=<?php echo $c['id']; ?>" class="btn-small">
                <i class="fas fa-plus"></i>
                Apply Loan
              </a>
            </div>
          </div>
          <div class="table-container">
            <table>
              <thead>
                <tr>
                  <th>Loan ID</th>
                  <th>Amount</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($loans as $index => $l): ?>
                  <tr style="animation-delay: <?php echo $index * 0.1; ?>s">
                    <td>#<?php echo $l['id']; ?></td>
                    <td>$<?php echo number_format($l['amount'], 2); ?></td>
                    <td>
                      <span class="status-badge status-<?php echo $l['status']; ?>">
                        <?php echo ucfirst($l['status']); ?>
                      </span>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy; 2025 Banking. All rights reserved.</p>
  </footer>

  <script>
    // Create floating particles
    function createParticles() {
      const particlesContainer = document.getElementById('particles');
      const particleCount = 25;

      for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.classList.add('particle');

        // Random size and position
        const size = Math.random() * 80 + 10;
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
      });

      // Add click animation to buttons
      document.querySelectorAll('.btn, .btn-small').forEach(btn => {
        btn.addEventListener('click', function(e) {
          // Create ripple effect
          const ripple = document.createElement('span');
          const rect = this.getBoundingClientRect();
          const size = Math.max(rect.width, rect.height);
          const x = e.clientX - rect.left - size / 2;
          const y = e.clientY - rect.top - size / 2;

          ripple.style.cssText = `
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            transform: scale(0);
            animation: ripple 0.6s linear;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
          `;

          this.style.position = 'relative';
          this.style.overflow = 'hidden';
          this.appendChild(ripple);

          setTimeout(() => {
            ripple.remove();
          }, 600);
        });
      });

      // Add keyframes for ripple effect
      const style = document.createElement('style');
      style.textContent = `
        @keyframes ripple {
          to {
            transform: scale(4);
            opacity: 0;
          }
        }
      `;
      document.head.appendChild(style);
    });
  </script>
</body>

</html>
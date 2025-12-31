<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';

$accounts = $pdo->query("SELECT a.*, c.name as customer_name FROM accounts a JOIN customers c ON c.id=a.customer_id ORDER BY a.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accounts Management | GlobalTrust Bank</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background: #000;
      color: #fff;
      min-height: 100vh;
      overflow-x: hidden;
      position: relative;
    }

    /* Background with gradient overlay */
    .background-container {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -2;
      background: linear-gradient(rgba(0, 0, 0, 0.85), rgba(0, 10, 30, 0.9)),
        url('https://images.unsplash.com/photo-1601597111158-2fceff292cdc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') center/cover no-repeat;
    }

    /* Animated floating elements */
    .floating-elements {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      overflow: hidden;
    }

    .floating-element {
      position: absolute;
      border-radius: 50%;
      background: rgba(0, 234, 255, 0.1);
      animation: float 20s infinite linear;
    }

    .floating-element:nth-child(1) {
      width: 80px;
      height: 80px;
      top: 10%;
      left: 20%;
      animation-delay: 0s;
    }

    .floating-element:nth-child(2) {
      width: 120px;
      height: 120px;
      top: 60%;
      left: 80%;
      animation-delay: -5s;
    }

    .floating-element:nth-child(3) {
      width: 60px;
      height: 60px;
      top: 80%;
      left: 10%;
      animation-delay: -10s;
    }

    .floating-element:nth-child(4) {
      width: 100px;
      height: 100px;
      top: 30%;
      left: 85%;
      animation-delay: -2s;
    }

    @keyframes float {
      0% {
        transform: translateY(0) rotate(0deg);
        opacity: 0.7;
      }

      50% {
        transform: translateY(-100px) rotate(180deg);
        opacity: 0.3;
      }

      100% {
        transform: translateY(0) rotate(360deg);
        opacity: 0.7;
      }
    }

    /* Header styling */
    .dashboard-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 25px 40px;
      background: rgba(0, 20, 40, 0.6);
      backdrop-filter: blur(15px);
      border-bottom: 1px solid rgba(0, 234, 255, 0.3);
      box-shadow: 0 5px 25px rgba(0, 0, 0, 0.5);
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .logo i {
      font-size: 32px;
      color: #00eaff;
      text-shadow: 0 0 15px #00eaff;
    }

    .logo h1 {
      font-size: 28px;
      font-weight: 600;
      background: linear-gradient(90deg, #00eaff, #0088cc);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      text-shadow: 0 0 10px rgba(0, 234, 255, 0.5);
    }

    .user-info {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .user-avatar {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      background: linear-gradient(135deg, #00eaff, #0088cc);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      box-shadow: 0 0 15px #00eaff;
    }

    /* Main container */
    .container {
      max-width: 1400px;
      margin: 40px auto;
      padding: 0 40px;
    }

    /* Page header */
    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      padding: 20px 0;
      border-bottom: 1px solid rgba(0, 234, 255, 0.2);
    }

    .page-title {
      font-size: 32px;
      color: #00eaff;
      text-shadow: 0 0 15px #00eaff;
      position: relative;
    }

    .page-title::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 0;
      width: 100px;
      height: 3px;
      background: #00eaff;
      box-shadow: 0 0 10px #00eaff;
    }

    /* Header actions */
    .header-actions {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    /* Back button */
    .back-button {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 20px;
      background: rgba(0, 10, 20, 0.7);
      color: #a8faff;
      text-decoration: none;
      border-radius: 10px;
      transition: all 0.3s ease;
      border: 1px solid rgba(0, 234, 255, 0.3);
      position: relative;
      overflow: hidden;
    }

    .back-button:hover {
      background: rgba(0, 234, 255, 0.1);
      box-shadow: 0 0 15px rgba(0, 234, 255, 0.5);
      transform: translateX(-5px);
    }

    /* Stats counter */
    .stats-counter {
      background: rgba(0, 20, 40, 0.6);
      backdrop-filter: blur(15px);
      border-radius: 15px;
      padding: 25px;
      margin-bottom: 30px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(0, 234, 255, 0.2);
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      text-align: center;
    }

    .stat-item {
      padding: 20px;
      position: relative;
      overflow: hidden;
    }

    .stat-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(0, 234, 255, 0.1), transparent);
      transition: left 0.7s ease;
    }

    .stat-item:hover::before {
      left: 100%;
    }

    .stat-number {
      font-size: 36px;
      font-weight: bold;
      color: #00eaff;
      text-shadow: 0 0 10px #00eaff;
      display: block;
      margin-bottom: 5px;
    }

    .stat-label {
      font-size: 14px;
      color: #a8faff;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    /* Table container */
    .table-container {
      background: rgba(0, 20, 40, 0.6);
      backdrop-filter: blur(15px);
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(0, 234, 255, 0.2);
      position: relative;
    }

    /* Table styling */
    .data-table {
      width: 100%;
      border-collapse: collapse;
    }

    .data-table thead {
      background: rgba(0, 30, 60, 0.8);
    }

    .data-table th {
      padding: 20px;
      text-align: left;
      color: #00eaff;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      border-bottom: 2px solid rgba(0, 234, 255, 0.3);
      position: relative;
      overflow: hidden;
    }

    .data-table th::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background: #00eaff;
      box-shadow: 0 0 10px #00eaff;
      transition: width 0.5s ease;
    }

    .data-table th:hover::after {
      width: 100%;
    }

    .data-table td {
      padding: 18px 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      transition: all 0.3s ease;
    }

    .data-table tbody tr {
      position: relative;
      overflow: hidden;
    }

    .data-table tbody tr::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(0, 234, 255, 0.05), transparent);
      transition: left 0.5s ease;
    }

    .data-table tbody tr:hover::before {
      left: 100%;
    }

    .data-table tbody tr:hover td {
      background: rgba(0, 234, 255, 0.05);
      transform: translateX(5px);
    }

    /* Badge styling */
    .badge {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      box-shadow: 0 0 10px rgba(0, 234, 255, 0.3);
      transition: all 0.3s ease;
    }

    .badge-active {
      background: linear-gradient(135deg, #27ae60, #2ecc71);
      color: white;
    }

    .badge-closed {
      background: linear-gradient(135deg, #e74c3c, #c0392b);
      color: white;
    }

    /* Action buttons */
    .btn-small {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      transition: all 0.3s ease;
      box-shadow: 0 0 10px rgba(0, 234, 255, 0.3);
      position: relative;
      overflow: hidden;
    }

    .btn-deposit {
      background: linear-gradient(135deg, #27ae60, #2ecc71);
      color: white;
    }

    .btn-withdraw {
      background: linear-gradient(135deg, #e67e22, #d35400);
      color: white;
    }

    .btn-transfer {
      background: linear-gradient(135deg, #3498db, #2980b9);
      color: white;
    }

    .btn-close {
      background: linear-gradient(135deg, #e74c3c, #c0392b);
      color: white;
    }

    .btn-new {
      background: linear-gradient(135deg, #00eaff, #0088cc);
      color: white;
      padding: 12px 24px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 0 15px rgba(0, 234, 255, 0.5);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .btn-small:hover,
    .btn-new:hover,
    .back-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 0 20px rgba(0, 234, 255, 0.7);
    }

    .actions {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }

    /* Account link */
    .account-link {
      color: #a8faff;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
      position: relative;
    }

    .account-link::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 0;
      height: 1px;
      background: #a8faff;
      box-shadow: 0 0 5px #a8faff;
      transition: width 0.3s ease;
    }

    .account-link:hover {
      color: #00eaff;
      text-shadow: 0 0 8px #00eaff;
    }

    .account-link:hover::after {
      width: 100%;
    }

    /* Animation for table rows */
    @keyframes rowEntrance {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .data-table tbody tr {
      animation: rowEntrance 0.6s ease forwards;
      opacity: 0;
    }

    .data-table tbody tr:nth-child(1) {
      animation-delay: 0.1s;
    }

    .data-table tbody tr:nth-child(2) {
      animation-delay: 0.2s;
    }

    .data-table tbody tr:nth-child(3) {
      animation-delay: 0.3s;
    }

    .data-table tbody tr:nth-child(4) {
      animation-delay: 0.4s;
    }

    .data-table tbody tr:nth-child(5) {
      animation-delay: 0.5s;
    }

    .data-table tbody tr:nth-child(6) {
      animation-delay: 0.6s;
    }

    .data-table tbody tr:nth-child(7) {
      animation-delay: 0.7s;
    }

    .data-table tbody tr:nth-child(8) {
      animation-delay: 0.8s;
    }

    .data-table tbody tr:nth-child(9) {
      animation-delay: 0.9s;
    }

    .data-table tbody tr:nth-child(10) {
      animation-delay: 1.0s;
    }

    /* Footer styling */
    .dashboard-footer {
      text-align: center;
      padding: 30px;
      margin-top: 50px;
      border-top: 1px solid rgba(0, 234, 255, 0.2);
      color: #a8faff;
      font-size: 14px;
      background: rgba(0, 10, 20, 0.7);
      backdrop-filter: blur(10px);
    }

    /* Ripple effect styles */
    .ripple {
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.6);
      transform: scale(0);
      animation: ripple-animation 0.6s linear;
      pointer-events: none;
    }

    @keyframes ripple-animation {
      to {
        transform: scale(4);
        opacity: 0;
      }
    }

    /* Balance animation */
    @keyframes balancePulse {
      0% {
        transform: scale(1);
      }

      50% {
        transform: scale(1.05);
      }

      100% {
        transform: scale(1);
      }
    }

    .balance-highlight {
      animation: balancePulse 2s ease-in-out;
      color: #00eaff;
      text-shadow: 0 0 10px #00eaff;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .dashboard-header {
        padding: 20px;
        flex-direction: column;
        gap: 15px;
      }

      .container {
        padding: 0 20px;
      }

      .page-header {
        flex-direction: column;
        gap: 20px;
        align-items: flex-start;
      }

      .header-actions {
        flex-direction: column;
        width: 100%;
      }

      .back-button,
      .btn-new {
        width: 100%;
        justify-content: center;
      }

      .stats-counter {
        grid-template-columns: 1fr;
      }

      .table-container {
        overflow-x: auto;
      }

      .data-table {
        min-width: 800px;
      }

      .actions {
        flex-direction: column;
      }
    }
  </style>
</head>

<body>
  <!-- Background elements -->
  <div class="background-container"></div>

  <div class="floating-elements">
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>
  </div>

  <!-- Header -->
  <div class="dashboard-header">
    <div class="logo">
      <i class="fas fa-university"></i>
      <h1>GlobalTrust Bank</h1>
    </div>
    <div class="user-info">
      <span>Welcome, Admin</span>
      <div class="user-avatar">A</div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="container">
    <div class="page-header">
      <h2 class="page-title">Accounts Management</h2>
      <div class="header-actions">
        <a class="back-button" href="../index.php">
          <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        <a class="btn-new" href="new.php">
          <i class="fas fa-plus-circle"></i> Open Account
        </a>
      </div>
    </div>

    <!-- Stats Counter -->
    <div class="stats-counter">
      <div class="stat-item">
        <span class="stat-number" id="totalAccounts">0</span>
        <span class="stat-label">Total Accounts</span>
      </div>
      <div class="stat-item">
        <span class="stat-number" id="activeAccounts">0</span>
        <span class="stat-label">Active Accounts</span>
      </div>
      <div class="stat-item">
        <span class="stat-number" id="totalBalance">$0.00</span>
        <span class="stat-label">Total Balance</span>
      </div>
      <div class="stat-item">
        <span class="stat-number" id="avgBalance">$0.00</span>
        <span class="stat-label">Average Balance</span>
      </div>
    </div>

    <div class="table-container">
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Account No</th>
            <th>Customer</th>
            <th>Type</th>
            <th>Balance</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($accounts as $a): ?>
            <tr>
              <td><?php echo $a['id']; ?></td>
              <td>
                <a class="account-link" href="view.php?id=<?php echo $a['id']; ?>">
                  <?php echo htmlspecialchars($a['account_number']); ?>
                </a>
              </td>
              <td><?php echo htmlspecialchars($a['customer_name']); ?></td>
              <td><?php echo ucfirst(str_replace('_', ' ', $a['type'])); ?></td>
              <td class="balance-cell">$<?php echo number_format($a['balance'], 2); ?></td>
              <td>
                <span class="badge badge-<?php echo $a['status']; ?>">
                  <?php echo ucfirst($a['status']); ?>
                </span>
              </td>
              <td class="actions">
                <a class="btn-small btn-deposit" href="deposit.php?id=<?php echo $a['id']; ?>">
                  <i class="fas fa-arrow-down"></i> Deposit
                </a>
                <a class="btn-small btn-withdraw" href="withdraw.php?id=<?php echo $a['id']; ?>">
                  <i class="fas fa-arrow-up"></i> Withdraw
                </a>
                <a class="btn-small btn-transfer" href="transfer.php?id=<?php echo $a['id']; ?>">
                  <i class="fas fa-exchange-alt"></i> Transfer
                </a>
                <?php if ($a['status'] === 'active'): ?>
                  <a class="btn-small btn-close" href="close.php?id=<?php echo $a['id']; ?>"
                    data-confirm="Close this account?">
                    <i class="fas fa-lock"></i> Close
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Footer -->
  <div class="dashboard-footer">
    <p>GlobalTrust Bank Management System &copy; 2023 | Secure • Reliable • Innovative</p>
  </div>

  <script>
    // Add interactive animations
    document.addEventListener('DOMContentLoaded', function() {
      // Add ripple effect to buttons
      const buttons = document.querySelectorAll('.btn-small, .btn-new, .back-button');
      buttons.forEach(button => {
        button.addEventListener('click', function(e) {
          const rect = this.getBoundingClientRect();
          const x = e.clientX - rect.left;
          const y = e.clientY - rect.top;

          const ripple = document.createElement('span');
          ripple.classList.add('ripple');
          ripple.style.left = x + 'px';
          ripple.style.top = y + 'px';
          ripple.style.width = ripple.style.height = Math.max(rect.width, rect.height) +
            'px';

          this.appendChild(ripple);

          setTimeout(() => {
            ripple.remove();
          }, 600);
        });
      });

      // Add parallax effect to background
      document.addEventListener('mousemove', (e) => {
        const floatingElements = document.querySelectorAll('.floating-element');
        const x = e.clientX / window.innerWidth;
        const y = e.clientY / window.innerHeight;

        floatingElements.forEach((element, index) => {
          const speed = (index + 1) * 0.5;
          const xPos = -(x * speed * 10);
          const yPos = -(y * speed * 10);

          element.style.transform =
            `translate(${xPos}px, ${yPos}px) rotate(${index * 45}deg)`;
        });
      });

      // Add confirmation for close buttons
      const closeButtons = document.querySelectorAll('.btn-close');
      closeButtons.forEach(button => {
        button.addEventListener('click', function(e) {
          const confirmMessage = this.getAttribute('data-confirm') ||
            'Are you sure you want to close this account?';
          if (!confirm(confirmMessage)) {
            e.preventDefault();
          }
        });
      });

      // Animate stats counter
      function animateCounter(element, target, isCurrency = false) {
        let current = 0;
        const increment = target / 50;
        const timer = setInterval(() => {
          current += increment;
          if (current >= target) {
            if (isCurrency) {
              element.textContent = '$' + target.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
              });
            } else {
              element.textContent = Math.floor(target);
            }
            clearInterval(timer);
          } else {
            if (isCurrency) {
              element.textContent = '$' + Math.floor(current).toLocaleString('en-US');
            } else {
              element.textContent = Math.floor(current);
            }
          }
        }, 30);
      }

      // Calculate stats from PHP data
      const totalAccounts = <?php echo count($accounts); ?>;
      const activeAccounts = <?php echo count(array_filter($accounts, function ($a) {
                                return $a['status'] === 'active';
                              })); ?>;
      const totalBalance = <?php echo array_sum(array_column($accounts, 'balance')); ?>;
      const avgBalance = totalAccounts > 0 ? totalBalance / totalAccounts : 0;

      // Animate the counters
      setTimeout(() => {
        animateCounter(document.getElementById('totalAccounts'), totalAccounts);
        animateCounter(document.getElementById('activeAccounts'), activeAccounts);
        animateCounter(document.getElementById('totalBalance'), totalBalance, true);
        animateCounter(document.getElementById('avgBalance'), avgBalance, true);
      }, 1000);

      // Add balance highlighting animation
      const balanceCells = document.querySelectorAll('.balance-cell');
      balanceCells.forEach(cell => {
        const balance = parseFloat(cell.textContent.replace('$', '').replace(',', ''));
        if (balance > 10000) {
          cell.classList.add('balance-highlight');
        }
      });

      // Add search functionality animation
      const tableRows = document.querySelectorAll('.data-table tbody tr');
      const searchInput = document.createElement('input');
      searchInput.type = 'text';
      searchInput.placeholder = 'Search accounts...';
      searchInput.style.cssText = `
                width: 100%;
                padding: 15px 20px;
                background: rgba(0, 10, 20, 0.7);
                border: 1px solid rgba(0, 234, 255, 0.3);
                border-radius: 10px;
                color: #fff;
                font-size: 16px;
                margin-bottom: 20px;
                box-shadow: 0 0 10px rgba(0, 234, 255, 0.1);
            `;

      const tableContainer = document.querySelector('.table-container');
      tableContainer.parentNode.insertBefore(searchInput, tableContainer);

      searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        tableRows.forEach(row => {
          const text = row.textContent.toLowerCase();
          if (text.includes(searchTerm)) {
            row.style.display = '';
            row.style.animation = 'rowEntrance 0.5s ease forwards';
          } else {
            row.style.display = 'none';
          }
        });
      });
    });
  </script>
</body>

</html>
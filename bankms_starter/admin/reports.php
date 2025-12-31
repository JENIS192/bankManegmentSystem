<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';

if (isset($_GET['export']) && $_GET['export'] === 'transactions') {
  header('Content-Type: text/csv');
  header('Content-Disposition: attachment; filename="transactions.csv"');
  $out = fopen('php://output', 'w');
  fputcsv($out, ['ID', 'Account', 'Type', 'Amount', 'Note', 'Date']);
  $q = $pdo->query("SELECT t.*, a.account_number FROM transactions t JOIN accounts a ON a.id=t.account_id ORDER BY t.id DESC");
  while ($r = $q->fetch()) {
    fputcsv($out, [$r['id'], $r['account_number'], $r['type'], $r['amount'], $r['note'], $r['created_at']]);
  }
  fclose($out);
  exit;
}

$stats = [
  'total_customers' => $pdo->query("SELECT COUNT(*) c FROM customers")->fetch()['c'] ?? 0,
  'total_accounts' => $pdo->query("SELECT COUNT(*) c FROM accounts")->fetch()['c'] ?? 0,
  'total_balance' => $pdo->query("SELECT COALESCE(SUM(balance),0) s FROM accounts")->fetch()['s'] ?? 0,
  'total_loans' => $pdo->query("SELECT COUNT(*) c FROM loans")->fetch()['c'] ?? 0,
  'total_transactions' => $pdo->query("SELECT COUNT(*) c FROM transactions")->fetch()['c'] ?? 0
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bank Reports | Premium Banking</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
      padding: 25px;
      margin-bottom: 25px;
      transition: transform 0.5s ease, box-shadow 0.5s ease;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeInUp 0.8s forwards;
    }

    .glass-card:hover {
      transform: translateY(-8px);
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
      margin-bottom: 25px;
      padding-bottom: 15px;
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
      font-size: 14px;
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
      border-radius: 12px;
      padding: 20px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
      transition: left 0.5s;
    }

    .stat-card:hover::before {
      left: 100%;
    }

    .stat-card:hover {
      background: rgba(255, 255, 255, 0.08);
      transform: translateY(-5px);
    }

    .stat-icon {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 12px;
      font-size: 20px;
    }

    .stat-icon.customers {
      background: linear-gradient(135deg, #4cc9f0, #4361ee);
    }

    .stat-icon.accounts {
      background: linear-gradient(135deg, #f72585, #b5179e);
    }

    .stat-icon.balance {
      background: linear-gradient(135deg, #4cc9f0, #7209b7);
    }

    .stat-icon.loans {
      background: linear-gradient(135deg, #f48c06, #dc2f02);
    }

    .stat-icon.transactions {
      background: linear-gradient(135deg, #38b000, #0077b6);
    }

    .stat-card h3 {
      font-size: 13px;
      color: rgba(255, 255, 255, 0.7);
      margin-bottom: 8px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .stat-value {
      font-size: 22px;
      font-weight: 700;
      margin-bottom: 4px;
    }

    .stat-value.currency {
      font-family: 'Courier New', monospace;
      color: #4cc9f0;
    }

    .stat-change {
      font-size: 11px;
      color: rgba(255, 255, 255, 0.5);
    }

    /* Charts Grid - Compact Layout */
    .charts-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .chart-container {
      background: rgba(255, 255, 255, 0.05);
      border-radius: 12px;
      padding: 20px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      height: 280px;
      display: flex;
      flex-direction: column;
    }

    .chart-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
    }

    .chart-header h3 {
      font-size: 16px;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.9);
    }

    .chart-actions {
      display: flex;
      gap: 8px;
    }

    .chart-btn {
      padding: 4px 8px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 4px;
      color: rgba(255, 255, 255, 0.7);
      font-size: 10px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .chart-btn:hover {
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
    }

    .chart-canvas {
      flex: 1;
      width: 100%;
      max-height: 200px;
    }

    /* Small Pie Chart Container */
    .small-chart-container {
      height: 220px;
    }

    /* Export Section */
    .export-section {
      background: rgba(255, 255, 255, 0.05);
      border-radius: 12px;
      padding: 25px;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .export-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .export-header h3 {
      font-size: 18px;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.9);
    }

    .export-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 15px;
    }

    .export-card {
      background: rgba(255, 255, 255, 0.03);
      border-radius: 10px;
      padding: 18px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      transition: all 0.3s ease;
    }

    .export-card:hover {
      background: rgba(255, 255, 255, 0.06);
      transform: translateY(-3px);
    }

    .export-icon {
      width: 45px;
      height: 45px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 12px;
      font-size: 18px;
      background: linear-gradient(135deg, #4cc9f0, #4361ee);
    }

    .export-card h4 {
      font-size: 15px;
      font-weight: 600;
      margin-bottom: 6px;
      color: rgba(255, 255, 255, 0.9);
    }

    .export-card p {
      font-size: 13px;
      color: rgba(255, 255, 255, 0.6);
      margin-bottom: 12px;
      line-height: 1.4;
    }

    .btn-export {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      background: linear-gradient(135deg, #4cc9f0, #4361ee);
      border: none;
      border-radius: 6px;
      color: white;
      font-weight: 600;
      text-decoration: none;
      font-size: 13px;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .btn-export::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .btn-export:hover::before {
      left: 100%;
    }

    .btn-export:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(76, 201, 240, 0.4);
    }

    /* Footer */
    .footer {
      text-align: center;
      padding: 25px;
      margin-top: 40px;
      color: rgba(255, 255, 255, 0.5);
      font-size: 13px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Animations for elements */
    .delay-1 {
      animation-delay: 0.1s;
    }

    .delay-2 {
      animation-delay: 0.2s;
    }

    .delay-3 {
      animation-delay: 0.3s;
    }

    .delay-4 {
      animation-delay: 0.4s;
    }

    .delay-5 {
      animation-delay: 0.5s;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
      .charts-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 768px) {
      .header {
        padding: 15px 20px;
      }

      .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
      }

      .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
      }

      .container {
        padding: 0 15px;
      }

      .glass-card {
        padding: 20px;
      }

      .page-title h2 {
        font-size: 24px;
      }

      .chart-container {
        height: 250px;
      }

      .small-chart-container {
        height: 200px;
      }
    }

    @media (max-width: 480px) {
      .stats-grid {
        grid-template-columns: 1fr 1fr;
      }

      .charts-grid {
        grid-template-columns: 1fr;
      }

      .export-grid {
        grid-template-columns: 1fr;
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
          <h2>Bank Reports & Analytics</h2>
          <p>Comprehensive overview of bank performance and data exports</p>
        </div>
      </div>

      <!-- Stats Grid -->
      <div class="stats-grid">
        <div class="stat-card delay-1">
          <div class="stat-icon customers">
            <i class="fas fa-users"></i>
          </div>
          <h3>Total Customers</h3>
          <div class="stat-value"><?php echo $stats['total_customers']; ?></div>
          <div class="stat-change">+12% from last month</div>
        </div>

        <div class="stat-card delay-2">
          <div class="stat-icon accounts">
            <i class="fas fa-piggy-bank"></i>
          </div>
          <h3>Total Accounts</h3>
          <div class="stat-value"><?php echo $stats['total_accounts']; ?></div>
          <div class="stat-change">+8% from last month</div>
        </div>

        <div class="stat-card delay-3">
          <div class="stat-icon balance">
            <i class="fas fa-money-bill-wave"></i>
          </div>
          <h3>Total Balance</h3>
          <div class="stat-value currency">$<?php echo number_format($stats['total_balance'], 2); ?></div>
          <div class="stat-change">+5.2% from last month</div>
        </div>

        <div class="stat-card delay-4">
          <div class="stat-icon loans">
            <i class="fas fa-hand-holding-usd"></i>
          </div>
          <h3>Active Loans</h3>
          <div class="stat-value"><?php echo $stats['total_loans']; ?></div>
          <div class="stat-change">+15% from last month</div>
        </div>

        <div class="stat-card delay-5">
          <div class="stat-icon transactions">
            <i class="fas fa-exchange-alt"></i>
          </div>
          <h3>Total Transactions</h3>
          <div class="stat-value"><?php echo $stats['total_transactions']; ?></div>
          <div class="stat-change">+22% from last month</div>
        </div>
      </div>
    </div>

    <!-- Charts Section - Compact -->
    <div class="glass-card delay-2">
      <div class="charts-grid">
        <!-- Small Pie Chart -->
        <div class="chart-container small-chart-container">
          <div class="chart-header">
            <h3>Account Types</h3>
            <div class="chart-actions">
              <button class="chart-btn">View</button>
            </div>
          </div>
          <canvas class="chart-canvas" id="accountPieChart"></canvas>
        </div>

        <!-- Small Stacked Bar Chart -->
        <div class="chart-container small-chart-container">
          <div class="chart-header">
            <h3>Transaction Types</h3>
            <div class="chart-actions">
              <button class="chart-btn">View</button>
            </div>
          </div>
          <canvas class="chart-canvas" id="transactionStackChart"></canvas>
        </div>

        <!-- Small Line Chart -->
        <div class="chart-container">
          <div class="chart-header">
            <h3>Monthly Growth</h3>
            <div class="chart-actions">
              <button class="chart-btn">6M</button>
              <button class="chart-btn">1Y</button>
            </div>
          </div>
          <canvas class="chart-canvas" id="growthLineChart"></canvas>
        </div>

        <!-- Small Doughnut Chart -->
        <div class="chart-container small-chart-container">
          <div class="chart-header">
            <h3>Loan Status</h3>
            <div class="chart-actions">
              <button class="chart-btn">View</button>
            </div>
          </div>
          <canvas class="chart-canvas" id="loanDoughnutChart"></canvas>
        </div>
      </div>
    </div>

    <!-- Export Section -->
    <div class="glass-card delay-3">
      <div class="export-section">
        <div class="export-header">
          <h3>Data Exports</h3>
        </div>
        <div class="export-grid">
          <div class="export-card">
            <div class="export-icon">
              <i class="fas fa-file-csv"></i>
            </div>
            <h4>Transactions Report</h4>
            <p>Download complete transaction history in CSV format</p>
            <a href="reports.php?export=transactions" class="btn-export">
              <i class="fas fa-download"></i>
              Download CSV
            </a>
          </div>

          <div class="export-card">
            <div class="export-icon">
              <i class="fas fa-file-pdf"></i>
            </div>
            <h4>Customer Statements</h4>
            <p>Generate PDF statements for all customers</p>
            <a href="#" class="btn-export">
              <i class="fas fa-download"></i>
              Generate PDF
            </a>
          </div>

          <div class="export-card">
            <div class="export-icon">
              <i class="fas fa-chart-bar"></i>
            </div>
            <h4>Analytics Report</h4>
            <p>Export detailed analytics and performance metrics</p>
            <a href="#" class="btn-export">
              <i class="fas fa-download"></i>
              Download Report
            </a>
          </div>
        </div>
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
      const particleCount = 25;

      for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.classList.add('particle');

        const size = Math.random() * 80 + 10;
        const posX = Math.random() * 100;
        const posY = Math.random() * 100;

        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;
        particle.style.left = `${posX}%`;
        particle.style.top = `${posY}%`;

        const duration = Math.random() * 20 + 10;
        const delay = Math.random() * 5;

        particle.style.animationDuration = `${duration}s`;
        particle.style.animationDelay = `${delay}s`;

        particlesContainer.appendChild(particle);
      }
    }

    // Initialize Small Charts
    function initializeCharts() {
      // Small Pie Chart - Account Types
      const accountPieCtx = document.getElementById('accountPieChart').getContext('2d');
      new Chart(accountPieCtx, {
        type: 'pie',
        data: {
          labels: ['Savings', 'Current', 'Fixed'],
          datasets: [{
            data: [45, 35, 20],
            backgroundColor: ['#4cc9f0', '#f72585', '#7209b7'],
            borderWidth: 0
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom',
              labels: {
                color: 'rgba(255, 255, 255, 0.8)',
                padding: 10,
                font: {
                  size: 10
                }
              }
            }
          }
        }
      });

      // Small Stacked Bar Chart - Transaction Types
      const transactionStackCtx = document.getElementById('transactionStackChart').getContext('2d');
      new Chart(transactionStackCtx, {
        type: 'bar',
        data: {
          labels: ['Deposit', 'Withdraw', 'Transfer'],
          datasets: [{
            label: 'Count',
            data: [65, 45, 30],
            backgroundColor: ['#4cc9f0', '#f72585', '#7209b7'],
            borderWidth: 0
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            }
          },
          scales: {
            x: {
              grid: {
                display: false
              },
              ticks: {
                color: 'rgba(255, 255, 255, 0.7)',
                font: {
                  size: 10
                }
              }
            },
            y: {
              grid: {
                color: 'rgba(255, 255, 255, 0.1)'
              },
              ticks: {
                color: 'rgba(255, 255, 255, 0.7)',
                font: {
                  size: 9
                }
              }
            }
          }
        }
      });

      // Small Line Chart - Growth
      const growthLineCtx = document.getElementById('growthLineChart').getContext('2d');
      new Chart(growthLineCtx, {
        type: 'line',
        data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
          datasets: [{
            label: 'Growth %',
            data: [12, 19, 15, 22, 18, 25],
            borderColor: '#4cc9f0',
            backgroundColor: 'rgba(76, 201, 240, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            }
          },
          scales: {
            x: {
              grid: {
                color: 'rgba(255, 255, 255, 0.1)'
              },
              ticks: {
                color: 'rgba(255, 255, 255, 0.7)',
                font: {
                  size: 9
                }
              }
            },
            y: {
              grid: {
                color: 'rgba(255, 255, 255, 0.1)'
              },
              ticks: {
                color: 'rgba(255, 255, 255, 0.7)',
                font: {
                  size: 9
                }
              }
            }
          }
        }
      });

      // Small Doughnut Chart - Loan Status
      const loanDoughnutCtx = document.getElementById('loanDoughnutChart').getContext('2d');
      new Chart(loanDoughnutCtx, {
        type: 'doughnut',
        data: {
          labels: ['Approved', 'Pending', 'Rejected'],
          datasets: [{
            data: [60, 25, 15],
            backgroundColor: ['#4cc9f0', '#f48c06', '#e74c3c'],
            borderWidth: 0
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom',
              labels: {
                color: 'rgba(255, 255, 255, 0.8)',
                padding: 8,
                font: {
                  size: 9
                }
              }
            }
          }
        }
      });
    }

    // Initialize on load
    document.addEventListener('DOMContentLoaded', function() {
      createParticles();
      initializeCharts();

      // Add hover effect for cards
      document.querySelectorAll('.glass-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
          this.style.transform = 'translateY(-8px)';
          this.style.boxShadow = '0 15px 40px rgba(0, 0, 0, 0.4)';
        });

        card.addEventListener('mouseleave', function() {
          this.style.transform = 'translateY(0)';
          this.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.3)';
        });
      });

      // Add export button animations
      document.querySelectorAll('.btn-export').forEach(btn => {
        btn.addEventListener('click', function(e) {
          if (this.getAttribute('href') === '#') {
            e.preventDefault();
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';

            setTimeout(() => {
              this.innerHTML = originalText;
            }, 1500);
          }
        });
      });

      // Animate stat counters
      document.querySelectorAll('.stat-value').forEach(stat => {
        const target = parseInt(stat.textContent.replace(/[^0-9]/g, ''));
        if (!isNaN(target)) {
          let current = 0;
          const increment = target / 40;
          const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
              current = target;
              clearInterval(timer);
            }
            if (stat.classList.contains('currency')) {
              stat.textContent = '$' + Math.floor(current).toLocaleString();
            } else {
              stat.textContent = Math.floor(current).toLocaleString();
            }
          }, 20);
        }
      });
    });
  </script>
</body>

</html>
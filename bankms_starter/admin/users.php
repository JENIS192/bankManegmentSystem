<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SESSION['user']['role'] !== 'admin') {
  die('Admins only');
}

if (isset($_GET['action']) && $_GET['action'] === 'delete') {
  $id = intval($_GET['id']);
  if ($id === (int)$_SESSION['user']['id']) die('Cannot delete yourself');
  $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
  header("Location: users.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['create'])) {
    $stmt = $pdo->prepare("INSERT INTO users (username,password_hash,role) VALUES (?,?,?)");
    $stmt->execute([$_POST['username'], password_hash($_POST['password'], PASSWORD_DEFAULT), $_POST['role']]);
  } elseif (isset($_POST['change_pw'])) {
    $stmt = $pdo->prepare("UPDATE users SET password_hash=? WHERE id=?");
    $stmt->execute([password_hash($_POST['new_password'], PASSWORD_DEFAULT), intval($_POST['user_id'])]);
  }
  header("Location: users.php");
  exit;
}

$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Management | Premium Banking</title>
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
      font-size: 32px;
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
      margin: 0 auto 12px;
      font-size: 20px;
    }

    .stat-icon.total {
      background: linear-gradient(135deg, #4cc9f0, #4361ee);
    }

    .stat-icon.admin {
      background: linear-gradient(135deg, #f72585, #b5179e);
    }

    .stat-icon.staff {
      background: linear-gradient(135deg, #f48c06, #dc2f02);
    }

    .stat-card h3 {
      font-size: 14px;
      color: rgba(255, 255, 255, 0.7);
      margin-bottom: 8px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .stat-card .value {
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 5px;
    }

    /* Forms Grid */
    .forms-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
      gap: 25px;
      margin-bottom: 30px;
    }

    .form-section {
      background: rgba(255, 255, 255, 0.05);
      border-radius: 15px;
      padding: 25px;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .form-header {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .form-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      background: linear-gradient(135deg, #4cc9f0, #4361ee);
    }

    .form-header h3 {
      font-size: 18px;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.9);
    }

    /* Form Styles */
    .form-group {
      margin-bottom: 20px;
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
      letter-spacing: 0.5px;
    }

    .form-input,
    .form-select {
      width: 100%;
      padding: 12px 16px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 10px;
      color: #fff;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    .form-input:focus,
    .form-select:focus {
      outline: none;
      border-color: #4cc9f0;
      box-shadow: 0 0 0 2px rgba(76, 201, 240, 0.2);
      background: rgba(255, 255, 255, 0.08);
    }

    .form-input::placeholder {
      color: rgba(255, 255, 255, 0.4);
    }

    .form-select option {
      background: #1a1a2e;
      color: #fff;
    }

    /* Submit Button */
    .submit-btn {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #4cc9f0, #4361ee);
      border: none;
      border-radius: 10px;
      color: white;
      font-weight: 600;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      margin-top: 10px;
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

    /* Users Table */
    .users-section {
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
      padding: 16px 12px;
      text-align: left;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.8);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    td {
      padding: 16px 12px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    tr {
      transition: all 0.3s ease;
      opacity: 0;
      transform: translateX(20px);
      animation: slideInRight 0.5s forwards;
    }

    tr:hover {
      background: rgba(255, 255, 255, 0.05);
      transform: scale(1.01);
    }

    /* Role Badges */
    .role-badge {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 20px;
      font-weight: 600;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .role-admin {
      background: rgba(76, 201, 240, 0.2);
      color: #4cc9f0;
      border: 1px solid rgba(76, 201, 240, 0.3);
    }

    .role-staff {
      background: rgba(40, 167, 69, 0.2);
      color: #28a745;
      border: 1px solid rgba(40, 167, 69, 0.3);
    }

    /* Action Buttons */
    .action-cell {
      display: flex;
      gap: 8px;
    }

    .btn-action {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 12px;
      border-radius: 6px;
      font-weight: 600;
      text-decoration: none;
      font-size: 12px;
      transition: all 0.3s ease;
    }

    .btn-delete {
      background: rgba(220, 53, 69, 0.2);
      color: #dc3545;
      border: 1px solid rgba(220, 53, 69, 0.3);
    }

    .btn-delete:hover {
      background: rgba(220, 53, 69, 0.3);
      transform: translateY(-2px);
    }

    /* Current User Highlight */
    .current-user {
      background: rgba(76, 201, 240, 0.1) !important;
      position: relative;
    }

    .current-user::before {
      content: 'Current User';
      position: absolute;
      top: 8px;
      right: 8px;
      background: #4cc9f0;
      color: white;
      padding: 2px 8px;
      border-radius: 10px;
      font-size: 10px;
      font-weight: 600;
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

    /* Responsive Design */
    @media (max-width: 1024px) {
      .forms-grid {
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
        gap: 15px;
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
          <h2>User Management</h2>
          <p>Manage system users and their permissions</p>
        </div>
      </div>

      <!-- Stats Grid -->
      <div class="stats-grid">
        <div class="stat-card delay-1">
          <div class="stat-icon total">
            <i class="fas fa-users"></i>
          </div>
          <h3>Total Users</h3>
          <div class="value"><?php echo count($users); ?></div>
        </div>
        <div class="stat-card delay-2">
          <div class="stat-icon admin">
            <i class="fas fa-user-shield"></i>
          </div>
          <h3>Administrators</h3>
          <div class="value">
            <?php
            $adminCount = 0;
            foreach ($users as $u) {
              if ($u['role'] === 'admin') $adminCount++;
            }
            echo $adminCount;
            ?>
          </div>
        </div>
        <div class="stat-card delay-3">
          <div class="stat-icon staff">
            <i class="fas fa-user-tie"></i>
          </div>
          <h3>Staff Members</h3>
          <div class="value">
            <?php
            $staffCount = 0;
            foreach ($users as $u) {
              if ($u['role'] === 'staff') $staffCount++;
            }
            echo $staffCount;
            ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Forms Grid -->
    <div class="glass-card delay-2">
      <div class="forms-grid">
        <!-- Create User Form -->
        <div class="form-section">
          <div class="form-header">
            <div class="form-icon">
              <i class="fas fa-user-plus"></i>
            </div>
            <h3>Create New User</h3>
          </div>
          <form method="post" id="createUserForm">
            <input type="hidden" name="create" value="1">
            <div class="form-group delay-1">
              <label class="form-label">Username</label>
              <input class="form-input" name="username" placeholder="Enter username" required>
            </div>
            <div class="form-group delay-2">
              <label class="form-label">Password</label>
              <input class="form-input" name="password" type="password" placeholder="Enter password"
                required>
            </div>
            <div class="form-group delay-3">
              <label class="form-label">Role</label>
              <select class="form-select" name="role">
                <option value="admin">Administrator</option>
                <option value="staff">Staff</option>
              </select>
            </div>
            <button type="submit" class="submit-btn">
              <i class="fas fa-plus-circle"></i>
              Create User
            </button>
          </form>
        </div>

        <!-- Change Password Form -->
        <div class="form-section">
          <div class="form-header">
            <div class="form-icon">
              <i class="fas fa-key"></i>
            </div>
            <h3>Change Password</h3>
          </div>
          <form method="post" id="changePasswordForm">
            <input type="hidden" name="change_pw" value="1">
            <div class="form-group delay-1">
              <label class="form-label">Select User</label>
              <select class="form-select" name="user_id">
                <?php foreach ($users as $u): ?>
                  <option value="<?php echo $u['id']; ?>"><?php echo htmlspecialchars($u['username']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group delay-2">
              <label class="form-label">New Password</label>
              <input class="form-input" name="new_password" type="password"
                placeholder="Enter new password" required>
            </div>
            <button type="submit" class="submit-btn">
              <i class="fas fa-sync-alt"></i>
              Update Password
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- Users Table -->
    <div class="glass-card delay-3">
      <div class="users-section">
        <div class="section-header">
          <h3>All Users</h3>
        </div>
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Role</th>
                <th>Created</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $index => $u): ?>
                <tr style="animation-delay: <?php echo $index * 0.1; ?>s"
                  class="<?php echo $u['id'] === (int)$_SESSION['user']['id'] ? 'current-user' : ''; ?>">
                  <td>#<?php echo $u['id']; ?></td>
                  <td><?php echo htmlspecialchars($u['username']); ?></td>
                  <td>
                    <span class="role-badge role-<?php echo $u['role']; ?>">
                      <?php echo ucfirst($u['role']); ?>
                    </span>
                  </td>
                  <td><?php echo date('M j, Y', strtotime($u['created_at'])); ?></td>
                  <td class="action-cell">
                    <?php if ($u['id'] !== (int)$_SESSION['user']['id']): ?>
                      <a class="btn-action btn-delete"
                        href="users.php?action=delete&id=<?php echo $u['id']; ?>"
                        data-confirm="Delete this user?">
                        <i class="fas fa-trash"></i>
                        Delete
                      </a>
                    <?php else: ?>
                      <span style="color: rgba(255,255,255,0.5); font-size: 12px;">Current User</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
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

      // Add confirmation for delete actions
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

      // Add form submission animations
      document.getElementById('createUserForm').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('.submit-btn');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating User...';
        submitBtn.disabled = true;
      });

      document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('.submit-btn');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating Password...';
        submitBtn.disabled = true;
      });

      // Add animation to table rows
      document.querySelectorAll('tbody tr').forEach((row, index) => {
        row.style.animationDelay = `${0.1 * index}s`;
      });

      // Add ripple effect to buttons
      document.querySelectorAll('.submit-btn, .btn-action').forEach(btn => {
        btn.addEventListener('click', function(e) {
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
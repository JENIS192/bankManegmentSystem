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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $stmt = $pdo->prepare("UPDATE customers SET name=?,email=?,phone=?,address=?,kyc_status=? WHERE id=?");
  $stmt->execute([$_POST['name'], $_POST['email'], $_POST['phone'], $_POST['address'], $_POST['kyc_status'], $id]);
  header("Location: list.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Customer | GlobalTrust Bank</title>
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
        url('https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') center/cover no-repeat;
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
      max-width: 700px;
      margin: 40px auto;
      padding: 0 40px;
    }

    /* Form container */
    .form-container {
      background: rgba(0, 20, 40, 0.6);
      backdrop-filter: blur(15px);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(0, 234, 255, 0.2);
      position: relative;
      overflow: hidden;
    }

    .form-container::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(0, 234, 255, 0.1), transparent);
      transition: left 0.7s ease;
    }

    .form-container:hover::before {
      left: 100%;
    }

    /* Page header */
    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      padding-bottom: 20px;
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

    /* Form styling */
    .form-group {
      margin-bottom: 25px;
      position: relative;
      transition: transform 0.3s ease;
    }

    .form-label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #a8faff;
      text-shadow: 0 0 5px rgba(0, 234, 255, 0.5);
      transition: all 0.3s ease;
    }

    .form-input,
    .form-select,
    .form-textarea {
      width: 100%;
      padding: 15px 20px;
      background: rgba(0, 10, 20, 0.7);
      border: 1px solid rgba(0, 234, 255, 0.3);
      border-radius: 10px;
      color: #fff;
      font-size: 16px;
      transition: all 0.3s ease;
      box-shadow: 0 0 10px rgba(0, 234, 255, 0.1);
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
      outline: none;
      border-color: #00eaff;
      box-shadow: 0 0 15px #00eaff;
      transform: translateY(-2px);
    }

    .form-textarea {
      min-height: 120px;
      resize: vertical;
    }

    /* Submit button */
    .submit-button {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 15px 30px;
      background: linear-gradient(135deg, #00eaff, #0088cc);
      color: white;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-weight: 600;
      font-size: 16px;
      transition: all 0.3s ease;
      box-shadow: 0 0 15px rgba(0, 234, 255, 0.5);
      position: relative;
      overflow: hidden;
      z-index: 1;
    }

    .submit-button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s ease;
      z-index: -1;
    }

    .submit-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 0 25px #00eaff, 0 0 40px #0088cc;
    }

    .submit-button:hover::before {
      left: 100%;
    }

    /* Form actions */
    .form-actions {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 30px;
      padding-top: 20px;
      border-top: 1px solid rgba(0, 234, 255, 0.2);
    }

    .form-note {
      font-size: 14px;
      color: #a8faff;
    }

    /* Animation for form elements */
    @keyframes formElementEntrance {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .form-group {
      animation: formElementEntrance 0.6s ease forwards;
      opacity: 0;
    }

    .form-group:nth-child(1) {
      animation-delay: 0.1s;
    }

    .form-group:nth-child(2) {
      animation-delay: 0.2s;
    }

    .form-group:nth-child(3) {
      animation-delay: 0.3s;
    }

    .form-group:nth-child(4) {
      animation-delay: 0.4s;
    }

    .form-group:nth-child(5) {
      animation-delay: 0.5s;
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

      .form-container {
        padding: 25px;
      }

      .page-header {
        flex-direction: column;
        gap: 20px;
        align-items: flex-start;
      }

      .form-actions {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
      }
    }

    /* Input validation styling */
    .form-input:invalid:not(:focus):not(:placeholder-shown) {
      border-color: #e74c3c;
      box-shadow: 0 0 10px rgba(231, 76, 60, 0.5);
    }

    .form-input:valid:not(:focus):not(:placeholder-shown) {
      border-color: #27ae60;
      box-shadow: 0 0 10px rgba(39, 174, 96, 0.5);
    }

    /* Custom select arrow */
    .form-select {
      appearance: none;
      background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2300eaff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right 15px center;
      background-size: 16px;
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

    /* Character counter styles */
    .char-counter {
      text-align: right;
      margin-top: 5px;
      font-size: 12px;
      color: #a8faff;
    }

    /* Success message */
    .success-message {
      background: linear-gradient(135deg, #27ae60, #2ecc71);
      color: white;
      padding: 15px 20px;
      border-radius: 10px;
      margin-bottom: 20px;
      text-align: center;
      box-shadow: 0 0 15px rgba(39, 174, 96, 0.5);
      display: none;
    }

    /* Customer info badge */
    .customer-badge {
      background: rgba(0, 234, 255, 0.1);
      border: 1px solid rgba(0, 234, 255, 0.3);
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 25px;
      text-align: center;
    }

    .customer-id {
      font-size: 18px;
      font-weight: bold;
      color: #00eaff;
      text-shadow: 0 0 10px #00eaff;
    }

    .customer-since {
      font-size: 14px;
      color: #a8faff;
      margin-top: 5px;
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
    <div class="form-container">
      <div class="page-header">
        <h2 class="page-title">Edit Customer</h2>
        <a class="back-button" href="list.php">
          <i class="fas fa-arrow-left"></i> Back to List
        </a>
      </div>

      <!-- Customer Info Badge -->
      <div class="customer-badge">
        <div class="customer-id">Customer ID: <?php echo $c['id']; ?></div>
        <div class="customer-since">Editing customer details</div>
      </div>

      <!-- Success Message (hidden by default) -->
      <div class="success-message" id="successMessage">
        <i class="fas fa-check-circle"></i> Customer updated successfully! Redirecting...
      </div>

      <form method="post" id="customerForm">
        <div class="form-group">
          <label class="form-label" for="name">Full Name *</label>
          <input type="text" id="name" name="name" class="form-input" required
            value="<?php echo htmlspecialchars($c['name']); ?>" placeholder="Enter customer's full name">
        </div>

        <div class="form-group">
          <label class="form-label" for="email">Email Address</label>
          <input type="email" id="email" name="email" class="form-input"
            value="<?php echo htmlspecialchars($c['email']); ?>"
            placeholder="Enter customer's email address">
        </div>

        <div class="form-group">
          <label class="form-label" for="phone">Phone Number</label>
          <input type="text" id="phone" name="phone" class="form-input"
            value="<?php echo htmlspecialchars($c['phone']); ?>"
            placeholder="Enter customer's phone number">
        </div>

        <div class="form-group">
          <label class="form-label" for="address">Address</label>
          <textarea id="address" name="address" class="form-textarea"
            placeholder="Enter customer's full address"><?php echo htmlspecialchars($c['address']); ?></textarea>
        </div>

        <div class="form-group">
          <label class="form-label" for="kyc_status">KYC Status</label>
          <select id="kyc_status" name="kyc_status" class="form-select">
            <?php foreach (['pending', 'verified', 'rejected'] as $s): ?>
              <option value="<?php echo $s; ?>" <?php if ($c['kyc_status'] === $s) echo 'selected'; ?>>
                <?php echo ucfirst($s); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-actions">
          <button type="submit" class="submit-button">
            <i class="fas fa-save"></i> Update Customer
          </button>
          <span class="form-note">* Required fields</span>
        </div>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <div class="dashboard-footer">
    <p>GlobalTrust Bank Management System &copy; 2025 | Secure • Reliable • Innovative</p>
  </div>

  <script>
    // Add interactive animations
    document.addEventListener('DOMContentLoaded', function() {
      // Add ripple effect to buttons
      const buttons = document.querySelectorAll('.submit-button, .back-button');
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

      // Form validation with visual feedback
      const form = document.getElementById('customerForm');
      const inputs = form.querySelectorAll('input, select, textarea');

      inputs.forEach(input => {
        // Add animation on focus
        input.addEventListener('focus', function() {
          this.parentElement.style.transform = 'scale(1.02)';
        });

        input.addEventListener('blur', function() {
          this.parentElement.style.transform = 'scale(1)';

          // Validate required fields
          if (this.hasAttribute('required') && !this.value.trim()) {
            this.style.borderColor = '#e74c3c';
            this.style.boxShadow = '0 0 10px rgba(231, 76, 60, 0.5)';
          } else if (this.type === 'email' && this.value && !this.validity.valid) {
            this.style.borderColor = '#e74c3c';
            this.style.boxShadow = '0 0 10px rgba(231, 76, 60, 0.5)';
          } else {
            this.style.borderColor = 'rgba(0, 234, 255, 0.3)';
            this.style.boxShadow = '0 0 10px rgba(0, 234, 255, 0.1)';
          }
        });
      });

      // Add character counter for textarea
      const textarea = document.getElementById('address');
      const charCounter = document.createElement('div');
      charCounter.className = 'char-counter';
      charCounter.style.textAlign = 'right';
      charCounter.style.marginTop = '5px';
      charCounter.style.fontSize = '12px';
      charCounter.style.color = '#a8faff';
      textarea.parentNode.appendChild(charCounter);

      // Initialize character counter with current value
      const initialCount = textarea.value.length;
      charCounter.textContent = `${initialCount} characters`;
      if (initialCount > 200) {
        charCounter.style.color = '#e74c3c';
      } else if (initialCount > 100) {
        charCounter.style.color = '#f39c12';
      }

      textarea.addEventListener('input', function() {
        const count = this.value.length;
        charCounter.textContent = `${count} characters`;

        if (count > 200) {
          charCounter.style.color = '#e74c3c';
        } else if (count > 100) {
          charCounter.style.color = '#f39c12';
        } else {
          charCounter.style.color = '#a8faff';
        }
      });

      // Add form submission animation
      form.addEventListener('submit', function(e) {
        // Validate required fields first
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
          if (!field.value.trim()) {
            isValid = false;
            field.style.borderColor = '#e74c3c';
            field.style.boxShadow = '0 0 10px rgba(231, 76, 60, 0.5)';
          }
        });

        if (!isValid) {
          e.preventDefault();
          // Add shake animation to invalid fields
          requiredFields.forEach(field => {
            if (!field.value.trim()) {
              field.style.animation = 'shake 0.5s';
              setTimeout(() => {
                field.style.animation = '';
              }, 500);
            }
          });
          return;
        }

        // Show loading state
        const button = this.querySelector('.submit-button');
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating Customer...';
        button.disabled = true;

        // Allow form to submit normally - the PHP will process it
        // We'll just show a success message briefly before redirect
        setTimeout(() => {
          button.innerHTML = '<i class="fas fa-check"></i> Customer Updated!';
          button.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';

          // Show success message
          const successMessage = document.getElementById('successMessage');
          successMessage.style.display = 'block';

          // The form will submit and PHP will process the update
          // We're just enhancing the UX with visual feedback
        }, 1000);
      });

      // Add shake animation for invalid fields
      const style = document.createElement('style');
      style.textContent = `
                @keyframes shake {
                    0%, 100% { transform: translateX(0); }
                    25% { transform: translateX(-5px); }
                    75% { transform: translateX(5px); }
                }
            `;
      document.head.appendChild(style);

      // Add typing animation to form labels
      const labels = document.querySelectorAll('.form-label');
      labels.forEach((label, index) => {
        const originalText = label.textContent;
        label.textContent = '';

        setTimeout(() => {
          let i = 0;

          function typeLabel() {
            if (i < originalText.length) {
              label.textContent += originalText.charAt(i);
              i++;
              setTimeout(typeLabel, 50);
            }
          }
          typeLabel();
        }, 300 + (index * 100));
      });
    });
  </script>
</body>

</html>
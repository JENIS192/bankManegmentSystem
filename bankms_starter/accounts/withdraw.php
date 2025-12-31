<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';
$id = intval($_GET['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $amount = max(0, floatval($_POST['amount']));
  $bal = $pdo->prepare("SELECT balance FROM accounts WHERE id=?");
  $bal->execute([$id]);
  $balance = (float)($bal->fetch()['balance'] ?? 0);
  if ($amount > $balance) {
    die("Insufficient funds");
  }
  $pdo->beginTransaction();
  $pdo->prepare("UPDATE accounts SET balance = balance - ? WHERE id=?")->execute([$amount, $id]);
  $pdo->prepare("INSERT INTO transactions (account_id,type,amount,note) VALUES (?,?,?,?)")->execute([$id, 'withdraw', $amount, $_POST['note'] ?? 'Withdraw']);
  $pdo->commit();
  header("Location: view.php?id=" . $id);
  exit;
}
$a = $pdo->prepare("SELECT * FROM accounts WHERE id=?");
$a->execute([$id]);
$a = $a->fetch();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Withdraw Funds | GlobalTrust Bank</title>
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
            url('https://images.unsplash.com/photo-1565514158740-064f2c4bd3ea?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') center/cover no-repeat;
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
        background: rgba(230, 126, 34, 0.1);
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
        border-bottom: 1px solid rgba(230, 126, 34, 0.3);
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.5);
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .logo i {
        font-size: 32px;
        color: #e67e22;
        text-shadow: 0 0 15px #e67e22;
    }

    .logo h1 {
        font-size: 28px;
        font-weight: 600;
        background: linear-gradient(90deg, #e67e22, #d35400);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        text-shadow: 0 0 10px rgba(230, 126, 34, 0.5);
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
        background: linear-gradient(135deg, #e67e22, #d35400);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        box-shadow: 0 0 15px #e67e22;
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
        border: 1px solid rgba(230, 126, 34, 0.2);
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
        background: linear-gradient(90deg, transparent, rgba(230, 126, 34, 0.1), transparent);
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
        border-bottom: 1px solid rgba(230, 126, 34, 0.2);
    }

    .page-title {
        font-size: 32px;
        color: #e67e22;
        text-shadow: 0 0 15px #e67e22;
        position: relative;
    }

    .page-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 100px;
        height: 3px;
        background: #e67e22;
        box-shadow: 0 0 10px #e67e22;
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
        border: 1px solid rgba(230, 126, 34, 0.3);
        position: relative;
        overflow: hidden;
    }

    .back-button:hover {
        background: rgba(230, 126, 34, 0.1);
        box-shadow: 0 0 15px rgba(230, 126, 34, 0.5);
        transform: translateX(-5px);
    }

    /* Account info styling */
    .account-info {
        background: rgba(230, 126, 34, 0.1);
        border: 1px solid rgba(230, 126, 34, 0.3);
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .account-info::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(230, 126, 34, 0.05), transparent);
        transition: left 0.7s ease;
    }

    .account-info:hover::before {
        left: 100%;
    }

    .account-number {
        font-size: 18px;
        font-weight: 600;
        color: #e67e22;
        text-shadow: 0 0 10px #e67e22;
        margin-bottom: 10px;
    }

    .balance-display {
        font-size: 24px;
        font-weight: bold;
        color: #a8faff;
        text-shadow: 0 0 8px #a8faff;
    }

    .balance-label {
        font-size: 14px;
        color: #ccaa88;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Warning message */
    .warning-message {
        background: rgba(231, 76, 60, 0.1);
        border: 1px solid rgba(231, 76, 60, 0.3);
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .warning-icon {
        color: #e74c3c;
        font-size: 20px;
        text-shadow: 0 0 10px #e74c3c;
    }

    .warning-text {
        color: #ffaaaa;
        font-size: 14px;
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
        text-shadow: 0 0 5px rgba(230, 126, 34, 0.5);
        transition: all 0.3s ease;
    }

    .form-input {
        width: 100%;
        padding: 15px 20px;
        background: rgba(0, 10, 20, 0.7);
        border: 1px solid rgba(230, 126, 34, 0.3);
        border-radius: 10px;
        color: #fff;
        font-size: 16px;
        transition: all 0.3s ease;
        box-shadow: 0 0 10px rgba(230, 126, 34, 0.1);
    }

    .form-input:focus {
        outline: none;
        border-color: #e67e22;
        box-shadow: 0 0 15px #e67e22;
        transform: translateY(-2px);
    }

    /* Amount visualization */
    .amount-visual {
        height: 8px;
        background: rgba(230, 126, 34, 0.2);
        border-radius: 4px;
        margin-top: 10px;
        overflow: hidden;
        position: relative;
    }

    .amount-fill {
        height: 100%;
        background: linear-gradient(90deg, #e67e22, #d35400);
        border-radius: 4px;
        transition: width 0.5s ease;
        box-shadow: 0 0 10px #e67e22;
    }

    .amount-labels {
        display: flex;
        justify-content: space-between;
        margin-top: 5px;
        font-size: 12px;
        color: #a8faff;
    }

    /* Quick amount buttons */
    .quick-amounts {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
        gap: 10px;
        margin-bottom: 20px;
    }

    .amount-btn {
        background: rgba(230, 126, 34, 0.1);
        border: 1px solid rgba(230, 126, 34, 0.3);
        border-radius: 8px;
        padding: 10px;
        color: #a8faff;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        font-weight: 500;
    }

    .amount-btn:hover {
        background: rgba(230, 126, 34, 0.2);
        border-color: #e67e22;
        box-shadow: 0 0 10px rgba(230, 126, 34, 0.5);
        transform: translateY(-2px);
    }

    /* Submit button */
    .submit-button {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 15px 30px;
        background: linear-gradient(135deg, #e67e22, #d35400);
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        font-size: 16px;
        transition: all 0.3s ease;
        box-shadow: 0 0 15px rgba(230, 126, 34, 0.5);
        position: relative;
        overflow: hidden;
        z-index: 1;
        width: 100%;
        justify-content: center;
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
        box-shadow: 0 0 25px #e67e22, 0 0 40px #d35400;
    }

    .submit-button:hover::before {
        left: 100%;
    }

    /* Form actions */
    .form-actions {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid rgba(230, 126, 34, 0.2);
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

    /* Footer styling */
    .dashboard-footer {
        text-align: center;
        padding: 30px;
        margin-top: 50px;
        border-top: 1px solid rgba(230, 126, 34, 0.2);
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

        .quick-amounts {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* Input validation styling */
    .form-input:invalid:not(:focus):not(:placeholder-shown) {
        border-color: #e74c3c;
        box-shadow: 0 0 10px rgba(231, 76, 60, 0.5);
    }

    .form-input:valid:not(:focus):not(:placeholder-shown) {
        border-color: #e67e22;
        box-shadow: 0 0 10px rgba(230, 126, 34, 0.5);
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

    /* Money animation */
    @keyframes moneyRise {
        0% {
            transform: translateY(100px) rotate(0deg);
            opacity: 1;
        }

        100% {
            transform: translateY(-100vh) rotate(360deg);
            opacity: 0;
        }
    }

    .money-particle {
        position: fixed;
        font-size: 20px;
        color: #e67e22;
        text-shadow: 0 0 10px #e67e22;
        z-index: 1000;
        pointer-events: none;
        animation: moneyRise 3s linear forwards;
    }

    /* Insufficient funds warning */
    .insufficient-funds {
        background: rgba(231, 76, 60, 0.2);
        border: 1px solid #e74c3c;
        color: #ffaaaa;
        padding: 10px 15px;
        border-radius: 8px;
        margin-top: 10px;
        font-size: 14px;
        display: none;
        animation: shake 0.5s ease-in-out;
    }

    @keyframes shake {

        0%,
        100% {
            transform: translateX(0);
        }

        25% {
            transform: translateX(-5px);
        }

        75% {
            transform: translateX(5px);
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
        <div class="form-container">
            <div class="page-header">
                <h2 class="page-title">Withdraw Funds</h2>
                <a class="back-button" href="../accounts/view.php">
                    <i class="fas fa-arrow-left"></i> Back to Accounts
                </a>
            </div>

            <!-- Success Message (hidden by default) -->
            <div class="success-message" id="successMessage">
                <i class="fas fa-check-circle"></i> Withdrawal successful! Redirecting...
            </div>

            <!-- Account Information -->
            <div class="account-info">
                <div class="account-number">
                    <i class="fas fa-credit-card"></i> Account: <?php echo htmlspecialchars($a['account_number']); ?>
                </div>
                <div class="balance-display" id="balanceDisplay">
                    $<?php echo number_format($a['balance'], 2); ?>
                </div>
                <div class="balance-label">Available Balance</div>
            </div>

            <!-- Warning Message -->
            <div class="warning-message">
                <div class="warning-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="warning-text">
                    Funds will be immediately deducted from your account. This action cannot be reversed.
                </div>
            </div>

            <form method="post" id="withdrawForm">
                <div class="form-group">
                    <label class="form-label" for="amount">Withdrawal Amount *</label>

                    <!-- Quick amount buttons -->
                    <div class="quick-amounts">
                        <div class="amount-btn" data-amount="50">$50</div>
                        <div class="amount-btn" data-amount="100">$100</div>
                        <div class="amount-btn" data-amount="200">$200</div>
                        <div class="amount-btn" data-amount="500">$500</div>
                    </div>

                    <input type="number" id="amount" name="amount" class="form-input" step="0.01" min="0.01"
                        max="<?php echo $a['balance']; ?>" required placeholder="Enter withdrawal amount">

                    <!-- Insufficient funds warning -->
                    <div class="insufficient-funds" id="insufficientFunds">
                        <i class="fas fa-exclamation-circle"></i> Amount exceeds available balance
                    </div>

                    <!-- Amount visualization -->
                    <div class="amount-visual">
                        <div class="amount-fill" id="amountFill"></div>
                    </div>
                    <div class="amount-labels">
                        <span>$0</span>
                        <span>$<?php echo number_format($a['balance'] / 2, 0); ?></span>
                        <span>$<?php echo number_format($a['balance'], 0); ?></span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="note">Transaction Note</label>
                    <input type="text" id="note" name="note" class="form-input"
                        placeholder="Optional note for this withdrawal">
                </div>

                <div class="form-actions">
                    <button type="submit" class="submit-button" id="submitButton">
                        <i class="fas fa-money-bill-wave"></i> Process Withdrawal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <div class="dashboard-footer">
        <p>GlobalTrust Bank Management System &copy; 2023 | Secure • Reliable • Innovative</p>
    </div>

    <script>
    // Add interactive animations
    document.addEventListener('DOMContentLoaded', function() {
        const maxBalance = <?php echo $a['balance']; ?>;

        // Add ripple effect to buttons
        const buttons = document.querySelectorAll('.submit-button, .back-button, .amount-btn');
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

        // Quick amount buttons functionality
        const amountButtons = document.querySelectorAll('.amount-btn');
        const amountInput = document.getElementById('amount');
        const insufficientFunds = document.getElementById('insufficientFunds');

        amountButtons.forEach(button => {
            button.addEventListener('click', function() {
                const amount = parseFloat(this.getAttribute('data-amount'));
                if (amount <= maxBalance) {
                    amountInput.value = amount;
                    amountInput.dispatchEvent(new Event('input'));

                    // Add selection effect
                    amountButtons.forEach(btn => {
                        btn.style.background = 'rgba(230, 126, 34, 0.1)';
                        btn.style.borderColor = 'rgba(230, 126, 34, 0.3)';
                        btn.style.boxShadow = 'none';
                    });
                    this.style.background = 'rgba(230, 126, 34, 0.3)';
                    this.style.borderColor = '#e67e22';
                    this.style.boxShadow = '0 0 15px rgba(230, 126, 34, 0.7)';

                    insufficientFunds.style.display = 'none';
                } else {
                    // Show insufficient funds warning
                    insufficientFunds.style.display = 'block';
                    setTimeout(() => {
                        insufficientFunds.style.display = 'none';
                    }, 3000);
                }
            });
        });

        // Amount visualization and validation
        const amountFill = document.getElementById('amountFill');
        const submitButton = document.getElementById('submitButton');

        amountInput.addEventListener('input', function() {
            const value = parseFloat(this.value) || 0;
            let percentage = (value / maxBalance) * 100;

            if (percentage > 100) percentage = 100;
            if (percentage < 0) percentage = 0;

            amountFill.style.width = percentage + '%';

            // Change color based on amount and validation
            if (value > maxBalance) {
                amountFill.style.background = 'linear-gradient(90deg, #e74c3c, #c0392b)';
                this.style.borderColor = '#e74c3c';
                this.style.boxShadow = '0 0 10px rgba(231, 76, 60, 0.5)';
                submitButton.disabled = true;
                submitButton.style.background = 'linear-gradient(135deg, #95a5a6, #7f8c8d)';
                submitButton.style.cursor = 'not-allowed';
                insufficientFunds.style.display = 'block';
            } else {
                amountFill.style.background = 'linear-gradient(90deg, #e67e22, #d35400)';
                this.style.borderColor = 'rgba(230, 126, 34, 0.3)';
                this.style.boxShadow = '0 0 10px rgba(230, 126, 34, 0.1)';
                submitButton.disabled = false;
                submitButton.style.background = 'linear-gradient(135deg, #e67e22, #d35400)';
                submitButton.style.cursor = 'pointer';
                insufficientFunds.style.display = 'none';
            }

            // Reset quick amount buttons selection
            if (value === 0) {
                amountButtons.forEach(btn => {
                    btn.style.background = 'rgba(230, 126, 34, 0.1)';
                    btn.style.borderColor = 'rgba(230, 126, 34, 0.3)';
                    btn.style.boxShadow = 'none';
                });
            }
        });

        // Initialize amount visualization
        amountInput.dispatchEvent(new Event('input'));

        // Form validation with visual feedback
        const form = document.getElementById('withdrawForm');
        const inputs = form.querySelectorAll('input');

        inputs.forEach(input => {
            // Add animation on focus
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Money animation function
        function createMoneyAnimation() {
            for (let i = 0; i < 12; i++) {
                setTimeout(() => {
                    const money = document.createElement('div');
                    money.classList.add('money-particle');
                    money.innerHTML = '💸';
                    money.style.left = Math.random() * 100 + 'vw';
                    money.style.animationDelay = Math.random() * 2 + 's';
                    document.body.appendChild(money);

                    setTimeout(() => {
                        money.remove();
                    }, 3000);
                }, i * 100);
            }
        }

        // Add form submission animation
        form.addEventListener('submit', function(e) {
            // Validate amount first
            const amountValue = parseFloat(amountInput.value) || 0;
            if (amountValue > maxBalance) {
                e.preventDefault();
                amountInput.style.animation = 'shake 0.5s';
                setTimeout(() => {
                    amountInput.style.animation = '';
                }, 500);
                return;
            }

            // Validate required fields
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
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing Withdrawal...';
            button.disabled = true;

            // Create money animation
            createMoneyAnimation();

            // Allow form to submit normally - the PHP will process it
            // We'll just show a success message briefly before redirect
            setTimeout(() => {
                button.innerHTML = '<i class="fas fa-check"></i> Withdrawal Complete!';
                button.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';

                // Show success message
                const successMessage = document.getElementById('successMessage');
                successMessage.style.display = 'block';

                // The form will submit and PHP will process the withdrawal
                // We're just enhancing the UX with visual feedback
            }, 1500);
        });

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

        // Balance counter animation
        const balanceDisplay = document.getElementById('balanceDisplay');
        const currentBalance = <?php echo $a['balance']; ?>;

        function animateBalanceCounter(target) {
            let current = 0;
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    balanceDisplay.textContent = '$' + target.toLocaleString('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                    clearInterval(timer);
                } else {
                    balanceDisplay.textContent = '$' + Math.floor(current).toLocaleString('en-US');
                }
            }, 30);
        }

        // Animate balance on load
        setTimeout(() => {
            animateBalanceCounter(currentBalance);
        }, 1000);

        // Add warning pulse animation
        const warningMessage = document.querySelector('.warning-message');
        setInterval(() => {
            warningMessage.style.transform = 'scale(1.02)';
            setTimeout(() => {
                warningMessage.style.transform = 'scale(1)';
            }, 500);
        }, 3000);
    });
    </script>
</body>

</html>
<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';

$customers = $pdo->query("SELECT id, name FROM customers ORDER BY name")->fetchAll();
$customer_id = intval($_GET['customer_id'] ?? 0);

function genAccNo($pdo)
{
    $n = 'AC' . date('ymd') . rand(1000, 9999);
    $stmt = $pdo->prepare("SELECT id FROM accounts WHERE account_number=?");
    $stmt->execute([$n]);
    if ($stmt->fetch()) {
        return genAccNo($pdo);
    }
    return $n;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acc_no = genAccNo($pdo);
    $stmt = $pdo->prepare("INSERT INTO accounts (customer_id, account_number, type, balance) VALUES (?,?,?,?)");
    $stmt->execute([$_POST['customer_id'], $acc_no, $_POST['type'], floatval($_POST['initial_deposit'] ?? 0)]);
    $acc_id = $pdo->lastInsertId();
    if (!empty($_POST['initial_deposit'])) {
        $stmt = $pdo->prepare("INSERT INTO transactions (account_id,type,amount,note) VALUES (?,?,?,?)");
        $stmt->execute([$acc_id, 'deposit', floatval($_POST['initial_deposit']), 'Initial deposit']);
    }
    header("Location: list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open New Account | GlobalTrust Bank</title>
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
        .form-select {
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
        .form-select:focus {
            outline: none;
            border-color: #00eaff;
            box-shadow: 0 0 15px #00eaff;
            transform: translateY(-2px);
        }

        /* Account type cards */
        .account-types {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .account-type-card {
            background: rgba(0, 10, 20, 0.7);
            border: 2px solid rgba(0, 234, 255, 0.3);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .account-type-card:hover {
            transform: translateY(-5px);
            border-color: #00eaff;
            box-shadow: 0 0 20px rgba(0, 234, 255, 0.5);
        }

        .account-type-card.selected {
            border-color: #00eaff;
            background: rgba(0, 234, 255, 0.1);
            box-shadow: 0 0 25px rgba(0, 234, 255, 0.7);
        }

        .account-icon {
            font-size: 24px;
            color: #00eaff;
            margin-bottom: 10px;
            text-shadow: 0 0 10px #00eaff;
        }

        .account-name {
            font-weight: 600;
            color: #a8faff;
            margin-bottom: 5px;
        }

        .account-desc {
            font-size: 12px;
            color: #88ccdd;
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
            box-shadow: 0 0 25px #00eaff, 0 0 40px #0088cc;
        }

        .submit-button:hover::before {
            left: 100%;
        }

        /* Form actions */
        .form-actions {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(0, 234, 255, 0.2);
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

            .account-types {
                grid-template-columns: 1fr;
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

        /* Deposit amount visualization */
        .deposit-visual {
            height: 8px;
            background: rgba(0, 234, 255, 0.2);
            border-radius: 4px;
            margin-top: 10px;
            overflow: hidden;
            position: relative;
        }

        .deposit-fill {
            height: 100%;
            background: linear-gradient(90deg, #00eaff, #0088cc);
            border-radius: 4px;
            transition: width 0.5s ease;
            box-shadow: 0 0 10px #00eaff;
        }

        .deposit-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 5px;
            font-size: 12px;
            color: #a8faff;
        }

        /* Account preview */
        .account-preview {
            background: rgba(0, 234, 255, 0.1);
            border: 1px solid rgba(0, 234, 255, 0.3);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
            text-align: center;
            display: none;
        }

        .preview-title {
            color: #00eaff;
            font-weight: 600;
            margin-bottom: 10px;
            text-shadow: 0 0 10px #00eaff;
        }

        .preview-account-number {
            font-size: 18px;
            font-weight: bold;
            color: #a8faff;
            letter-spacing: 2px;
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
                <h2 class="page-title">Open New Account</h2>
                <a class="back-button" href="list.php">
                    <i class="fas fa-arrow-left"></i> Back to Accounts
                </a>
            </div>

            <!-- Success Message (hidden by default) -->
            <div class="success-message" id="successMessage">
                <i class="fas fa-check-circle"></i> Account created successfully! Redirecting...
            </div>

            <!-- Account Preview -->
            <div class="account-preview" id="accountPreview">
                <div class="preview-title">Generated Account Number</div>
                <div class="preview-account-number" id="previewAccountNumber">AC2401012345</div>
                <div style="font-size: 12px; color: #88ccdd; margin-top: 5px;">This number will be assigned upon
                    creation</div>
            </div>

            <form method="post" id="accountForm">
                <div class="form-group">
                    <label class="form-label" for="customer_id">Select Customer *</label>
                    <select id="customer_id" name="customer_id" class="form-select" required>
                        <option value="">-- Select Customer --</option>
                        <?php foreach ($customers as $c): ?>
                            <option value="<?php echo $c['id']; ?>" <?php if ($customer_id == $c['id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($c['name']); ?> (ID: <?php echo $c['id']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Account Type *</label>
                    <div class="account-types">
                        <div class="account-type-card" data-type="savings">
                            <div class="account-icon">
                                <i class="fas fa-piggy-bank"></i>
                            </div>
                            <div class="account-name">Savings</div>
                            <div class="account-desc">Earn interest, safe savings</div>
                        </div>
                        <div class="account-type-card" data-type="current">
                            <div class="account-icon">
                                <i class="fas fa-business-time"></i>
                            </div>
                            <div class="account-name">Current</div>
                            <div class="account-desc">Daily transactions, no interest</div>
                        </div>
                        <div class="account-type-card" data-type="fixed_deposit">
                            <div class="account-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="account-name">Fixed Deposit</div>
                            <div class="account-desc">Higher interest, fixed term</div>
                        </div>
                    </div>
                    <input type="hidden" id="type" name="type" value="savings" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="initial_deposit">Initial Deposit</label>
                    <input type="number" id="initial_deposit" name="initial_deposit" class="form-input" step="0.01"
                        min="0" value="0" placeholder="Enter initial deposit amount">

                    <!-- Deposit visualization -->
                    <div class="deposit-visual">
                        <div class="deposit-fill" id="depositFill"></div>
                    </div>
                    <div class="deposit-labels">
                        <span>$0</span>
                        <span>$500</span>
                        <span>$1,000</span>
                        <span>$5,000+</span>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="submit-button">
                        <i class="fas fa-plus-circle"></i> Create Account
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
            // Add ripple effect to buttons
            const buttons = document.querySelectorAll('.submit-button, .back-button, .account-type-card');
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

            // Account type selection
            const accountTypeCards = document.querySelectorAll('.account-type-card');
            const typeInput = document.getElementById('type');

            accountTypeCards.forEach(card => {
                card.addEventListener('click', function() {
                    // Remove selected class from all cards
                    accountTypeCards.forEach(c => c.classList.remove('selected'));

                    // Add selected class to clicked card
                    this.classList.add('selected');

                    // Update hidden input value
                    typeInput.value = this.getAttribute('data-type');

                    // Add animation
                    this.style.transform = 'scale(1.05)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 200);

                    // Show account preview
                    showAccountPreview();
                });
            });

            // Set default selection
            document.querySelector('.account-type-card[data-type="savings"]').classList.add('selected');

            // Deposit amount visualization
            const depositInput = document.getElementById('initial_deposit');
            const depositFill = document.getElementById('depositFill');

            depositInput.addEventListener('input', function() {
                const value = parseFloat(this.value) || 0;
                let percentage = (value / 5000) * 100;

                if (percentage > 100) percentage = 100;
                if (percentage < 0) percentage = 0;

                depositFill.style.width = percentage + '%';

                // Change color based on amount
                if (value >= 5000) {
                    depositFill.style.background = 'linear-gradient(90deg, #27ae60, #2ecc71)';
                } else if (value >= 1000) {
                    depositFill.style.background = 'linear-gradient(90deg, #00eaff, #0088cc)';
                } else if (value >= 500) {
                    depositFill.style.background = 'linear-gradient(90deg, #e67e22, #d35400)';
                } else {
                    depositFill.style.background = 'linear-gradient(90deg, #00eaff, #0088cc)';
                }

                // Show account preview
                showAccountPreview();
            });

            // Initialize deposit visualization
            depositInput.dispatchEvent(new Event('input'));

            // Customer selection handler
            const customerSelect = document.getElementById('customer_id');
            customerSelect.addEventListener('change', function() {
                if (this.value) {
                    this.style.borderColor = '#27ae60';
                    this.style.boxShadow = '0 0 15px rgba(39, 174, 96, 0.5)';
                    showAccountPreview();
                }
            });

            // Show account preview function
            function showAccountPreview() {
                const customerId = customerSelect.value;
                const accountType = typeInput.value;
                const depositAmount = depositInput.value;

                if (customerId && accountType) {
                    const preview = document.getElementById('accountPreview');
                    const previewNumber = document.getElementById('previewAccountNumber');

                    // Generate preview account number
                    const timestamp = new Date().getTime().toString().slice(-6);
                    const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
                    const previewAccNo = `AC${timestamp}${random}`;

                    previewNumber.textContent = previewAccNo;
                    preview.style.display = 'block';

                    // Add entrance animation
                    preview.style.animation = 'formElementEntrance 0.6s ease forwards';
                }
            }

            // Form validation with visual feedback
            const form = document.getElementById('accountForm');
            const inputs = form.querySelectorAll('input, select');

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
                    } else {
                        this.style.borderColor = 'rgba(0, 234, 255, 0.3)';
                        this.style.boxShadow = '0 0 10px rgba(0, 234, 255, 0.1)';
                    }
                });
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
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
                button.disabled = true;

                // Allow form to submit normally - the PHP will process it
                // We'll just show a success message briefly before redirect
                setTimeout(() => {
                    button.innerHTML = '<i class="fas fa-check"></i> Account Created!';
                    button.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';

                    // Show success message
                    const successMessage = document.getElementById('successMessage');
                    successMessage.style.display = 'block';

                    // The form will submit and PHP will process the creation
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

            // Initial account preview
            setTimeout(showAccountPreview, 1000);
        });
    </script>
</body>

</html>
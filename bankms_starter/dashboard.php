<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/auth.php';

$tot_customers = $pdo->query("SELECT COUNT(*) c FROM customers")->fetch()['c'] ?? 0;
$tot_accounts = $pdo->query("SELECT COUNT(*) c FROM accounts")->fetch()['c'] ?? 0;
$tot_loans = $pdo->query("SELECT COUNT(*) c FROM loans")->fetch()['c'] ?? 0;
$tot_txn = $pdo->query("SELECT COUNT(*) c FROM transactions")->fetch()['c'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Management Dashboard</title>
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
            url('https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2073&q=80') center/cover no-repeat;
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
        animation: float 15s infinite linear;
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

    /* Enhanced Header styling */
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

    /* Enhanced User Info Section */
    .user-info {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .user-details {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 5px;
    }

    .user-name {
        font-size: 16px;
        color: #a8faff;
        font-weight: 600;
    }

    .user-role {
        font-size: 12px;
        color: #66d9ff;
        opacity: 0.8;
    }

    .user-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00eaff, #0088cc);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 18px;
        box-shadow: 0 0 20px #00eaff;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .user-avatar:hover {
        transform: scale(1.1);
        box-shadow: 0 0 30px #00eaff, 0 0 50px #0088cc;
    }

    .user-avatar::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        transform: rotate(45deg);
        animation: avatarShine 3s ease-in-out infinite;
    }

    @keyframes avatarShine {

        0%,
        100% {
            transform: rotate(45deg) translateX(-100%);
        }

        50% {
            transform: rotate(45deg) translateX(100%);
        }
    }

    /* Enhanced Logout Button */
    .logout-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 24px;
        background: linear-gradient(135deg, #ff6b6b, #ff4757);
        color: white;
        text-decoration: none;
        border-radius: 12px;
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        text-shadow: 0 0 8px rgba(255, 107, 107, 0.8);
        box-shadow:
            0 5px 15px rgba(255, 107, 107, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
        font-weight: 600;
        position: relative;
        overflow: hidden;
        z-index: 1;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }

    .logout-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.6s ease;
        z-index: -1;
    }

    .logout-btn:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow:
            0 10px 25px rgba(255, 107, 107, 0.6),
            0 0 35px rgba(255, 107, 107, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.3);
    }

    .logout-btn:hover::before {
        left: 100%;
    }

    /* Dashboard container */
    .dashboard-container {
        padding: 40px;
        max-width: 1400px;
        margin: 0 auto;
    }

    .dashboard-title {
        font-size: 36px;
        margin-bottom: 40px;
        text-align: center;
        color: #00eaff;
        text-shadow: 0 0 15px #00eaff, 0 0 30px #0077aa;
        position: relative;
        display: inline-block;
        left: 50%;
        transform: translateX(-50%);
    }

    .dashboard-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 10%;
        width: 80%;
        height: 3px;
        background: linear-gradient(90deg, transparent, #00eaff, transparent);
        box-shadow: 0 0 10px #00eaff;
    }

    /* Grid layout */
    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 30px;
    }

    /* Card styling with glass effect */
    .card {
        background: rgba(0, 20, 40, 0.6);
        backdrop-filter: blur(15px);
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(0, 234, 255, 0.2);
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(0, 234, 255, 0.1), transparent);
        z-index: -1;
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .card:hover {
        transform: translateY(-15px) scale(1.03);
        box-shadow: 0 15px 30px rgba(0, 234, 255, 0.4);
        border: 1px solid rgba(0, 234, 255, 0.5);
    }

    .card:hover::before {
        opacity: 1;
    }

    .card h3 {
        font-size: 22px;
        margin-bottom: 20px;
        color: #00eaff;
        text-shadow: 0 0 8px #00eaff;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card h3 i {
        font-size: 24px;
    }

    .stat {
        font-size: 42px;
        font-weight: bold;
        margin-bottom: 20px;
        color: #a8faff;
        text-shadow: 0 0 10px #00eaff;
        position: relative;
        display: inline-block;
    }

    .stat::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 0;
        height: 3px;
        background: #00eaff;
        box-shadow: 0 0 8px #00eaff;
        transition: width 0.5s ease;
    }

    .card:hover .stat::after {
        width: 100%;
    }

    .btn-small {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        background: linear-gradient(135deg, #00eaff, #0088cc);
        color: white;
        text-decoration: none;
        border-radius: 10px;
        transition: all 0.3s ease;
        text-shadow: 0 0 5px #00eaff;
        box-shadow: 0 0 15px rgba(0, 234, 255, 0.5);
        font-weight: 500;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .btn-small::before {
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

    .btn-small:hover {
        transform: translateY(-3px);
        box-shadow: 0 0 25px #00eaff, 0 0 40px #0088cc;
    }

    .btn-small:hover::before {
        left: 100%;
    }

    .small {
        font-size: 14px;
        color: #ccefff;
        margin-bottom: 20px;
        line-height: 1.5;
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

    /* Animation for cards on load */
    @keyframes cardEntrance {
        from {
            opacity: 0;
            transform: translateY(50px) scale(0.9);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .card {
        animation: cardEntrance 0.6s ease forwards;
        opacity: 0;
    }

    .card:nth-child(1) {
        animation-delay: 0.1s;
    }

    .card:nth-child(2) {
        animation-delay: 0.2s;
    }

    .card:nth-child(3) {
        animation-delay: 0.3s;
    }

    .card:nth-child(4) {
        animation-delay: 0.4s;
    }

    .card:nth-child(5) {
        animation-delay: 0.5s;
    }

    .card:nth-child(6) {
        animation-delay: 0.6s;
    }

    /* User Dropdown Menu */
    .user-dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        margin-top: 10px;
        background: rgba(0, 20, 40, 0.9);
        backdrop-filter: blur(20px);
        border-radius: 15px;
        padding: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(0, 234, 255, 0.3);
        min-width: 200px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 1000;
    }

    .user-dropdown.active {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .user-dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 15px;
        color: #a8faff;
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .user-dropdown-item:hover {
        background: rgba(0, 234, 255, 0.1);
        color: #00eaff;
    }

    .user-dropdown-item.logout {
        color: #ff6b6b;
        border-top: 1px solid rgba(255, 107, 107, 0.3);
        margin-top: 10px;
        padding-top: 15px;
    }

    .user-dropdown-item.logout:hover {
        background: rgba(255, 107, 107, 0.1);
        color: #ff4757;
    }

    /* Logout Confirmation Modal */
    .logout-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(10px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .logout-modal.active {
        opacity: 1;
        visibility: visible;
    }

    .modal-content {
        background: rgba(0, 20, 40, 0.9);
        backdrop-filter: blur(25px);
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
        border: 1px solid rgba(255, 107, 107, 0.3);
        max-width: 400px;
        width: 90%;
        text-align: center;
        transform: scale(0.9);
        transition: transform 0.3s ease;
    }

    .logout-modal.active .modal-content {
        transform: scale(1);
    }

    .modal-icon {
        font-size: 48px;
        color: #ff6b6b;
        margin-bottom: 20px;
        text-shadow: 0 0 20px rgba(255, 107, 107, 0.5);
    }

    .modal-title {
        font-size: 24px;
        color: #ff6b6b;
        margin-bottom: 15px;
        font-weight: 600;
    }

    .modal-text {
        color: #a8faff;
        margin-bottom: 30px;
        line-height: 1.6;
    }

    .modal-actions {
        display: flex;
        gap: 15px;
        justify-content: center;
    }

    .modal-btn {
        padding: 12px 30px;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        font-size: 16px;
    }

    .modal-btn.cancel {
        background: rgba(0, 234, 255, 0.1);
        color: #00eaff;
        border: 1px solid rgba(0, 234, 255, 0.3);
    }

    .modal-btn.cancel:hover {
        background: rgba(0, 234, 255, 0.2);
        transform: translateY(-2px);
    }

    .modal-btn.confirm {
        background: linear-gradient(135deg, #ff6b6b, #ff4757);
        color: white;
        box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
    }

    .modal-btn.confirm:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 107, 107, 0.6);
    }

    /* Ripple Effect */
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        transform: scale(0);
        animation: ripple 0.6s linear;
        pointer-events: none;
    }

    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .dashboard-header {
            padding: 20px;
            flex-direction: column;
            gap: 15px;
        }

        .dashboard-container {
            padding: 20px;
        }

        .grid {
            grid-template-columns: 1fr;
        }

        .dashboard-title {
            font-size: 28px;
        }

        .user-info {
            flex-direction: column;
            gap: 15px;
        }

        .user-details {
            align-items: center;
        }

        .modal-actions {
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

    <!-- Enhanced Header -->
    <div class="dashboard-header">
        <div class="logo">
            <i class="fas fa-university"></i>
            <h1>GlobalTrust Bank</h1>
        </div>
        <div class="user-info">
            <div class="user-details">
                <div class="user-name">Welcome, Admin User</div>
                <div class="user-role">Administrator</div>
            </div>
            <div class="user-avatar" id="userAvatar">
                AU
            </div>
            <button class="logout-btn" id="logoutBtn">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </button>
        </div>
    </div>

    <!-- User Dropdown Menu -->
    <div class="user-dropdown" id="userDropdown">
        <div class="user-dropdown-item">
            <i class="fas fa-user"></i>
            <span>My Profile</span>
        </div>
        <div class="user-dropdown-item">
            <i class="fas fa-cog"></i>
            <span>Settings</span>
        </div>
        <div class="user-dropdown-item">
            <i class="fas fa-shield-alt"></i>
            <span>Security</span>
        </div>
        <div class="user-dropdown-item logout" id="dropdownLogout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </div>
    </div>

    <!-- Logout Confirmation Modal -->
    <div class="logout-modal" id="logoutModal">
        <div class="modal-content">
            <div class="modal-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3 class="modal-title">Confirm Logout</h3>
            <p class="modal-text">Are you sure you want to logout from the GlobalTrust Bank Management System?</p>
            <div class="modal-actions">
                <button class="modal-btn cancel" id="cancelLogout">Cancel</button>
                <button class="modal-btn confirm" id="confirmLogout">Yes, Logout</button>
            </div>
        </div>
    </div>

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        <h2 class="dashboard-title">Bank Management Dashboard</h2>

        <div class="grid">
            <div class="card">
                <h3><i class="fas fa-users"></i> Customers</h3>
                <div class="stat"><?php echo $tot_customers; ?></div>
                <a class="btn-small" href="customers/list.php">
                    <i class="fas fa-cog"></i> Manage
                </a>
            </div>

            <div class="card">
                <h3><i class="fas fa-piggy-bank"></i> Accounts</h3>
                <div class="stat"><?php echo $tot_accounts; ?></div>
                <a class="btn-small" href="accounts/list.php">
                    <i class="fas fa-cog"></i> Manage
                </a>
            </div>

            <div class="card">
                <h3><i class="fas fa-hand-holding-usd"></i> Loans</h3>
                <div class="stat"><?php echo $tot_loans; ?></div>
                <a class="btn-small" href="loans/list.php">
                    <i class="fas fa-cog"></i> Manage
                </a>
            </div>

            <div class="card">
                <h3><i class="fas fa-exchange-alt"></i> Transactions</h3>
                <div class="stat"><?php echo $tot_txn; ?></div>
                <a class="btn-small" href="transactions/list.php">
                    <i class="fas fa-eye"></i> View
                </a>
            </div>

            <div class="card">
                <h3><i class="fas fa-chart-bar"></i> Reports</h3>
                <p class="small">Quick exports & summaries with advanced analytics and visualization tools.</p>
                <a class="btn-small" href="admin/reports.php">
                    <i class="fas fa-external-link-alt"></i> Open
                </a>
            </div>

            <div class="card">
                <h3><i class="fas fa-user-shield"></i> Users</h3>
                <p class="small">Admin & staff management with role-based access control and permissions.</p>
                <a class="btn-small" href="admin/users.php">
                    <i class="fas fa-external-link-alt"></i> Open
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="dashboard-footer">
        <p>GlobalTrust Bank Management System &copy; 2025 | Secure • Reliable • Innovative</p>
    </div>

    <script>
    // Enhanced Interactive Animations
    document.addEventListener('DOMContentLoaded', function() {
        // Enhanced ripple effect
        const buttons = document.querySelectorAll('.btn-small');
        buttons.forEach(button => {
            button.addEventListener('click', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                const ripple = document.createElement('span');
                ripple.classList.add('ripple');
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';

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

                element.style.transform = `translate(${xPos}px, ${yPos}px)`;
            });
        });

        // Animate stats counting up
        const stats = document.querySelectorAll('.stat');
        stats.forEach(stat => {
            const target = parseInt(stat.textContent);
            let current = 0;
            const increment = target / 50;

            const updateStat = () => {
                if (current < target) {
                    current += increment;
                    stat.textContent = Math.ceil(current);
                    setTimeout(updateStat, 30);
                } else {
                    stat.textContent = target;
                }
            };

            // Start counting when element is in viewport
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        updateStat();
                        observer.unobserve(entry.target);
                    }
                });
            });

            observer.observe(stat);
        });

        // User dropdown functionality
        const userAvatar = document.getElementById('userAvatar');
        const userDropdown = document.getElementById('userDropdown');
        const logoutBtn = document.getElementById('logoutBtn');
        const dropdownLogout = document.getElementById('dropdownLogout');
        const logoutModal = document.getElementById('logoutModal');
        const cancelLogout = document.getElementById('cancelLogout');
        const confirmLogout = document.getElementById('confirmLogout');

        // Toggle dropdown
        userAvatar.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdown.classList.toggle('active');
        });

        // Logout button click
        logoutBtn.addEventListener('click', function() {
            logoutModal.classList.add('active');
        });

        // Dropdown logout click
        dropdownLogout.addEventListener('click', function() {
            userDropdown.classList.remove('active');
            logoutModal.classList.add('active');
        });

        // Cancel logout
        cancelLogout.addEventListener('click', function() {
            logoutModal.classList.remove('active');
        });

        // Confirm logout
        confirmLogout.addEventListener('click', function() {
            // Add logout animation
            document.body.style.opacity = '0.7';
            document.body.style.transition = 'opacity 0.5s ease';

            setTimeout(() => {
                // Redirect to logout page - replace with your actual logout URL
                window.location.href = 'logout.php';
            }, 500);
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            userDropdown.classList.remove('active');
        });

        // Close modal when clicking outside
        logoutModal.addEventListener('click', function(e) {
            if (e.target === logoutModal) {
                logoutModal.classList.remove('active');
            }
        });

        // Escape key to close modal
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                logoutModal.classList.remove('active');
                userDropdown.classList.remove('active');
            }
        });

        // Add ripple effect to logout button
        logoutBtn.addEventListener('click', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const ripple = document.createElement('span');
            ripple.classList.add('ripple');
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.style.background = 'rgba(255, 255, 255, 0.8)';

            this.appendChild(ripple);

            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
    </script>
</body>

</html>
<?php include __DIR__ . '/includes/footer.php'; ?>
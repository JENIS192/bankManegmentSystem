<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../includes/auth.php';

$q = trim($_GET['q'] ?? '');
if ($q) {
    $stmt = $pdo->prepare("SELECT * FROM customers WHERE name LIKE ? OR email LIKE ? ORDER BY id DESC");
    $stmt->execute(['%' . $q . '%', '%' . $q . '%']);
    $customers = $stmt->fetchAll();
} else {
    $customers = $pdo->query("SELECT * FROM customers ORDER BY id DESC")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management | GlobalTrust Bank</title>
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

        /* Search bar */
        .search-container {
            background: rgba(0, 20, 40, 0.6);
            backdrop-filter: blur(15px);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(0, 234, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .search-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 234, 255, 0.1), transparent);
            transition: left 0.7s ease;
        }

        .search-container:hover::before {
            left: 100%;
        }

        .search-form {
            display: flex;
            gap: 15px;
        }

        .search-input {
            flex: 1;
            padding: 15px 20px;
            background: rgba(0, 10, 20, 0.7);
            border: 1px solid rgba(0, 234, 255, 0.3);
            border-radius: 10px;
            color: #fff;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 0 10px rgba(0, 234, 255, 0.1);
        }

        .search-input:focus {
            outline: none;
            border-color: #00eaff;
            box-shadow: 0 0 15px #00eaff;
        }

        .search-button {
            padding: 15px 25px;
            background: linear-gradient(135deg, #00eaff, #0088cc);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(0, 234, 255, 0.5);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 25px #00eaff, 0 0 40px #0088cc;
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

        .badge[value="pending"] {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
        }

        .badge[value="verified"] {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
        }

        .badge[value="rejected"] {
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

        .btn-edit {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }

        .btn-delete {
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
            gap: 10px;
        }

        /* Customer name link */
        .customer-link {
            color: #a8faff;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .customer-link::after {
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

        .customer-link:hover {
            color: #00eaff;
            text-shadow: 0 0 8px #00eaff;
        }

        .customer-link:hover::after {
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

        /* Stats counter */
        .stats-counter {
            background: rgba(0, 20, 40, 0.6);
            backdrop-filter: blur(15px);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(0, 234, 255, 0.2);
            display: flex;
            justify-content: space-around;
            text-align: center;
        }

        .stat-item {
            padding: 15px;
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #00eaff;
            text-shadow: 0 0 10px #00eaff;
            display: block;
        }

        .stat-label {
            font-size: 14px;
            color: #a8faff;
            text-transform: uppercase;
            letter-spacing: 1px;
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

            .search-form {
                flex-direction: column;
            }

            .table-container {
                overflow-x: auto;
            }

            .data-table {
                min-width: 800px;
            }

            .stats-counter {
                flex-direction: column;
                gap: 15px;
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
            <h2 class="page-title">Customer Management</h2>
            <div class="header-actions">
                <a class="back-button" href="../index.php">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
                <a class="btn-new" href="new.php">
                    <i class="fas fa-plus-circle"></i> New Customer
                </a>
            </div>
        </div>

        <!-- Stats Counter -->
        <div class="stats-counter">
            <div class="stat-item">
                <span class="stat-number" id="totalCustomers">0</span>
                <span class="stat-label">Total Customers</span>
            </div>
            <div class="stat-item">
                <span class="stat-number" id="verifiedCustomers">0</span>
                <span class="stat-label">Verified KYC</span>
            </div>
            <div class="stat-item">
                <span class="stat-number" id="pendingCustomers">0</span>
                <span class="stat-label">Pending KYC</span>
            </div>
        </div>

        <div class="search-container">
            <form class="search-form" method="get">
                <input type="text" name="q" class="search-input" placeholder="Search customers by name or email..."
                    value="<?php echo htmlspecialchars($q); ?>">
                <button type="submit" class="search-button">
                    <i class="fas fa-search"></i> Search
                </button>
            </form>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>KYC Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $c): ?>
                        <tr>
                            <td><?php echo $c['id']; ?></td>
                            <td>
                                <a class="customer-link" href="view.php?id=<?php echo $c['id']; ?>">
                                    <?php echo htmlspecialchars($c['name']); ?>
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($c['email']); ?></td>
                            <td><?php echo htmlspecialchars($c['phone']); ?></td>
                            <td>
                                <span class="badge" value="<?php echo $c['kyc_status']; ?>">
                                    <?php echo $c['kyc_status']; ?>
                                </span>
                            </td>
                            <td class="actions">
                                <a class="btn-small btn-edit" href="edit.php?id=<?php echo $c['id']; ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a class="btn-small btn-delete" href="delete.php?id=<?php echo $c['id']; ?>"
                                    data-confirm="Delete this customer?">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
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
            const buttons = document.querySelectorAll('.btn-small, .btn-new, .search-button, .back-button');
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

            // Add confirmation for delete buttons
            const deleteButtons = document.querySelectorAll('.btn-delete');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const confirmMessage = this.getAttribute('data-confirm') ||
                        'Are you sure you want to delete this item?';
                    if (!confirm(confirmMessage)) {
                        e.preventDefault();
                    }
                });
            });

            // Add typing animation to search placeholder
            const searchInput = document.querySelector('.search-input');
            const placeholderText = "Search customers by name or email...";
            let i = 0;

            function typePlaceholder() {
                if (i < placeholderText.length) {
                    searchInput.setAttribute('placeholder', placeholderText.substring(0, i + 1));
                    i++;
                    setTimeout(typePlaceholder, 50);
                }
            }

            // Start typing animation when page loads
            setTimeout(typePlaceholder, 1000);

            // Animate stats counter
            function animateCounter(element, target) {
                let current = 0;
                const increment = target / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        element.textContent = target;
                        clearInterval(timer);
                    } else {
                        element.textContent = Math.floor(current);
                    }
                }, 30);
            }

            // Calculate stats from PHP data
            const totalCustomers = <?php echo count($customers); ?>;
            const verifiedCustomers = <?php echo count(array_filter($customers, function ($c) {
                                            return $c['kyc_status'] === 'verified';
                                        })); ?>;
            const pendingCustomers = <?php echo count(array_filter($customers, function ($c) {
                                            return $c['kyc_status'] === 'pending';
                                        })); ?>;

            // Animate the counters
            setTimeout(() => {
                animateCounter(document.getElementById('totalCustomers'), totalCustomers);
                animateCounter(document.getElementById('verifiedCustomers'), verifiedCustomers);
                animateCounter(document.getElementById('pendingCustomers'), pendingCustomers);
            }, 1000);

            // Add search highlight animation
            const searchTerm = "<?php echo htmlspecialchars($q); ?>";
            if (searchTerm) {
                setTimeout(() => {
                    const tableCells = document.querySelectorAll('.data-table td');
                    tableCells.forEach(cell => {
                        if (cell.textContent.toLowerCase().includes(searchTerm.toLowerCase())) {
                            cell.style.background = 'rgba(0, 234, 255, 0.2)';
                            cell.style.boxShadow = '0 0 15px rgba(0, 234, 255, 0.5)';

                            setTimeout(() => {
                                cell.style.background = '';
                                cell.style.boxShadow = '';
                            }, 2000);
                        }
                    });
                }, 1500);
            }
        });
    </script>
</body>

</html>
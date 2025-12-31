
// Form validation
/*document.getElementById('loginForm').addEventListener('submit', function(e) {
  //  e.preventDefault();
    
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    
    if (email && password) {
        // Simulate successful login
        alert('Login successful! Redirecting...');
        // In a real application, you would redirect to another page
    } else {
        alert('Please fill in all fields');
    }
});
*/

// Add animation to social buttons
const socialButtons = document.querySelectorAll('.social-btn');
socialButtons.forEach(btn => {
    btn.addEventListener('mouseenter', () => {
        btn.style.transform = 'translateY(-3px)';
    });

    btn.addEventListener('mouseleave', () => {
        btn.style.transform = 'translateY(0)';
    });
});

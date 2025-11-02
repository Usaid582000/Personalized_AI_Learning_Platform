document.getElementById('signupForm').addEventListener('submit', function (event) {
    event.preventDefault(); // Prevent default form submission

    // Get form values
    const username = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value.trim();

    // Validate username
    if (!username) {
        alert('Username is required.');
        return;
    }

    // Validate email
    if (!email || !validateEmail(email)) {
        alert('Please enter a valid email address.');
        return;
    }

    // Validate password
    if (!password || password.length < 6) {
        alert('Password must be at least 6 characters long.');
        return;
    }

    // Send data to the server using Fetch API
    const formData = new FormData(this);
    fetch('php/signup.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const messageDiv = document.getElementById('message');
        if (data.success) {
            // Show success message
            messageDiv.innerHTML = `<p class="text-success">${data.message}</p>`;

            // Fetch user ID from the server and store it in localStorage
            fetch('php/get_user_id.php')
                .then(response => response.json())
                .then(userData => {
                    if (userData.user_id) {
                        localStorage.setItem('userId', userData.user_id); // Store user ID in localStorage
                    } else {
                        console.error('Failed to retrieve user ID.');
                    }
                })
                .catch(error => console.error('Error fetching user ID:', error));

            // Redirect to dashboard after 2 seconds
            setTimeout(() => window.location.href = data.redirect, 2000);
        } else {
            // Show error message
            messageDiv.innerHTML = `<p class="text-danger">${data.message}</p>`;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('message').innerHTML = '<p class="text-danger">An error occurred. Please try again.</p>';
    });
});

// Helper function to validate email format
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}
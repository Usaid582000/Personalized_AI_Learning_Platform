document.querySelector('form').addEventListener('submit', function (event) {
    event.preventDefault(); // Prevent default form submission

    const title = document.getElementById('title');
    const description = document.getElementById('description');
    const formData = new FormData(this);

    // Log the form data for debugging
    console.log("Form Data:");
    for (let [key, value] of formData.entries()) {
        console.log(`${key}: ${value}`);
    }

    messageDiv.innerHTML = `<p class="text-success"><i>Creating Course...</i></p>`;
    fetch('php/create_course.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        const messageDiv = document.getElementById('message');
        if (data.success) {
            // Display success message
            messageDiv.innerHTML = `<p class="text-success">${data.message}</p>`;
            title.value = '';
            description.value = '';
        } else {
            // Display error message
            messageDiv.innerHTML = `<p class="text-danger">${data.message}</p>`;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('message').innerHTML = '<p class="text-danger">An error occurred. Please try again.</p>';
    });
});
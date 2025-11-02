document.addEventListener('DOMContentLoaded', function () {
    // Fetch and display courses when the page loads
    fetchCourses();

    // Handle "Create Course" form submission
    const createCourseForm = document.getElementById('createCourseForm');
    if (createCourseForm) {
        createCourseForm.addEventListener('submit', function (event) {
            event.preventDefault(); // Prevent default form submission

            const formData = new FormData(this);
            const messageDiv = document.getElementById('message');

            // Display loading message in italics
            messageDiv.innerHTML = '<p class="text-muted"><em>Creating course...</em></p>';

            fetch('php/create_course.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Display success message
                    messageDiv.innerHTML = `<p class="text-success">${data.message}</p>`;
                    // Clear the form fields
                    createCourseForm.reset();
                    // Reload courses to reflect the new course
                    fetchCourses();
                } else {
                    // Display error message
                    messageDiv.innerHTML = `<p class="text-danger">${data.message}</p>`;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                messageDiv.innerHTML = '<p class="text-danger">An error occurred. Please try again.</p>';
            });
        });
    }

    // Add click event listeners to course cards
    document.getElementById('courseList').addEventListener('click', function (event) {
        const courseCard = event.target.closest('.course-item');
        if (courseCard) {
            const courseId = courseCard.getAttribute('data-course-id');
            if (courseId) {
                window.location.href = `php/course_detail.php?id=${courseId}`;
            }
        }
    });
});

/**
 * Fetches and displays courses for the logged-in user.
 */
function fetchCourses() {
    const userId = localStorage.getItem('userId'); // Assuming user_id is stored in localStorage after login
    if (!userId) {
        console.error('User not logged in.');
        document.getElementById('courseList').innerHTML = '<p>Please log in to view your courses.</p>';
        return;
    }

    fetch(`php/fetch_courses.php?user_id=${userId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            const courseList = document.getElementById('courseList');
            courseList.innerHTML = ''; // Clear existing courses

            if (data.success && data.courses.length > 0) {
                data.courses.forEach(course => {
                    const courseDiv = document.createElement('div');
                    courseDiv.classList.add('course-item');
                    courseDiv.setAttribute('data-course-id', course.id); // Add course ID as an attribute

                    const icon = document.createElement('span');
                    icon.classList.add('material-icons-sharp');
                    icon.textContent = 'book';

                    const title = document.createElement('h3');
                    title.textContent = course.title;

                    const description = document.createElement('p');
                    description.textContent = course.description || 'No description available.';
                    description.classList.add('course-description');

                    // Add click event to redirect to course details page
                    courseDiv.addEventListener('click', () => {
                        window.location.href = `php/course_detail.php?id=${course.id}`;
                    });

                    courseDiv.appendChild(icon);
                    courseDiv.appendChild(title);
                    courseDiv.appendChild(description);
                    courseList.appendChild(courseDiv);
                });
            } else {
                courseList.innerHTML = '<p>No courses available. Create a new course to get started!</p>';
            }
        })
        .catch(error => {
            console.error('Error fetching courses:', error);
            document.getElementById('courseList').innerHTML = '<p>An error occurred while loading courses. Please try again later.</p>';
        });
}
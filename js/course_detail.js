document.addEventListener('DOMContentLoaded', function () {
    // Course Module Tabs Logic
    const tabs = document.querySelectorAll('#moduleTabs li');
    const moduleContent = document.getElementById('moduleContent');
    const courseId = document.querySelector('.course-details-container').getAttribute('data-course-id');

    // Add click event listeners to tabs
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => {
            // Update active tab
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            // Fetch content dynamically for the selected module
            fetch(`../php/get_module_content.php?course_id=${courseId}&module_index=${index}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        // Format the content for better readability
                        const formattedContent = formatResponse(data.content);
                        moduleContent.innerHTML = formattedContent;
                    } else {
                        moduleContent.innerHTML = `<p class="text-danger">${data.message}</p>`;
                    }
                })
                .catch(error => {
                    console.error('Error fetching module content:', error);
                    moduleContent.innerHTML = '<p class="text-danger">An error occurred while loading content.</p>';
                });
        });
    });

    // Load the first module's content by default
    if (tabs.length > 0) {
        tabs[0].classList.add('active');
        tabs[0].click(); // Trigger click to load the first module's content
    }

    // Chatbot Logic
    const chatbotForm = document.getElementById('chatbotForm');
    const inputField = document.getElementById('bot');
    const modal = document.getElementById('modal');
    const modalText = document.getElementById('modalText');
    const closeButton = document.querySelector('.close');

    // Show the modal
    function showModal() {
        modal.style.display = 'block';
    }

    // Hide the modal
    function hideModal() {
        modal.style.display = 'none';
    }

    // Handle form submission
    chatbotForm.addEventListener('submit', function (event) {
        event.preventDefault(); // Prevent default form submission

        const userPrompt = inputField.value.trim();

        if (!userPrompt) {
            alert('Please enter a question.');
            return;
        }

        // Fetch API response
        fetchApiResponse(userPrompt)
            .then(response => {
                // Format the API response into structured HTML
                const formattedResponse = formatResponse(response);
                modalText.innerHTML = formattedResponse; // Display formatted response
                showModal(); // Show the modal
            })
            .catch(error => {
                console.error('Error fetching API response:', error);
                modalText.textContent = 'An error occurred while fetching the response.';
                showModal();
            });

        inputField.value = ''; // Clear the input field
    });

    // Close the modal when the close button is clicked
    closeButton.addEventListener('click', hideModal);

    // Close the modal when clicking outside of it
    window.addEventListener('click', function (event) {
        if (event.target === modal) {
            hideModal();
        }
    });

    // Simulated API Call
    function fetchApiResponse(prompt) {
        const apiKey = "API_KEY_HERE"; // Replace with your actual Gemini API key
        const apiUrl = "URL_HERE"; // Replace with the actual Gemini API endpoint
        const requestData = {
            contents: [
                {
                    parts: [
                        {
                            text: prompt
                        }
                    ]
                }
            ]
        };

        return fetch(`${apiUrl}?key=${apiKey}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(requestData)
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            // Extract the response text from the API
            const candidates = data.candidates;
            if (candidates && candidates.length > 0) {
                return candidates[0].content.parts[0].text;
            } else {
                throw new Error("No valid response from the API.");
            }
        })
        .catch(error => {
            console.error('Error fetching API response:', error);
            return "An error occurred while fetching the response.";
        });
    }

    // Function to format the response into structured HTML
    function formatResponse(text) {
        // Split the response into paragraphs based on double line breaks
        const paragraphs = text.split('\n\n').map(paragraph => {
            // Check if the paragraph starts with a heading indicator (e.g., "Topic:", "Step:")
            if (/^(Topic|Step|Module|Concept):/.test(paragraph)) {
                return `<h3>${paragraph}</h3>`;
            }

            // Check if the paragraph contains bullet points (e.g., "* Item")
            if (/\* /.test(paragraph)) {
                const items = paragraph.split('\n').filter(line => line.trim().startsWith('* '));
                const listItems = items.map(item => `<li>${item.replace('* ', '')}</li>`).join('');
                return `<ul>${listItems}</ul>`;
            }

            // Default: Treat as a regular paragraph
            return `<p>${paragraph.replace(/\n/g, '<br>')}</p>`;
        });

        // Combine all formatted paragraphs
        return paragraphs.join('');
    }
});
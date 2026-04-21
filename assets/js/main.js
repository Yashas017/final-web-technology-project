document.addEventListener('DOMContentLoaded', () => {
    const contactForm = document.getElementById('contactForm');

    if (contactForm) {
        contactForm.addEventListener('submit', (event) => {
            const requiredFields = [...contactForm.querySelectorAll('[required]')];
            const hasEmptyField = requiredFields.some((field) => !field.value.trim());

            if (hasEmptyField) {
                event.preventDefault();
                alert('Please fill in all required fields before submitting the contact form.');
            }
        });
    }
});


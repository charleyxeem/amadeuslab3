document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contact-form');
    const statusDiv = document.getElementById('form-status');
    const countrySelect = document.getElementById('country');
    const phoneInput = document.getElementById('phone');
    const messageInput = document.getElementById('message');

    const dialCodes = { PK: '+92', AU: '+61', AE: '+971', UK: '+44' };

    function setPhonePlaceholder() {
        const code = dialCodes[countrySelect?.value] || '';
        if (phoneInput) phoneInput.placeholder = code ? `${code} XXX XXX XXXX` : '';
    }
    countrySelect?.addEventListener('change', setPhonePlaceholder);
    setPhonePlaceholder();

    if (messageInput) {
        const counter = document.createElement('div');
        counter.style.fontSize = '0.85rem';
        counter.style.opacity = '0.8';
        counter.style.marginTop = '0.25rem';
        messageInput.parentElement.appendChild(counter);
        const updateCount = () => { counter.textContent = `${messageInput.value.length} / 1000`; };
        messageInput.addEventListener('input', updateCount);
        updateCount();
    }

    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            statusDiv.innerHTML = 'Sending...';

            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            fetch('backend/api/inquiries.php?action=create', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(data),
            })
            .then(response => response.json())
            .then(result => {
                if (result && result.ok) {
                    statusDiv.innerHTML = '<p style="color: green;">Message sent successfully!</p>';
                    form.reset();
                } else {
                    const msg = (result && (result.error || result.message)) || 'Could not send message';
                    statusDiv.innerHTML = `<p style="color: red;">${msg}</p>`;
                }
            })
            .catch(error => {
                console.error('Error submitting form:', error);
                statusDiv.innerHTML = '<p style="color: red;">An unexpected error occurred.</p>';
            })
            .finally(() => {
                const submitBtn = form.querySelector('button[type="submit"]');
                submitBtn?.removeAttribute('disabled');
            });
        });
    }
});

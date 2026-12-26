// Ensure URL matches the option from query params if coming from a service page
document.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    const serviceParam = urlParams.get('service');
    
    if (serviceParam) {
        const select = document.getElementById('service');
        if (select) {
            // Check if option exists
            let optionExists = false;
            for (let i = 0; i < select.options.length; i++) {
                if (select.options[i].value === serviceParam) {
                    optionExists = true;
                    select.value = serviceParam;
                    break;
                }
            }
            
            // If not exists, add it and select it
            if (!optionExists) {
                const newOption = new Option(serviceParam, serviceParam, true, true);
                select.add(newOption);
            }
        }
    }
    
    // Handle 'Other' service dropdown selection
    const serviceSelect = document.getElementById('service');
    const otherServiceGroup = document.getElementById('other-service-group');
    const otherServiceInput = document.getElementById('other_service');

    if (serviceSelect && otherServiceGroup && otherServiceInput) {
        // Initial check in case it's pre-filled via URL
        if (serviceSelect.value === 'Other') {
            otherServiceGroup.style.display = 'block';
            otherServiceInput.required = true;
        }

        serviceSelect.addEventListener('change', (e) => {
            if (e.target.value === 'Other') {
                otherServiceGroup.style.display = 'block';
                otherServiceInput.required = true;
                otherServiceInput.focus();
            } else {
                otherServiceGroup.style.display = 'none';
                otherServiceInput.required = false;
                otherServiceInput.value = '';
            }
        });
    }

    // Handle form submission via AJAX
    const form = document.getElementById('contactForm');
    const msgBox = document.getElementById('form-message');
    let btn, btnText, originalText = 'Send Message';
    
    if (form) {
        btn = form.querySelector('button[type="submit"]');
        if (btn) {
            btnText = btn.querySelector('.btn-text');
            originalText = btnText ? btnText.textContent : btn.innerHTML;
        }
    }

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            // Reset state
            msgBox.className = 'form-message';
            msgBox.innerHTML = '';
            msgBox.style.display = 'none';
            btn.disabled = true;
            if (btnText) btnText.textContent = 'Sending...';
            else btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';
            
            // Clear previous errors
            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            // Handle 'Other' service specific value
            if (data.service === 'Other' && data.other_service) {
                data.service = 'Other: ' + data.other_service;
            }
            delete data.other_service;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    Swal.fire({
                        title: 'Message Sent!',
                        html: "Thanks for reaching out! We've received your message and will get back to you shortly.",
                        iconHtml: '<div style="background: white; border-radius: 50%; width: 90px; height: 90px; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 40px rgba(255,255,255,0.5);"><i class="fa-solid fa-check" style="color: #22c55e; font-size: 45px; font-weight: 900;"></i></div>',
                        customClass: {
                            popup: 'custom-gradient-swal',
                            title: 'custom-swal-title',
                            htmlContainer: 'custom-swal-text',
                            confirmButton: 'custom-swal-button',
                            icon: 'custom-swal-icon-wrapper'
                        },
                        buttonsStyling: false,
                        confirmButtonText: '<span style="display: flex; align-items: center; gap: 8px; font-weight: 700;">Great! <i class="fa-solid fa-arrow-right"></i></span>',
                    });
                    form.reset();
                } else if (response.status === 422 && result.errors) {
                    // Validation errors
                    msgBox.className = 'form-message error';
                    msgBox.textContent = 'Please correct the errors in the form.';
                    
                    Object.keys(result.errors).forEach(field => {
                        const input = form.querySelector(`[name="${field}"]`);
                        if (input) {
                            input.classList.add('is-invalid');
                            const feedback = document.createElement('div');
                            feedback.className = 'invalid-feedback';
                            feedback.textContent = result.errors[field][0];
                            input.parentNode.appendChild(feedback);
                        }
                    });
                } else {
                    // Other errors (rate limit, etc)
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: result.error || result.message || 'An error occurred.',
                        confirmButtonColor: '#ef4444',
                        customClass: {
                            popup: document.documentElement.getAttribute('data-theme') === 'dark' ? 'swal-dark' : ''
                        }
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'A network error occurred. Please try again.',
                    confirmButtonColor: '#ef4444',
                    customClass: {
                        popup: document.documentElement.getAttribute('data-theme') === 'dark' ? 'swal-dark' : ''
                    }
                });
            } finally {
                btn.disabled = false;
                if (btnText) btnText.textContent = originalText;
                else btn.innerHTML = originalText;
                
                // Scroll to message
                msgBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }
});

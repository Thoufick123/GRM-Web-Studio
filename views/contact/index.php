<?php
use App\Core\App;
use App\Core\Csrf;
$pageJs = [];
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Caveat:wght@700&display=swap');

.contact-layout {
    display: flex;
    flex-direction: column;
    gap: 4rem;
    padding: 6rem 0;
    max-width: 1200px;
    margin: 0 auto;
}

@media (min-width: 992px) {
    .contact-layout {
        flex-direction: row;
        align-items: flex-start;
    }
    .contact-info-panel {
        flex: 1;
        position: sticky;
        top: 100px;
        display: flex;
        flex-direction: column;
        min-height: 700px;
    }
    
    /* Decorative concentric circles background */
    .contact-info-panel::before {
        content: '';
        position: absolute;
        bottom: -200px;
        left: -300px;
        width: 800px;
        height: 800px;
        border-radius: 50%;
        border: 1px solid rgba(0,0,0,0.03);
        z-index: -1;
    }
    
    .contact-info-panel::after {
        content: '';
        position: absolute;
        bottom: -100px;
        left: -200px;
        width: 600px;
        height: 600px;
        border-radius: 50%;
        border: 1px solid rgba(0,0,0,0.03);
        z-index: -1;
    }
    .contact-form-panel {
        flex: 1.2;
    }
}

.contact-eyebrow {
    color: #F5A623;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 1.5rem;
    display: block;
}

.contact-heading {
    font-size: 3.5rem;
    font-weight: 800;
    color: var(--color-text-primary);
    line-height: 1.1;
    margin-bottom: 1.5rem;
    letter-spacing: -1px;
}

.contact-heading-cursive {
    font-family: 'Caveat', cursive;
    color: #F5A623;
    font-weight: 700;
}

.contact-subheading {
    color: var(--color-text-secondary);
    font-size: 1rem;
    line-height: 1.6;
    margin-bottom: 2rem;
    max-width: 90%;
}

.horizontal-divider {
    width: 60px;
    height: 3px;
    background: #F5A623;
    border: none;
    margin-bottom: 3rem;
    margin-top: 0;
}

.info-item {
    display: flex;
    align-items: flex-start;
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.info-icon {
    width: 54px;
    height: 54px;
    border-radius: 50%;
    background: var(--color-bg-card);
    box-shadow: 0 10px 30px rgba(0,0,0,0.04);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--color-text-primary);
    font-size: 1.25rem;
    flex-shrink: 0;
}

.info-content h5 {
    font-size: 1rem;
    font-weight: 700;
    color: var(--color-text-primary);
    margin: 0 0 0.25rem 0;
}

.info-content p, .info-content a {
    color: var(--color-text-secondary);
    font-size: 0.95rem;
    margin: 0;
    text-decoration: none;
    line-height: 1.5;
}

.social-links {
    margin-top: auto;
    padding-bottom: 2rem;
}

.social-links h6 {
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: var(--color-text-primary);
    margin-bottom: 1rem;
}

.social-icons-wrapper {
    display: flex;
    gap: 1rem;
}

.social-icon-btn {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: var(--color-bg-card);
    box-shadow: 0 10px 30px rgba(0,0,0,0.04);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--color-text-primary);
    text-decoration: none;
    transition: transform 0.2s ease, background 0.2s ease;
}

.social-icon-btn:hover {
    background: #F5A623;
    color: #fff;
    transform: translateY(-2px);
}

/* Form Panel */
.form-card {
    background: var(--color-bg-card);
    border-radius: 24px;
    padding: 3rem;
    box-shadow: 0 20px 60px rgba(0,0,0,0.06);
}

.form-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 3rem;
}

.form-header-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.form-header-icon {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    border: 1px solid var(--color-border);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #F5A623;
    font-size: 1.25rem;
}

.form-header-text h3 {
    font-size: 1.75rem;
    font-family: var(--font-heading);
    font-weight: 800;
    color: var(--color-text-primary);
    margin: 0 0 0.25rem 0;
    letter-spacing: -0.5px;
}

.form-header-text p {
    color: var(--color-text-secondary);
    font-size: 0.95rem;
    margin: 0;
}

/* Removed progress bar classes */

.custom-form-label {
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--color-text-primary);
    margin-bottom: 0.5rem;
    display: block;
}

.custom-form-input {
    width: 100%;
    padding: 1rem 1rem 1rem 2.75rem;
    border: 1px solid var(--color-border);
    border-radius: 8px;
    font-size: 0.95rem;
    color: var(--color-text-primary);
    background: var(--color-bg-elevated);
    transition: border-color 0.2s ease;
}

.custom-form-input:focus {
    outline: none;
    border-color: #F5A623;
}

.input-icon-wrapper {
    position: relative;
}

.input-icon-wrapper i {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--color-text-muted);
    font-size: 0.9rem;
}

textarea.custom-form-input {
    padding-top: 1rem;
    min-height: 120px;
    resize: vertical;
}

.input-icon-wrapper i.fa-pen {
    top: 1.5rem;
}

/* Service Boxes */
.service-options {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}

@media (min-width: 576px) {
    .service-options {
        grid-template-columns: repeat(4, 1fr);
    }
}

.service-box {
    position: relative;
    cursor: pointer;
}

.service-box input[type="radio"] {
    display: none;
}

.service-box-content {
    border: 1px solid var(--color-border);
    border-radius: 12px;
    padding: 1.25rem 0.5rem;
    text-align: center;
    transition: all 0.2s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
}

.service-box-content i {
    font-size: 1.5rem;
    color: var(--color-text-muted);
    transition: color 0.2s ease;
}

.service-box-content span {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--color-text-primary);
}

.service-box input[type="radio"]:checked + .service-box-content {
    border-color: #F5A623;
    background: rgba(245, 166, 35, 0.03);
}

.service-box input[type="radio"]:checked + .service-box-content i {
    color: #F5A623;
}

.service-check-icon {
    position: absolute;
    top: -8px;
    right: -8px;
    width: 20px;
    height: 20px;
    background: #F5A623;
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.6rem;
    opacity: 0;
    transform: scale(0);
    transition: all 0.2s ease;
}

.service-box input[type="radio"]:checked ~ .service-check-icon {
    opacity: 1;
    transform: scale(1);
}

.submit-btn {
    width: 100%;
    background: var(--color-primary-gradient);
    color: #ffffff;
    border: none;
    border-radius: 12px;
    padding: 1.25rem;
    font-size: 1rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    cursor: pointer;
    transition: opacity 0.2s ease, transform 0.2s ease;
}

.submit-btn:hover {
    opacity: 0.9;
    transform: translateY(-2px);
}

.submit-btn i {
    color: #ffffff;
}

.form-footer-note {
    text-align: center;
    font-size: 0.8rem;
    color: var(--color-text-secondary);
    margin-top: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

body {
    background: var(--color-bg-dark) !important;
}
</style>

<section class="section" style="padding-top: 2rem;">
    <div class="container">
        <div class="contact-layout reveal">
            
            <!-- Left Info Panel -->
            <div class="contact-info-panel reveal-left">
                <span class="contact-eyebrow">Let's Connect</span>
                
                <h1 class="contact-heading">
                    Let's create<br>
                    digital experiences<br>
                    that <span class="contact-heading-cursive">inspire.</span>
                </h1>
                
                <p class="contact-subheading">
                    Share your idea with us and we'll turn it into something exceptional.
                </p>
                
                <hr class="horizontal-divider">
                
                <div class="contact-info-list">
                    <?php if (!empty($contact['phone'])): ?>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fa-solid fa-phone-volume"></i>
                        </div>
                        <div class="info-content">
                            <h5>Call us</h5>
                            <a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', $contact['phone'])) ?>"><?= htmlspecialchars($contact['phone']) ?></a>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($contact['email'])): ?>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <h5>Email us</h5>
                            <a href="mailto:<?= htmlspecialchars($contact['email']) ?>"><?= htmlspecialchars($contact['email']) ?></a>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($contact['address'])): ?>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="info-content">
                            <h5>Visit us</h5>
                            <p>
                                <?= htmlspecialchars($contact['address']) ?><br>
                                <?= htmlspecialchars($contact['city'] ?? '') ?>, <?= htmlspecialchars($contact['country'] ?? '') ?>
                            </p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($social)): ?>
                <div class="social-links">
                    <h6>Follow Us</h6>
                    <div class="social-icons-wrapper">
                        <?php foreach ($social as $platform => $url): ?>
                            <?php if (!str_ends_with($platform, '_active') && !empty($url) && !empty($social[$platform . '_active'])): ?>
                                <a href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener" class="social-icon-btn">
                                    <i class="fa-brands fa-<?= $platform ?>"></i>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Right Form Panel -->
            <div class="contact-form-panel reveal-right">
                <div class="form-card">
                    <div class="form-header">
                        <div class="form-header-left">
                            <div class="form-header-icon">
                                <i class="fa-regular fa-paper-plane"></i>
                            </div>
                            <div class="form-header-text">
                                <h3>Send us a message</h3>
                                <p>Fill out the form below and we'll get back to you shortly.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div id="form-message" class="form-message mb-4"></div>
                    
                    <form id="contactForm" action="<?= App::url('/api/contact') ?>" method="POST">
                        <input type="hidden" name="_csrf_token" value="<?= Csrf::token() ?>">
                        <!-- Hidden field to store full name for backend compatibility -->
                        <input type="hidden" name="name" id="full_name_hidden">
                        
                        <div class="row mb-4">
                            <div class="col-md-6 mb-4 mb-md-0">
                                <label class="custom-form-label">First name</label>
                                <div class="input-icon-wrapper">
                                    <i class="fa-regular fa-user"></i>
                                    <input type="text" id="first_name" class="custom-form-input" required placeholder="John">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="custom-form-label">Last name</label>
                                <div class="input-icon-wrapper">
                                    <i class="fa-regular fa-user"></i>
                                    <input type="text" id="last_name" class="custom-form-input" required placeholder="Doe">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="custom-form-label">Email address</label>
                            <div class="input-icon-wrapper">
                                <i class="fa-regular fa-envelope"></i>
                                <input type="email" name="email" class="custom-form-input" required placeholder="john.doe@example.com">
                            </div>
                        </div>
                        
                        <!-- Adding company field back in to satisfy backend validation -->
                        <div class="mb-4">
                            <label class="custom-form-label">Company Name</label>
                            <div class="input-icon-wrapper">
                                <i class="fa-regular fa-building"></i>
                                <input type="text" name="company" class="custom-form-input" required placeholder="Your Company">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="custom-form-label">Phone number</label>
                            <div class="input-icon-wrapper">
                                <i class="fa-solid fa-phone"></i>
                                <input type="tel" name="phone" class="custom-form-input" required placeholder="9876543210" maxlength="10" pattern="[0-9]{10}" title="Please enter exactly 10 digits" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="custom-form-label">What are you looking for?</label>
                            <div class="service-options">
                                <label class="service-box">
                                    <input type="radio" name="service" value="Website" checked>
                                    <div class="service-box-content">
                                        <i class="fa-solid fa-globe"></i>
                                        <span>Website</span>
                                    </div>
                                    <div class="service-check-icon"><i class="fa-solid fa-check"></i></div>
                                </label>
                                
                                <label class="service-box">
                                    <input type="radio" name="service" value="Mobile App">
                                    <div class="service-box-content">
                                        <i class="fa-solid fa-mobile-screen"></i>
                                        <span>Mobile App</span>
                                    </div>
                                    <div class="service-check-icon"><i class="fa-solid fa-check"></i></div>
                                </label>
                                
                                <label class="service-box">
                                    <input type="radio" name="service" value="UI/UX Design">
                                    <div class="service-box-content">
                                        <i class="fa-solid fa-pen-nib"></i>
                                        <span>UI/UX Design</span>
                                    </div>
                                    <div class="service-check-icon"><i class="fa-solid fa-check"></i></div>
                                </label>
                                
                                <label class="service-box">
                                    <input type="radio" name="service" id="other_service_radio" value="Other">
                                    <div class="service-box-content">
                                        <i class="fa-solid fa-ellipsis"></i>
                                        <span>Other</span>
                                    </div>
                                    <div class="service-check-icon"><i class="fa-solid fa-check"></i></div>
                                </label>
                            </div>
                        </div>
                        
                        <div class="mb-4" id="other_service_input_container" style="display: none;">
                            <label class="custom-form-label">Please Specify Service</label>
                            <div class="input-icon-wrapper">
                                <i class="fa-solid fa-pen-to-square"></i>
                                <input type="text" name="other_service" id="other_service_input" class="custom-form-input" placeholder="E.g., SEO Optimization">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="custom-form-label">Project budget (optional)</label>
                            <div class="input-icon-wrapper">
                                <i class="fa-solid fa-indian-rupee-sign"></i>
                                <select name="budget" class="custom-form-input" style="appearance: none; cursor: pointer;">
                                    <option value="">Select your budget range</option>
                                    <option value="< ₹10,000">Less than ₹10,000</option>
                                    <option value="₹10,000 - ₹50,000">₹10,000 - ₹50,000</option>
                                    <option value="₹50,000 - ₹1,00,000">₹50,000 - ₹1,00,000</option>
                                    <option value="₹1,00,000+">₹1,00,000+</option>
                                </select>
                                <i class="fa-solid fa-chevron-down" style="position: absolute; right: 1rem; left: auto; color: #aaa; pointer-events: none;"></i>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="custom-form-label">Tell us about your project</label>
                            <div class="input-icon-wrapper">
                                <i class="fa-solid fa-pen"></i>
                                <textarea name="message" class="custom-form-input" required placeholder="Your idea, goals, features, timeline..."></textarea>
                            </div>
                        </div>
                        
                        <button type="submit" class="submit-btn" id="submitBtn">
                            <span class="btn-text">Send Message</span>
                            <i class="fa-solid fa-arrow-up-right"></i>
                        </button>
                        
                        <div class="form-footer-note">
                            <i class="fa-regular fa-clock"></i> We'll get back to you within 24-48 business hours
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const firstInput = document.getElementById('first_name');
    const lastInput = document.getElementById('last_name');
    const nameHidden = document.getElementById('full_name_hidden');
    const otherRadio = document.getElementById('other_service_radio');
    const otherContainer = document.getElementById('other_service_input_container');
    const otherInput = document.getElementById('other_service_input');
    const serviceRadios = document.querySelectorAll('input[name="service"]');
    
    // Check URL parameters for pre-selected service
    const urlParams = new URLSearchParams(window.location.search);
    const serviceParam = urlParams.get('service');
    if (serviceParam) {
        let found = false;
        serviceRadios.forEach(radio => {
            if (radio.value.toLowerCase() === serviceParam.toLowerCase()) {
                radio.checked = true;
                found = true;
            }
        });
        if (!found && otherRadio) {
            otherRadio.checked = true;
            otherContainer.style.display = 'block';
            otherInput.required = true;
            otherInput.value = serviceParam;
        }
    }

    function updateFullName() {
        if(firstInput && lastInput && nameHidden) {
            nameHidden.value = (firstInput.value + ' ' + lastInput.value).trim();
        }
    }
    
    if(firstInput) firstInput.addEventListener('input', updateFullName);
    if(lastInput) lastInput.addEventListener('input', updateFullName);

    serviceRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'Other') {
                otherContainer.style.display = 'block';
                otherInput.required = true;
            } else {
                otherContainer.style.display = 'none';
                otherInput.required = false;
            }
        });
    });

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            
            updateFullName();
            
            if (otherRadio.checked && otherInput.value.trim() !== '') {
                otherRadio.value = 'Other: ' + otherInput.value.trim();
            }
            
            const submitBtn = document.getElementById('submitBtn');
            const msgBox = document.getElementById('form-message');
            const originalBtnText = submitBtn.innerHTML;
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';
            
            const formData = new FormData(form);
            
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                msgBox.style.display = 'none';
                
                if (data.success) {
                    Swal.fire({
                        title: 'Thank You!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonColor: '#ff4d2e',
                        confirmButtonText: 'OK'
                    });
                    form.reset();
                    otherContainer.style.display = 'none';
                    otherRadio.value = 'Other';
                } else {
                    let errorHtml = data.message || 'Please check your inputs.';
                    if (data.errors) {
                        errorHtml += '<ul style="text-align: left; margin-top: 10px;">';
                        for (let field in data.errors) {
                            errorHtml += '<li>' + data.errors[field] + '</li>';
                        }
                        errorHtml += '</ul>';
                    }
                    Swal.fire({
                        title: 'Oops...',
                        html: errorHtml,
                        icon: 'error',
                        confirmButtonColor: '#ff4d2e'
                    });
                }
            })
            .catch(error => {
                msgBox.style.display = 'none';
                Swal.fire({
                    title: 'Error',
                    text: 'A network error occurred. Please try again.',
                    icon: 'error',
                    confirmButtonColor: '#ff4d2e'
                });
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
                if (otherRadio.checked) otherRadio.value = 'Other';
            });
        });
    }
});
</script>

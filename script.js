/**
 * Innovkraft Landing Theme Front-end Interactions
 */

document.addEventListener('DOMContentLoaded', () => {

  /* ==========================================================================
     1. Carousel Banner Functionality
     ========================================================================== */
  const slides = document.querySelectorAll('.carousel-slide');
  const dots = document.querySelectorAll('.indicator-dot');
  const prevBtn = document.getElementById('carousel-prev');
  const nextBtn = document.getElementById('carousel-next');
  let currentSlide = 0;
  let slideInterval;
  const slideDuration = 5000; // 5 seconds

  function showSlide(index) {
    // Wrap around index
    if (index >= slides.length) {
      currentSlide = 0;
    } else if (index < 0) {
      currentSlide = slides.length - 1;
    } else {
      currentSlide = index;
    }

    // Update active class on slides
    slides.forEach((slide, i) => {
      if (i === currentSlide) {
        slide.classList.add('active');
      } else {
        slide.classList.remove('active');
      }
    });

    // Update active class on dots
    dots.forEach((dot, i) => {
      if (i === currentSlide) {
        dot.classList.add('active');
      } else {
        dot.classList.remove('active');
      }
    });
  }

  function nextSlide() {
    showSlide(currentSlide + 1);
  }

  function prevSlide() {
    showSlide(currentSlide - 1);
  }

  function startAutoSlide() {
    stopAutoSlide();
    slideInterval = setInterval(nextSlide, slideDuration);
  }

  function stopAutoSlide() {
    if (slideInterval) {
      clearInterval(slideInterval);
    }
  }

  // Event Listeners for controls
  if (nextBtn && prevBtn) {
    nextBtn.addEventListener('click', () => {
      nextSlide();
      startAutoSlide(); // Reset timer
    });

    prevBtn.addEventListener('click', () => {
      prevSlide();
      startAutoSlide(); // Reset timer
    });
  }

  // Dots controls
  dots.forEach((dot, i) => {
    dot.addEventListener('click', () => {
      showSlide(i);
      startAutoSlide(); // Reset timer
    });
  });

  // Initialize Carousel
  if (slides.length > 0) {
    startAutoSlide();
  }


  /* ==========================================================================
     2. Modals Opening / Closing
     ========================================================================== */
  const modalLogin = document.getElementById('modal-login');
  const modalRegister = document.getElementById('modal-register');
  const triggerLogin = document.getElementById('trigger-login');
  const triggerRegister = document.getElementById('trigger-register');

  // Exposed globally for onclick attributes in HTML
  window.openModal = function(type) {
    if (type === 'login' && modalLogin) {
      modalLogin.classList.add('active');
      document.body.style.overflow = 'hidden';
    } else if (type === 'register' && modalRegister) {
      modalRegister.classList.add('active');
      document.body.style.overflow = 'hidden';
    }
  };

  window.closeModal = function(type) {
    if (type === 'login' && modalLogin) {
      modalLogin.classList.remove('active');
      document.body.style.overflow = '';
      resetFormFeedback('login');
    } else if (type === 'register' && modalRegister) {
      modalRegister.classList.remove('active');
      document.body.style.overflow = '';
      resetFormFeedback('register');
    }
  };

  window.switchModal = function(from, to) {
    window.closeModal(from);
    // Tiny timeout for smooth visual transition
    setTimeout(() => {
      window.openModal(to);
    }, 150);
  };

  // Event triggers in Header Navigation
  if (triggerLogin) {
    triggerLogin.addEventListener('click', () => window.openModal('login'));
  }
  if (triggerRegister) {
    triggerRegister.addEventListener('click', () => window.openModal('register'));
  }

  // Click outside to close
  window.addEventListener('click', (e) => {
    if (e.target === modalLogin) {
      window.closeModal('login');
    }
    if (e.target === modalRegister) {
      window.closeModal('register');
    }
  });


  /* ==========================================================================
     3. AJAX Authentication Handling
     ========================================================================== */
  const formLogin = document.getElementById('form-login');
  const formRegister = document.getElementById('form-register');

  function showFeedback(type, status, message) {
    const feedback = document.getElementById(`${type}-feedback`);
    if (feedback) {
      feedback.textContent = message;
      feedback.className = `form-feedback ${status}`; // e.g. "form-feedback success" or "form-feedback error"
    }
  }

  function resetFormFeedback(type) {
    const feedback = document.getElementById(`${type}-feedback`);
    if (feedback) {
      feedback.className = 'form-feedback';
      feedback.textContent = '';
    }
  }

  function setSubmittingState(form, isSubmitting) {
    const button = form.querySelector('.btn-submit');
    const spinner = form.querySelector('.spinner');
    const btnText = button.querySelector('span');
    const inputs = form.querySelectorAll('input');

    if (isSubmitting) {
      button.disabled = true;
      spinner.style.display = 'block';
      if (btnText) btnText.style.opacity = '0.5';
      inputs.forEach(i => i.disabled = true);
    } else {
      button.disabled = false;
      spinner.style.display = 'none';
      if (btnText) btnText.style.opacity = '1';
      inputs.forEach(i => i.disabled = false);
    }
  }

  // Handle AJAX Registration
  if (formRegister) {
    formRegister.addEventListener('submit', (e) => {
      e.preventDefault();
      resetFormFeedback('register');

      const username = document.getElementById('register-username').value.trim();
      const email = document.getElementById('register-email').value.trim();
      const password = document.getElementById('register-password').value;
      const confirmPassword = document.getElementById('register-confirm-password').value;

      // Basic password match validation
      if (password !== confirmPassword) {
        showFeedback('register', 'error', 'Passwords do not match.');
        return;
      }

      setSubmittingState(formRegister, true);

      // Create FormData payload
      const formData = new FormData();
      formData.append('action', 'custom_register');
      formData.append('nonce', innovkraft_ajax_obj.nonce);
      formData.append('username', username);
      formData.append('email', email);
      formData.append('password', password);

      // Send AJAX request
      fetch(innovkraft_ajax_obj.ajax_url, {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        setSubmittingState(formRegister, false);
        if (data.success) {
          showFeedback('register', 'success', data.data.message);
          formRegister.reset();
          // Reload page to reflect authenticated state
          setTimeout(() => {
            window.location.reload();
          }, 1500);
        } else {
          showFeedback('register', 'error', data.data.message || 'An error occurred during registration.');
        }
      })
      .catch(error => {
        setSubmittingState(formRegister, false);
        showFeedback('register', 'error', 'Network error. Please try again later.');
        console.error('Registration Error:', error);
      });
    });
  }

  // Handle AJAX Login
  if (formLogin) {
    formLogin.addEventListener('submit', (e) => {
      e.preventDefault();
      resetFormFeedback('login');

      const username = document.getElementById('login-username').value.trim();
      const password = document.getElementById('login-password').value;
      const remember = document.getElementById('login-remember') ? document.getElementById('login-remember').checked : false;

      setSubmittingState(formLogin, true);

      // Create FormData payload
      const formData = new FormData();
      formData.append('action', 'custom_login');
      formData.append('nonce', innovkraft_ajax_obj.nonce);
      formData.append('username', username);
      formData.append('password', password);
      formData.append('remember', remember);

      // Send AJAX request
      fetch(innovkraft_ajax_obj.ajax_url, {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        setSubmittingState(formLogin, false);
        if (data.success) {
          showFeedback('login', 'success', data.data.message);
          formLogin.reset();
          // Reload page to reflect authenticated state
          setTimeout(() => {
            window.location.reload();
          }, 1500);
        } else {
          showFeedback('login', 'error', data.data.message || 'Invalid credentials.');
        }
      })
      .catch(error => {
        setSubmittingState(formLogin, false);
        showFeedback('login', 'error', 'Network error. Please try again later.');
        console.error('Login Error:', error);
      });
    });
  }

});

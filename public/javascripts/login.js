  // Mostrar/ocultar contraseña
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function () {
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      this.classList.toggle('fa-eye');
      this.classList.toggle('fa-eye-slash');
    });

    // Efecto al cargar la página
    document.querySelector('.login-container').style.opacity = '0';
    document.querySelector('.login-container').style.transform = 'translateY(20px)';

    setTimeout(() => {
      document.querySelector('.login-container').style.transition = 'all 0.4s ease-out';
      document.querySelector('.login-container').style.opacity = '1';
      document.querySelector('.login-container').style.transform = 'translateY(0)';
    }, 100);
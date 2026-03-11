<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - JKT48</title>
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="icon website" type="ico" href="IMG/favicon.ico">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #910707 0%, #a30606 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .forgot-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .forgot-header {
            background: linear-gradient(135deg, #cf0000 0%, #a00000 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }

        .forgot-header i {
            font-size: 3.5rem;
            margin-bottom: 15px;
            opacity: 0.9;
        }

        .forgot-header h2 {
            font-size: 2rem;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .forgot-header p {
            font-size: 0.95rem;
            opacity: 0.9;
            line-height: 1.5;
        }

        .forgot-body {
            padding: 40px 30px;
        }

        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            gap: 10px;
        }

        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #999;
            position: relative;
        }

        .step.active {
            background: #cf0000;
            color: white;
        }

        .step.completed {
            background: #28a745;
            color: white;
        }

        .step::after {
            content: '';
            position: absolute;
            width: 40px;
            height: 2px;
            background: #e0e0e0;
            left: 100%;
            top: 50%;
            transform: translateY(-50%);
        }

        .step:last-child::after {
            display: none;
        }

        .step.completed::after {
            background: #28a745;
        }

        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i.input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 1.1rem;
        }

        .form-group input {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-group input:focus {
            outline: none;
            border-color: #cf0000;
            background: white;
            box-shadow: 0 0 0 3px rgba(207, 0, 0, 0.1);
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #999;
            font-size: 1.2rem;
            transition: color 0.3s ease;
        }

        .toggle-password:hover {
            color: #cf0000;
        }

        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 0.9rem;
            color: #1565c0;
        }

        .info-box i {
            margin-right: 8px;
        }

        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-top: 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #cf0000 0%, #a00000 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(207, 0, 0, 0.3);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
            margin-top: 10px;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(108, 117, 125, 0.3);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .back-to-login {
            text-align: center;
            margin-top: 20px;
        }

        .back-to-login a {
            color: #666;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: color 0.3s ease;
        }

        .back-to-login a:hover {
            color: #cf0000;
        }

        .verification-code-input {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 20px 0;
        }

        .verification-code-input input {
            width: 50px;
            height: 60px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 600;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            background: #f8f9fa;
            transition: all 0.3s ease;
            padding: 0;
            color: #333;
        }

        .verification-code-input input:focus {
            outline: none;
            border-color: #cf0000;
            background: white;
            box-shadow: 0 0 0 3px rgba(207, 0, 0, 0.1);
        }
        
        .verification-code-input input::placeholder {
            color: transparent;
        }

        .resend-code {
            text-align: center;
            margin-top: 15px;
            font-size: 0.9rem;
            color: #666;
        }

        .resend-code a {
            color: #cf0000;
            text-decoration: none;
            font-weight: 600;
        }

        .resend-code a:hover {
            text-decoration: underline;
        }

        .resend-code.disabled a {
            color: #999;
            pointer-events: none;
        }

        .password-strength {
            margin-top: 8px;
            font-size: 0.85rem;
        }

        .strength-bar {
            height: 4px;
            border-radius: 2px;
            background: #e0e0e0;
            margin-top: 5px;
            overflow: hidden;
        }

        .strength-bar-fill {
            height: 100%;
            transition: all 0.3s ease;
            width: 0%;
        }

        .strength-weak { background: #dc3545; width: 33%; }
        .strength-medium { background: #ffc107; width: 66%; }
        .strength-strong { background: #28a745; width: 100%; }

        /* Loading spinner */
        .spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
            margin-left: 8px;
            vertical-align: middle;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (max-width: 480px) {
            .forgot-container {
                border-radius: 10px;
            }
            
            .forgot-header h2 {
                font-size: 1.6rem;
            }
            
            .forgot-body {
                padding: 30px 20px;
            }

            .verification-code-input input {
                width: 45px;
                height: 55px;
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <div class="forgot-container">
        <div class="forgot-header">
            <i class="bi bi-shield-lock-fill"></i>
            <h2>Reset Password</h2>
            <p>Don't worry, we'll help you reset your password</p>
        </div>
        <div class="forgot-body">
            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step active" id="step1Indicator">1</div>
                <div class="step" id="step2Indicator">2</div>
                <div class="step" id="step3Indicator">3</div>
            </div>

            <!-- Step 1: Enter Email -->
            <div class="form-step active" id="step1">
                <div class="info-box">
                    <i class="bi bi-info-circle-fill"></i>
                    Enter your registered email address and we'll send you a verification code.
                </div>
                
                <form id="emailForm">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-wrapper">
                            <i class="bi bi-envelope-fill input-icon"></i>
                            <input type="email" id="email" name="email" placeholder="Enter your registered email" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" id="sendCodeBtn">
                        Send Verification Code
                    </button>
                </form>

                <div class="back-to-login">
                    <a href="login.php">
                        <i class="bi bi-arrow-left"></i> Back to Login
                    </a>
                </div>
            </div>

            <!-- Step 2: Verify Code -->
            <div class="form-step" id="step2">
                <div class="info-box">
                    <i class="bi bi-info-circle-fill"></i>
                    We've sent a 6-digit verification code to <strong id="emailDisplay"></strong>
                </div>

                <form id="verifyForm">
                    <div class="form-group">
                        <label>Enter Verification Code</label>
                        <div class="verification-code-input">
                            <input type="tel" inputmode="numeric" pattern="[0-9]" maxlength="1" class="code-input" id="code1" autocomplete="off" required>
                            <input type="tel" inputmode="numeric" pattern="[0-9]" maxlength="1" class="code-input" id="code2" autocomplete="off" required>
                            <input type="tel" inputmode="numeric" pattern="[0-9]" maxlength="1" class="code-input" id="code3" autocomplete="off" required>
                            <input type="tel" inputmode="numeric" pattern="[0-9]" maxlength="1" class="code-input" id="code4" autocomplete="off" required>
                            <input type="tel" inputmode="numeric" pattern="[0-9]" maxlength="1" class="code-input" id="code5" autocomplete="off" required>
                            <input type="tel" inputmode="numeric" pattern="[0-9]" maxlength="1" class="code-input" id="code6" autocomplete="off" required>
                        </div>
                    </div>

                    <div class="resend-code" id="resendSection">
                        Didn't receive the code? <a href="#" id="resendLink">Resend Code</a>
                        <span id="countdown" style="display:none;"></span>
                    </div>

                    <button type="submit" class="btn btn-primary" id="verifyCodeBtn">
                        Verify Code
                    </button>
                    <button type="button" class="btn btn-secondary" id="backToStep1">
                        Change Email
                    </button>
                </form>
            </div>

            <!-- Step 3: Reset Password -->
            <div class="form-step" id="step3">
                <div class="info-box">
                    <i class="bi bi-info-circle-fill"></i>
                    Create a new strong password for your account.
                </div>

                <form id="resetPasswordForm">
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <div class="input-wrapper">
                            <i class="bi bi-lock-fill input-icon"></i>
                            <input type="password" id="new_password" name="new_password" placeholder="Enter new password" required>
                            <i class="bi bi-eye toggle-password" id="toggleNewPassword"></i>
                        </div>
                        <div class="password-strength">
                            <div class="strength-bar">
                                <div class="strength-bar-fill" id="strengthBar"></div>
                            </div>
                            <small id="strengthText"></small>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirm_new_password">Confirm New Password</label>
                        <div class="input-wrapper">
                            <i class="bi bi-lock-fill input-icon"></i>
                            <input type="password" id="confirm_new_password" name="confirm_new_password" placeholder="Confirm new password" required>
                            <i class="bi bi-eye toggle-password" id="toggleConfirmNewPassword"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" id="resetPasswordBtn">
                        Reset Password
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        let userEmail = '';
        let verificationCode = '';
        let countdownTimer = null;

        // Toggle password visibility
        document.getElementById('toggleNewPassword')?.addEventListener('click', function() {
            const input = document.getElementById('new_password');
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });

        document.getElementById('toggleConfirmNewPassword')?.addEventListener('click', function() {
            const input = document.getElementById('confirm_new_password');
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });

        // Password strength checker
        document.getElementById('new_password')?.addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');
            
            let strength = 0;
            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/\d/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;

            strengthBar.className = 'strength-bar-fill';
            
            if (strength <= 2) {
                strengthBar.classList.add('strength-weak');
                strengthText.textContent = 'Weak password';
                strengthText.style.color = '#dc3545';
            } else if (strength <= 3) {
                strengthBar.classList.add('strength-medium');
                strengthText.textContent = 'Medium password';
                strengthText.style.color = '#ffc107';
            } else {
                strengthBar.classList.add('strength-strong');
                strengthText.textContent = 'Strong password';
                strengthText.style.color = '#28a745';
            }
        });

        // Auto-focus next input for verification code
        const codeInputs = document.querySelectorAll('.code-input');
        codeInputs.forEach((input, index) => {
            // Prevent non-numeric input
            input.addEventListener('keypress', function(e) {
                if (!/[0-9]/.test(e.key)) {
                    e.preventDefault();
                }
            });

            input.addEventListener('input', function(e) {
                // Remove non-numeric characters
                this.value = this.value.replace(/[^0-9]/g, '');
                
                // Move to next input if filled
                if (this.value.length === 1 && index < codeInputs.length - 1) {
                    codeInputs[index + 1].focus();
                }
            });

            input.addEventListener('keydown', function(e) {
                // Move to previous input on backspace if empty
                if (e.key === 'Backspace' && this.value === '' && index > 0) {
                    codeInputs[index - 1].focus();
                }
                
                // Move to previous on left arrow
                if (e.key === 'ArrowLeft' && index > 0) {
                    codeInputs[index - 1].focus();
                }
                
                // Move to next on right arrow
                if (e.key === 'ArrowRight' && index < codeInputs.length - 1) {
                    codeInputs[index + 1].focus();
                }
            });

            // Auto-select on focus
            input.addEventListener('focus', function() {
                this.select();
            });

            // Handle paste event
            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const pastedData = e.clipboardData.getData('text').replace(/[^0-9]/g, '');
                
                if (pastedData.length === 6) {
                    codeInputs.forEach((inp, idx) => {
                        inp.value = pastedData[idx] || '';
                    });
                    codeInputs[5].focus();
                }
            });
        });

        // Step 1: Send verification code
        document.getElementById('emailForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const email = document.getElementById('email').value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailRegex.test(email)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Email',
                    text: 'Please enter a valid email address!',
                    confirmButtonColor: '#cf0000'
                });
                return;
            }

            const sendCodeBtn = document.getElementById('sendCodeBtn');
            sendCodeBtn.disabled = true;
            sendCodeBtn.innerHTML = 'Sending Code<span class="spinner"></span>';

            try {
                const formData = new FormData();
                formData.append('action', 'send_reset_code');
                formData.append('email', email);

                const response = await fetch('reset_password.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    userEmail = email;
                    verificationCode = data.code; // In production, this should be sent via email
                    
                    document.getElementById('emailDisplay').textContent = email;
                    moveToStep(2);
                    startCountdown();
                    
                    // For demo purposes, show the code
                    Swal.fire({
                        icon: 'success',
                        title: 'Code Sent!',
                        html: `Verification code sent to your email.<br><strong>Demo Code: ${data.code}</strong>`,
                        confirmButtonColor: '#cf0000'
                    });
                } else {
                    sendCodeBtn.disabled = false;
                    sendCodeBtn.innerHTML = 'Send Verification Code';
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message,
                        confirmButtonColor: '#cf0000'
                    });
                }
            } catch (error) {
                sendCodeBtn.disabled = false;
                sendCodeBtn.innerHTML = 'Send Verification Code';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again.',
                    confirmButtonColor: '#cf0000'
                });
            }
        });

        // Step 2: Verify code
        document.getElementById('verifyForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const code = Array.from(codeInputs).map(input => input.value).join('');

            if (code.length !== 6) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Code',
                    text: 'Please enter the complete 6-digit code!',
                    confirmButtonColor: '#cf0000'
                });
                return;
            }

            const verifyCodeBtn = document.getElementById('verifyCodeBtn');
            verifyCodeBtn.disabled = true;
            verifyCodeBtn.innerHTML = 'Verifying<span class="spinner"></span>';

            try {
                const formData = new FormData();
                formData.append('action', 'verify_code');
                formData.append('email', userEmail);
                formData.append('code', code);

                const response = await fetch('reset_password.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    clearInterval(countdownTimer);
                    moveToStep(3);
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Verified!',
                        text: 'Code verified successfully. Create your new password.',
                        confirmButtonColor: '#cf0000',
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    verifyCodeBtn.disabled = false;
                    verifyCodeBtn.innerHTML = 'Verify Code';
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Code',
                        text: data.message,
                        confirmButtonColor: '#cf0000'
                    });
                }
            } catch (error) {
                verifyCodeBtn.disabled = false;
                verifyCodeBtn.innerHTML = 'Verify Code';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again.',
                    confirmButtonColor: '#cf0000'
                });
            }
        });

        // Step 3: Reset password
        document.getElementById('resetPasswordForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const newPassword = document.getElementById('new_password').value.trim();
            const confirmPassword = document.getElementById('confirm_new_password').value.trim();

            if (newPassword.length < 6) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Password',
                    text: 'Password must be at least 6 characters!',
                    confirmButtonColor: '#cf0000'
                });
                return;
            }

            if (newPassword !== confirmPassword) {
                Swal.fire({
                    icon: 'error',
                    title: 'Password Mismatch',
                    text: 'Passwords do not match!',
                    confirmButtonColor: '#cf0000'
                });
                return;
            }

            const resetPasswordBtn = document.getElementById('resetPasswordBtn');
            resetPasswordBtn.disabled = true;
            resetPasswordBtn.innerHTML = 'Resetting Password<span class="spinner"></span>';

            try {
                const formData = new FormData();
                formData.append('action', 'reset_password');
                formData.append('email', userEmail);
                formData.append('new_password', newPassword);

                const response = await fetch('reset_password.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Password reset successfully! Redirecting to login...',
                        confirmButtonColor: '#cf0000',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'login.php';
                    });
                } else {
                    resetPasswordBtn.disabled = false;
                    resetPasswordBtn.innerHTML = 'Reset Password';
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message,
                        confirmButtonColor: '#cf0000'
                    });
                }
            } catch (error) {
                resetPasswordBtn.disabled = false;
                resetPasswordBtn.innerHTML = 'Reset Password';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again.',
                    confirmButtonColor: '#cf0000'
                });
            }
        });

        // Back to step 1
        document.getElementById('backToStep1').addEventListener('click', function() {
            clearInterval(countdownTimer);
            moveToStep(1);
            // Clear code inputs
            codeInputs.forEach(input => input.value = '');
        });

        // Resend code
        document.getElementById('resendLink').addEventListener('click', async function(e) {
            e.preventDefault();

            const formData = new FormData();
            formData.append('action', 'send_reset_code');
            formData.append('email', userEmail);

            try {
                const response = await fetch('reset_password.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    verificationCode = data.code;
                    startCountdown();
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Code Resent!',
                        html: `New verification code sent.<br><strong>Demo Code: ${data.code}</strong>`,
                        confirmButtonColor: '#cf0000',
                        timer: 3000
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to resend code. Please try again.',
                    confirmButtonColor: '#cf0000'
                });
            }
        });

        // Move between steps
        function moveToStep(step) {
            // Hide all steps
            document.querySelectorAll('.form-step').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.step').forEach(s => s.classList.remove('active', 'completed'));

            // Show current step
            document.getElementById(`step${step}`).classList.add('active');
            document.getElementById(`step${step}Indicator`).classList.add('active');

            // Mark previous steps as completed
            for (let i = 1; i < step; i++) {
                document.getElementById(`step${i}Indicator`).classList.add('completed');
            }
        }

        // Countdown timer for resend
        function startCountdown() {
            let seconds = 60;
            const resendSection = document.getElementById('resendSection');
            const resendLink = document.getElementById('resendLink');
            const countdown = document.getElementById('countdown');

            resendSection.classList.add('disabled');
            resendLink.style.display = 'none';
            countdown.style.display = 'inline';

            countdownTimer = setInterval(() => {
                seconds--;
                countdown.textContent = `Resend available in ${seconds}s`;

                if (seconds <= 0) {
                    clearInterval(countdownTimer);
                    resendSection.classList.remove('disabled');
                    resendLink.style.display = 'inline';
                    countdown.style.display = 'none';
                }
            }, 1000);
        }
    </script>
</body>
</html>
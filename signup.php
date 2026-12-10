<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/session.php';

$errors = [];
$full_name = '';
$student_id = '';
$email = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $student_id = trim($_POST['student_id'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($full_name === '' || !preg_match('/^[a-zA-Z\x{0600}-\x{06FF}\s]{3,50}$/u', $full_name)) {
        $errors[] = 'Full name must be between 3 and 50 letters.';
    }

    if (!preg_match('/^\d{9}$/', $student_id)) {
        $errors[] = 'Student ID must be exactly 9 digits.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (!preg_match('/^05\d{8}$/', $phone)) {
        $errors[] = 'Phone number must start with 05 and be 10 digits.';
    }

    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $password)) {
        $errors[] = 'Password must be at least 8 characters with uppercase, lowercase, and a number.';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = :email OR student_id = :student_id LIMIT 1');
        $checkStmt->execute([
            ':email' => $email,
            ':student_id' => $student_id
        ]);

        if ($checkStmt->fetch()) {
            $errors[] = 'An account with this email or student ID already exists.';
        }
    }

    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $insertStmt = $pdo->prepare('
            INSERT INTO users (full_name, student_id, email, phone, password_hash)
            VALUES (:full_name, :student_id, :email, :phone, :password_hash)
        ');

        $insertStmt->execute([
            ':full_name' => $full_name,
            ':student_id' => $student_id,
            ':email' => $email,
            ':phone' => $phone,
            ':password_hash' => $password_hash
        ]);

        session_regenerate_id(true);
        $_SESSION['UserID'] = (int) $pdo->lastInsertId();
        $_SESSION['user_name'] = $full_name;
        $_SESSION['student_id'] = $student_id;
        $_SESSION['user_email'] = $email;

        setMessage('Account created successfully. Welcome, ' . $full_name . '!');
        header('Location: index.php');
        exit;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="rooms-section">
    <h2>Create Student Account</h2>
    <p>Register your student account details to book study rooms.</p>

    <?php if (!empty($errors)): ?>
        <div class="error-box" role="alert">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form id="signupForm" action="signup.php" method="POST" novalidate>
        <div class="form-group">
            <label for="full_name">Full Name *</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?>" required>
            <span class="error-message" id="fullNameError"></span>
        </div>

        <div class="form-group">
            <label for="student_id">Student ID *</label>
            <input type="text" id="student_id" name="student_id" value="<?php echo htmlspecialchars($student_id, ENT_QUOTES, 'UTF-8'); ?>" required>
            <span class="error-message" id="studentIdError"></span>
        </div>

        <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>
            <span class="error-message" id="emailError"></span>
            <span class="email-status" id="emailLiveStatus"></span>
        </div>

        <div class="form-group">
            <label for="phone">Phone Number *</label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>" required>
            <span class="error-message" id="phoneError"></span>
        </div>

        <div class="form-group">
            <label for="password">Password *</label>
            <input type="password" id="password" name="password" required>
            <span class="error-message" id="passwordError"></span>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password *</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
            <span class="error-message" id="confirmPasswordError"></span>
        </div>

        <button type="submit" class="btn-book">Create Account</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('signupForm');
        const fullNameInput = document.getElementById('full_name');
        const studentIdInput = document.getElementById('student_id');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirm_password');
        const liveStatus = document.getElementById('emailLiveStatus');

        let emailAvailable = true;
        let emailCheckTimer = null;

        const setError = (input, errorId, msg) => {
            document.getElementById(errorId).textContent = msg;
            input.classList.toggle('input-error', Boolean(msg));
        };

        const checkEmailAvailability = async () => {
            const val = emailInput.value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            liveStatus.textContent = '';

            if (!emailRegex.test(val)) {
                emailAvailable = false;
                return;
            }

            liveStatus.textContent = 'Checking email availability...';

            try {
                const body = new URLSearchParams({ email: val });
                const res = await fetch('check_email.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: body.toString()
                });
                const data = await res.json();
                emailAvailable = Boolean(data.available);
                liveStatus.textContent = data.message || '';
            } catch (err) {
                liveStatus.textContent = 'Could not check email right now.';
            }
        };

        emailInput.addEventListener('input', () => {
            clearTimeout(emailCheckTimer);
            emailCheckTimer = setTimeout(checkEmailAvailability, 350);
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            let valid = true;

            const nameVal = fullNameInput.value.trim();
            if (!/^[a-zA-Z\u0600-\u06FF\s]{3,50}$/.test(nameVal)) {
                setError(fullNameInput, 'fullNameError', 'Full name must be 3 to 50 letters.');
                valid = false;
            } else {
                setError(fullNameInput, 'fullNameError', '');
            }

            const idVal = studentIdInput.value.trim();
            if (!/^\d{9}$/.test(idVal)) {
                setError(studentIdInput, 'studentIdError', 'Student ID must be exactly 9 digits.');
                valid = false;
            } else {
                setError(studentIdInput, 'studentIdError', '');
            }

            const emailVal = emailInput.value.trim();
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                setError(emailInput, 'emailError', 'Please enter a valid email address.');
                valid = false;
            } else {
                await checkEmailAvailability();
                if (!emailAvailable) {
                    setError(emailInput, 'emailError', 'This email is not available.');
                    valid = false;
                } else {
                    setError(emailInput, 'emailError', '');
                }
            }

            const phoneVal = phoneInput.value.trim();
            if (!/^05\d{8}$/.test(phoneVal)) {
                setError(phoneInput, 'phoneError', 'Phone must start with 05 and contain 10 digits.');
                valid = false;
            } else {
                setError(phoneInput, 'phoneError', '');
            }

            const passVal = passwordInput.value;
            if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/.test(passVal)) {
                setError(passwordInput, 'passwordError', 'Min 8 chars with uppercase, lowercase, and a number.');
                valid = false;
            } else {
                setError(passwordInput, 'passwordError', '');
            }

            if (confirmInput.value === '' || confirmInput.value !== passVal) {
                setError(confirmInput, 'confirmPasswordError', 'Passwords do not match.');
                valid = false;
            } else {
                setError(confirmInput, 'confirmPasswordError', '');
            }

            if (valid) {
                form.submit();
            }
        });
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
      

<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/session.php';

$errorMessage = '';
$Email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Email = trim($_POST['Email'] ?? '');
    $Password = $_POST['Password'] ?? '';

    if ($Email === '' || !filter_var($Email, FILTER_VALIDATE_EMAIL) || $Password === '') {
        $errorMessage = 'Please enter a valid email address and password.';
    } else {
        $stmt = $conn->prepare('SELECT UserID, FullName, StudentID, Email, PasswordHash FROM Users WHERE Email = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('s', $Email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result ? $result->fetch_assoc() : null;
            $stmt->close();

            if ($user && password_verify($Password, $user['PasswordHash'])) {
                session_regenerate_id(true);
                $_SESSION['UserID'] = (int) $user['UserID'];
                $_SESSION['FullName'] = $user['FullName'];
                $_SESSION['StudentID'] = $user['StudentID'];
                $_SESSION['Email'] = $user['Email'];

                setMessage('Welcome back, ' . $user['FullName'] . '!');
                header('Location: index.php');
                exit;
            } else {
                $errorMessage = 'Invalid email or password.';
            }
        } else {
            $errorMessage = 'Database error while signing in: ' . $conn->error;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="rooms-section">
    <h2>Student Login</h2>
    <p>Sign in with your registered email and password to manage your room bookings.</p>

    <?php if ($errorMessage !== ''): ?>
        <div class="error-box" role="alert">
            <?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <form id="loginForm" action="login.php" method="POST" novalidate>
        <div class="form-group">
            <label for="Email">Email Address *</label>
            <input type="email" id="Email" name="Email" value="<?php echo htmlspecialchars($Email, ENT_QUOTES, 'UTF-8'); ?>" required>
            <span class="error-message" id="LoginEmailError"></span>
        </div>

        <div class="form-group">
            <label for="Password">Password *</label>
            <input type="password" id="Password" name="Password" required>
            <span class="error-message" id="LoginPasswordError"></span>
        </div>

        <button type="submit" class="btn-book">Login</button>
    </form>

    <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('loginForm');
        const EmailInput = document.getElementById('Email');
        const PasswordInput = document.getElementById('Password');

        const setError = (input, errorId, msg) => {
            const el = document.getElementById(errorId);
            if (el) el.textContent = msg;
            input.classList.toggle('input-error', Boolean(msg));
        };

        form.addEventListener('submit', (e) => {
            let valid = true;

            const emailVal = EmailInput.value.trim();
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                setError(EmailInput, 'LoginEmailError', 'Please enter a valid email address.');
                valid = false;
            } else {
                setError(EmailInput, 'LoginEmailError', '');
            }

            if (PasswordInput.value.length < 6) {
                setError(PasswordInput, 'LoginPasswordError', 'Password must be at least 6 characters.');
                valid = false;
            } else {
                setError(PasswordInput, 'LoginPasswordError', '');
            }

            if (!valid) {
                e.preventDefault();
            }
        });
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

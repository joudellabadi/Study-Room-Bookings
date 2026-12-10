<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/session.php';

$errorMessage = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $errorMessage = 'Please enter a valid email address and password.';
    } else {
        $stmt = $pdo->prepare('SELECT id, full_name, student_id, email, password_hash FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['UserID'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['student_id'] = $user['student_id'];
            $_SESSION['user_email'] = $user['email'];

            setMessage('Welcome back, ' . $user['full_name'] . '!');
            header('Location: index.php');
            exit;
        } else {
            $errorMessage = 'Invalid email or password.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="form-container">
    <h2>Student Login</h2>

    <?php if ($errorMessage !== ''): ?>
        <div class="error-box" role="alert">
            <?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <form id="loginForm" action="login.php" method="POST" novalidate>
        <div class="form-group">
            <label for="email">University Email *</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>
            <span class="error-message" id="loginEmailError"></span>
        </div>

        <div class="form-group">
            <label for="password">Password *</label>
            <input type="password" id="password" name="password" required>
            <span class="error-message" id="loginPasswordError"></span>
        </div>

        <button type="submit" class="btn-submit">Login</button>
    </form>

    <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('loginForm');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');

        const setError = (input, errorId, msg) => {
            document.getElementById(errorId).textContent = msg;
            input.classList.toggle('input-error', Boolean(msg));
        };

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            let valid = true;

            const emailVal = emailInput.value.trim();
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                setError(emailInput, 'loginEmailError', 'Please enter a valid email address.');
                valid = false;
            } else {
                setError(emailInput, 'loginEmailError', '');
            }

            if (passwordInput.value.length < 8) {
                setError(passwordInput, 'loginPasswordError', 'Password must be at least 8 characters.');
                valid = false;
            } else {
                setError(passwordInput, 'loginPasswordError', '');
            }

            if (valid) {
                form.submit();
            }
        });
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

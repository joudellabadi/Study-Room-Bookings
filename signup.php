<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/session.php';

$errors = [];
$FullName = '';
$StudentID = '';
$Email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $FullName = trim($_POST['FullName'] ?? '');
    $StudentID = trim($_POST['StudentID'] ?? '');
    $Email = trim($_POST['Email'] ?? '');
    $Password = $_POST['Password'] ?? '';
    $ConfirmPassword = $_POST['ConfirmPassword'] ?? '';

    if ($FullName === '' || mb_strlen($FullName, 'UTF-8') < 2 || mb_strlen($FullName, 'UTF-8') > 100) {
        $errors[] = 'Full name must be between 2 and 100 characters.';
    }

    if ($StudentID === '' || !preg_match('/^[A-Za-z0-9_-]{3,30}$/', $StudentID)) {
        $errors[] = 'Student ID must be 3 to 30 letters or numbers (e.g., S10011 or 221000123).';
    }

    if ($Email === '' || !filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (strlen($Password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if ($Password !== $ConfirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $checkStmt = $conn->prepare('SELECT UserID FROM Users WHERE Email = ? OR StudentID = ? LIMIT 1');
        if ($checkStmt) {
            $checkStmt->bind_param('ss', $Email, $StudentID);
            $checkStmt->execute();
            $checkStmt->store_result();

            if ($checkStmt->num_rows > 0) {
                $errors[] = 'An account with this Email or Student ID already exists.';
            }
            $checkStmt->close();
        } else {
            $errors[] = 'Database error while checking existing account: ' . $conn->error;
        }
    }

    if (empty($errors)) {
        $PasswordHash = password_hash($Password, PASSWORD_DEFAULT);

        $insertStmt = $conn->prepare('
            INSERT INTO Users (FullName, StudentID, Email, PasswordHash)
            VALUES (?, ?, ?, ?)
        ');

        if ($insertStmt) {
            $insertStmt->bind_param('ssss', $FullName, $StudentID, $Email, $PasswordHash);

            if ($insertStmt->execute()) {
                $newUserId = (int) $conn->insert_id;
                $insertStmt->close();

                session_regenerate_id(true);
                $_SESSION['UserID'] = $newUserId;
                $_SESSION['FullName'] = $FullName;
                $_SESSION['StudentID'] = $StudentID;
                $_SESSION['Email'] = $Email;

                setMessage('Account created successfully. Welcome, ' . $FullName . '!');
                header('Location: index.php');
                exit;
            } else {
                $errors[] = 'Could not create account: ' . $insertStmt->error;
                $insertStmt->close();
            }
        } else {
            $errors[] = 'Database error while preparing insert: ' . $conn->error;
        }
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
            <label for="FullName">Full Name *</label>
            <input type="text" id="FullName" name="FullName" value="<?php echo htmlspecialchars($FullName, ENT_QUOTES, 'UTF-8'); ?>" required>
            <span class="error-message" id="FullNameError"></span>
        </div>

        <div class="form-group">
            <label for="StudentID">Student ID *</label>
            <input type="text" id="StudentID" name="StudentID" value="<?php echo htmlspecialchars($StudentID, ENT_QUOTES, 'UTF-8'); ?>" required>
            <span class="error-message" id="StudentIDError"></span>
        </div>

        <div class="form-group">
            <label for="Email">Email Address *</label>
            <input type="email" id="Email" name="Email" value="<?php echo htmlspecialchars($Email, ENT_QUOTES, 'UTF-8'); ?>" required>
            <span class="error-message" id="EmailError"></span>
            <span class="email-status" id="EmailLiveStatus"></span>
        </div>

        <div class="form-group">
            <label for="Password">Password *</label>
            <input type="password" id="Password" name="Password" required>
            <span class="error-message" id="PasswordError"></span>
        </div>

        <div class="form-group">
            <label for="ConfirmPassword">Confirm Password *</label>
            <input type="password" id="ConfirmPassword" name="ConfirmPassword" required>
            <span class="error-message" id="ConfirmPasswordError"></span>
        </div>

        <button type="submit" class="btn-book">Create Account</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('signupForm');
        const FullNameInput = document.getElementById('FullName');
        const StudentIDInput = document.getElementById('StudentID');
        const EmailInput = document.getElementById('Email');
        const PasswordInput = document.getElementById('Password');
        const ConfirmPasswordInput = document.getElementById('ConfirmPassword');
        const liveStatus = document.getElementById('EmailLiveStatus');

        let emailCheckTimer = null;

        const setError = (input, errorId, msg) => {
            const el = document.getElementById(errorId);
            if (el) el.textContent = msg;
            input.classList.toggle('input-error', Boolean(msg));
        };

        const checkEmailAvailability = async () => {
            const val = EmailInput.value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (liveStatus) liveStatus.textContent = '';

            if (!emailRegex.test(val)) return;

            if (liveStatus) liveStatus.textContent = 'Checking email availability...';

            try {
                const body = new URLSearchParams({ Email: val });
                const res = await fetch('check_email.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: body.toString()
                });
                const data = await res.json();
                if (liveStatus) liveStatus.textContent = data.message || '';
            } catch (err) {
                if (liveStatus) liveStatus.textContent = '';
            }
        };

        EmailInput.addEventListener('input', () => {
            clearTimeout(emailCheckTimer);
            emailCheckTimer = setTimeout(checkEmailAvailability, 350);
        });

        form.addEventListener('submit', (e) => {
            let valid = true;

            const nameVal = FullNameInput.value.trim();
            if (nameVal.length < 2) {
                setError(FullNameInput, 'FullNameError', 'Full name must be at least 2 characters.');
                valid = false;
            } else {
                setError(FullNameInput, 'FullNameError', '');
            }

            const idVal = StudentIDInput.value.trim();
            if (!/^[A-Za-z0-9_-]{3,30}$/.test(idVal)) {
                setError(StudentIDInput, 'StudentIDError', 'Student ID must be 3 to 30 letters or numbers.');
                valid = false;
            } else {
                setError(StudentIDInput, 'StudentIDError', '');
            }

            const emailVal = EmailInput.value.trim();
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                setError(EmailInput, 'EmailError', 'Please enter a valid email address.');
                valid = false;
            } else {
                setError(EmailInput, 'EmailError', '');
            }

            const passVal = PasswordInput.value;
            if (passVal.length < 6) {
                setError(PasswordInput, 'PasswordError', 'Password must be at least 6 characters.');
                valid = false;
            } else {
                setError(PasswordInput, 'PasswordError', '');
            }

            if (ConfirmPasswordInput.value !== passVal) {
                setError(ConfirmPasswordInput, 'ConfirmPasswordError', 'Passwords do not match.');
                valid = false;
            } else {
                setError(ConfirmPasswordInput, 'ConfirmPasswordError', '');
            }

            if (!valid) {
                e.preventDefault();
            }
        });
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

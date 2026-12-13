<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signing in with Google — Traveler</title>
</head>
<body style="font-family: system-ui, sans-serif; display: flex; min-height: 100vh; align-items: center; justify-content: center; background: #fafaf9; color: #1e293b;">
    <div style="text-align: center;">
        <p style="font-size: 14px; font-weight: 600;">Completing Google sign-in...</p>
    </div>
    <script>
        (function () {
            try {
                localStorage.setItem('traveler_token', @js($token));
                localStorage.setItem('traveler_user', JSON.stringify(@js($user)));
            } catch (e) {}
            window.location.replace(@js($redirect ?: '/'));
        })();
    </script>
</body>
</html>

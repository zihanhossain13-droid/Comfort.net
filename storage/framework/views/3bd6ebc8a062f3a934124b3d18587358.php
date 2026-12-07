<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Comfort</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: #f4f2f8; color: #241b2f; font: 15px/1.5 Arial, sans-serif; }
        .login-card { width: min(100%, 430px); padding: 36px; background: #fff; border: 1px solid #e5dfed; border-radius: 16px; box-shadow: 0 16px 48px rgba(39, 17, 59, .12); }
        .brand-logo { display: block; width: 176px; max-width: 70%; height: auto; margin: 0 auto 18px; animation: logoTextGlow 2.8s ease-in-out infinite; }
        .brand { margin: 0 0 8px; color: #42136a; font-size: 14px; font-weight: 800; letter-spacing: .12em; text-align: center; text-transform: uppercase; animation: brandReveal .9s ease-out both; }
        @keyframes logoTextGlow { 0%, 100% { transform: scale(1); filter: drop-shadow(0 0 0 rgba(245, 125, 0, 0)); } 50% { transform: scale(1.035); filter: drop-shadow(0 4px 10px rgba(245, 125, 0, .28)); } }
        @keyframes brandReveal { from { opacity: 0; transform: translateY(8px); letter-spacing: .24em; } to { opacity: 1; transform: translateY(0); letter-spacing: .12em; } }
        h1 { margin: 0 0 8px; font-size: 28px; }
        .intro { margin: 0 0 26px; color: #706879; }
        label { display: block; margin: 16px 0 7px; font-weight: 700; }
        input[type="text"], input[type="password"] { width: 100%; height: 48px; padding: 0 13px; border: 1px solid #d8d1df; border-radius: 8px; font: inherit; }
        input:focus { outline: 2px solid #d9c5ee; border-color: #6d35b5; }
        .error { margin: 14px 0; padding: 10px 12px; border-radius: 7px; background: #fff0f0; color: #a32323; }
        .remember { display: flex; align-items: center; gap: 8px; margin: 16px 0 20px; color: #625b69; }
        button { width: 100%; min-height: 48px; border: 0; border-radius: 8px; background: #4d1978; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
        button:hover { background: #381057; }
        .back { display: block; margin-top: 20px; color: #6d35b5; text-align: center; text-decoration: none; }
        @media (max-width: 480px) { .login-card { padding: 26px 20px; } }
        @media (prefers-reduced-motion: reduce) { .brand-logo, .brand { animation: none; } }
    </style>
</head>
<body>
    <main class="login-card">
        <img class="brand-logo" src="<?php echo e(asset('images/logo.jpg')); ?>" alt="Comfort">
        <p class="brand">Comfort Admin</p>
        <h1>Admin Login</h1>
        <p class="intro">Sign in with an administrator account to continue.</p>

        <?php if($errors->any()): ?>
            <div class="error" role="alert"><?php echo e($errors->first()); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('admin.login.submit')); ?>">
            <?php echo csrf_field(); ?>
            <label for="email">Email or mobile number</label>
            <input id="email" name="email" type="text" value="<?php echo e(old('email')); ?>" autocomplete="username" required autofocus>

            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>

            <label class="remember"><input type="checkbox" name="remember" value="1"> Remember me</label>
            <button type="submit">Sign in to Admin</button>
        </form>

        <a class="back" href="<?php echo e(url('/')); ?>">Back to store</a>
    </main>
</body>
</html>
<?php /**PATH /home/comfortfoam/newcomfort/resources/views/admin/login.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Home | Premium Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #ffffff;
            --text-main: #1d1d1f;
            --text-sub: #86868b;
            --border-color: #d2d2d7;
            --accent-blue: #0071e3;
            --input-bg: #f5f5f7;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }

        body {
            background-color: var(--bg-color);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--text-main);
        }

        .main-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
            text-align: center;
        }

        /* Minimal Logo Section */
        .logo-wrap {
            margin-bottom: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .icon-circle {
            width: 56px;
            height: 56px;
            border: 1px solid var(--border-color);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            background: white;
        }
        .icon-circle svg { width: 28px; height: 28px; fill: var(--text-main); }

        h1 { font-size: 24px; font-weight: 700; letter-spacing: -0.5px; margin-bottom: 8px; }
        p.subtitle { color: var(--text-sub); font-size: 15px; margin-bottom: 35px; }

        .input-group { margin-bottom: 12px; position: relative; }
        
        /* Sleek Inputs */
        input, select {
            width: 100%;
            padding: 16px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            font-size: 15px;
            outline: none;
            transition: all 0.2s ease;
            color: var(--text-main);
            background: white;
        }

        input:focus, select:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 4px rgba(0, 113, 227, 0.1);
        }

        .name-row { display: flex; gap: 10px; margin-bottom: 0px; }

        /* Solid Black Button for Professional Look */
        .btn-primary {
            width: 100%;
            padding: 16px;
            background: var(--text-main);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        .btn-primary:hover { opacity: 0.9; transform: scale(0.99); }

        .divider {
            margin: 25px 0;
            font-size: 13px;
            color: var(--text-sub);
            display: flex;
            align-items: center;
        }
        .divider::before, .divider::after { content: ""; flex: 1; height: 1px; background: #eee; }
        .divider span { padding: 0 10px; }

        /* Google Button Style */
        .google-btn {
            width: 100%;
            padding: 14px;
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .google-btn:hover { background: #fafafa; }
        .google-btn img { width: 18px; }

        .footer { margin-top: 30px; font-size: 14px; color: var(--text-sub); }
        .footer a { color: var(--accent-blue); text-decoration: none; font-weight: 500; }
    </style>
</head>
<body>

<div class="main-container">
    <div class="logo-wrap">
        <div class="icon-circle">
            <svg viewBox="0 0 24 24"><path d="M12 3L4 9v12h5v-7h6v7h5V9l-8-6z"/></svg>
        </div>
        <h1>Smart Home ID</h1>
        <p class="subtitle">One account for all your smart devices.</p>
    </div>

    <form>
        <div class="input-group">
            <input type="text" placeholder="Full Name" required>
        </div>

        <div class="input-group">
            <input type="email" placeholder="Email address" required>
        </div>

        <div class="input-group">
            <select required>
                <option value="" disabled selected>Select Service Area</option>
                <option>Smart Kitchen</option>
                <option>Home Security</option>
                <option>Climate Control</option>
                <option>Energy Management</option>
            </select>
        </div>

        <div class="input-group">
            <input type="password" placeholder="Password" required>
        </div>

        <div class="input-group">
            <input type="password" placeholder="Confirm Password" required>
        </div>

        <button type="submit" class="btn-primary">Create Smart ID</button>

        <div class="divider"><span>OR</span></div>

        <button type="button" class="google-btn">
            <img src="https://www.svgrepo.com/show/355037/google.svg" alt="Google">
            Continue with Google
        </button>
    </form>

    <div class="footer">
        Already have a Smart ID? <a href="#">Sign in</a>
    </div>
</div>

</body>
</html>
<?php
/**
 * CrashX Predictor Gold - Premium Edition
 * Realistic Prediction Logic
 * Powered by OLD-STUDIO
 * Redesigned with smooth wallpaper-site style
 */

// Realistic prediction algorithm
function getPrediction($results) {
    if (count($results) < 4) return "0.00x";
    
    $numericResults = array_map('floatval', $results);
    
    // Filter out extreme outliers
    sort($numericResults);
    $n = count($numericResults);
    
    // Remove top and bottom 25% to get realistic middle values
    $start = (int)($n * 0.25);
    $end = (int)($n * 0.75);
    $filtered = array_slice($numericResults, $start, $end - $start);
    
    if (empty($filtered)) {
        $filtered = $numericResults;
    }
    
    // Calculate base average
    $avg = array_sum($filtered) / count($filtered);
    
    // Create seed from data
    $seed = (int)(array_sum($numericResults) * 1000) % 2147483647;
    mt_srand($seed);
    
    // Realistic variance (±5-12%)
    $variance = mt_rand(88, 112) / 100;
    $prediction = $avg * $variance;
    
    // Realistic bounds
    if ($prediction < 1.05) {
        $prediction = mt_rand(105, 145) / 100; // 1.05x - 1.45x
    } elseif ($prediction > 6.5) {
        $prediction = mt_rand(250, 450) / 100; // 2.50x - 4.50x
    }
    
    // Add slight randomness for realism
    $randomFactor = mt_rand(98, 102) / 100;
    $prediction = $prediction * $randomFactor;
    
    // Final bounds check
    if ($prediction < 1.01) $prediction = 1.15;
    if ($prediction > 5.0) $prediction = 4.85;
    
    return number_format($prediction, 2) . "x";
}

$prediction = "";
$results = ["", "", "", ""];
$message = "";
$messageType = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $results = [
        $_POST['res1'] ?? "",
        $_POST['res2'] ?? "",
        $_POST['res3'] ?? "",
        $_POST['res4'] ?? ""
    ];
    
    if (isset($_POST['predict'])) {
        $filtered = array_filter($results);
        if (count($filtered) >= 4) {
            $prediction = getPrediction($filtered);
            $message = "Prediction calculated successfully!";
            $messageType = "success";
        } else {
            $message = "Please enter all 4 results";
            $messageType = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CrashX AI - Premium Predictor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6c63ff;
            --primary-dark: #5449ea;
            --secondary: #8f5eff;
            --success: #16a34a;
            --danger: #ef4444;
            --dark: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --light: #f8fafc;
            --surface: #ffffff;
            --shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
            --shadow-lg: 0 24px 55px rgba(108, 99, 255, 0.12);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1e293b;
            background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 100%);
            display: flex;
            flex-direction: column;
        }

        /* ── NAVBAR ── */
        .navbar {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 8px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 0.95rem;
            color: var(--primary) !important;
            display: flex;
            align-items: center;
            gap: 7px;
            letter-spacing: -0.01em;
            text-decoration: none;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            font-size: 1rem;
            box-shadow: 0 8px 20px rgba(108, 99, 255, 0.2);
        }

        .badge-online {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(22, 163, 74, 0.1);
            color: var(--success);
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .badge-online::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--success);
            animation: pulse-dot 2s ease-in-out infinite;
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        /* ── PAGE HEADER ── */
        .page-header {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 14px 0;
        }

        .page-header h1 {
            font-size: 1.1rem;
            font-weight: 800;
            margin: 0;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-header h1 i {
            color: var(--primary);
        }

        /* ── MAIN CONTENT ── */
        .main-content {
            flex: 1;
            padding: 24px 0 30px;
        }

        /* ── PREDICTOR CARD ── */
        .predictor-card {
            background: var(--surface);
            border-radius: 24px;
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: var(--shadow);
            overflow: hidden;
            max-width: 520px;
            margin: 0 auto;
        }

        .predictor-header {
            padding: 28px 28px 20px;
            border-bottom: 1px solid var(--border);
        }

        .predictor-header h2 {
            font-size: 1.4rem;
            font-weight: 900;
            color: var(--dark);
            margin: 0 0 6px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .predictor-header h2 i {
            color: var(--primary);
            font-size: 1.3rem;
        }

        .predictor-header p {
            font-size: 0.88rem;
            color: var(--muted);
            margin: 0;
            font-weight: 500;
        }

        .predictor-body {
            padding: 28px;
        }

        /* ── INPUT GRID ── */
        .input-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 28px;
        }

        .input-group-custom {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .input-group-custom label {
            font-weight: 800;
            font-size: 0.82rem;
            color: var(--dark);
        }

        .input-box {
            width: 100%;
            border: 1px solid var(--border);
            background: var(--light);
            border-radius: 16px;
            padding: 14px 12px;
            text-align: center;
            font-family: 'Inter', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary);
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .input-box::placeholder {
            color: #94a3b8;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .input-box:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(108, 99, 255, 0.12);
            background: #fff;
        }

        .input-box:valid {
            border-color: rgba(22, 163, 74, 0.3);
        }

        /* ── DISPLAY AREA ── */
        .display-area {
            background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
            border-radius: 20px;
            border: 1px solid var(--border);
            padding: 30px 24px;
            text-align: center;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
        }

        .display-area::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(to right, var(--primary), var(--secondary), #ec4899);
        }

        .display-label {
            font-size: 0.78rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .display-value {
            font-size: 3.2rem;
            font-weight: 900;
            color: var(--dark);
            letter-spacing: 2px;
            line-height: 1.1;
        }

        .display-value.active {
            color: var(--primary);
            text-shadow: 0 0 30px rgba(108, 99, 255, 0.15);
        }

        .display-sub {
            font-size: 0.82rem;
            color: var(--muted);
            margin-top: 8px;
            font-weight: 600;
        }

        /* ── LOADER ── */
        #loader {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 10;
            backdrop-filter: blur(4px);
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(108, 99, 255, 0.12);
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-bottom: 12px;
        }

        @keyframes spin {
            100% { transform: rotate(360deg); }
        }

        .loader-text {
            font-size: 0.82rem;
            color: var(--primary);
            letter-spacing: 2px;
            font-weight: 700;
            animation: pulse-text 1.5s ease-in-out infinite;
        }

        @keyframes pulse-text {
            0%, 100% { opacity: 0.6; }
            50% { opacity: 1; }
        }

        /* ── ALERT ── */
        .alert-custom {
            border-radius: 16px;
            padding: 14px 18px;
            margin-bottom: 20px;
            font-weight: 700;
            font-size: 0.88rem;
            border: 1px solid transparent;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-custom i {
            font-size: 1rem;
        }

        .alert-success {
            background: rgba(22, 163, 74, 0.08);
            color: #166534;
            border-color: rgba(22, 163, 74, 0.15);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.08);
            color: #991b1b;
            border-color: rgba(239, 68, 68, 0.12);
        }

        /* ── BUTTONS ── */
        .btn-predict {
            width: 100%;
            border: none;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            border-radius: 16px;
            padding: 15px 20px;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 12px 28px rgba(108, 99, 255, 0.2);
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-predict:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 36px rgba(108, 99, 255, 0.3);
            color: #fff;
        }

        .btn-predict:active {
            transform: translateY(0);
        }

        .btn-register {
            width: 100%;
            border: 1px solid var(--border);
            background: var(--light);
            color: var(--dark);
            border-radius: 16px;
            padding: 13px 18px;
            font-family: 'Inter', sans-serif;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
            margin-bottom: 10px;
        }

        .btn-register:hover {
            background: #eef2ff;
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-1px);
        }

        .btn-whatsapp {
            width: 100%;
            border: none;
            background: linear-gradient(135deg, #25D366, #20BA5A);
            color: #fff;
            border-radius: 16px;
            padding: 13px 18px;
            font-family: 'Inter', sans-serif;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.2);
        }

        .btn-whatsapp:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 28px rgba(37, 211, 102, 0.3);
            color: #fff;
        }

        /* ── FOOTER ── */
        .site-footer {
            background: #fff;
            border-top: 1px solid var(--border);
            padding: 14px 0;
        }

        .footer-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .footer-copy {
            font-size: 0.82rem;
            color: var(--muted);
        }

        .footer-links {
            display: flex;
            gap: 16px;
        }

        .footer-links a {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            color: var(--muted);
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        .footer-links a.whatsapp-link {
            color: #25d366;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 576px) {
            .input-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 8px;
            }

            .input-box {
                padding: 12px 8px;
                font-size: 0.95rem;
            }

            .input-group-custom label {
                font-size: 0.75rem;
            }

            .display-value {
                font-size: 2.6rem;
            }

            .predictor-body {
                padding: 20px;
            }

            .predictor-header {
                padding: 22px 20px 16px;
            }

            .predictor-header h2 {
                font-size: 1.2rem;
            }

            .navbar-brand span {
                display: none;
            }

            .badge-online {
                font-size: 0.7rem;
                padding: 5px 10px;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="container d-flex align-items-center justify-content-between">
        <a class="navbar-brand" href="#">
            <span class="brand-icon"><i class="fas fa-rocket"></i></span>
            <span>CrashX AI</span>
        </a>
        <div class="badge-online">ALGORITHM ACTIVE</div>
    </div>
</nav>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-chart-line"></i> PREMIUM PREDICTOR</h1>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="container">
        <div class="predictor-card">

            <!-- CARD HEADER -->
            <div class="predictor-header">
                <h2><i class="fas fa-brain"></i> Enter Results</h2>
                <p>Input the last 4 crash results to get an AI prediction</p>
            </div>

            <!-- CARD BODY -->
            <div class="predictor-body">

                <?php if ($message): ?>
                    <div class="alert-custom alert-<?php echo $messageType; ?>">
                        <i class="fas <?php echo $messageType === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form id="aiForm" method="POST">
                    <!-- INPUTS -->
                    <div class="input-grid">
                        <div class="input-group-custom">
                            <label>R1</label>
                            <input type="number" step="0.01" name="res1" id="res1" class="input-box" placeholder="1.45" value="<?php echo htmlspecialchars($results[0]); ?>" required>
                        </div>
                        <div class="input-group-custom">
                            <label>R2</label>
                            <input type="number" step="0.01" name="res2" id="res2" class="input-box" placeholder="2.30" value="<?php echo htmlspecialchars($results[1]); ?>" required>
                        </div>
                        <div class="input-group-custom">
                            <label>R3</label>
                            <input type="number" step="0.01" name="res3" id="res3" class="input-box" placeholder="1.80" value="<?php echo htmlspecialchars($results[2]); ?>" required>
                        </div>
                        <div class="input-group-custom">
                            <label>R4</label>
                            <input type="number" step="0.01" name="res4" id="res4" class="input-box" placeholder="2.15" value="<?php echo htmlspecialchars($results[3]); ?>" required>
                        </div>
                    </div>

                    <!-- DISPLAY -->
                    <div class="display-area">
                        <div id="loader">
                            <div class="spinner"></div>
                            <div class="loader-text">ANALYZING...</div>
                        </div>
                        <div class="display-label">Next Prediction</div>
                        <div class="display-value <?php echo $prediction ? 'active' : ''; ?>"><?php echo $prediction ?: '----'; ?></div>
                        <div class="display-sub">
                            <?php echo $prediction ? 'Based on last 4 results' : 'Enter 4 results above'; ?>
                        </div>
                    </div>

                    <!-- BUTTONS -->
                    <button type="submit" name="predict" class="btn-predict">
                        <i class="fas fa-bolt"></i> Predict Next
                    </button>
                    <a href="https://pakrummy2.com/?code=U2XVH27AP4W&t=1784025600" target="_blank" class="btn-register">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                    <a href="https://whatsapp.com/channel/0029VavHzv259PwTIz1XxJ09" target="_blank" class="btn-whatsapp">
                        <i class="fab fa-whatsapp"></i> Join WhatsApp Channel
                    </a>
                </form>

            </div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-inner">
            <span class="footer-copy">&copy; 2026 CrashX AI. Powered by OLD-STUDIO.</span>
            <div class="footer-links">
                <a href="https://whatsapp.com/channel/0029VavHzv259PwTIz1XxJ09" target="_blank" class="whatsapp-link">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </a>
                <a href="mailto:oldhacker7866@gmail.com">
                    <i class="fas fa-envelope"></i> Email
                </a>
            </div>
        </div>
    </div>
</footer>

<script>
    document.getElementById('aiForm').addEventListener('submit', function(e) {
        const res1 = document.getElementById('res1').value;
        const res2 = document.getElementById('res2').value;
        const res3 = document.getElementById('res3').value;
        const res4 = document.getElementById('res4').value;
        
        if (!res1 || !res2 || !res3 || !res4) {
            e.preventDefault();
            alert('Please fill all 4 results');
            return;
        }
        
        document.getElementById('loader').style.display = 'flex';
        setTimeout(() => { 
            document.getElementById('aiForm').submit(); 
        }, 1200);
    });

    <?php if ($prediction): ?>
    window.addEventListener('load', function() {
        const r1 = document.getElementById('res1');
        const r2 = document.getElementById('res2');
        const r3 = document.getElementById('res3');
        const r4 = document.getElementById('res4');
        
        const v2 = r2.value;
        const v3 = r3.value;
        const v4 = r4.value;
        
        r1.value = v2;
        r2.value = v3;
        r3.value = v4;
        r4.value = '';
        r4.focus();
    });
    <?php endif; ?>
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

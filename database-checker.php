<?php
/*
Graybyt3 - Ex-Blackhat | Ex Super Mod of Team_CC.
Now securing systems as a Senior Security Expert.
I hack servers for fun, patch them to torture you.

"My life is a lie, and i'm living in this only truth.- Graybyt3"

WARNING: This code is for educational and ethical purposes only.
I am not responsible for any misuse or illegal activities.

WARNING: Steal my code, and I'll call you Pappu — there's no worse shame in this world than being called Pappu.
#FuCk_Pappu
*/

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = $_POST['mode'] ?? 'mass';

    header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache');
    header('X-Accel-Buffering: no');

    if ($mode === 'single') {
        $host     = trim($_POST['host'] ?? '');
        $database = trim($_POST['database'] ?? '');
        $user     = trim($_POST['user'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($host) || empty($database) || empty($user)) {
            echo "data: <div class='alert alert-danger'><strong>ERROR</strong> Host / Database / User are required</div>\n\n";
            ob_flush(); flush();
            exit;
        }

        try {
            $mysqli = @new mysqli($host, $user, $password, $database);
            $mysqli->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);

            if ($mysqli->connect_error) {
                echo "data: <div class='alert alert-danger'><strong>{$host}|{$database}|{$user}|{$password}</strong>{$mysqli->connect_error}</div>\n\n";
            } else {
                echo "data: <div class='alert alert-success'><strong>{$host}|{$database}|{$user}|{$password}</strong></div>\n\n";
            }
            $mysqli->close();
        } catch (Exception $e) {
            echo "data: <div class='alert alert-danger'><strong>{$host}|{$database}|{$user}|{$password}</strong> {$e->getMessage()}</div>\n\n";
        }
        ob_flush(); flush();
        exit;
    }

    // MASS MODE - Format: host|database|user|password
    $config = $_POST['massConfig'] ?? '';
    $lines  = array_filter(array_map('trim', explode("\n", $config)));

    if (empty($lines)) {
        echo "data: <div class='alert alert-danger'><strong>ERROR</strong> No config lines provided</div>\n\n";
        ob_flush(); flush();
        exit;
    }

    foreach ($lines as $line) {
        $parts = array_map('trim', explode('|', $line));

        if (count($parts) !== 4) {
            echo "data: <div class='alert alert-danger'><strong>" . htmlspecialchars($line) . "</strong> Invalid format (need host|database|user|password)</div>\n\n";
            ob_flush(); flush();
            continue;
        }

        // Correct order according to your format
        [$host, $database, $user, $password] = $parts;

        if (empty($host) || empty($user) || empty($database)) {
            echo "data: <div class='alert alert-danger'><strong>" . htmlspecialchars($line) . "</strong> Missing host/database/user</div>\n\n";
            ob_flush(); flush();
            continue;
        }

        try {
            $mysqli = @new mysqli($host, $user, $password, $database);
            $mysqli->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);

            if ($mysqli->connect_error) {
                echo "data: <div class='alert alert-danger'><strong>{$host}|{$database}|{$user}|{$password}</strong> FAILED... {$mysqli->connect_error}</div>\n\n";
            } else {
                echo "data: <div class='alert alert-success'><strong>{$host}|{$database}|{$user}|{$password}</strong></div>\n\n";
            }
            $mysqli->close();
        } catch (Exception $e) {
            echo "data: <div class='alert alert-danger'><strong>{$host}|{$database}|{$user}|{$password}</strong> FAILED... {$e->getMessage()}</div>\n\n";
        }

        ob_flush();
        flush();
        usleep(80000);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="GRAYBYTE DB STATUS CHECKER - Live concurrent database testing">
    <meta name="author" content="GRAYBYTE">
    <title>DB-CHECK|GRAYBYTE</title>
    <link rel="icon" type="image/png" href="https://i.ibb.co.com/v4mCm9J7/logoxcode.png">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Play:wght@700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Play', sans-serif;
        }

        body {
            background-image: url('https://i.ibb.co.com/7xNJDcqX/background.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 30px 10px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 50% 50%, rgba(0, 255, 204, 0.15) 0%, rgba(255, 0, 255, 0.08) 50%, #00000090 80%);
            z-index: -1;
            animation: glowPulse 6s ease-in-out infinite;
        }

        @keyframes glowPulse {
            0% {
                opacity: 0.7;
            }

            50% {
                opacity: 0.95;
            }

            100% {
                opacity: 0.7;
            }
        }

        .container {
            width: 85%;
            flex-direction: column;
            align-items: center;
            text-align: center;
            z-index: 1;
        }

        h1 {
            font-size: 2.5rem;
            color: #3dff00;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: -1px;
        }

        .form-label {
            color: #3dff00;
            font-weight: bold;
            font-size: 1rem;
            margin-bottom: 20px;
            display: block;
            text-transform: uppercase;
        }

        .form-group {
            width: 100%;
            margin-bottom: 18px;
        }

        select,
        input,
        textarea {
            width: 100%;
            border: 3px solid #da00ff;
            border-radius: 9px;
            background: #00000070 !important;
            backdrop-filter: blur(0px);
            color: #3dff00;
            font-size: 0.95rem;
            outline: none;
            padding: 14px 16px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        select:focus,
        input:focus,
        textarea:focus {
            border-color: #3dff00;
            box-shadow: 0 0 12px rgba(61, 255, 0, 0.45);
        }

        textarea {
            min-height: 450px;
            resize: vertical;
            color: #19ff00;
        }

        .button-container {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin: 15px 0 25px;
            flex-wrap: wrap;
        }

        .btn {
            background: transparent;
            color: white;
            border: 3px solid #ff0000;
            border-radius: 9px;
            padding: 12px 48px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 0 40px rgba(255, 0, 0, 0.5);
            transition: all 0.2s ease;
            text-transform: uppercase;
        }

        .btn:hover {
            color: #33ff00;
            border-color: #33ff00;
            box-shadow: 0 0 50px #33ff00;
            transform: scale(1.03);
        }

        .btn:active {
            transform: scale(0.97);
        }

        .btn-check {
            border-color: #00ff36;
            box-shadow: 0 0 40px rgba(0, 255, 54, 0.45);
        }

        .btn-check:hover {
            border-color: #00ff36;
            box-shadow: 0 0 55px #00ff36;
        }

        .loading {
            display: none;
            background: #00000080;
            backdrop-filter: blur(20px);
            border: 2px solid #00ff2a;
            border-radius: 10px;
            padding: 18px 30px;
            margin: 15px auto;
            color: #00ff36;
            align-items: center;
            gap: 18px;
            justify-content: center;
            width: 100%;
        }

        .loading.active {
            display: flex !important;
        }

        .loading img {
            width: 140px;
            height: auto;
        }

        .progress-container {
            text-align: center;
            display: none;
            width: 100%;
            height: 18px;
            background: #00000060;
            border: 2px solid #26ff00;
            border-radius: 9px;
            overflow: hidden;
            margin: 10px auto 20px;
        }

        .progress-container.active {
            display: block !important;
        }

        .progress-bar {
            text-align: center;
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #00ff36, #3dff00);
            transition: width 0.25s ease;
            box-shadow: 0 0 12px #00ff36;
        }

        .results-container {
            display: none;
            width: 100%;
            margin-top: 10px;
            flex-direction: column;
            gap: 20px;
        }

        .results-container.active {
            display: flex !important;
        }

        .list-box {
            text-align: center;
            background: #00000070;
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 15px;
            border: 2px solid #333;
        }

        .list-header {
            text-align: center;
            font-size: 1.4rem;
            text-transform: uppercase;
            margin-bottom: 12px;
            letter-spacing: 1px;
        }

        .success-header {
            text-align: center;
            color: #00ff36;
        }

        .failed-header {
            text-align: center;
            color: #ff0000;
        }

        .status-list {
            text-align: center;
            overflow-y: auto;
            padding-right: 8px;
        }

        .alert {
            text-align: center;
            border: 2px solid;
            border-radius: 8px;
            padding: 11px 16px;
            margin-bottom: 8px;
            text-align: left;
            font-size: 0.95rem;
            animation: hack-slide 0.25s ease;
        }

        .alert-success {
            text-align: center;
            border-color: #00ff36;
            color: #00ff36;
            background: rgba(0, 255, 54, 0.08);
        }

        .alert-danger {
            text-align: center;
            border-color: #ff0000;
            color: #ff3333;
            background: rgba(255, 0, 0, 0.08);
        }

        @keyframes hack-slide {
            from {
                opacity: 0;
                transform: translateX(-18px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .summary {

            display: none;
            margin-top: 20px;
            padding: 18px;
            background: #00000080;
            border: 2px solid #3dff00;
            border-radius: 10px;
            width: 100%;
            color: #22ff00;
            text-align: center;
        }

        .summary.active {
            display: block;
        }

        .summary .info {
            margin: 4px 0;
        }

        .summary .success {
            color: #00ff36;
        }

        .summary .error {
            color: #ff3333;
        }

        #singleMode {
            display: none;
        }

        #massMode {
            display: block;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>✘_ ✘ GRAYBYTE DB STATUS CHECKER ✘_ ✘</h1>

        <form id="dbForm">
            <div class="form-group">
                <label class="form-label" for="mode">SELECT MODE DOWN HERE</label>
                <select id="mode" name="mode" onchange="toggleMode(this.value)">
                    <option value="single">SINGLE CHECK</option>
                    <option value="mass" selected>MASS CHECK</option>
                </select>
            </div>

            <!-- SINGLE MODE -->
            <div id="singleMode">
                <div class="form-group">
                    <label class="form-label" for="host">HOST / IP</label>
                    <input type="text" id="host" name="host" placeholder="e.g. 192.168.1.50 or db.example.com">
                </div>
                <div class="form-group">
                    <label class="form-label" for="database">DATABASE</label>
                    <input type="text" id="database" name="database" placeholder="database_name">
                </div>
                <div class="form-group">
                    <label class="form-label" for="user">USER</label>
                    <input type="text" id="user" name="user" placeholder="db_user">
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">PASSWORD</label>
                    <input type="text" id="password" name="password" placeholder="db_password">
                </div>
            </div>

            <!-- MASS MODE -->
            <div id="massMode">
                <div class="form-group">
                    <label class="form-label" for="massConfig">MASS CONFIG (host|database|user|password) — one per
                        line</label>
                    <textarea id="massConfig" name="massConfig" placeholder="192.168.0.1|database_name|db_user|db_password
10.0.0.5|site1_db|wpuser|pass123
db.example.com|main_db|admin|strongpass"></textarea>
                </div>
            </div>

            <div class="button-container">
                <button type="submit" class="btn btn-check">CHECK</button>
                <button type="button" class="btn" onclick="location.reload()">RELOAD</button>
            </div>
        </form>

        <div class="loading" id="loading">
            <span>Testing Database Connections at Hyperspeed....</span>
            <img src="https://media.tenor.com/Am_3P9nH_w8AAAAj/bubu-dudu-sseeyall.gif" alt="Loading">
        </div>

        <div class="progress-container" id="progressContainer">
            <div class="progress-bar" id="progressBar"></div>
        </div>

        <div class="results-container" id="results">
            <div class="list-box">
                <h2 class="list-header success-header">WORKING DATABASES</h2>
                <div class="status-list" id="successList"></div>
            </div>
            <div class="list-box">
                <h2 class="list-header failed-header">FAILED DATABASES</h2>
                <div class="status-list" id="failedList"></div>
            </div>
        </div>

        <div class="summary" id="summary"></div>
    </div>

    <script>
        function toggleMode(mode) {
            document.getElementById('singleMode').style.display = mode === 'single' ? 'block' : 'none';
            document.getElementById('massMode').style.display = mode === 'mass' ? 'block' : 'none';
        }

        const form = document.getElementById('dbForm');
        const loading = document.getElementById('loading');
        const progressContainer = document.getElementById('progressContainer');
        const progressBar = document.getElementById('progressBar');
        const resultsContainer = document.getElementById('results');
        const successList = document.getElementById('successList');
        const failedList = document.getElementById('failedList');
        const summaryDiv = document.getElementById('summary');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            loading.classList.add('active');
            progressContainer.classList.add('active');
            progressBar.style.width = '0%';
            resultsContainer.classList.add('active');
            successList.innerHTML = '';
            failedList.innerHTML = '';
            summaryDiv.classList.remove('active');
            summaryDiv.innerHTML = '';

            const formData = new FormData(form);
            const mode = formData.get('mode');
            let total = 1;

            if (mode === 'mass') {
                const lines = formData.get('massConfig').split('\n').filter(l => l.trim());
                total = lines.length || 1;
            }

            let processed = 0;
            let successCount = 0;
            let failCount = 0;
            const startTime = Date.now();

            try {
                const response = await fetch('', {
                    method: 'POST',
                    body: formData
                });

                const reader = response.body.getReader();
                const decoder = new TextDecoder('utf-8');

                while (true) {
                    const { done, value } = await reader.read();
                    if (done) break;

                    const text = decoder.decode(value);
                    const lines = text.split('\n');

                    for (const line of lines) {
                        if (!line.startsWith('data: ')) continue;

                        const html = line.replace('data: ', '').trim();
                        if (!html) continue;

                        const temp = document.createElement('div');
                        temp.innerHTML = html;
                        const alertEl = temp.firstElementChild;

                        if (alertEl) {
                            if (alertEl.classList.contains('alert-success')) {
                                successList.appendChild(alertEl);
                                successCount++;
                            } else {
                                failedList.appendChild(alertEl);
                                failCount++;
                            }
                            alertEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                        }

                        processed++;
                        const pct = Math.min(100, Math.round((processed / total) * 100));
                        progressBar.style.width = pct + '%';
                    }
                }
            } catch (err) {
                failedList.innerHTML += `<div class="alert alert-danger"><strong>NETWORK ERROR</strong> ${err.message}</div>`;
                failCount++;
            } finally {
                loading.classList.remove('active');
                progressContainer.classList.remove('active');

                const duration = ((Date.now() - startTime) / 1000).toFixed(2);
                summaryDiv.innerHTML = `
                    <div class="info">TOTAL CHECKED: ${successCount + failCount}</div>
                    <div class="success">WORKING: ${successCount}</div>
                    <div class="error">FAILED: ${failCount}</div>
                    <div class="info">TIME TAKEN: ${duration} SECONDS</div>
                `;
                summaryDiv.classList.add('active');
            }
        });
    </script>
</body>

</html>
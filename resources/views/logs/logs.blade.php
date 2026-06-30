<!DOCTYPE html>
<html>

<head>
    <title>Login Activity Dashboard</title>
    <style>
        body {
            background: #0f172a;
            color: #e2e8f0;
            font-family: sans-serif;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .card {
            background: #1e293b;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 10px;
            border-left: 5px solid #22c55e;
            word-break: break-word;
        }

        .login {
            border-left-color: #22c55e;
        }

        .top-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        input,
        select {
            padding: 8px;
            border-radius: 5px;
            border: none;
        }

        .custom-back-btn {
            padding: 10px 20px;
            color: white;
            background: rgba(40, 167, 69, 0.7);
            backdrop-filter: blur(8px);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            text-decoration: none;
            transition: 0.3s;
        }

        .custom-back-btn:hover {
            background: rgba(40, 167, 69, 1);
        }
    </style>
</head>

<body>
    <a href="/admin/index" class="btn custom-back-btn">Back</a>
    <h2>🔐 Login Activity Dashboard</h2>

    <div class="top-bar">
        <select id="fileSelect">
            @foreach ($files as $file)
                <option value="{{ $file->getFilename() }}">
                    {{ $file->getFilename() }}
                </option>
            @endforeach
        </select>

        <input type="text" id="search" placeholder="Search logs...">
    </div>

    <div id="logs"></div>

    <script>
        // Single fetchLogs function, no duplicates
        function fetchLogs() {
            let file = document.getElementById('fileSelect').value;

            fetch(`/admin/logs/data?file=${file}`)
                .then(res => res.json())
                .then(data => {
                    let html = '';

                    data.forEach(log => {
                        try {
                            if (!log.includes('USER_LOGIN')) {
                                // Normal log line
                                html += `<div class="card">${log}</div>`;
                                return;
                            }

                            // Extract JSON part after USER_LOGIN
                            let jsonStart = log.indexOf('{');
                            let jsonString = log.substring(jsonStart);
                            let obj = JSON.parse(jsonString);

                            // Display formatted card for USER_LOGIN logs
                            html += `
                                <div class="card login">
                                    <b>👤 User:</b> ${obj.email} <br>
                                    <b>🆔 ID:</b> ${obj.user_id} <br>
                                    <b>🌍 IP:</b> ${obj.ip} <br>
                                    <b>🌍 City:</b> ${obj.city} <br>
                                    <b>🌍 Country:</b> ${obj.country} <br>
                                    <b>🌐 Port:</b> ${obj.port} <br>
                                    <b>💻 Browser:</b> ${obj.browser} <br>
                                    <b>⏰ Time:</b> ${obj.time}
                                </div>
                            `;
                        } catch (e) {
                            // Fallback: show raw log if JSON parse fails
                            html += `<div class="card">${log}</div>`;
                        }
                    });

                    document.getElementById('logs').innerHTML = html;

                    // Apply search filter right after rendering (to avoid flicker)
                    applySearchFilter();
                })
                .catch(console.error);
        }

        // Search filter function
        function applySearchFilter() {
            let value = document.getElementById('search').value.toLowerCase();
            document.querySelectorAll('.card').forEach(card => {
                card.style.display = card.textContent.toLowerCase().includes(value) ? 'block' : 'none';
            });
        }

        // Event listeners
        document.getElementById('search').addEventListener('input', applySearchFilter);
        document.getElementById('fileSelect').addEventListener('change', () => {
            fetchLogs();
        });

        // Initial fetch and auto refresh every 5 seconds
        fetchLogs();
        setInterval(fetchLogs, 5000);
    </script>

</body>

</html>
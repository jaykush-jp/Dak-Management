<!DOCTYPE html>
<html>

<head>
    <title>My Login Activity</title>

    <style>
        body {
            background: #0f172a;
            color: #e2e8f0;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #94a3b8;
            margin-bottom: 25px;
        }

        .top-actions {
            margin-bottom: 20px;
        }

        .custom-back-btn {
            display: inline-block;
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

        .search-box {
            width: 100%;
            max-width: 400px;
            padding: 10px;
            margin: 0 auto 20px auto;
            display: block;
            border-radius: 8px;
            border: none;
            outline: none;
        }

        .card {
            background: #1e293b;
            padding: 18px;
            margin-bottom: 12px;
            border-radius: 12px;
            border-left: 5px solid #22c55e;
            word-break: break-word;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
        }

        .card b {
            color: #f8fafc;
        }

        .empty {
            text-align: center;
            background: #1e293b;
            padding: 30px;
            border-radius: 12px;
            color: #94a3b8;
        }

        .badge {
            display: inline-block;
            background: #16a34a;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <div class="top-actions">
        <a href="{{ auth()->user()->role_id == 1 ? url('/admin/index') : url('/user/index') }}" class="custom-back-btn">
            Back
        </a>
    </div>

    <h2>🔐 My Login Activity</h2>
    <p class="subtitle">Showing your latest 10 login records only</p>

    <input type="text" id="search" class="search-box" placeholder="Search my login logs...">

    <div id="logs"></div>

    <script>
        function escapeHtml(value) {
            if (value === null || value === undefined) {
                return '';
            }

            return String(value)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        function fetchMyLogs() {
            fetch(`{{ url('/my-login-activity/data') }}`)
                .then(res => res.json())
                .then(data => {
                    let html = '';

                    if (!data || data.length === 0) {
                        html = `
                            <div class="empty">
                                No login activity found.
                            </div>
                        `;
                    } else {
                        data.forEach((log, index) => {
                            html += `
                                <div class="card login-card">
                                    <span class="badge">Login #${index + 1}</span><br>

                                    <b>👤 User:</b> ${escapeHtml(log.email)} <br>
                                    <b>🆔 User ID:</b> ${escapeHtml(log.user_id)} <br>
                                    <b>🌍 IP:</b> ${escapeHtml(log.ip)} <br>
                                    <b>🏙️ City:</b> ${escapeHtml(log.city)} <br>
                                    <b>🌎 Country:</b> ${escapeHtml(log.country)} <br>
                                    <b>🌐 Port:</b> ${escapeHtml(log.port)} <br>
                                    <b>💻 Browser:</b> ${escapeHtml(log.browser)} <br>
                                    <b>⏰ Time:</b> ${new Date(log.time).toLocaleString('en-IN', {
                                        day: '2-digit',
                                        month: 'short',
                                        year: 'numeric',
                                        hour: '2-digit',
                                        minute: '2-digit',
                                        hour12: true
                                    })}
                                </div>
                            `;
                        });
                    }

                    document.getElementById('logs').innerHTML = html;
                    applySearchFilter();
                })
                .catch(error => {
                    console.error(error);

                    document.getElementById('logs').innerHTML = `
                        <div class="empty">
                            Something went wrong while loading login activity.
                        </div>
                    `;
                });
        }

        function applySearchFilter() {
            let value = document.getElementById('search').value.toLowerCase();

            document.querySelectorAll('.login-card').forEach(card => {
                card.style.display = card.textContent.toLowerCase().includes(value) ? 'block' : 'none';
            });
        }

        document.getElementById('search').addEventListener('input', applySearchFilter);

        fetchMyLogs();

        // Optional auto refresh every 10 seconds
        setInterval(fetchMyLogs, 10000);
    </script>

</body>

</html>
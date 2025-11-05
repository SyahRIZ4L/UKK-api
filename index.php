<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Manajemen Proyek UKK</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 800px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 2.5em;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 1.1em;
        }
        
        .status {
            background: #f0f9ff;
            border-left: 4px solid #0ea5e9;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        
        .status h3 {
            color: #0369a1;
            margin-bottom: 10px;
        }
        
        .endpoints {
            margin-top: 30px;
        }
        
        .endpoint-group {
            margin-bottom: 30px;
        }
        
        .endpoint-group h3 {
            color: #334155;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .endpoint {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 3px solid #667eea;
        }
        
        .endpoint .method {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 0.85em;
            margin-right: 10px;
        }
        
        .method.get {
            background: #10b981;
            color: white;
        }
        
        .method.post {
            background: #3b82f6;
            color: white;
        }
        
        .method.put {
            background: #f59e0b;
            color: white;
        }
        
        .endpoint .path {
            font-family: 'Courier New', monospace;
            color: #1e293b;
            font-size: 0.95em;
        }
        
        .roles {
            margin-top: 30px;
            background: #fef3c7;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #f59e0b;
        }
        
        .roles h3 {
            color: #92400e;
            margin-bottom: 15px;
        }
        
        .roles ul {
            list-style-position: inside;
            color: #78350f;
        }
        
        .roles li {
            padding: 5px 0;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #64748b;
            font-size: 0.9em;
        }
        
        .btn {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 20px;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #5568d3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 API Manajemen Proyek</h1>
        <p class="subtitle">Sistem Manajemen Proyek Berbasis Kanban Board - UKK</p>
        
        <div class="status">
            <h3>✅ Status API</h3>
            <p><strong>Status:</strong> <span style="color: #10b981;">● Online</span></p>
            <p><strong>Database:</strong> <?php 
                require_once 'config.php';
                if ($conn) {
                    echo '<span style="color: #10b981;">● Connected</span>';
                } else {
                    echo '<span style="color: #ef4444;">● Disconnected</span>';
                }
            ?></p>
            <p><strong>Base URL:</strong> <code><?php echo 'http://' . $_SERVER['HTTP_HOST'] . '/UKK-api/api'; ?></code></p>
        </div>
        
        <div class="endpoints">
            <h2>📋 Available Endpoints</h2>
            
            <div class="endpoint-group">
                <h3>🔐 Authentication</h3>
                <div class="endpoint">
                    <span class="method post">POST</span>
                    <span class="path">/api/auth/login.php</span>
                </div>
                <div class="endpoint">
                    <span class="method post">POST</span>
                    <span class="path">/api/auth/register.php</span>
                </div>
            </div>
            
            <div class="endpoint-group">
                <h3>👤 Profile</h3>
                <div class="endpoint">
                    <span class="method get">GET</span>
                    <span class="path">/api/profile/get_profile.php</span>
                </div>
                <div class="endpoint">
                    <span class="method put">PUT</span>
                    <span class="path">/api/profile/update_profile.php</span>
                </div>
            </div>
            
            <div class="endpoint-group">
                <h3>🏠 Dashboard</h3>
                <div class="endpoint">
                    <span class="method get">GET</span>
                    <span class="path">/api/home/dashboard.php</span>
                </div>
            </div>
            
            <div class="endpoint-group">
                <h3>📝 Task Management</h3>
                <div class="endpoint">
                    <span class="method get">GET</span>
                    <span class="path">/api/task/get_task.php</span>
                </div>
                <div class="endpoint">
                    <span class="method get">GET</span>
                    <span class="path">/api/task/get_my_tasks.php</span>
                </div>
                <div class="endpoint">
                    <span class="method post">POST</span>
                    <span class="path">/api/task/update_status.php</span>
                </div>
                <div class="endpoint">
                    <span class="method post">POST</span>
                    <span class="path">/api/task/start_task.php</span>
                </div>
                <div class="endpoint">
                    <span class="method post">POST</span>
                    <span class="path">/api/task/submit_task.php</span>
                </div>
            </div>
            
            <div class="endpoint-group">
                <h3>🔔 Notifications</h3>
                <div class="endpoint">
                    <span class="method get">GET</span>
                    <span class="path">/api/notification/get_notifications.php</span>
                </div>
                <div class="endpoint">
                    <span class="method post">POST</span>
                    <span class="path">/api/notification/mark_as_read.php</span>
                </div>
                <div class="endpoint">
                    <span class="method post">POST</span>
                    <span class="path">/api/notification/mark_all_as_read.php</span>
                </div>
            </div>
        </div>
        
        <div class="roles">
            <h3>👥 User Roles</h3>
            <ul>
                <li><strong>Admin</strong> - Semua user memiliki role Admin dengan akses penuh</li>
            </ul>
        </div>
        
        <div style="text-align: center;">
            <a href="README.md" class="btn" target="_blank">📖 View Full Documentation</a>
        </div>
        
        <div class="footer">
            <p>API Manajemen Proyek UKK v1.0.0</p>
            <p>Built with ❤️ using PHP Native</p>
        </div>
    </div>
</body>
</html>

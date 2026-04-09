<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNICEF News Search Engine</title>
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
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #667eea;
        }
        
        .search-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
        }
        
        .search-form {
            display: flex;
            gap: 10px;
        }
        
        .search-input {
            flex: 1;
            padding: 15px;
            font-size: 16px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            transition: border-color 0.3s;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .search-btn, .action-btn {
            padding: 15px 30px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        
        .search-btn:hover, .action-btn:hover {
            background: #5a67d8;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .action-btn {
            background: #48bb78;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .action-btn.secondary {
            background: #ed8936;
        }
        
        .action-btn.info {
            background: #4299e1;
        }
        
        .info {
            background: rgba(255,255,255,0.1);
            padding: 15px;
            border-radius: 10px;
            color: white;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📰 UNICEF News Indexation System</h1>
            <p>Intelligent search engine for UNICEF news using TF-IDF indexation</p>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total; ?></div>
                <div>Total News Articles</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $indexed; ?></div>
                <div>Indexed Documents</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $non_indexed; ?></div>
                <div>Pending Indexation</div>
            </div>
        </div>
        
        <div class="search-box">
            <form method="POST" action="?action=search" class="search-form">
                <input type="text" name="query" class="search-input" 
                       placeholder="Search: children, vaccination, education, climate, malnutrition..." required>
                <button type="submit" class="search-btn">🔍 Search & Index</button>
            </form>
            
            <div class="action-buttons">
                <a href="?action=extract" class="action-btn">📥 Extract News</a>
                <a href="?action=history" class="action-btn secondary">📊 Search History</a>
                <a href="?action=stats" class="action-btn info">📈 Statistics</a>
            </div>
        </div>
        
        <div class="info">
            <p>💡 <strong>How it works:</strong> When you search, the system uses TF-IDF algorithm to find relevant documents and marks them as indexed in the database. Indexed documents are tracked for future reference.</p>
            <p style="margin-top: 10px;">🔍 <strong>Try searching for:</strong> "children vaccination", "climate change education", "malnutrition crisis"</p>
        </div>
    </div>
</body>
</html>
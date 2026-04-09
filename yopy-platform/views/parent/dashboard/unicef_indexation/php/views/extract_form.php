<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Extract UNICEF News</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 50px auto;
        }
        
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        h1 {
            color: #667eea;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 16px;
        }
        
        button {
            background: #48bb78;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-right: 10px;
        }
        
        button:hover {
            background: #38a169;
        }
        
        .back-btn {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        
        .info {
            margin-top: 20px;
            padding: 15px;
            background: #ebf8ff;
            border-radius: 5px;
            color: #2c5282;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>📥 Extract UNICEF News</h1>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="num_posts">Number of news articles to extract:</label>
                    <input type="number" name="num_posts" id="num_posts" value="20" min="1" max="100">
                </div>
                <button type="submit" name="extract">Start Extraction</button>
                <a href="?action=" class="back-btn">Cancel</a>
            </form>
            
            <div class="info">
                <strong>ℹ️ About extraction:</strong>
                <ul style="margin-top: 10px; margin-left: 20px;">
                    <li>Extracts latest news from UNICEF</li>
                    <li>Stores data in local database</li>
                    <li>Prevents duplicate entries</li>
                    <li>Marked as not indexed initially</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
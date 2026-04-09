<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - UNICEF News</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .results-info {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .result-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        
        .result-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .result-title {
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .result-content {
            color: #666;
            line-height: 1.6;
            margin-bottom: 10px;
        }
        
        .result-meta {
            font-size: 0.9em;
            color: #999;
        }
        
        .indexed-badge {
            display: inline-block;
            background: #48bb78;
            color: white;
            padding: 3px 10px;
            border-radius: 5px;
            font-size: 0.8em;
            margin-left: 10px;
        }
        
        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        
        .error {
            background: #fc8181;
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .no-results {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔍 Search Results</h1>
            <p>Query: "<?php echo htmlspecialchars($query); ?>"</p>
            <?php if (isset($total_matches)): ?>
                <p>Found <?php echo $total_matches; ?> matching documents</p>
            <?php endif; ?>
        </div>
        
        <?php if (isset($error)): ?>
            <div class="error">
                <?php echo $error; ?>
            </div>
        <?php else: ?>
            <div class="results-info">
                <strong>📊 <?php echo $indexed_count; ?> new documents indexed in this search</strong>
                <p><?php echo $message; ?></p>
            </div>
            
            <?php if (empty($results)): ?>
                <div class="no-results">
                    <strong>No results found for your query.</strong><br>
                    Try different keywords like "children", "vaccination", "education", or "climate".
                </div>
            <?php else: ?>
                <?php foreach ($results as $result): ?>
                    <div class="result-card">
                        <h2 class="result-title">
                            <?php echo htmlspecialchars($result['title']); ?>
                            <?php if ($result['is_indexed']): ?>
                                <span class="indexed-badge">✓ Indexed</span>
                            <?php endif; ?>
                        </h2>
                        <div class="result-content">
                            <?php echo nl2br(htmlspecialchars(substr($result['content'], 0, 300))) . '...'; ?>
                        </div>
                        <div class="result-meta">
                            📅 <?php echo $result['publish_date'] ?? 'Date not available'; ?>
                            <?php if ($result['indexed_date']): ?>
                                | 🏷️ Indexed on: <?php echo date('Y-m-d H:i:s', strtotime($result['indexed_date'])); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endif; ?>
        
        <a href="?action=" class="back-btn">← Back to Search</a>
    </div>
</body>
</html>
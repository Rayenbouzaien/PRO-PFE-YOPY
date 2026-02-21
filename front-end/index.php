<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="YOPY is a web application that allows users to create and share their own stories.">
    <title>YOPY</title>

    <!-- Correct Bootstrap link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="../styles/style.css">
</head>

<body>

<header class="main-header">
    <div class="header-left">
        <a href="#" class="logo">
            <img src="your-logo-file.png" alt="YOPY Logo">
        </a>
    </div>

    <div class="header-center">
        <nav class="navbar-glass">
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">Features</a></li>
                <li><a href="#">Pricing</a></li>
            </ul>
        </nav>
    </div>

    <div class="header-right">
        <a href="#" class="login-link">Login</a>
        <a href="#" class="signup-btn">Sign Up</a>
    </div>
</header>
<main class="main-section">
  <div class="container">

    <div class="content-grid">
      
      <!-- LEFT: TEXT -->
      <div class="left-text">
        <h1>Welcome to YOPY</h1>
        <p>
          YOPY is a web application that allows users to create and share their own stories.
          Whether you're an aspiring writer or just want to share your thoughts,
          YOPY provides a platform for you to express yourself.
        </p>

        <h2>Why Choose YOPY?</h2>
        <p>
          YOPY offers a user-friendly interface, powerful editing tools, and a vibrant
          community of storytellers. Join us today and start sharing your stories with the world!
        </p>

        <a href="#" class="btn-primary">Get Started</a>
      </div>

      <!-- RIGHT: VIDEO + TRANSCRIPT -->
      <div class="right-video">
        <div class="video-wrapper">
          <iframe
            src="https://www.youtube.com/embed/dQw4w9WgXcQ"
            title="YOPY Demo"
            allowfullscreen>
          </iframe>
        </div>

        <div class="transcript">
          <h3>Video Transcript</h3>
          <p>
            This demo presents how YOPY helps children create and share stories
            in a safe and engaging environment...
          </p>
        </div>
      </div>

    </div>
  </div>
</main>
</body>
</html>
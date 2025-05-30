<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Elegant Landing Page</title>
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #6C63FF;
      --secondary-color: #06D6A0;
      --bg-gradient-1: linear-gradient(135deg, #6C63FF 0%, #06D6A0 100%);
      --text-color: #333;
      --accent-color: #FF6584;
      --font-sans: 'Poppins', sans-serif;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: var(--font-sans);
      color: var(--text-color);
      background: #f5f7fa;
      overflow-x: hidden;
    }

    header {
      width: 100%;
      padding: 2rem 5%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
      z-index: 10;
    }

    .logo {
      font-size: 1.5rem;
      font-weight: 800;
      background: var(--bg-gradient-1);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 2rem;
    }

    nav a {
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
    }

    nav a:hover {
      color: var(--primary-color);
    }

    .hero {
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      position: relative;
      background: var(--bg-gradient-1);
      clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
    }

    .hero::before,
    .hero::after {
      content: '';
      position: absolute;
      border-radius: 50%;
      opacity: 0.6;
      animation: float 6s ease-in-out infinite;
    }

    .hero::before {
      width: 300px;
      height: 300px;
      background: var(--accent-color);
      top: 10%;
      left: 15%;
    }

    .hero::after {
      width: 200px;
      height: 200px;
      background: #FFD166;
      bottom: 20%;
      right: 10%;
      animation-duration: 8s;
    }

    @keyframes float {
      0% { transform: translateY(0) translateX(0) scale(1); }
      50% { transform: translateY(-20px) translateX(10px) scale(1.05); }
      100% { transform: translateY(0) translateX(0) scale(1); }
    }

    .hero-content {
      position: relative;
      z-index: 5;
      max-width: 600px;
      padding: 2rem;
      background: rgba(255, 255, 255, 0.85);
      border-radius: 2rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      backdrop-filter: blur(10px);
    }

    .hero-content h1 {
      font-size: 3rem;
      font-weight: 800;
      margin-bottom: 1rem;
      line-height: 1.2;
    }

    .hero-content p {
      font-size: 1.125rem;
      margin-bottom: 2rem;
      color: #555;
    }

    .btn {
      padding: 1rem 2.5rem;
      font-weight: 600;
      text-transform: uppercase;
      background: var(--primary-color);
      color: #fff;
      border: none;
      border-radius: 2rem;
      cursor: pointer;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .btn:hover {
      transform: translateY(-3px) scale(1.02);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    @media (max-width: 768px) {
      .hero-content h1 { font-size: 2.5rem; }
      .hero-content p { font-size: 1rem; }
      nav ul { gap: 1rem; }
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">JUKJUK BRAND</div>
    <nav>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">Features</a></li>
        <li><a href="#">Pricing</a></li>
        <li><a href="#">Contact</a></li>
      </ul>
    </nav>
  </header>
  <section class="hero">
    <div class="hero-content">
      <h1>Stunning Design</h1>
      <p>Experience the blend of aesthetics and functionality with our beautifully crafted interface.</p>
      <button class="btn">Get Started</button>
    </div>
  </section>
</body>
</html>

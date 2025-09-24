<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Café Librarien de Cos</title>
  <style>
    :root {
      --light-beige: #f1e3d3;
      --dark-brown: #4a3a2c;
      --soft-beige: #d8bfa6;
      --rust-brown: #9c4e2f;
      --olive: #7b6e42;
    }

    body { 
      font-family: Arial, sans-serif; 
      margin: 0; 
      padding: 0; 
      background: url("images/background.jpg") no-repeat center center fixed;
      background-size: cover;
      color: var(--dark-brown); 
    }

    /* Header */
    header { 
      display: flex; 
      align-items: center; 
      padding: 1rem 2rem; 
      background: var(--dark-brown); 
      color: #fff; 
    }

    header .logo { 
      width: 60px; 
      height: 60px; 
      margin-right: 1rem; 
    }

    header h1 { 
      margin: 0; 
      font-size: 2rem; 
    }

    /* Navigation */
    nav { 
      background: var(--rust-brown); 
      display: flex; 
      justify-content: center; 
      gap: 2rem; 
      padding: 1rem; 
    }

    nav a { 
      color: #fff; 
      text-decoration: none; 
      font-weight: bold; 
    }

    nav a:hover { 
      text-decoration: underline; 
    }

    /* Hero Section */
    .hero { 
      position: relative; 
      text-align: center; 
      color: white; 
      height: 70vh; 
      display: flex; 
      justify-content: center; 
      align-items: center; 
    }

    .hero::before {
      content: "";
      position: absolute;
      top: 0; left: 0; 
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.4);
    }

    .hero-text { 
      position: relative;
      background: rgba(0,0,0,0.5); 
      padding: 2rem; 
      border-radius: 10px; 
    }

    .hero-text h1 { 
      font-size: 3rem; 
      margin: 0; 
      color: #fff; 
    }

    /* Food Showcase */
    .food-showcase {
      padding: 3rem 2rem;
      background: var(--light-beige);
      text-align: center;
    }

    .food-showcase h2 {
      font-size: 2rem;
      margin-bottom: 2rem;
      color: var(--dark-brown);
    }

    .food-grid {
      display: flex;
      justify-content: center;
      gap: 2rem;
      flex-wrap: wrap;
    }

    .food-card {
      background: #fff;
      padding: 1rem;
      border-radius: 10px;
      width: 250px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s;
    }

    .food-card:hover {
      transform: scale(1.05);
    }

    .food-card img {
      width: 100%;
      border-radius: 10px;
    }

    .food-card h3 {
      margin: 1rem 0 0.5rem;
      color: var(--rust-brown);
    }

    /* Footer */
    footer { 
      background: var(--dark-brown); 
      color: #fff; 
      text-align: center; 
      padding: 1rem; 
      margin-top: 3rem; 
    }
  </style>
</head>
<body>

  <!-- Header with logo -->
  <header>
    
    <h1>Café Librarien de Cos</h1>
  </header>

  <!-- Navigation -->
  <nav>
    <a href="#booking">Booking</a>
    <a href="#library">Library</a>
    <a href="#food">Food</a>
    <a href="#contact">Contact</a>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-text">
      <h1>Welcome to Your Café & Library</h1>
      <p>Relax, Read, and Savor</p>
    </div>
  </section>

  <!-- Food Showcase -->
  <section id="food" class="food-showcase">
    <h2>Our Specialties</h2>
    <div class="food-grid">
      <div class="food-card">
       
        <h3>Signature Coffee</h3>
        <p>Aromatic blends brewed to perfection.</p>
      </div>
      <div class="food-card">
        
        <h3>Homemade Pastry</h3>
        <p>Sweet treats baked fresh daily.</p>
      </div>
      <div class="food-card">
       
        <h3>Rooms</h3>
        <p>Savory and comforting classic dishes.</p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Café Librarien de Cos. All rights reserved.</p>
  </footer>

</body>
</html>

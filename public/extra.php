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

    body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: var(--light-beige); color: var(--dark-brown); }
    header { display: flex; align-items: center; padding: 1rem 2rem; background: var(--dark-brown); color: #fff; }
    header img { width: 50px; height: 50px; background: #ccc; margin-right: 1rem; }
    header h1 { margin: 0; font-size: 2rem; }
    nav { background: var(--rust-brown); display: flex; justify-content: center; gap: 2rem; padding: 1rem; }
    nav a { color: #fff; text-decoration: none; font-weight: bold; }
    nav a:hover { text-decoration: underline; }
    .hero { position: relative; text-align: center; color: white; background: #ccc; height: 70vh; display: flex; justify-content: center; align-items: center; }
    .hero-text { background: rgba(0,0,0,0.5); padding: 2rem; border-radius: 10px; }
    .hero-text h1 { font-size: 3rem; margin: 0; color: #fff; }
    .container { padding: 5rem 5%; }
    h2 { text-align: center; margin-bottom: 2rem; color: var(--rust-brown); }
    .showcase { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; }
    .card { background: #fff; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); overflow: hidden; border: 2px solid var(--soft-beige); }
    .card img { width: 100%; height: 250px; object-fit: cover; background: #ccc; display: block; }
    .card-content { padding: 1.5rem; text-align: center; }
    .btn { display: inline-block; margin-top: 1rem; padding: 0.7rem 1.2rem; background: var(--olive); color: #fff; border-radius: 5px; text-decoration: none; }
    .btn:hover { background: var(--dark-brown); }
    form { max-width: 600px; margin: 0 auto; background: #fff; padding: 2.5rem; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border: 2px solid var(--soft-beige); }
    form label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
    form input, form select, form textarea { width: 100%; padding: 0.8rem; margin-bottom: 1rem; border: 1px solid var(--soft-beige); border-radius: 5px; }
    form button { background: var(--rust-brown); color: #fff; padding: 0.8rem 1.5rem; border: none; border-radius: 5px; cursor: pointer; }
    form button:hover { background: var(--dark-brown); }
    footer { background: var(--dark-brown); color: #fff; text-align: center; padding: 1rem; margin-top: 3rem; }
  </style>
</head>
<body>

  <header>
    <img src="C:>Users>User>Downloads>SLOGO trans.png">
    <h1>Café Librarien de Cos</h1>
  </header>

  <nav>
    <a href="#booking">Booking</a>
    <a href="#building">Library</a>
    <a href="#food">Food</a>
    <a href="#contact">Contact</a>
  </nav>

  <section class="hero">
    <div class="hero-text">
      <h1>Welcome to Your Café & Library</h1>
      <p>Relax, Read, and Savor</p>
    </div>
  </section>

  <section id="booking" class="container">
    <h2>Book With Us</h2>
    <form>
      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" required>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>

      <label for="type">Booking Type</label>
      <select id="type" name="type" required>
        <option value="room">Room</option>
        <option value="food">Food & Drinks</option>
        <option value="book">Book Borrowing</option>
      </select>

      <label for="date">Date</label>
      <input type="date" id="date" name="date" required>

      <label for="message">Additional Notes</label>
      <textarea id="message" name="message" rows="4"></textarea>

      <button type="submit">Submit Booking</button>
    </form>
  </section>

  <section id="building" class="container">
    <h2>Discover Our Place</h2>
    <div class="showcase">
      <div class="card">
        <img src="https://via.placeholder.com/600x400/cccccc/666666?text=Building+Placeholder" alt="Our Building">
        <div class="card-content">
          <h3>Our Café</h3>
          <p>Experience the cozy and welcoming atmosphere of our café, perfect for studying or catching up with friends.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="food" class="container">
    <h2>Our Food & Drinks</h2>
    <div class="showcase">
      <div class="card">
        <img src="https://via.placeholder.com/600x400/cccccc/666666?text=Coffee+Placeholder" alt="Coffee">
        <div class="card-content">
          <h3>Coffee & Beverages</h3>
          <p>From classic espresso to iced lattes, enjoy our handcrafted drinks.</p>
        </div>
      </div>
      <div class="card">
        <img src="https://via.placeholder.com/600x400/cccccc/666666?text=Snacks+Placeholder" alt="Snacks">
        <div class="card-content">
          <h3>Snacks & Pastries</h3>
          <p>Freshly baked and made with love, perfect for pairing with your favorite book.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="contact" class="container">
    <h2>Contact Us</h2>
    <p style="text-align:center;">Email: info@cafelibrary.com | Phone: +63 912 345 6789</p>
  </section>

  <footer>
    <p>&copy; 2025 Café Librarien de Cos. All rights reserved.</p>
  </footer>

</body>
</html>

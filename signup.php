<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>

  <style>
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #ffecd2, #fcb69f);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    form {
      background: #fff;
      padding: 40px 35px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      width: 350px;
      transition: transform 0.2s ease-in-out;
    }

    form:hover {
      transform: scale(1.02);
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
    }

    label {
      font-weight: bold;
      display: block;
      margin-bottom: 6px;
      color: #444;
    }

    input[type="text"],
    input[type="email"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      outline: none;
      transition: border 0.3s;
    }

    input[type="text"]:focus,
    input[type="email"]:focus {
      border-color: #ff6f61;
    }

    button[type="submit"] {
      background: #ff6f61;
      color: white;
      padding: 12px;
      width: 100%;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      font-size: 16px;
      transition: background 0.3s, transform 0.2s;
    }

    button[type="submit"]:hover {
      background: #e65c50;
      transform: translateY(-2px);
    }

    .extra-links {
      margin-top: 15px;
      text-align: center;
      font-size: 14px;
    }

    .extra-links a {
      color: #ff6f61;
      text-decoration: none;
      font-weight: bold;
    }

    .extra-links a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>

  <form action="send_password.php" method="POST">
    <h2>📝 Register</h2>

    <label>Name:</label>
    <input type="text" name="name" placeholder="Enter your full name" required>

    <label>City:</label>
    <input type="text" name="city" placeholder="Enter your city" required>

    <label>Email:</label>
    <input type="email" name="email" placeholder="Enter your email" required>

    <button type="submit" name="btn">Register</button>

    <div class="extra-links">
      <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
  </form>

</body>

</html>

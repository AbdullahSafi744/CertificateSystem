<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Generation System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
          body {
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #d4af37;
            position: relative;
        }

        .top-right-corner {
            position: absolute;
            top: 30px;
            right: 40px;
            z-index: 10;
        }

        .admin-btn {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: black;
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 30px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .admin-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .glass-card {
            
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 60px 40px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
            max-width: 700px;
            width: 100%;
        }

        .glass-card h1 {
            color:black;
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        .glass-card p {
            color:black;
            font-size: 1.2rem;
            margin-bottom: 40px;
        }

        .glow-btn {
            background: linear-gradient(90deg, #d4af37 0%, #f9d976 100%);
            color: #1a1a1a;
            border: none;
            padding: 18px 50px;
            font-size: 1.3rem;
            font-weight: bold;
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.5);
        }

        .glow-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 30px rgba(249, 217, 118, 0.8);
            color: #1a1a1a;
            background: linear-gradient(90deg, #f9d976 0%, #d4af37 100%);
        }

        .form-control {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            padding: 20px;
            font-size: 1.2rem;
            border-radius: 50px 0 0 50px;
        }
        
        .input-group .glow-btn {
            border-radius: 0 50px 50px 0;
            padding: 0 40px;
        }

        .result-box { 
            margin-top: 30px; 
            padding: 30px; 
            border-radius: 15px; 
            display: none; 
            font-size: 1.1rem;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
        }
        .result-box h5 {
            font-size: 1.8rem;
            margin-bottom: 20px;
        }
        .result-box p {
            color: white;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="top-right-corner">
        <a href="/login" class="admin-btn">Admin Login</a>
        <a href="/verifyBarcode.html" class="admin-btn"> Cheaking certificate</a>
    </div>

    <div class="glass-card">
        <h1>Certificate Generation System</h1>
        <p>Easily create, manage, and print professional certificates for your students.</p>
        
        <a href="/Certificate.html" class="glow-btn">Get Started</a>
    </div>

</body>
</html>
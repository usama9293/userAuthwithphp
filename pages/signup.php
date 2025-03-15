<?php
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self'; object-src 'none';");


session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
    body { 
        font-family: Arial, sans-serif; 
        background-color: #f4f4f4; 
        transition: background-color 0.3s ease; 
    }

    form { 
        width: 300px; 
        margin: auto; 
        padding: 20px; 
        border: 1px solid #ccc; 
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        background-color: white; 
        border-radius: 8px; 
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
        transition: transform 0.3s ease, box-shadow 0.3s ease; 
    }

    form:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); 
    }

    input { 
        width: 100%; 
        padding: 8px; 
        margin: 5px 0; 
        border: 1px solid #ccc; 
        border-radius: 4px; 
        transition: border-color 0.3s ease, box-shadow 0.3s ease; 
    }

    input:focus { 
        border-color: blue; 
        box-shadow: 0 0 8px rgba(0, 0, 255, 0.3); 
        outline: none; 
    }

    button { 
        width: 100%; 
        padding: 10px; 
        background-color: blue; 
        color: white; 
        border: none; 
        border-radius: 4px; 
        cursor: pointer; 
        transition: background-color 0.3s ease, transform 0.2s ease; 
    }

    button:hover { 
        background-color: darkblue; 
        transform: scale(1.05); 
    }

    button:active { 
        transform: scale(0.95); 
    }

    .log-btn { 
        display: block; 
        text-align: center; 
        margin-top: 10px; 
    }

    .log-btn a { 
        color: blue; 
        text-decoration: none; 
        transition: color 0.3s ease, text-decoration 0.3s ease; 
    }

    .log-btn a:hover { 
        color: darkblue; 
        text-decoration: underline; 
    }

    /* Optional: Add a simple animation for the form when the page loads */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    form { 
        animation: fadeIn 0.5s ease-out; 
    }
</style>
</head>
<body>

    <h2 align="center">Create an Account</h2>

    <form action="process_signup.php" method="POST">
        <input type="text" name="firstname" placeholder="First Name" autocomplete="off" required>
        <input type="text" name="lastname" placeholder="Last Name" autocomplete="off" required>
        <input type="text" name="address" placeholder="Address" autocomplete="off" required>
        <input type="text" name="mobile" placeholder="Mobile Number" autocomplete="off" required>
        <input type="email" name="email" placeholder="Email" autocomplete="off" required>
        <input type="text" name="username" placeholder="Username" autocomplete="off" required>
        <input type="password" name="password" placeholder="Password" autocomplete="off" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" autocomplete="off" required>
       
        <button type="submit" name="signup">Sign Up</button>
        <br>
         <!-- log in if already Account -->
         <a class="log-btn" href="login.php">Already have an account? Log in</a>
    </form>

</body>
</html>

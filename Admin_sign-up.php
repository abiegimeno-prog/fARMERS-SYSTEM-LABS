<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Log-in</title>

<style>
body{
    font-family: Arial;
    background:#f0f8ff;
}
body {
    margin: 0;
    min-height: 100vh;
    background: #e6f4ea;
    position: relative;
}

.container {
    width: 500px;             
    max-width: 90%;           
    padding: 25px 20px;       
    margin: 50px auto;        
    background-color: white;  
    border-radius: 20px;      
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1); 
    text-align: center;
}

.container input {
    width: 90%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
    outline: none;
}


.container button {
    width: 95%;
    padding: 12px;
    background: lightblue;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    transition: background 0.3s;
}

.container button:hover {
    background: deepskyblue; 
}

.img {
    width: 100px;      
    height: auto;      
    margin-bottom: 20px;
    border-radius: 50%;
}

.input-group {
    position: relative;
    margin-bottom: 20px;
}

.input-group input {
    width: 100%;
    padding: 12px 10px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 5px;
    outline: none;
}

.input-group label {
    position: absolute;
    top: 12px;
    left: 12px;
    color: #888;
    font-size: 16px;
    pointer-events: none;
    transition: 0.3s ease all;
    background: white;
    padding: 0 4px;
}

.input-group input:focus + label,
.input-group input:not(:placeholder-shown) + label {
    top: -10px;
    left: 10px;
    font-size: 12px;
    color: black;
}
</style>

</head>
<body>

<div class="container">
    <img src="img/logo.jpg" alt="" class="img">
    <h2>ADMIN</h2>

    <form id="signupForm">
         <div class="input-group">
            <input type="text" id="emale" placeholder=" " required>
            <label for="fname">Email</label>
        </div>
         <div class="input-group">
            <input type="text" id="username" placeholder=" " required>
            <label for="fname">Userv Name</label>
        </div>
         <div class="input-group">
            <input type="date" id="bday" placeholder=" " required>
            <label for="fname">BirthDate</label>
        </div>
         <div class="input-group">
            <input type="password" id="password" placeholder=" " required>
            <label for="fname">Password</label>
        </div>
        <button type="submit">Register</button>

    </form>
</div>

<script>
document.getElementById("signupForm").addEventListener("submit", function(e){
    e.preventDefault();

    let fname = document.getElementById("fname").value;
    let lname = document.getElementById("lname").value;
    let address = document.getElementById("address").value;
    let bday = document.getElementById("bday").value;
    let contact = document.getElementById("contact").value;

    alert(
        "Registered Successfully!\n\n" +
        "Name: " + fname + " " + lname +
        "\nAddress: " + address +
        "\nBirthday: " + bday +
        "\nContact: " + contact
    );

    window.location.href = "index.html";
});
</script>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    body {
     background-color: gray;
    }
    * {
     margin: 0%;
    }
    .Intro {
        margin-top: 10px;
        font-family: 'Courier New', Courier, monospace;
        color: whitesmoke;
        display: block;
        border-style: solid;
        border-radius: 10px;
        border-color: white;
        width: 400px;
        height: 500px;
        justify-self: center;
        align-items: center;
        text-align: center;
        flex-direction: column;
    }
    b {
        font-size: 50px;
    }
    .Message {
        background-color: white;
    }
    </style>
</head>
<body>
    <?php  
     require_once('header.php')
    ?>
    <div class="Intro">
        <b>Welkom!</b>
        <p>Hier bij gamesparks hebben we allerlij info over de niewste games van liam! op deze website kun je vinden welke games liam nog moet spelen en welke hij al gespeeld heeft!</p>
    </div>
    <form action="Html\Controllers\controller.php" method="post">
        <div class="test">
            <input type="text" id="Inputext" required name="Skibidi">
            <label for="Inputtext">test</label>
        </div>
        <button type="submit">voor</button>
    </form>
    <form action="Html\Controllers\controller.php" method="$_GET">

    </form>
    <div class="Message">
        <?php 
            if (isset($_GET['bericht'])) {
                echo '<p>' . htmlspecialchars($_GET['bericht']) . '</p>';
            }
        ?>
    </div>
</body>
</html>
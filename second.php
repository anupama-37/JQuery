<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prompt</title>
    <script src="./js3/jquery-3.6.1.min.js"></script>
</head>
<body>
    <script>
        $(document).ready(function(){
            $('button').click(function(){
                let inp=prompt("Enter Your Name...")
                $("h1").text(inp)
            })
        })

    </script>

    <button>Click</button>
    <h1></h1>
</body>
</html>






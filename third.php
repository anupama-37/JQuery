<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="./js3/jquery-3.6.1.min.js"></script>
</head>
<body>
    <script>
        $(document).ready(function(){
            $('button').click(function(){
                let inp=prompt("Enter Your Username")
                $("h1").text(inp)

                if(inp==""){
                    $("h1").text("You have entered nothing!")
                }else{
                    $("h1").text("Hello " + inp);
                }

            })
        })

    </script>

    <button>Click</button>
    <h1></h1>
</body>
</html>
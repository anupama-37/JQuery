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

                let num1 =prompt("Enter the first number");
                let num2=prompt("Enter the second number");

                let n1=parseInt(num1);
                let n2=parseInt(num2);

                let sum = n1 + n2;
                $("h1").text(sum);
            })
        })
    </script>

    <button>Click</button>
    <h1></h1>
</body>
</html>

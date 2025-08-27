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
            $('button').click(function(e){
                e.preventDefault();
                let email = $('#email').val();
                let password = $('#password').val();

                if(email==""||password==""){
                    alert("invalid values");

                }else{
                    $("h1").html(`<b>the email is ${email} and the password is ${password}</b>`);
                   
                }
                
        });
       });
    </script>

    <form action="" method="post">
        <label for="">Email</label>
        <input type="email" name="email" id="email">
        <br>
        <br>
        <label for="">Password</label>
        <input type="password" name="password" id="password">
        <br>
        <br>
         <button type="submit">Submit</button>
        <h1></h1>


    </form>
</body>
</html>
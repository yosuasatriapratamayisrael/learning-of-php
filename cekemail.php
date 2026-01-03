<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <FORM>
        e-mail anda:
        <INPUT TYPE="TEXT" NAME="email"><br><br>
        <INPUT TYPE="SUBMIT" VALUE="cek">
    </FORM>

    <?php
    $email=$_GET["email"] ?? NULL;
    if (isset($email))
        if(empty($email))
            print("Harap mengisikan e-mail <br\n");
        else
        {
            //cek e-mail
        $ekspresi = "/^[_a-z0-9-]+(\.[_a-z0-9-]+)*" .
                    "@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z] {2,3})$/i";
                if (preg_match($ekspresi, $email))
                    print("alamat e-mail $email valid <br>\n");
                else
                    print("alamat e-mail $email tidak valid <br>\n");
        }
    ?>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Document</title>
</head>
<body>
    password yang benar :adalah:abc123x

    <form method="post">
        Nama :
        <input type="text" name="password"><br><br>
        password :
        <input type="password" name="password"><br><br>
        <input type="submit" value="login">
    </form>
    <?php
    $password = $_POST["password"];
    if  (isset($password))
{
    $kode="12";
    $passw_valid=crypt("abc123x", $kode);
    $enkripsi=crypt($password, $kode);

    if ($passw_valid == $enkripsi)
        print("$password valid");
    else
    print("password salah");
}
?>
    
</body>
</html>
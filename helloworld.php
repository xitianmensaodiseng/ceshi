<?php

$username = $_POST['username'];
$password = $_POST['password'];

$first = $_POST['first'];
$second = $_POST['second'];
$ysf = $_POST['ysf'];


echo "用户名：".$username."<br>";
echo "密码：".$password."<br>";

switch ($ysf){
    case '+':
        echo "运算结果为：".($first+$second);
        break;
    case '-':
        echo "运算结果为：".($first-$second);
        break;
    case '*':
        echo "运算结果为：".$first*$second;
        break;
    case '/':
        echo "运算结果为：".$first/$second;
        break;
    default:
        echo '运算错误！';
}




?>
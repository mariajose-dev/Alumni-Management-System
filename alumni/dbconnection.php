<?php
   $server='localhost';
   $username='root';
   $password= '';
   $dbname='mini_ams';

   $conn= mysqli_connect($server, $username, $password,$dbname);   
   if(mysqli_connect_errno()){
    echo 'Connection Error'. mysqli_connect_error();
   }
 
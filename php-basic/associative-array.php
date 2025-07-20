<!DOCTYPE html>
<html lang="ja">

<head>
   <meta charset="UTF-8">
   <title>PHP基礎編</title>
</head>

<body>
   <p>
       <?php
       $sutekina_data=['name'=>'金太郎','age'=>40,'gender'=>'ボンクレー'];
       print_r($sutekina_data);
       echo'<br>';
       $sutekina_data['age']=37;
       $sutekina_data['address']='埼玉県';
       print_r($sutekina_data);
       echo'<br>';
       echo $sutekina_data['gender'];
       ?>
   </p>
</body>

</html>
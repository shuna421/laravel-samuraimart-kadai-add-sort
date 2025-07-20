<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8">
    <title>PHP基礎編</title>
</head>
<body>
  <p>
    <?php
    $user_names=['無一郎','一郎','次郎','三郎','四郎'];
    print_r($user_names);
    echo'<br>';
    $user_names[]='花子';
    $user_names[2]='炭治郎';
    print_r($user_names);
    echo'<br>';
    echo $user_names[5];
    ?>
    </p>
</body>
</html>
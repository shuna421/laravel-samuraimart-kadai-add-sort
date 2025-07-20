<!DOCTYPE html>
<html lang="ja">

<head>
   <meta charset="UTF-8">
   <title>PHP基礎編</title>
</head>

<body>
   <p>
       <?php
       $user_names = ['太郎','一郎','次郎','三郎','四郎'];
       foreach($user_names as $user_name){
        echo $user_name.'<br>';
       }
       foreach($user_names as $index=>$value){
        echo"{$index}:{$value}<br>";
       }
       ?>
   </p>
   <p>
    <?php
    $personal_data = ['name'=>'炭治郎','age'=>36,'gender'=>'男性'];
    foreach ($personal_data as $key=>$value){
      echo"{$key}は{$value}です。<br>";
    }
    foreach($personal_data as $value){
      echo $value.'<br>';
    }
    ?>
    </p>
    <p>出身地を選択してください。</P>
    <form>
      <select>
        <?php
        $talls=[
          '北海道地方',
                '東北地方',
                '関東地方',
                '中部地方',
                '近畿地方',
                '中国・四国地方',
                '九州地方'
        ];
        foreach($talls as $tall){
          echo"<option>{$tall}</option>";
        }
        ?>
        </select>
      </form>
      <p>
        <?php
        $user_names=['ピカチュウ','アチャモ','ヒトカゲ','ゲンガー','リザードン','ディアルガ'];
        $target = 'ゲンガー';
        foreach($user_names as $user_name){
          echo$user_name.'<br>';
          if($user_name === $target){
            echo"{$target}が見つかったので終了とする。";
            break;
          }
        }
        ?>
        </p>
        <p>
          <?php
          $score = [
            '国語'=>80,
            '数学'=>55,
            '理科'=>70,
            '社会'=>85,
            '英語'=>60
          ];
          echo'合格したのは以下の通りです。<br>';
          foreach($score as $key=>$value){
            if($value<60){
              continue;
            }
            echo"{$key}:{$value}点<br>";

          }
          ?>
          </p>
</body>

</html>
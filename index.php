 <?php

 $users = [
    ['name' => 'davide', 'surname' => 'cariola', 'gender' => 'NB'],
    ['name' => 'mario', 'surname' => 'rossi', 'gender' => 'm'],
    ['name' => 'lucia', 'surname' => 'Verdi', 'gender' => 'f' ],
 ];

 foreach($users as $users){
    if($user['gender']== 'm'){
        echo "buongiorno signor" .$user['name'] . " " .  $user['surname'] ."/n";
    }elseif($user['gender'] == 'f'){
        echo "buongiorno signora" .$user['name'] . " " .  $user['surname'] . "/n";
    }else{
        echo "buongiorno" .$user['name'] . " " . $user['surname'] . "/n";
    }
 }
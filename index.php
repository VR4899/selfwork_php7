<?php

//lunghezza

function checkLenght($psw){
if (strlen($psw) >= 8){
return true;
} 
echo "La password non e abbastanza lunga \n"; 
return false;


};


// numeri

function checkNumber($psw){
for ($i=0; $i < strlen($psw); $i++) {
if (is_numeric($psw[$i])) {
return true;
};
}; 
echo "Manca almeno un numero \n";
return false;
};


// maiuscole

function checkUpper($psw){
for ($i=0; $i < strlen($psw); $i++) {
if (ctype_upper($psw[$i])) {
return true;
} ;
}; 
echo "Manca una lettera maiuscola \n";
return false;
};


//carattere speciale

function  checkSpecial($psw){
$specialChars = [ '!', '@', '#', '$', '%', '^', '&', '*', '(', ')', '-', '_', '=', '+', '[', ']', '{', '}', '.', ',', ';', ':', '?'];

for ($i=0; $i < strlen($psw); $i++) {
if (in_array($psw[$i] , $specialChars)) {
return true;
} ;

}; 
echo "Manca un carattere speciale \n ";
return false;
};


//tentativi

$tentativi = 3;

while ($tentativi > 0) {
    $password = readline("Inserisci la password: ");
    if (result($password)) {
        echo "Password valida!\n";
        break;
    } else {
        $tentativi--;
        if ($tentativi > 0) {
            echo "Riprova. Tentativi rimasti: $tentativi\n";
        } else {
            echo "Hai esaurito i tentativi.\n";
        };
    };
};


//fine 

function result($string){
    $checkLenght = checkLenght($string);
    $checkNumber = checkNumber($string);
    $checkUpper = checkUpper($string);
    $checkSpecial = checkSpecial($string);

if (checkLenght($string) && checkNumber($string) && checkUpper($string) && checkSpecial($string)){

return true;
} else{

return false;
};  
};


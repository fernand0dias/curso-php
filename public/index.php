<?php

$my_str = "Hey";
$my_num = 20;
$my_bool = true;
$my_arry = ['str', 12];
class Person {};
$my_null = null;

echo gettype($my_str) . gettype($my_num) . gettype($my_bool) . gettype($my_arry) . gettype($my_null);
echo "<br />";
echo var_dump($my_str) . var_dump($my_num) . var_dump($my_bool) . var_dump($my_arry) . var_dump($my_null);


// --------------------

$name = 'Nando';
$my_name = $name;
$name = 'Fernando';

echo $name;
// Fernando

echo $my_name;
// Nando


$name2 = 'Nando';
$my_name2 = &$name2;
$name2 = 'Fernando';

echo $name2;
// Fernando

echo $my_name2;
// Fernando

// --------------------

define("NAME", "Dias");
echo NAME;

if (defined('NAME')) {
    echo 'Foi definido';
}

// --------------------

function teste()
{
    echo __FUNCTION__;
}

teste();
// teste

// --------------------

// $cons = get_defined_constants(true);

// echo "<br/>";

// var_dump($cons);

// --------------------

$name1 = 'Fernando';
$name1 .= ' Dias';

echo $name1;

$number = 10;
$number += 20;

echo $number;
// 30

$num1 = 10;

echo $num1++;
// 10

echo $num1;
// 11

$result = '50' == 50;
// true
$result = '50' === 50;
// false

var_dump($result);

// --------------------

$canAccess = true;
$isOlder = false;

$result = $canAccess && $isOlder;

var_dump($result);

// --------------------

// Falsy: null, 0, 0.0, "0", "", array()
var_dump(!!null);
// bool(false)

if (!0) {
    echo 'false test';
}

$resultado = 0;

echo ($resultado) ? 'é verdadeiro' : 'não é verdadeiro';

// --------------------

$name3 = "Fernando";

switch ($name) {
    case 'Fernando':
        echo 'é Fernando';
        break;
    case 'Sandra':
        echo 'é Sandra';
        break;
    case 'João':
        echo 'é João';
        break;
    default:
        echo 'Nao é nenhum';
        break;
}

// --------------------

$var1 = 'Hey';
$age = 38;
$logged = false;

if ($var1 && $age > 18 && !$logged) {
    echo 'verdadeiro';
} else {
    echo 'falso';
}

echo strlen($var1);

echo str_contains($var1, 'ey');


// --------------------

echo is_numeric('40');
echo ceil(35.60);
echo floor(35.60);
echo round(35.40);

$data = ['1', '2'];
$length = count($data);
echo $length;

array_push($data, 'teste');
var_dump($data);

$data[0] = 10;
var_dump($data);

array_unshift($data, 'first');
var_dump($data);

$person = ['name' => 'Nando', "age" => 25, 'documents' => ['cpf' => '123']];
var_dump($person['name']);
// string(5) "Nando"

var_dump($person['documents']['cpf']);

var_dump($person);


// --------------------

$number = 34.55;
$change = (int) $number;
var_dump($change);
// int(34)

$change = (bool) $number;
var_dump($change);

$change = (string) $number;
var_dump($change);

$change = (string)(int) $number;
var_dump($change);


$change2 = (object) $person;
var_dump($change2->name);


// --------------------

$names = ['A', 'B', 'C'];
for ($i = 0; $i < count($names); $i++) echo $names[$i];

echo "\n";

$i = 0;
while ($i < count($names)) {
    echo $names[$i];
    $i++;
}

echo "\n";

$i2 = 0;
do {
    echo $names[$i2];
    $i2++;
} while ($i2 < count($names));

echo "\n";

for ($i = 0; $i < count($names); $i++) {
    if ($i === 1) {
        continue;
    }
    echo $names[$i];
}

echo "\n";

foreach ($names as $key => $name) {
    echo $key . '=>' . $name . ' ';
}

echo "\n";

// --------------------

// function connection()
// {
//     $pdo = new PDO('mysql:host=localhost;dbname=books', 'root', '');
//     return $pdo;
// }

// function getData($table)
// {
//     $connection = connection();
//     $query = $connection->query("select * from {$table}");
//     $query->execute();
//     return $query->fetchAll();
// }

// var_dump(getData('comments', 'Alexandre', 38));

// --------------------

$personFunc = function () {
    return 'teste';
};

var_dump($personFunc());

// same thing as

class PersonFunc
{
    public function __invoke()
    {
        echo 'teste invoke';
    }
}

$personFunc = new PersonFunc;

$personFunc();

// --------------------

function testFunc($name)
{
    $person = function () use ($name) {
        return $name;
    };

    return $person;
}

echo "\n";


var_dump(testFunc('Fer'));
// object(Closure)#2 (1) {
//   ["static"]=>
//   array(1) {
//     ["name"]=>
//     string(3) "Fer"
//   }
// }

var_dump(testFunc('Fer')());
// string(3) "Fer"

// --------------------

function callbackTest($name)
{
    return 'Ola, meu nome é ' . $name;
}

function callBackTest2($callback, $text)
{
    return $callback($text);
}

function callBackTest3($callback)
{
    return $callback('callbackTest', 'Fernando');
}

echo callBackTest3('callBackTest2');


echo "\n";

class UserClass
{
    public function teste($name, $age)
    {
        return 'Ola meu nome é ' . $name . ' e tenho ' . $age . ' anos';
    }
}

$newUser = new UserClass;

echo call_user_func([$newUser, 'teste'], 'Fer', 25);

echo "\n";

// --------------------

$check_if_it_exists = ['name' => 'Feh'];

echo isset($check_if_it_exists);
// 1

// --------------------
echo "\n";

$globalVar = 'Fer';

function callName()
{
    global $globalVar;

    echo $globalVar;
};

callName();

// --------------------

setcookie("name", "Fernando", time() + 2 * 24 * 60 * 60);

// --------------------

var_dump($_GET);
// http://localhost:3000/?hello=moto array(1) { ["hello"]=> string(4) "moto" }
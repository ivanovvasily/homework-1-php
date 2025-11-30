<?php
echo "Файл: " . __FILE__ . " Строка: " . __LINE__ . "\n";
?>

<?php
$myVariable = <<<MY_ID
Это первая строка.
Это вторая строка.
MY_ID;

echo $myVariable . "\n"
?>

<?php
$a='Рыба';
$b='человек';

echo $a . " сыта рыбою, а " . $b . " человеком" . "\n";
?>

<?php
//$variable = 3.14;
// $variable = 3;
$variable = 'one';
// $variable = true;
// $variable = null;
// $variable = [];

if (is_bool($variable)) {
    $type = 'bool';
} elseif (is_float($variable)) {
    $type = 'float';
} elseif (is_int($variable)) {
    $type = 'int';
} elseif (is_string($variable)) {
    $type = 'string';
} elseif (is_null($variable)) {
    $type = 'null';
} else {
    $type = 'other';
}

echo "type is $type" . "\n";
?>

<?php
$variable = 3.14;

switch (true) {
    case is_bool($variable):
        $type = 'bool';
        break;
    case is_float($variable):
        $type = 'float';
        break;
    case is_int($variable):
        $type = 'int';
        break;
    case is_string($variable):
        $type = 'string';
        break;
    case is_null($variable):
        $type = 'null';
        break;
    default:
        $type = 'other';
}

echo "type is $type" . "\n";
?>

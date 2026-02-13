<?php
session_start();
setcookie("user", "Andrew", time() + 3600);
echo "<h2>Cookies</h2>";

if (isset($_COOKIE["user"])) {
    echo "Cookie user: " . $_COOKIE["user"] . "<br>";
}

$_SESSION["name"] = "Andrew";

echo "<h2>Session</h2>";
echo $_SESSION["name"];

require_once "classes/Person.php";
require_once "classes/Student.php";
require_once "classes/Request.php";
require_once "classes/Singleton.php";

echo "<h2>OOP</h2>";

$student = new Student("Petro", 22);

echo $student->greet() . "<br>";
echo $student->study() . "<br>";

echo Person::staticMethod() . "<br>";

$one = Singleton::getInstance();
$two = Singleton::getInstance();

var_dump($one === $two);

echo "<h2>Basic PHP</h2>";

$name = "Andrew";
$age = 30;

echo "My name is " . $name . "<br>";

$colors = ["red", "green", "blue"];
print_r($colors);
echo "<br>";

// Змінні
$name = "Andrew";
$age = 30;

// Конкатенація
echo "My name is " . $name . "<br>";
echo "Next year I will be " . ($age + 1) . "<br>";

// Масив
$colors = ["red", "green", "blue"];
echo $colors[1] . "<br>";

// Асоціативний масив
$user = [
    "name" => "Anna",
    "email" => "annamail@test.com"
];

echo $user["email"] . "<br>";

// explode
$string = "apple,banana,orange";
$array = explode(",", $string);
print_r($array);

// implode
$array = ['mango', 'melon', 'peach'];
$string = implode(" - ", $array);
echo $string;

// Розіменування змінних
$varName = "city";
$$varName = "Lviv";

echo $city;

// Порівняння
$a = 5;
$b = "5";

var_dump($a == $b);  // true
var_dump($a === $b); // false

// Приведення типів
$num = "20";
$intNum = (int)$num;
var_dump($intNum);

echo "<h2>GET</h2>";
if (isset($_GET["city"])) {
    echo "GET city: " . $_GET["city"] . "<br>";
}
?>

<h2>POST</h2>

<form method="POST">
    <input type="text" name="username">
    <button type="submit">Send</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    echo "POST username: " . $_POST["username"] . "<br>";
}

echo "<h2>REQUEST</h2>";
echo "<pre>";
print_r($_REQUEST);
echo "</pre>";
?>






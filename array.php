<?php

$array_one=array("One","Two","Three");
$array_two=array("Four","Five","Six");


// traverse the arrays
// data extractions


foreach($array_one as $key => $one)
{
    echo"$one";
    echo"<br>";
}


echo"<pre>";
print_r( $array_one );
echo "</pre>";


echo"<pre>";
print_r(array_push($array_one,"Four") );
echo "</pre>";

echo"<pre>";
print_r( $array_one );
echo "</pre>";

echo"<pre>";
print_r(array_pop($array_one));
echo "</pre>";


echo"<pre>";
print_r( $array_one );
echo "</pre>";

echo"<pre>";
print_r(array_merge($array_one,$array_two));
echo "</pre>";


echo"<pre>";
print_r(array_keys ($array_one ));
echo "</pre>";

echo"<pre>";
print_r(array_flip ($array_one ));
echo "</pre>";

echo"<pre>";
print_r(array_values ($array_one ));
echo "</pre>";

















?>
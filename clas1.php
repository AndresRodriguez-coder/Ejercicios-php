<?php
$a = (readline("Ingrese un numero: "));
$b = (readline("Ingrese otro numero: "));
$c = (readline("Ingrese otro numero: "));
$d = (readline("Ingrese otro numero: "));
$e = (readline("Ingrese otro numero: "));

// if ($a > $b && $a > $c) {
//     echo "$a es el mayor de los tres numeros.";
// } elseif ($b > $a && $b > $c) {
//     echo "$b es el mayor de los tres numeros.";
// } elseif ($c > $a && $c > $b) {
//     echo "$c es el mayor de los tres numeros.";
// }else {
//     echo "Hay dos o mas numeros iguales.";
// }


// echo "Ingrese su nombre: ";
// $nombre  = (fgets(STDIN));
// echo "Ingrese su apellido: ";
// $apellido  = (fgets(STDIN));

// echo $nombre, $apellido;

// echo "Ingrese su nombre: \n";
// $nombre = trim(fgets(STDIN));
// echo "Ingrese su apellido: \t";
// $apellido = trim(fgets(STDIN));

// echo $nombre, $apellido;

// echo "Ingrese su nombre: \n"; //Salto de linea
// $nombre = trim(fgets(STDIN));
// echo "Ingrese su apellido: \t"; //Tabulacion
// $apellido = trim(fgets(STDIN));

// echo $nombre, $apellido;

// if ($a > $b && $a > $c) {
//     echo "$a es el mayor de los tres numeros.";
// } elseif ($b > $a && $b > $c) {
//     echo "$b es el mayor de los tres numeros.";
// } elseif ($c > $a && $c > $b) {
//     echo "$c es el mayor de los tres numeros.";
// }else {
//     echo "Hay dos o mas numeros iguales.";
// }

if ($a > $b && $a > $c && $a > $d && $a > $e) {
    if ($b > $c && $b > $d && $b > $e) {
        if ($c > $d && $c > $e) {
            if ($d > $e) {
                echo "$a , $b , $c , $d , $e";
            } else {
                echo "$a , $b , $c , $e , $d";
            }
        } else {
            if ($d > $e) {
                echo "$a , $b , $d , $c , $e";
            } else {
                echo "$a , $b , $e , $c , $d";
            }
        }
    } else {
        if ($c > $d && $c > $e) {
            if ($d > $e) {
                echo "$a , $c , $b , $d , $e";
            } else {
                echo "$a , $c , $b , $e , $d";
            }
        } else {
            if ($d > $e) {
                echo "$a , $d , $b , $c , $e";
            } else {
                echo "$a , $e , $b , $c , $d";
            }
        }
    }

} elseif ($b > $a && $b > $c && $b > $d && $b > $e) {
    if ($a > $c && $a > $d && $a > $e) {
        if ($c > $d && $c > $e) {
            if ($d > $e) {
                echo "$b , $a , $c , $d , $e";
            } else {
                echo "$b , $a , $c , $e , $d";
            }
        } else {
            if ($d > $e) {
                echo "$b , $a , $d , $c , $e";
            } else {
                echo "$b , $a , $e , $c , $d";
            }
        }
    } else {
        if ($c > $d && $c > $e) {
            if ($d > $e) {
                echo "$b , $c , $a , $d , $e";
            } else {
                echo "$b , $c , $a , $e , $d";
            }
        } else {
            if ($d > $e) {
                echo "$b , $d , $a , $c , $e";
            } else {
                echo "$b , $e , $a , $c , $d";
            }
        }
    }

} elseif ($c > $a && $c > $b && $c > $d && $c > $e) {
    if ($a > $b && $a > $d && $a > $e) {
        if ($b > $d && $b > $e) {
            if ($d > $e) {
                echo "$c , $a , $b , $d , $e";
            } else {
                echo "$c , $a , $b , $e , $d";
            }
        } else {
            if ($d > $e) {
                echo "$c , $a , $d , $b , $e";
            } else {
                echo "$c , $a , $e , $b , $d";
            }
        }
    } else {
        if ($b > $d && $b > $e) {
            if ($d > $e) {
                echo "$c , $b , $a , $d , $e";
            } else {
                echo "$c , $b , $a , $e , $d";
            }
        } else {
            if ($d > $e) {
                echo "$c , $d , $a , $b , $e";
            } else {
                echo "$c , $e , $a , $b , $d";
            }
        }
    }

} elseif ($d > $a && $d > $b && $d > $c && $d > $e) {
    if ($a > $b && $a > $c && $a > $e) {
        if ($b > $c && $b > $e) {
            if ($c > $e) {
                echo "$d , $a , $b , $c , $e";
            } else {
                echo "$d , $a , $b , $e , $c";
            }
        } else {
            if ($c > $e) {
                echo "$d , $a , $c , $b , $e";
            } else {
                echo "$d , $a , $e , $b , $c";
            }
        }
    } else {
        if ($b > $c && $b > $e) {
            if ($c > $e) {
                echo "$d , $b , $a , $c , $e";
            } else {
                echo "$d , $b , $a , $e , $c";
            }
        } else {
            if ($c > $e) {
                echo "$d , $c , $a , $b , $e";
            } else {
                echo "$d , $e , $a , $b , $c";
            }
        }
    }

} else {
    if ($a > $b && $a > $c && $a > $d) {
        if ($b > $c && $b > $d) {
            if ($c > $d) {
                echo "$e , $a , $b , $c , $d";
            } else {
                echo "$e , $a , $b , $d , $c";
            }
        } else {
            if ($c > $d) {
                echo "$e , $a , $c , $b , $d";
            } else {
                echo "$e , $a , $d , $b , $c";
            }
        }
    } else {
        if ($b > $c && $b > $d) {
            if ($c > $d) {
                echo "$e , $b , $a , $c , $d";
            } else {
                echo "$e , $b , $a , $d , $c";
            }
        } else {
            if ($c > $d) {
                echo "$e , $c , $a , $b , $d";
            } else {
                echo "$e , $d , $a , $b , $c";
            }
        }
    }
}

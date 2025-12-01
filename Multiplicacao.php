<?php
final class Multiplicacao{

/*criando os atributos(variáveis criada direto na classe)
para o objeto $multiplicacao, deja, estes valores só podem ser
acessados a partir do objeto, são atributos do objeto

*/

private float $num1;
private float $num2;

/*Método que permite retirar valor do atributo num1
e retorna seu valor para quem estiver solicitando
*/

public function getNum1() : float {
    return $this->num1;
}
/*Método que permite receber valor para que seja
armazenado no atributo $num1
*/
public function setNum1(float $num1) : void {
    $this->num1 = $num1;
}

/*Método que permite retirar valor do atribudo num2
e retorna seu valor para quem estiver solicitando
*/
public function getNum2() : float {
    return $this->num2;
}

/*Método que permite receber valor para que seja
armazenado no atributo $num2
*/
public function setNum2(float $num2) : void {
    $this->num2 = $num2;
}

/*Método que faz o cálculo da soma dos valores
armazenados nos atributos $num1 e $num2
*/

public function calculaMultiplicacao() : float {
    return $this->num1 * $this->num2;
}

}





?>
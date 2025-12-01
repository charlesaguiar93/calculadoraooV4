<?php
/*Descarrega o arquivo Calculadora.php e
TrataeMostra.php que, respectivamente,
contém as classes Calculadora  e TrataeMostra
neste Script. 
*/
/*- require_once 'config.php'; para acessar o arquivo calculadora.php em outra pasta
- include - executa o arquivo mesmo que haja erro e executa o arquivo mais de uma vez
- require - interrompe a execução do script em caso de erro e só executa o arquivo uma vez
- once - impede que o arquivo seja incluído mais de uma vez
*/ 
require_once 'Soma.php';
require_once 'Subtracao.php';
require_once 'Multiplicacao.php';
require_once 'Divisao.php';
require_once 'TrataeMostra.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST'){

        // Recebendo os valores e a operação

        $valor1 = $_POST['valor1'] ?? '';
        $valor2 = $_POST['valor2'] ?? '';
        $operacao = $_POST['operacao'] ?? '';
        // Validação dos dados

        /*Converte e valida os números recebidos a partir da chamada do método estático parse_num()
        que encontra-se na classe Calculadora.*/

        $val1 = TrataeMostra::parse_num($valor1);
        $val2 = TrataeMostra::parse_num($valor2);

        $result = null;
        $error = null;

        


        
        if ($val1 === null || $val2 === null){

            $error = 'Entrada inválida. Certifique-se de informar números válidos.';


        }else{


            /*
            De acordo com a operação escolhida, executa a operação a partir da chamada 
            do método estático correspondente da operação que encontra-se na classe
            estática Calculadora.

            */

            switch ($operacao){
                case 'somar':
                            $soma = new Soma();
                            $soma->setNum1($val1);
                            $soma->setNum2($val2);
                            $result = $soma->calculaSoma();
                    break;
                case 'subtrair':
                            $subtracao = new Subtracao();
                            $subtracao->setNum1($val1);
                            $subtracao->setNum2($val2);
                            $result = $subtracao->calculaSubtracao();
                    break;
                case 'multiplicar':
                            $multiplicacao = new Multiplicacao();
                            $multiplicacao->setNum1($val1);
                            $multiplicacao->setNum2($val2);
                            $result = $multiplicacao->calculaMultiplicacao();
                    break;
                case 'dividir':

                    if ($val2 == 0){
                        $error = 'Erro: Divisão por zero não é permitida.';
                    
               }else{
                        $divisao = new Divisao();
                        $divisao->setNum1($val1);
                        $divisao->setNum2($val2);
                        $result = $divisao->calculaDivisao();
                    }
                    break;
                    default:
                    $error = 'Operação inválida.';
                    break;

        }//finaliza switch
        }//finaliza else
      
        /*Exibir resultado chamando o método estático exibirResultado()
        que encontra-se na classe estática Calculadora.
       */

       TrataeMostra::exibirResultado($error,$operacao,$val1,$val2,$result);



    }








?>
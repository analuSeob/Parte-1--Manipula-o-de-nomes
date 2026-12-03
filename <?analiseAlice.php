<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt");

//6-Exiba o tamanho do livro em bytes e em caracteres. Utilize strlen() e mb_strlen(), respectivamente.
print("6- o livro tem " . round(strlen($livro) / 1024, ). " kilobytes \n\n");
print("6- o livro tem " . mb_strlen($livro) . " caracteres. \n\n"); 

//7-Para reflexão: por que a quantidade de bytes e a quantidade de caracteres são diferentes?
//pq um caracter pode ter mais de um byte

//8-Quantas linhas possui o livro? Conte as quebras de linha (\n) utilizando substr_count().
print ("8- o livro tem " . substr_count($livro, "\n") . " linhas. \n\n"); 

//9-Quantas vezes o nome Alice aparece no livro? Utilize substr_count() e exiba o resultado no formato: "Alice" aparece X vezes.
$numeroAlices = substr_count($livro, "Alice");
print("9- \"Alice\" aparece $numeroAlices vezes.\n\n");

//10-Realize dois novos testes de contagem:

//a)Procure pela palavra alice em letras minúsculas diretamente no texto original.
$numeroAlices = substr_count($livro, "alice");
print("10a- \"alice\" aparece $numeroAlices vezes. \n\n");

//b) Converta todo o texto para letras minúsculas utilizando mb_strtolower() e procure novamente por alice.
$livroMinusculizado = mb_strtolower($livro);

$numeroAlices = substr_count($livroMinusculizado, "alice");
print("10b- \"alice\" aparece $numeroAlices vezes. \n\n");

//oque mudou
//a palavra "alice" em mínusculo, agora passa a ter também em letras maíusculas. 

//11-Quantas palavras terminam com o sufixo mente? Utilize substr_count() para realizar a contagem.
$sufixoMente = substr_count($livro, "mente");
print("11- o sufixo \"mente\" aparece $sufixoMente vezes.\n\n");

//12-Compare os resultados obtidos com substr_count() e preg_match_all('/\bpalavra\b/u', ...) para as palavras rei, gato e a, considerando o texto em letras minúsculas.-
$quantidedeReiSubstr = substr_count($livroMinusculizado, "rei");
$quantidadeReiReg = preg_match_all("/\brei\b/ui", $livro);
print("12- usando substr_count: $quantidadedereiSubstr. usando preg_match_all: $quantidadedeReiReg\n\n ");

//14-Identifique qual é a maior palavra presente no livro, considerando a quantidade de letras.

$livroLImpo = str_replace(["\n", "\t", ";", ".", ",", "!", "?",], " ", $livro);
$livroExplodido = explode(" ", $livroLImpo);

$maiorPalavra = ""; 

foreach ($livroExplodido as $palavra) {
    if(mb_strlen($palavra) > mbstrlen($maiorPalavra)) {
        $maiorPalavra = $palavra;
    }
}

print("a maior palavra é: $maiorPalavra"); 

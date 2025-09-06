# Projeto: Quiz de Perguntas via Sockets em PHP

## Descrição

Este projeto implementa um servidor e um cliente em PHP que se comunicam via sockets TCP. O servidor envia perguntas de múltipla escolha para o cliente, recebe as respostas e retorna o resultado final.

## Como executar

### Pré-requisitos

- PHP instalado (>= 7.0)

### Passos

1. **Clone ou baixe o projeto**
2. Abra dois terminais na pasta do projeto.

#### 1. Inicie o servidor

No primeiro terminal, execute:

```sh
php server.php
```

O servidor ficará aguardando conexões na porta configurada (ex: 8081).

#### 2. Inicie o cliente

No segundo terminal, execute:

```sh
php client.php
```

O cliente irá se conectar ao servidor, receber as perguntas e enviar as respostas.

## Estrutura dos arquivos

- `server.php`: Código do servidor, responsável por enviar perguntas e receber respostas.
- `client.php`: Código do cliente, responsável por interagir com o usuário e enviar respostas ao servidor.
- `questoes.teoria.md`: Arquivo com as respostas das perguntas da teoria.

## Questões Teóricas

O arquivo `questoes.teoria.md` inclui todas as respostas das questões teóricas solicitadas na entrega do trabalho.

## Observações

- Certifique-se de que a porta utilizada pelo servidor não está em uso por outro processo.
- Para evitar erros de porta ocupada, o servidor já utiliza a opção `SO_REUSEADDR`.

# Questões teóricas – Primeiro Trabalho de C115

## 1. Explique o conceito de Web Service segundo a definição da Gartner.

Web Services são componentes de software com baixo acoplamento, utilizados por meio de padrões de tecnologia da Internet. Um Web Service representa uma função de negócio ou um serviço que pode ser acessado por outra aplicação.

---

## 2. Explique a função do protocolo SOAP e descreva a composição de seu envelope.

O SOAP (Simple Object Access Protocol) é um protocolo baseado em XML usado para a troca de mensagens estruturadas entre sistemas pela rede, geralmente via HTTP ou SMTP.

Toda mensagem SOAP é envolvida em um envelope XML, composto por três partes principais:

- **Envelope** → elemento raiz que define a mensagem SOAP.
- **Header** → informações adicionais, como segurança, autenticação e controle de transação.
- **Body** → contém os dados da mensagem, como requisições ou respostas.

---

## 3. Quais são os três elementos principais de uma arquitetura de Web Service?

- **Provedor de Serviço (Service Provider)** → disponibiliza o serviço.
- **Registro de Serviço (Service Registry)** → local onde os serviços são publicados e descobertos.
- **Consumidor de Serviço (Service Consumer)** → aplica ou consome o serviço.

---

## 4. O que é WSDL e quais são os elementos básicos que o compõem?

WSDL (Web Services Description Language) é um documento XML que descreve um Web Service, especificando como ele pode ser acessado e quais operações estão disponíveis.

**Elementos básicos:**

- **types** → define os tipos de dados utilizados.
- **message** → define os formatos das mensagens de entrada e saída.
- **portType** → define as operações (métodos) que o serviço oferece.
- **binding** → especifica o protocolo e formato de dados utilizados.
- **service** → define o endpoint, ou seja, o endereço onde o serviço está disponível.

---

## 5. Qual é a função do UDDI em Web Services?

UDDI (Universal Description, Discovery and Integration) é um registro que funciona como uma “lista telefônica” de Web Services.

**Funções:**

- Publicar serviços disponíveis.
- Descobrir serviços oferecidos por terceiros.
- Integrar consumidores e provedores de forma automatizada.

---

## 6. O que é REST e quem o criou?

REST (Representational State Transfer) é um estilo de arquitetura que define princípios para criar serviços Web leves, geralmente usando HTTP, com recursos identificados por URIs e representações em JSON ou XML.

Criado por Roy Fielding, em sua tese de doutorado (2000).

---

## 7. Qual é a função de um recurso (Resource) no REST e como ele é identificado?

No REST, um recurso é qualquer entidade manipulável pelo serviço (ex.: usuário, produto, pedido).

Cada recurso possui uma URI única.

**Exemplos:**

```http
GET /api/produtos/123     # retorna o produto com ID 123
POST /api/produtos        # cria um novo produto
DELETE /api/produtos/123  # remove o produto com ID 123
```

## 8. O que é virtualização e quais são seus principais tipos de recursos virtualizados?

Virtualização é a abstração de recursos físicos (hardware) em ambientes virtuais, permitindo rodar múltiplos sistemas operacionais ou aplicações em uma única máquina.

Principais tipos de recursos virtualizados:

- Servidores (máquinas virtuais)
- Armazenamento (storage virtualization)
- Rede (network virtualization)
- Sistemas operacionais (containers)

## 9. O que é um container Docker e o que ele empacota?

Um container Docker é uma unidade leve de software que empacota uma aplicação junto com todas as suas dependências.

O que ele empacota:

- Código da aplicação
- Bibliotecas
- Configurações
- Dependências do sistema

Assim, garante que a aplicação rode de forma consistente em qualquer ambiente.

Diferente de uma máquina virtual, o container compartilha o kernel do sistema operacional, tornando-o mais leve e rápido de iniciar.

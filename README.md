# API de Jogos em PHP

## Sobre o projeto

Este projeto consiste em uma API desenvolvida em PHP puro, baseada no backend da loja virtual de jogos [MídiaGamer BR](https://github.com/caio180/Loja_virtual_games). 

O objetivo é reproduzir uma funcionalidade simples do projeto original, utilizando PHP em vez de TypeScript e Node.js, com a finalidade de praticar a linguagem, trabalhando com lógica de programação, orientação a objetos, manipulação de arrays e construção de respostas JSON, sem o uso de frameworks.

## Funcionalidades

- **Listagem de jogos:** disponibiliza os jogos cadastrados por meio de uma requisição HTTP `GET`.
- **Retorno em JSON:** os dados dos jogos são enviados em formato JSON.

## Tecnologias utilizadas

- PHP

## Estrutura do projeto

```text
Api_php/
├── controller/
│   └── controller.php
├── img/
│   └── insomnia.png
│   └── postman.png
├── model/
│   └── model.php
├── routes/
│   └── rotas.php
├── index.php
├── LICENSE
└── README.md
```

### Organização das pastas

- **controller/:** responsável por receber os dados do model, processar as requisições e montar as respostas da API em formato JSON.
- **model/:** responsável por armazenar e disponibilizar os dados dos jogos para o controller.
- **routes/:** responsável por definir e direcionar as rotas da aplicação.
- **index.php:** arquivo principal responsável por iniciar a aplicação.

## Como funciona

A API possui uma lista de jogos definida diretamente no código PHP, contendo informações como nome, preço, estoque, plataforma, gênero e formato.

O model disponibiliza esses dados para o controller, que processa a requisição e monta a resposta em formato JSON. Dessa forma, quando a API recebe uma requisição `GET`, retorna todos os jogos disponíveis no catálogo.

## Endpoint

| **Método HTTP** | **Rota** | **Descrição** |
|:---:|:---:|---|
| GET | `/catalog` | Retorna todos os jogos disponíveis no catálogo. |

## Instalação do PHP

Caso ainda não tenha o PHP instalado em seu computador, siga as instruções de acordo com seu sistema operacional.

### Windows

1. Acesse o site [PHP for Windows](https://windows.php.net/download/).
2. Baixe uma versão compatível com seu sistema.
3. Extraia os arquivos em uma pasta, por exemplo, `C:\php`.
4. Adicione o caminho dessa pasta à variável de ambiente `Path` do Windows.
5. Abra o terminal e execute:

   ```bash
   php -v
   ```

### Linux

Em distribuições baseadas em Debian, como Ubuntu e Linux Mint, execute:

```bash
sudo apt update
sudo apt install php-cli
```

Após a instalação, verifique:

```bash
php -v
```

Para outras distribuições, consulte a [documentação oficial do PHP](https://www.php.net/manual/pt_BR/install.unix.php).

### macOS

1. Instale o [Homebrew](https://brew.sh/), caso ainda não tenha.
2. Execute no terminal:

   ```bash
   brew install php
   ```

3. Verifique a instalação:

   ```bash
   php -v
   ```

## Como executar

1. Clone o repositório:

   ```bash
   git clone https://github.com/caio180/Api_php.git
   ```

2. Acesse a pasta do projeto:

   ```bash
   cd Api_php
   ```

3. Inicie o servidor PHP:

   ```bash
   php -S localhost:8000
   ```

4. A API estará disponível em:

   ```text
   http://localhost:8000
   ```

## Testando a API

**Utilize o [Insomnia](https://insomnia.rest/) ou o [Postman](https://www.postman.com/) para testar as requisições da API.**

Com o servidor PHP em execução:

1. Abra uma das ferramentas.
2. Crie uma nova requisição HTTP.
3. Selecione o método `GET`.
4. Informe a seguinte URL:

   ```text
   http://localhost:8000/catalog
   ```

5. Envie a requisição para visualizar os jogos retornados em formato JSON.

### **Testando com Insomnia**

![Teste da API utilizando Insomnia](/Api_php/img/insomnia.png)

### **Testando com Postman**

![Teste da API utilizando Postman](/Api_php/img/postman.png)

Essas ferramentas permitem testar e verificar o funcionamento da API sem a necessidade de desenvolver uma interface gráfica.
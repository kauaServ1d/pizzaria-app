# 🍕 Pizzaria App

Aplicativo Android de pizzaria desenvolvido na disciplina de **Programação Mobile** do curso **Técnico em Desenvolvimento de Sistemas**, com o **MIT App Inventor** no celular e uma **API em PHP + MySQL** no servidor.

> Projeto escolar/demonstrativo: foi feito para aprender a ligar um aplicativo mobile a um banco de dados de verdade. Não é um sistema comercial em produção.

## 📱 O aplicativo (MIT App Inventor)

O arquivo do projeto está em [`app/projetokaua.aia`](app/projetokaua.aia) e tem duas telas:

- **Screen1 — tela inicial/login:** imagem da pizzaria, campo de texto, campo de senha e os botões **Enviar** e **Cadastre-se**.
- **Screen2 — criar conta:** formulário "Crie Sua Conta" com nome, e-mail e senha. Ao tocar em **Confirmar Cadastro**, o aplicativo usa o componente **Web** para enviar os dados (POST) para o `cadastrar.php` no servidor e mostra a resposta em um alerta na tela.

## 🛠️ A API (PHP + MySQL)

Os arquivos ficam na pasta [`api/`](api/) e respondem sempre em **JSON** (`{"status": "sucesso"|"erro", "mensagem": "..."}`), no formato que o App Inventor lê:

| Endpoint | O que faz |
| --- | --- |
| `cadastrar.php` | Cadastra o usuário com validação de e-mail, senha mínima de 6 caracteres, verificação de e-mail duplicado e senha criptografada com `password_hash` |
| `login.php` | Confere e-mail e senha com `password_verify` e devolve os dados do usuário |
| `cardapio.php` | Lista os sabores disponíveis com descrição e preço |
| `pedido.php` | Registra um pedido com itens, endereço e forma de pagamento, calculando o total pelo preço do banco |

Todas as consultas usam **prepared statements** (`mysqli`), para evitar SQL Injection.

## 🗄️ Banco de dados

O arquivo [`database.sql`](database.sql) cria o banco `pizzaria` com as tabelas:

- `usuarios` — nome, e-mail único e senha criptografada;
- `sabores` — cardápio, já com 6 sabores de exemplo;
- `pedidos` — pedido de um usuário, com endereço, pagamento, status e total;
- `itens_pedido` — sabores e quantidades de cada pedido, ligados por chaves estrangeiras.

## 🧰 Tecnologias

- **MIT App Inventor** (Android, programação em blocos)
- **PHP** (mysqli, prepared statements, `password_hash`/`password_verify`, JSON)
- **MySQL/MariaDB**
- **XAMPP** para rodar o servidor localmente

## 📂 Estrutura

```
pizzaria-app/
├── app/
│   └── projetokaua.aia      # projeto do MIT App Inventor
├── api/
│   ├── config.example.php   # exemplo de configuração do banco
│   ├── conexao.php          # conexão com o MySQL
│   ├── cadastrar.php        # cadastro de usuário
│   ├── login.php            # login
│   ├── cardapio.php         # lista de sabores
│   └── pedido.php           # registro de pedido
├── database.sql             # criação do banco e das tabelas
└── README.md
```

## ▶️ Como rodar

### Servidor (XAMPP)

1. Instale o [XAMPP](https://www.apachefriends.org/) e inicie o **Apache** e o **MySQL**.
2. Importe o `database.sql` no phpMyAdmin (ou HeidiSQL) para criar o banco `pizzaria`.
3. Copie a pasta `api/` para dentro de `htdocs/pizzaria/`.
4. Dentro de `api/`, copie `config.example.php` para `config.php` e ajuste usuário/senha do seu banco. O `config.php` fica fora do GitHub pelo `.gitignore`.
5. Teste no navegador: `http://localhost/pizzaria/api/cardapio.php`

### Aplicativo (App Inventor)

1. Acesse o [MIT App Inventor](https://ai2.appinventor.mit.edu/) e faça login.
2. Vá em **Projects → Import project (.aia) from my computer** e escolha `app/projetokaua.aia`.
3. Na Screen2, no bloco que define a URL do componente Web, troque o endereço pelo IP do seu computador na rede local, por exemplo: `http://SEU-IP/pizzaria/api/cadastrar.php` (celular e computador precisam estar no mesmo Wi-Fi).
4. Teste com o **MIT AI2 Companion** no celular ou gere o APK em **Build**.

## 👤 Autor

**Kauã Silva de Souza Levino** — Técnico em Desenvolvimento de Sistemas

- GitHub: https://github.com/kauaServ1d
- LinkedIn: https://www.linkedin.com/in/kauã-silva-de-souza-levino-679a1b322

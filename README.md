# Sistema de Controle de Salas

Site para organização e consulta de salas da Firjan Senai, desenvolvido em PHP, HTML e JavaScript com banco de dados MySQL. Cada sala é exibida em um card com número, nome e fotos, e o acesso é feito por login.

Versão em produção: https://second.free.je

## Funcionalidades

- Login de usuários
- Listagem de salas com número, nome e foto
- Carrossel de imagens em cada card de sala (várias fotos por sala, com setas, indicadores e arraste no celular)
- Edição de perfil do usuário
- Gerenciamento de permissão de administrador e status da conta

> Ajuste esta lista conforme o que já está implementado.

## Tecnologias

| Camada | Tecnologia |
| --- | --- |
| Back-end | PHP |
| Banco de dados | MySQL |
| Front-end | HTML, CSS e JavaScript |
| Dependências | Composer (`vlucas/phpdotenv`) |
| Hospedagem | InfinityFree |

## Estrutura do projeto

```
htdocs/
├── .env                    # credenciais do banco (não versionar)
├── composer.json
├── script/
│   └── conexao.php         # conexão com o MySQL
├── pages/
│   ├── login/
│   │   └── login.php
│   └── ...                 # demais páginas (salas, perfil etc.)
├── uploads/
│   └── salas/              # fotos das salas
└── vendor/                 # gerado pelo Composer
```

## Requisitos

- PHP 8.0 ou superior
- MySQL ou MariaDB
- Composer (na sua máquina, para gerar a pasta `vendor/`)

## Configuração

### 1. Instalar as dependências

```bash
composer install
```

Se o plano de hospedagem não oferecer terminal, rode o comando localmente e envie a pasta `vendor/` junto com os demais arquivos.

### 2. Criar o arquivo `.env`

Crie o arquivo `.env` dentro de `htdocs/` com as credenciais do banco, que no caso da InfinityFree aparecem no painel de MySQL:

```env
DB_HOST=sqlXXX.infinityfree.com
DB_NAME=if0_00000000_nomedobanco
DB_USER=if0_00000000
DB_PASS=sua_senha
```

Os nomes das variáveis devem ser os mesmos que o `script/conexao.php` lê. Valores com espaços ou caracteres especiais precisam ficar entre aspas, caso contrário o phpdotenv retorna erro de parse.

### 3. Proteger o `.env`

Para que o arquivo não possa ser baixado pelo navegador, crie um `.htaccess` em `htdocs/`:

```apache
<Files ".env">
    Require all denied
</Files>
```

### 4. Criar as tabelas

Tabela das fotos das salas, usada pelo carrossel:

```sql
CREATE TABLE sala_imagens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sala_id INT NOT NULL,
  caminho VARCHAR(255) NOT NULL,
  ordem INT NOT NULL DEFAULT 0,
  FOREIGN KEY (sala_id) REFERENCES salas(id) ON DELETE CASCADE
);
```

Salve os arquivos de imagem em `uploads/salas/` e grave na coluna `caminho` o caminho relativo, por exemplo `uploads/salas/sala101_1.jpg`. A ordem de exibição no carrossel segue a coluna `ordem`.

## Publicação na InfinityFree

1. Envie o conteúdo de `htdocs/` para a pasta `htdocs` da conta (via FTP ou gerenciador de arquivos).
2. Confira se `vendor/`, `.env` e `.htaccess` foram enviados.
3. Importe as tabelas pelo phpMyAdmin do painel.
4. Acesse o domínio e teste o login.

## Problemas comuns

- **Erro de `include` ou `require`:** use caminhos baseados em `__DIR__`, por exemplo `require __DIR__ . '/../../script/conexao.php';`.
- **Erro de parse do `.env`:** verifique aspas em valores com caracteres especiais e confirme que não há linhas soltas ou espaços ao redor do `=`.
- **`vendor/autoload.php` não encontrado:** a pasta `vendor/` não foi enviada ou o caminho no `require` está errado.
- **Imagens não aparecem:** confirme se o caminho salvo em `sala_imagens.caminho` existe dentro de `htdocs/` e se o `src` do `<img>` começa com `/`.

## Autor

Preencha com seu nome e contato.

## Licença

Defina a licença do projeto, se houver.

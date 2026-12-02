# 𝕏 X News Auto Publisher — PHP

Sistema de integração com a API do X (antigo Twitter), desenvolvido em PHP puro, com foco na publicação automática de notícias, manchetes, informações, imagens, hashtags e links.

O projeto tem como objetivo facilitar a automação de portais de notícias, blogs, jornais digitais e plataformas de conteúdo, utilizando uma arquitetura simples, leve e sem dependências externas.

## 🚀 Funcionalidades

- Publicação de notícias no X.
- Publicação de textos e manchetes.
- Publicação de hashtags.
- Upload de imagens JPG e PNG.
- Compartilhamento de links de notícias.
- Prévia das publicações em tempo real.
- Contador de caracteres.
- Autenticação OAuth 2.0.
- Renovação automática de tokens.
- Comunicação direta com a API do X.
- Interface responsiva.
- Validação de imagens.
- Proteção CSRF.
- Tratamento de erros.

## 🤖 Automação de notícias

O projeto prevê uma estrutura de automação para:

- Capturar notícias de feeds RSS e APIs.
- Identificar novas notícias.
- Organizar notícias por categorias.
- Gerar hashtags automaticamente.
- Preparar manchetes e resumos.
- Identificar imagens associadas às notícias.
- Agendar publicações.
- Publicar notícias automaticamente no X.
- Evitar publicações duplicadas.
- Gerenciar filas de publicação.
- Registrar histórico de operações.
- Controlar intervalos entre publicações.

Essas funcionalidades de automação estão previstas para as próximas versões.

## ✨ Diferenciais

- PHP puro.
- Sem Composer.
- Sem frameworks.
- Sem bibliotecas externas.
- Sem MySQL na versão inicial.
- Sem Node.js.
- Sem necessidade de acesso SSH.
- Compatível com hospedagens compartilhadas.
- Instalação simplificada.
- Código leve e modular.
- Fácil integração com outros sistemas.

## 🛠️ Tecnologias utilizadas

| Tecnologia | Finalidade |
|---|---|
| PHP 8.2+ | Backend |
| HTML5 | Interface |
| CSS3 | Design responsivo |
| JavaScript | Interatividade |
| cURL | Comunicação HTTP |
| OAuth 2.0 | Autenticação |
| X API v2 | Publicações |
| JSON | Comunicação de dados |
| RSS | Captura de notícias — planejado |
| CRON | Automação — planejado |

## 📁 Estrutura do projeto

Estrutura recomendada para o repositório:

```text
x-news-auto-publisher/
├── index.php
├── config.example.php
├── config.php
├── .htaccess
├── .gitignore
├── README.md
└── LICENSE
```

### Arquitetura planejada

```text
x-news-auto-publisher/
├── index.php
├── config/
│   └── config.php
├── app/
│   ├── XApi.php
│   ├── OAuth.php
│   ├── NewsCollector.php
│   ├── NewsProcessor.php
│   ├── HashtagGenerator.php
│   ├── DuplicateValidator.php
│   ├── Publisher.php
│   └── Scheduler.php
├── cron/
│   ├── collect.php
│   └── publish.php
├── storage/
│   ├── news.json
│   ├── queue.json
│   ├── tokens.json
│   └── history.json
├── assets/
│   ├── css/
│   └── js/
├── logs/
├── .htaccess
├── .gitignore
├── README.md
└── LICENSE
```

## ⚙️ Requisitos

- PHP 8.2 ou superior.
- Extensão cURL.
- Extensão OpenSSL.
- Extensão Fileinfo.
- Extensão mbstring.
- Servidor Apache ou equivalente.
- Certificado SSL/HTTPS.
- Conta de desenvolvedor no X.
- Aplicativo autorizado na API do X.
- Créditos disponíveis na plataforma.

## 📥 Instalação

### 1. Baixe o projeto

Baixe ou clone o repositório e envie os arquivos para o servidor.

### 2. Configure a API

Acesse:

https://console.x.com/

Crie um aplicativo e configure a autenticação OAuth 2.0.

### 3. Configure as permissões

```text
tweet.read
tweet.write
users.read
media.write
offline.access
```

Os escopos devem ser concedidos durante o processo de autorização.

### 4. Configure as credenciais

Crie o arquivo `config.php`:

```php
<?php

return [
    'client_id' => 'SEU_CLIENT_ID',

    'client_secret' => 'SEU_CLIENT_SECRET',

    'access_token' => 'SEU_ACCESS_TOKEN',

    'refresh_token' => 'SEU_REFRESH_TOKEN'
];
```

Nunca compartilhe suas credenciais publicamente.

### 5. Acesse o sistema

```text
https://seudominio.com.br/x-news-auto-publisher/
```

Não é necessário executar o Composer ou instalar bibliotecas externas.

## 🔄 Fluxo de automação planejado

```mermaid
flowchart TD
    A[Fontes de noticias] --> B[Captura RSS e APIs]
    B --> C[Processamento de noticias]
    C --> D[Validacao de conteudo]
    D --> E{Noticia duplicada?}
    E -->|Sim| F[Descartar]
    E -->|Nao| G[Preparar manchete]
    G --> H[Gerar hashtags]
    H --> I[Selecionar imagem]
    I --> J[Fila de publicacao]
    J --> K[Agendamento CRON]
    K --> L[API do X]
    L --> M{Sucesso?}
    M -->|Sim| N[Registrar publicacao]
    M -->|Nao| O[Registrar erro]
```

## 📰 Categorias de notícias

O sistema poderá ser utilizado para publicação de notícias de diferentes segmentos:

- Política.
- Economia.
- Tecnologia.
- Ciência.
- Inteligência artificial.
- Esportes.
- Entretenimento.
- Saúde.
- Educação.
- Segurança.
- Meio ambiente.
- Notícias internacionais.
- Notícias nacionais.
- Notícias regionais.
- Notícias de última hora.

## 🔌 Endpoints utilizados

### Criar publicação

```http
POST https://api.x.com/2/tweets
```

Exemplo:

```json
{
    "text": "Confira as principais notícias de hoje. #Noticias #Atualidades"
}
```

### Upload de mídia

```http
POST https://api.x.com/2/media/upload
```

### Publicação com imagem

```json
{
    "text": "Últimas notícias e acontecimentos. #Noticias",
    "media": {
        "media_ids": [
            "MEDIA_ID"
        ]
    }
}
```

### Renovação do token

```http
POST https://api.x.com/2/oauth2/token
```

O sistema utiliza OAuth 2.0 e Refresh Token para renovação das credenciais de acesso.

## ⏱️ Agendamento automático

A arquitetura futura permitirá a utilização de tarefas CRON para coletar e publicar notícias automaticamente.

Exemplo de configuração para coleta a cada cinco minutos:

```bash
*/5 * * * * /usr/bin/php /caminho/do/projeto/cron/collect.php
```

Exemplo para processamento da fila a cada quinze minutos:

```bash
*/15 * * * * /usr/bin/php /caminho/do/projeto/cron/publish.php
```

Os intervalos poderão ser personalizados conforme os limites da API, a disponibilidade de créditos e as políticas de automação do X.

Os comandos dependem da implementação dos respectivos módulos e da configuração do servidor.

## 🔐 Segurança

- Comunicação via HTTPS.
- Autenticação OAuth 2.0.
- Proteção CSRF.
- Validação de arquivos enviados.
- Proteção das credenciais da API.
- Renovação de tokens.
- Sanitização de entradas.
- Controle de requisições.
- Proteção de arquivos privados.

O painel não deve ser disponibilizado publicamente sem um mecanismo de autenticação ou controle de acesso.

### Proteção do Apache

```apache
Options -Indexes

<FilesMatch "^(config\.php|\.env|tokens\.json)$">
    Require all denied
</FilesMatch>
```

### Arquivo .gitignore

```gitignore
config.php
.env
.env.*
!.env.example

tokens.json
tokens.lock

storage/
logs/
uploads/
tmp/
vendor/

*.log
.DS_Store
Thumbs.db
```

## ⚠️ Tratamento de erros

| Código HTTP | Descrição |
|---|---|
| 200 | Requisição bem-sucedida |
| 201 | Publicação criada |
| 400 | Requisição inválida |
| 401 | Falha de autenticação |
| 402 | Créditos insuficientes |
| 403 | Acesso proibido |
| 404 | Recurso não encontrado |
| 429 | Limite de requisições atingido |
| 500 | Erro interno da API |
| 503 | Serviço indisponível |

### HTTP 402 — Credits Depleted

Verifique o saldo de créditos no portal de desenvolvedores do X.

### HTTP 403 — Forbidden

Verifique as permissões do aplicativo, os escopos OAuth 2.0, as restrições da conta e a resposta detalhada da API.

### HTTP 429 — Too Many Requests

Aguarde o período de recuperação informado pela API antes de enviar novas solicitações.

## 💳 Custos

O projeto não possui cobrança própria.

A utilização da API oficial do X está sujeita aos preços, créditos, limites e condições comerciais estabelecidos pela plataforma.

## 🛡️ Diretrizes editoriais

A automação de notícias deverá respeitar os seguintes princípios:

- Utilizar fontes confiáveis e autorizadas.
- Identificar a fonte original da notícia.
- Incluir links para o conteúdo original.
- Respeitar direitos autorais.
- Utilizar imagens próprias ou devidamente licenciadas.
- Evitar conteúdos enganosos.
- Evitar publicações duplicadas.
- Evitar spam.
- Permitir revisão editorial quando necessário.
- Respeitar as políticas de automação do X.

## 🗺️ Roadmap

### Versão 1.0 — Integração básica

- [x] Interface de publicação.
- [x] Integração com a API do X.
- [x] Publicação de textos.
- [x] Publicação de hashtags.
- [x] Compartilhamento de links.
- [x] Implementação de upload de imagens.
- [x] Autenticação OAuth 2.0.
- [x] Renovação de tokens.
- [x] PHP puro sem Composer.
- [ ] Validação completa em produção.

### Versão 2.0 — Automação de notícias

- [ ] Captura automática de feeds RSS.
- [ ] Integração com APIs de notícias.
- [ ] Agendamento via CRON.
- [ ] Publicação automática.
- [ ] Classificação por categorias.
- [ ] Geração automática de hashtags.
- [ ] Controle de duplicidade.
- [ ] Fila inteligente de publicações.
- [ ] Histórico de notícias.
- [ ] Diagnóstico detalhado da API.
- [ ] Autorização OAuth 2.0 com PKCE.

### Versão 3.0 — Inteligência artificial

- [ ] Resumo automático de notícias.
- [ ] Criação de manchetes.
- [ ] Classificação inteligente de conteúdo.
- [ ] Identificação de assuntos relevantes.
- [ ] Detecção de notícias semelhantes.
- [ ] Análise de tendências.
- [ ] Revisão editorial assistida.
- [ ] Otimização dos horários de publicação.

### Versão 4.0 — Plataforma multicanal

- [ ] Integração com Facebook.
- [ ] Integração com Instagram.
- [ ] Integração com Threads.
- [ ] Integração com Bluesky.
- [ ] Integração com Telegram.
- [ ] Integração com LinkedIn.
- [ ] Integração com WordPress.
- [ ] Gerenciamento de múltiplas contas.
- [ ] Dashboard de estatísticas.
- [ ] Banco de dados opcional.

## 🤝 Contribuições

Contribuições são bem-vindas.

1. Faça um fork do projeto.
2. Crie uma branch.
3. Implemente suas melhorias.
4. Realize os testes.
5. Envie um Pull Request.

Utilize a seção Issues para relatar problemas ou sugerir novas funcionalidades.

## 📚 Documentação oficial

- X Developer Platform: https://developer.x.com/
- X API: https://docs.x.com/
- Developer Console: https://console.x.com/
- PHP: https://www.php.net/
- cURL: https://curl.se/

## 📄 Licença

Licença MIT sugerida, sujeita à inclusão do arquivo LICENSE e à aprovação do responsável pelo projeto.

## 📌 Status do projeto

**Versão:** 1.0.0

**Status:** Em desenvolvimento.

**Objetivo:** construir uma plataforma leve, eficiente e inteligente para publicação automática de notícias em redes sociais.

A integração básica foi implementada, mas a publicação real ainda está em validação. Os módulos de automação de notícias fazem parte do roadmap.

---

Este é um projeto independente, sem vínculo oficial com o X Corp.

Desenvolvido com PHP puro, simplicidade, eficiência e automação em mente.
